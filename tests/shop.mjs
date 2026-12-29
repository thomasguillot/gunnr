/**
 * Walks through a shop in a browser: long names, products without a picture and
 * without stock at every width, the filters with the keyboard, and a purchase
 * from the size to the confirmation, also with larger text in the browser.
 *
 * Run bin/install-wordpress.sh first.
 *
 * Usage: node tests/shop.mjs
 */

/* eslint-disable no-console -- command-line script. */
import path from 'node:path';
import { chromium } from 'playwright';
import { serve, signIn, squeezed, wp } from './site.mjs';

const fixtures = path.join( import.meta.dirname, 'shop.php' );
const WIDTHS = [ 320, 390, 782, 960, 1100, 1440 ];
const problems = [];
let checked = 0;
const check = ( name, passed, found ) => {
	checked++;
	if ( ! passed ) {
		problems.push( `${ name }: ${ JSON.stringify( found ) }` );
	}
};

// Runs in the page. Names what is wider than its place, or cut off.
function tooWide() {
	const width = document.documentElement.clientWidth;
	const found = [];
	if ( document.documentElement.scrollWidth > width ) {
		found.push( `the page, ${ document.documentElement.scrollWidth }px` );
	}
	for ( const element of document.querySelectorAll(
		'main :is(h1, h2, h3, p, td, button, input, select, .wc-block-components-product-price, .gunnr-no-picture > span)'
	) ) {
		if (
			! element.checkVisibility() ||
			element.closest(
				'.screen-reader-text, .wc-block-product-filters__overlay, .wc-block-product-gallery-thumbnails, [style*="clip"]'
			)
		) {
			continue;
		}
		const { left, right, width: own } = element.getBoundingClientRect();
		if ( own > 1 && right > 0 && ( left < -12 || right > width + 1 ) ) {
			found.push(
				`${ element.tagName } "${ element.textContent.trim().slice( 0, 30 ) }"`
			);
		}
	}
	return found;
}

// Runs in the page. Whether the element with the focus shows it.
function showsFocus() {
	for (
		let element = document.querySelector( ':focus' );
		element && element !== document.body;
		element = element.parentElement
	) {
		const { outlineStyle, outlineWidth, boxShadow } =
			window.getComputedStyle( element );
		if (
			( outlineStyle !== 'none' && parseFloat( outlineWidth ) >= 1 ) ||
			boxShadow !== 'none'
		) {
			return true;
		}
	}
	return false;
}

// Runs in the page. The pictures of the cart: whether tall ones are whole, and whether
// products without one have the drawing in its place.
function cartPictures() {
	const boxes = [
		...document.querySelectorAll(
			'.wc-block-cart-item__image a, .wc-block-components-order-summary-item__image, .gunnr-order-picture'
		),
	].filter( ( box ) => box.checkVisibility() );
	return boxes.map( ( box ) => {
		const image = box.querySelector(
			'img:not([src*="woocommerce-placeholder"])'
		);
		if ( ! image ) {
			return window.getComputedStyle( box, '::after' ).maskImage ===
				'none'
				? 'empty'
				: 'drawing';
		}
		const whole =
			window.getComputedStyle( image ).objectFit === 'contain' &&
			image.naturalHeight > image.naturalWidth * 1.2;
		return whole ? 'whole' : 'cut';
	} );
}

// Runs in the page. The file of the picture that the gallery shows, or "drawing".
function shownPicture() {
	const list = document.querySelector(
		'.wc-block-product-gallery-large-image__container'
	);
	const middle = list.getBoundingClientRect().left + list.clientWidth / 2;
	const image = [ ...list.querySelectorAll( 'img' ) ].find( ( candidate ) => {
		const { left, right, width } = candidate.getBoundingClientRect();
		return width && left < middle && right > middle;
	} );
	if ( ! image ) {
		return 'none';
	}
	const drawing =
		window.getComputedStyle( image.parentElement, '::after' ).maskImage !==
			'none' && window.getComputedStyle( image ).opacity === '0';
	return drawing
		? 'drawing'
		: image.currentSrc.replace( /.*gunnr-test-(\w+?)(-\d.*)?\.png/, '$1' );
}

const stop = await serve();
wp( 'plugin', 'activate', 'woocommerce' );
const urls = JSON.parse( wp( 'eval-file', fixtures ).split( '\n' ).pop() );
const browser = await chromium.launch();
try {
	const page = await browser.newPage();
	const fits = async ( name ) => {
		for ( const width of WIDTHS ) {
			await page.setViewportSize( { width, height: 900 } );
			await page.waitForTimeout( 150 );
			const found = await page.evaluate( tooWide );
			check( `${ name } fits, ${ width } wide`, ! found.length, found );
		}
		await page.setViewportSize( { width: 1440, height: 900 } );
	};
	const open = ( url ) => page.goto( url, { waitUntil: 'networkidle' } );

	for ( const name of [
		'shop',
		'rail',
		'search',
		'plain',
		'long',
		'gone',
		'toread',
		'sizes',
		'cover',
		'colors',
		'account',
	] ) {
		await open( urls[ name ] );
		await fits( `The page "${ name }"` );
	}

	await open( urls.colors );
	const seen = [ await page.evaluate( shownPicture ) ];
	for ( const color of [ 'Blue', 'Green', 'Red', 'Green' ] ) {
		await page.click(
			`.wc-block-product-filter-chips__item[value="${ color }"]`
		);
		await page.waitForTimeout( 800 );
		seen.push( await page.evaluate( shownPicture ) );
	}
	check(
		'The gallery starts with the first variation, and a variation without a picture shows none of another',
		seen.join() === 'Red,Blue,drawing,Red,drawing',
		seen
	);

	// The filters, with the keyboard alone.
	await open( urls.shop );
	const key = page.locator( '.gunnr-filter-key:visible' ).first();
	await key.focus();
	check(
		'A filter button shows its focus',
		await page.evaluate( showsFocus ),
		'no outline'
	);
	await page.keyboard.press( 'Enter' );
	const panel = page.locator( '.gunnr-filter-panel:popover-open' );
	check(
		'A filter opens with the keyboard',
		( await panel.count() ) === 1,
		'closed'
	);
	const [ button, box ] = await Promise.all( [
		key.boundingBox(),
		panel.boundingBox(),
	] );
	check(
		'It opens below its button',
		Math.abs( box.y - button.y - button.height ) < 24 &&
			box.x >= 0 &&
			box.x + box.width <= 1440,
		{ button, box }
	);
	await page.keyboard.press( 'Escape' );
	check(
		'Escape closes it, and the button has the focus again',
		( await panel.count() ) === 0 &&
			( await key.evaluate( ( element ) =>
				element.matches( ':focus' )
			) ),
		'open'
	);
	await page.keyboard.press( 'Enter' );
	const inside = [];
	for ( let presses = 0; presses < 40; presses++ ) {
		await page.keyboard.press( 'Tab' );
		const [ within, isOpen ] = await page.evaluate( () => [
			!! document.querySelector( '.gunnr-filter-panel :focus' ),
			!! document.querySelector( '.gunnr-filter-panel:popover-open' ),
		] );
		inside.push( [ within, isOpen ] );
		if ( ! within ) {
			break;
		}
	}
	check(
		'The filter stays open inside, and closes when the focus moves on',
		inside.length > 1 &&
			inside.every( ( [ within, isOpen ] ) => within === isOpen ),
		inside
	);
	await page.setViewportSize( { width: 390, height: 844 } );
	await page.click( '.wc-block-product-filters__open-overlay:visible' );
	await page.waitForTimeout( 500 );
	check(
		'On a phone the filters are in a panel, without the buttons',
		( await page.locator( '.gunnr-filter-panel:visible' ).count() ) > 0 &&
			( await page.locator( '.gunnr-filter-key:visible' ).count() ) === 0,
		'buttons'
	);
	await page.setViewportSize( { width: 1440, height: 900 } );

	// A purchase.
	await open( urls.sizes );
	const size = ( name ) =>
		page.locator(
			`.wc-block-product-filter-chips__item[value="${ name }"]`
		);
	check(
		'A size without stock is struck out',
		( await size( 'S' ).evaluate(
			( element ) => window.getComputedStyle( element ).textDecorationLine
		) ) === 'line-through',
		'plain'
	);
	await size( 'M' ).focus();
	await page.keyboard.press( 'Space' );
	check(
		'A size is chosen with the keyboard',
		( await size( 'M' ).getAttribute( 'aria-checked' ) ) === 'true',
		'not chosen'
	);
	const buy = async () => {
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
	};
	await buy();
	await open( urls.long );
	await buy();
	await open( urls.cover );
	await buy();
	const pictures = async ( place ) => {
		await page
			.locator( '.wc-block-components-skeleton__element:visible' )
			.first()
			.waitFor( { state: 'hidden', timeout: 10000 } );
		const found = await page.evaluate( cartPictures );
		check(
			`${ place } shows covers whole and a drawing for no picture`,
			found.toSorted().join() === 'drawing,drawing,whole',
			found
		);
	};

	await page.click( '.wc-block-mini-cart__button' );
	const close = page.locator( '.wc-block-components-drawer__close' );
	await close.waitFor();
	await page.waitForTimeout( 500 );
	check(
		'The mini cart holds all products',
		( await page
			.locator( '.wc-block-mini-cart__drawer .wc-block-cart-items__row' )
			.count() ) === 3,
		'not three'
	);
	await pictures( 'The mini cart' );
	await close.click();

	await open( urls.cart );
	await page.locator( '.wc-block-cart-items__row' ).first().waitFor();
	await fits( 'The cart' );
	await pictures( 'The cart' );
	await open( urls.checkout );
	await page.locator( '#email' ).waitFor();
	await fits( 'The checkout' );
	await pictures( 'The checkout' );

	const session = await page.context().storageState();
	for ( const [ text, width ] of [
		[ 32, 1280 ],
		[ 32, 1024 ],
		[ 32, 390 ],
		[ 24, 1280 ],
		[ 24, 1024 ],
	] ) {
		const enlarged = await chromium.launch( {
			args: [ `--blink-settings=defaultFontSize=${ text }` ],
		} );
		const large = await enlarged.newPage( {
			storageState: session,
			viewport: { width, height: 900 },
		} );
		for ( const [ name, item ] of [
			[ 'cart', '.wc-block-cart-items__row' ],
			[ 'checkout', '#email' ],
		] ) {
			await large.goto( urls[ name ], { waitUntil: 'networkidle' } );
			await large.locator( item ).first().waitFor();
			await large.waitForTimeout( 500 );
			const found = [
				...( await large.evaluate( squeezed ) ),
				...( await large.evaluate( tooWide ) ),
			];
			check(
				`The ${ name } fits with text of ${ text } pixels, ${ width } wide`,
				! found.length,
				found
			);
		}
		for ( const name of [
			'shop',
			'rail',
			'search',
			'long',
			'toread',
			'sizes',
			'cover',
			'account',
		] ) {
			await large.goto( urls[ name ], { waitUntil: 'networkidle' } );
			const found = [
				...( await large.evaluate( squeezed ) ),
				...( await large.evaluate( tooWide ) ),
			];
			check(
				`The page "${ name }" fits with text of ${ text } pixels, ${ width } wide`,
				! found.length,
				found
			);
		}
		await large.click( '.wc-block-mini-cart__button' );
		await large
			.locator( '.wc-block-mini-cart__drawer .wc-block-cart-items__row' )
			.first()
			.waitFor();
		await large.waitForTimeout( 1000 );
		const outside = await large.evaluate( () => {
			const drawer = document.querySelector(
				'.wc-block-mini-cart__drawer'
			);
			const { left, right } = drawer.getBoundingClientRect();
			return [
				...( left < 0 || right > window.innerWidth
					? [ `the panel, ${ left } to ${ right }` ]
					: [] ),
				...[ ...drawer.querySelectorAll( '*' ) ]
					.filter( ( element ) => {
						const place = element.getBoundingClientRect();
						return (
							element.checkVisibility() &&
							! element.closest( '.screen-reader-text' ) &&
							place.width > 1 &&
							( place.left < left - 1 || place.right > right + 1 )
						);
					} )
					.map( ( element ) =>
						element.textContent.trim().slice( 0, 30 )
					),
			];
		} );
		check(
			`The mini cart is on the screen with text of ${ text } pixels, ${ width } wide`,
			! outside.length,
			outside
		);
		await enlarged.close();
	}
	for ( const [ id, value ] of Object.entries( {
		email: 'reader@example.test',
		'billing-first_name': 'Petra',
		'billing-last_name': 'Lowell',
		'billing-address_1': '6 Mill Lane',
		'billing-city': 'Port Ellery',
		'billing-postcode': '97035',
	} ) ) {
		await page.fill( `#${ id }`, value );
	}
	await page.waitForTimeout( 1500 );
	await page.click( '.wc-block-components-checkout-place-order-button' );
	await page.waitForURL( /order-received/, { timeout: 30000 } );
	await fits( 'The confirmation' );
	await pictures( 'The confirmation' );

	const member = await signIn( browser );
	await member.goto( urls.form, { waitUntil: 'networkidle' } );
	const cut = await member.evaluate( () =>
		[ ...document.querySelectorAll( '.select2-selection--single' ) ]
			.filter( ( field ) => {
				const text = document.createRange();
				text.selectNodeContents(
					field.querySelector( '.select2-selection__rendered' )
				);
				return (
					text.getBoundingClientRect().bottom >
					field.getBoundingClientRect().bottom
				);
			} )
			.map( ( field ) => field.textContent )
	);
	check(
		'Country and state can be read in the address form',
		( await member.locator( '.select2-selection--single' ).count() ) > 0 &&
			! cut.length,
		cut
	);
	await member.goto( urls.address, { waitUntil: 'networkidle' } );
	const starts = await member.evaluate( () =>
		[ ...document.querySelectorAll( '.addresses .title' ) ].map(
			( title ) =>
				title.querySelector( 'h2, h3' ).getBoundingClientRect().left -
				title.getBoundingClientRect().left
		)
	);
	check(
		'The titles of the addresses start at the edge',
		starts.length === 2 && starts.every( ( start ) => start < 1 ),
		starts
	);

	const plain = await browser.newPage( { javaScriptEnabled: false } );
	await plain.goto( urls.shop );
	check(
		'The products show without JavaScript',
		( await plain.locator( '.wc-block-product' ).count() ) >= 5,
		'none'
	);
} finally {
	wp( 'eval-file', fixtures, 'remove' );
	await browser.close();
	stop();
}

console.log( problems.join( '\n' ) );
console.log( `${ checked } checks, ${ problems.length } failed` );
process.exitCode = problems.length ? 1 : 0;
