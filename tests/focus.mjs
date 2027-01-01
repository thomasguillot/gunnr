/**
 * Goes through what takes the focus, in all four styles: on the page itself, in each
 * section style and on colors of the palette, in the shop, in the account and in the cart.
 * Compares a picture of each control with and without the focus. On all four sides, a line
 * of 2 pixels or more has to appear with a contrast of 3:1 or more with what was in its
 * place. Social links also with the pointer over them.
 *
 * Run bin/install-wordpress.sh first.
 *
 * Usage: node tests/focus.mjs
 */

/* eslint-disable no-console -- command-line script. */
import path from 'node:path';
import { chromium, webkit } from 'playwright';
import { serve, signIn, wp } from './site.mjs';

const fixtures = path.join( import.meta.dirname, 'shop.php' );
const styles = path.join( import.meta.dirname, 'page-patterns.php' );
// Home is the last one, because the other tests expect it.
const STYLES = [ 'away', 'third', 'goalkeeper', 'home' ];
const CONTROLS =
	':is(a[href], button, input, select, textarea, summary, [tabindex="0"]):not(:disabled, [type="hidden"])';
const ROOM = 14;
const problems = [];
let checked = 0;
const check = ( name, passed, found ) => {
	checked++;
	if ( ! passed ) {
		problems.push( `${ name }: ${ JSON.stringify( found ) }` );
	}
};

// Runs in the browser. Keeps one control of each kind in each section for the next steps, and counts them.
function collect( [ root, controls ] ) {
	const kinds = new Set();
	window.gunnrControls = [ ...document.querySelectorAll( root ) ]
		.flatMap( ( place ) => [
			...( place.matches( controls ) ? [ place ] : [] ),
			...place.querySelectorAll( controls ),
		] )
		.filter( ( element ) => {
			const section =
				element.closest(
					'[class*="is-style-section-"], .alignfull.has-background'
				)?.className ?? '';
			const kind = [
				element.tagName,
				element.type,
				element.className,
				element.parentElement.className,
				section,
			]
				.join( '|' )
				.replaceAll( /\d+/g, '' );
			const { width } = element.getBoundingClientRect();
			if (
				width < 8 ||
				element.tabIndex < 0 ||
				! element.checkVisibility( { visibilityProperty: true } ) ||
				kinds.has( kind )
			) {
				return false;
			}
			kinds.add( kind );
			return true;
		} );
	return window.gunnrControls.length;
}

// Runs in the browser. Puts a control in the middle of the window, without the focus. Gives its name and its place.
function show( index ) {
	const element = window.gunnrControls[ index ];
	element.ownerDocument.activeElement?.blur();
	element.scrollIntoView( { block: 'center', behavior: 'instant' } );
	const { left, top, right, bottom } = element.getBoundingClientRect();
	const section =
		/section-\w+|has-[\w-]+(?=-background-color)/.exec(
			element.closest(
				'[class*="is-style-section-"], .alignfull.has-background'
			)?.className
		)?.[ 0 ] ?? 'the page';
	return {
		name: `${ element.tagName.toLowerCase() }.${ [
			...element.classList,
		].join( '.' ) } "${ (
			element.ariaLabel ||
			element.textContent ||
			element.name ||
			''
		)
			.trim()
			.slice( 0, 24 ) }" on ${ section }`,
		box: { left, top, right, bottom },
		// In a sentence, the letters beside a link can touch its outline.
		least:
			window.getComputedStyle( element ).display === 'inline' ? 0.5 : 0.8,
	};
}

// Runs in the browser. Gives the share of each side along which a line of 3:1 or more appeared.
async function sides( [ before, after, box ] ) {
	const read = async ( picture ) => {
		const image = new window.Image();
		image.src = `data:image/png;base64,${ picture }`;
		await image.decode();
		const canvas = document.createElement( 'canvas' );
		canvas.width = image.width;
		canvas.height = image.height;
		const context = canvas.getContext( '2d' );
		context.drawImage( image, 0, 0 );
		return context.getImageData( 0, 0, image.width, image.height );
	};
	const [ first, second ] = [ await read( before ), await read( after ) ];
	const luminance = ( { data, width }, x, y ) => {
		const [ r, g, b ] = [ 0, 1, 2 ].map( ( channel ) => {
			const c = data[ ( y * width + x ) * 4 + channel ] / 255;
			return c <= 0.04045 ? c / 12.92 : ( ( c + 0.055 ) / 1.055 ) ** 2.4;
		} );
		return 0.2126 * r + 0.7152 * g + 0.0722 * b;
	};
	const shows = ( left, top ) => {
		const x = Math.round( left );
		const y = Math.round( top );
		if ( x < 0 || y < 0 || x >= first.width || y >= first.height ) {
			return false;
		}
		const [ dark, light ] = [
			luminance( first, x, y ),
			luminance( second, x, y ),
		].sort( ( a, b ) => a - b );
		return ( light + 0.05 ) / ( dark + 0.05 ) >= 3;
	};
	const along = ( place, length ) => {
		const shares = [];
		for ( let out = -12; out <= 10; out++ ) {
			let found = 0;
			let looked = 0;
			for ( let step = 2; step < length - 2; step += 2 ) {
				looked++;
				found += shows( ...place( step, out ) ) ? 1 : 0;
			}
			shares.push( found / looked );
		}
		const nextBest = shares.sort( ( a, b ) => b - a )[ 1 ];
		return Math.round( nextBest * 100 ) / 100;
	};
	const { left, top, right, bottom } = box;
	return {
		top: along( ( step, out ) => [ left + step, top - out ], right - left ),
		bottom: along(
			( step, out ) => [ left + step, bottom - 1 + out ],
			right - left
		),
		left: along(
			( step, out ) => [ left - out, top + step ],
			bottom - top
		),
		right: along(
			( step, out ) => [ right - 1 + out, top + step ],
			bottom - top
		),
	};
}

async function look( page, where, root, fewest, pointer = false ) {
	await page.addStyleTag( {
		content:
			'*, ::before, ::after { caret-color: transparent !important; transition: none !important; animation: none !important }',
	} );
	await page.evaluate( () => document.fonts.ready );
	await page.waitForTimeout( 300 );
	const count = await page.evaluate( collect, [ root, CONTROLS ] );
	check(
		`There is something to look at, ${ where }`,
		count >= fewest,
		count
	);
	for ( let index = 0; index < count; index++ ) {
		let control = await page.evaluate( show, index );
		if ( pointer ) {
			const { left, top, right, bottom } = control.box;
			await page.mouse.move( ( left + right ) / 2, ( top + bottom ) / 2 );
			// Some controls grow below the pointer.
			control = await page.evaluate( show, index );
		}
		const { name, box, least } = control;
		const x = Math.max( 0, Math.floor( box.left ) - ROOM );
		const y = Math.max( 0, Math.floor( box.top ) - ROOM );
		const { width, height } = page.viewportSize();
		const clip = {
			x,
			y,
			width: Math.min( width, Math.ceil( box.right ) + ROOM ) - x,
			height: Math.min( height, Math.ceil( box.bottom ) + ROOM ) - y,
		};
		const before = await page.screenshot( { clip } );
		await page.evaluate( ( focused ) => {
			window.gunnrControls[ focused ].focus( {
				focusVisible: true,
				preventScroll: true,
			} );
		}, index );
		const after = await page.screenshot( { clip } );
		const found = await page.evaluate( sides, [
			before.toString( 'base64' ),
			after.toString( 'base64' ),
			{
				left: box.left - x,
				top: box.top - y,
				right: box.right - x,
				bottom: box.bottom - y,
			},
		] );
		check(
			`The focus shows, ${ where }, ${ name }`,
			Object.values( found ).every( ( share ) => share >= least ),
			found
		);
	}
	if ( pointer ) {
		await page.mouse.move( 0, 0 );
	}
}

const stop = await serve();
wp( 'plugin', 'activate', 'woocommerce' );
const urls = JSON.parse( wp( 'eval-file', fixtures ).split( '\n' ).pop() );
let browser;
try {
	for ( const [ engine, all ] of [
		[ chromium, STYLES ],
		[ webkit, [ 'home' ] ],
	] ) {
		browser = await engine.launch();
		for ( const style of all ) {
			wp( 'eval-file', styles, 'style', style );
			const where = `${ style } in ${ engine.name() }`;
			const page = await browser.newPage( {
				viewport: { width: 1280, height: 900 },
				reducedMotion: 'reduce',
			} );
			const open = ( url ) => page.goto( url, { waitUntil: 'load' } );

			await open( urls.controls );
			const skip = await page.evaluate( () => {
				const link = document.querySelector( '.skip-link' );
				link.focus( { focusVisible: true } );
				const { outlineOffset, outlineWidth } =
					window.getComputedStyle( link );
				return [ outlineOffset, outlineWidth ].map( parseFloat );
			} );
			check(
				`The outline of the link to the content is on its own color, ${ where }`,
				skip[ 1 ] >= 2 && skip[ 0 ] + skip[ 1 ] <= 0,
				skip
			);
			await look(
				page,
				where,
				'main .wp-block-group.alignfull:not(.has-background)',
				60
			);
			// Safari draws its own boxes to tick, without a line around them.
			await look(
				page,
				`colors of the palette, ${ where }`,
				`.alignfull.has-background :is(.wp-element-button, .wp-block-social-link-anchor${ engine === chromium ? ', [type="checkbox"]' : '' })`,
				30
			);
			await look(
				page,
				`social links below the pointer, ${ where }`,
				'.alignfull.has-background .wp-block-social-link-anchor',
				4,
				true
			);
			await open( urls.things );
			await look(
				page,
				`the pictures across the page and their headlines, ${ where }`,
				'.wc-block-components-product-image, .gunnr-spread-text .wp-block-post-title',
				4
			);
			await open( urls.sale );
			await look(
				page,
				`products in the main color, ${ where }`,
				'.is-style-section-color .wc-block-components-product-image',
				1
			);
			await open( urls.account );
			await look( page, `the page to log in, ${ where }`, 'main', 6 );

			// The link is there for a product whose attribute has pages of its own.
			await open( urls.plain );
			await page.evaluate( () => {
				const value = document.querySelector(
					'.wp-block-woocommerce-product-specifications td'
				);
				value.innerHTML = '<a href="#brass">Brass</a>';
			} );
			await look(
				page,
				`the facts of a product, ${ where }`,
				'.wp-block-woocommerce-product-specifications td',
				1
			);

			await open( urls.plain );
			await look( page, `a product, ${ where }`, 'main form', 1 );
			const added = page.waitForResponse( ( response ) =>
				/store\/v1\/(batch|cart)/.test(
					decodeURIComponent( response.url() )
				)
			);
			await page.click(
				'.wc-block-add-to-cart-with-options .wc-block-components-product-button__button'
			);
			await added;
			await page.waitForTimeout( 500 );
			await page.click( '.wc-block-mini-cart__button' );
			await page
				.locator(
					'.wc-block-mini-cart__drawer .wc-block-cart-items__row'
				)
				.waitFor();
			await page.waitForTimeout( 1000 );
			const blue = await page.evaluate( () =>
				[
					...document.querySelectorAll(
						'.wc-block-mini-cart__drawer .wc-block-components-button'
					),
				].map( ( button ) => {
					button.focus( { focusVisible: true } );
					const { boxShadow, outlineColor } =
						window.getComputedStyle( button );
					return { boxShadow, outlineColor };
				} )
			);
			check(
				`The buttons of the mini cart have the outline of the theme, ${ where }`,
				blue.length === 3 &&
					blue.every(
						( { boxShadow, outlineColor } ) =>
							! boxShadow.includes( 'rgb(6, 117, 196)' ) &&
							! outlineColor.startsWith( 'rgba(0, 0, 0, 0' )
					),
				blue
			);
			const cart = page.locator( '.wc-block-mini-cart__footer-cart' );
			const colors = () =>
				cart.evaluate( ( button ) => {
					const { backgroundColor, color } =
						window.getComputedStyle( button );
					return `${ color } on ${ backgroundColor }`;
				} );
			await cart.evaluate( ( button ) => button.blur() );
			const resting = await colors();
			await cart.focus();
			const focused = await colors();
			await cart.evaluate( ( button ) => button.blur() );
			await cart.hover();
			const hovered = await colors();
			await page.mouse.move( 0, 0 );
			check(
				`View cart keeps its colors with the focus and below the cursor, ${ where }`,
				focused === resting && hovered === resting,
				{ resting, focused, hovered }
			);
			await look(
				page,
				`the mini cart, ${ where }`,
				'.wc-block-mini-cart__drawer',
				5
			);
			await open( urls.cart );
			await page.locator( '.wc-block-cart-items__row' ).first().waitFor();
			await page.waitForTimeout( 500 );
			await look( page, `the cart, ${ where }`, '.wc-block-cart', 4 );
			await open( urls.checkout );
			await page.locator( '#email' ).waitFor();
			await page.waitForTimeout( 500 );
			await look(
				page,
				`the checkout, ${ where }`,
				'.wc-block-checkout',
				10
			);

			const member = await signIn( browser );
			await member.setViewportSize( { width: 1280, height: 900 } );
			for ( const name of [ 'account', 'address', 'form' ] ) {
				await member.goto( urls[ name ], { waitUntil: 'load' } );
				await look(
					member,
					`"${ name }" of the account, ${ where }`,
					'main .woocommerce',
					6
				);
			}
			await member.close();
			await page.close();
		}

		if ( engine === webkit ) {
			const page = await browser.newPage();
			await page.goto( urls.plain );
			const table = page.locator(
				'.wp-block-woocommerce-product-specifications table'
			);
			const picture = await table.screenshot();
			const line = await page.evaluate( async ( data ) => {
				const image = new window.Image();
				image.src = `data:image/png;base64,${ data }`;
				await image.decode();
				const canvas = document.createElement( 'canvas' );
				canvas.width = image.width;
				canvas.height = image.height;
				const context = canvas.getContext( '2d' );
				context.drawImage( image, 0, 0 );
				const row = context.getImageData( 0, 1, image.width, 1 ).data;
				let dark = 0;
				for ( let x = 0; x < image.width; x++ ) {
					dark += row[ x * 4 ] < 100 ? 1 : 0;
				}
				return dark / image.width;
			}, picture.toString( 'base64' ) );
			check(
				'The line above the facts of a product is as wide as they are in WebKit',
				line > 0.98,
				line
			);
		}
		await browser.close();
	}
} finally {
	wp( 'eval-file', fixtures, 'remove' );
	wp( 'eval-file', styles, 'style', 'home' );
	await browser?.close();
	stop();
}

console.log( problems.join( '\n' ) );
console.log( `${ checked } checks, ${ problems.length } failed` );
process.exitCode = problems.length ? 1 : 0;
