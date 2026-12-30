/**
 * Looks at pages in a browser whose layout depends on what is in them: a long
 * name, a missing picture, joined letters and the fields of WooCommerce.
 *
 * Run bin/install-wordpress.sh first.
 *
 * Usage: node tests/pages.mjs
 */

/* eslint-disable no-console -- command-line script. */
import fs from 'node:fs';
import path from 'node:path';
import { chromium } from 'playwright';
import { serve, signIn, SITE, wp } from './site.mjs';

const fixtures = path.join( import.meta.dirname, 'pages.php' );
const results = [];
const check = ( name, passed, found ) =>
	results.push( { name, passed, found } );

// Runs in the browser. The space between the header and the first text of the page.
function spaceUnderHeader() {
	const header = document.querySelector( 'header' ).getBoundingClientRect();
	const texts = [ ...document.querySelectorAll( 'main *' ) ]
		.filter(
			( element ) =>
				element.checkVisibility() &&
				[ ...element.childNodes ].some(
					( node ) => node.nodeType === 3 && node.data.trim()
				)
		)
		.map( ( element ) => element.getBoundingClientRect().top );
	return Math.min( ...texts ) - header.bottom;
}

// Runs in the browser. The lowest contrast of a label in the empty fields of the checkout.
function weakestLabel() {
	const context = document.createElement( 'canvas' ).getContext( '2d' );
	const luminance = ( color ) => {
		context.fillStyle = color;
		context.fillRect( 0, 0, 1, 1 );
		const [ r, g, b ] = [ ...context.getImageData( 0, 0, 1, 1 ).data ].map(
			( value ) => {
				const c = value / 255;
				return c <= 0.04045
					? c / 12.92
					: ( ( c + 0.055 ) / 1.055 ) ** 2.4;
			}
		);
		return 0.2126 * r + 0.7152 * g + 0.0722 * b;
	};
	const fields = document.querySelectorAll(
		'.wc-block-components-text-input, .wc-blocks-components-select__container'
	);
	return Math.min(
		...[ ...fields ]
			.filter( ( field ) => field.checkVisibility() )
			.map( ( field ) => {
				const [ dark, light ] = [
					luminance(
						window.getComputedStyle(
							field.querySelector( 'label' )
						).color
					),
					luminance(
						window.getComputedStyle(
							field.querySelector( 'input, select' )
						).backgroundColor
					),
				].sort( ( a, b ) => a - b );
				return ( light + 0.05 ) / ( dark + 0.05 );
			} )
	);
}

// Runs in the browser. The file it chose for a picture that fills its frame, and the width that takes.
function chosenFile() {
	const image = document.querySelector( '.gunnr-opener-picture img' );
	const frame = image.getBoundingClientRect();
	const files = image.srcset.split( ', ' ).map( ( file ) => {
		const [ url, width ] = file.split( ' ' );
		return { url, width: parseInt( width ) };
	} );
	const { width } = files.find( ( { url } ) => url === image.currentSrc );
	const shape =
		image.getAttribute( 'width' ) / image.getAttribute( 'height' );
	return {
		width,
		needed:
			Math.max( frame.width, frame.height * shape ) *
			window.devicePixelRatio,
		largest: Math.max( ...files.map( ( file ) => file.width ) ),
		smaller: Math.max(
			0,
			...files
				.map( ( file ) => file.width )
				.filter( ( other ) => other < width )
		),
	};
}

// Runs in the browser. The empty color beside the site title in the header, without the padding.
function spareColor() {
	const box = document.querySelector( '.gunnr-wordmark' );
	const text = document.createRange();
	text.selectNodeContents( box );
	const { paddingLeft, paddingRight } = window.getComputedStyle( box );
	return (
		box.getBoundingClientRect().width -
		parseFloat( paddingLeft ) -
		parseFloat( paddingRight ) -
		Math.max( ...linesOf( box ).map( ( { width } ) => width ) )
	);

	function linesOf( element ) {
		const walker = document.createTreeWalker( element, 4 );
		const lines = [];
		while ( walker.nextNode() ) {
			text.selectNodeContents( walker.currentNode );
			lines.push( ...text.getClientRects() );
		}
		return lines;
	}
}

// Runs in the browser. The words of the site title that are on more than one line, how far the header is too wide, and how many icons the store has in it.
function crampedHeader() {
	const row = document.querySelector( '.gunnr-bar-row' );
	const walker = document.createTreeWalker(
		row.querySelector( '.wp-block-site-title' ),
		4
	);
	const broken = [];
	while ( walker.nextNode() ) {
		const text = walker.currentNode;
		for ( const { 0: word, index } of text.data.matchAll( /\S+/g ) ) {
			const letters = document.createRange();
			letters.setStart( text, index );
			letters.setEnd( text, index + word.length );
			if ( letters.getClientRects().length > 1 ) {
				broken.push( word );
			}
		}
	}
	return {
		broken,
		overflow: row.scrollWidth - row.clientWidth,
		icons: row.querySelectorAll(
			'.wc-block-mini-cart, .wp-block-woocommerce-customer-account'
		).length,
	};
}

// Runs in the browser. How far the header is too wide with the search open, and whether a click on its button reaches it.
function openSearch() {
	const row = document.querySelector( '.gunnr-bar-row' );
	const button = row.querySelector( '.gunnr-header-search button' );
	const { left, top, width, height } = button.getBoundingClientRect();
	return {
		overflow: row.scrollWidth - row.clientWidth,
		within: button.contains(
			document.elementFromPoint( left + width / 2, top + height / 2 )
		),
		menuButton: document
			.querySelector( '.wp-block-navigation__responsive-container-open' )
			.checkVisibility(),
	};
}

// Runs in the browser. The category links, and whether each takes a tap over 24 pixels of height.
function categoryLinks() {
	return [
		...document.querySelectorAll(
			'main .is-style-kicker a, main .is-style-label a'
		),
	]
		.filter( ( link ) => link.checkVisibility() )
		.map( ( link ) => {
			link.scrollIntoView( { block: 'center' } );
			const { left, top, width, height } = link.getBoundingClientRect();
			return {
				kind: link.closest( '.is-style-label' ) ? 'label' : 'kicker',
				tappable: [ -11.75, 11.75 ].every( ( offset ) =>
					link.contains(
						document.elementFromPoint(
							left + width / 2,
							top + height / 2 + offset
						)
					)
				),
			};
		} );
}

// Runs in the browser. How far the first title in the numbered list starts below its numeral, in one type option.
async function belowNumeral( typography ) {
	for ( const [ key, value ] of Object.entries( typography ) ) {
		const name = key.replace( /([a-z])([A-Z])/g, '$1-$2' ).toLowerCase();
		document.documentElement.style.setProperty(
			`--wp--custom--typography--${ name }`,
			value
		);
	}
	const item = document.querySelector( '.gunnr-numbered > li' );
	const title = item.querySelector( '.wp-block-post-title' );
	const context = document.createElement( 'canvas' ).getContext( '2d' );
	const top = async ( style, text ) => {
		context.font = `${ style.fontWeight } 1000px ${ style.fontFamily }`;
		await document.fonts.load( context.font );
		const metrics = context.measureText( text );
		const middle =
			( metrics.fontBoundingBoxAscent - metrics.fontBoundingBoxDescent ) /
			2;
		return (
			parseFloat( style.lineHeight ) / 2 +
			( ( middle - metrics.actualBoundingBoxAscent ) / 1000 ) *
				parseFloat( style.fontSize )
		);
	};
	const start =
		item.getBoundingClientRect().top +
		parseFloat( window.getComputedStyle( item ).paddingTop );
	return (
		title.getBoundingClientRect().top -
		start +
		( await top( window.getComputedStyle( title ), 'H' ) ) -
		( await top( window.getComputedStyle( item, '::before' ), '1' ) )
	);
}

const stop = await serve();
wp( 'plugin', 'activate', 'woocommerce' );
const browser = await chromium.launch();
try {
	wp( 'eval-file', fixtures, 'remove' );
	const urls = JSON.parse( wp( 'eval-file', fixtures ) );
	const page = await browser.newPage( {
		viewport: { width: 320, height: 800 },
	} );

	await page.goto( urls.writer );
	const overflow = await page.evaluate(
		() => document.documentElement.scrollWidth - window.innerWidth
	);
	check(
		'A long name fits an author page on a phone',
		overflow <= 0,
		overflow
	);

	await page.goto( urls.story );
	const space = await page.evaluate( spaceUnderHeader );
	check(
		'A long read without a picture has space above it',
		space >= 24,
		space
	);

	for ( const [ language, expected ] of [
		[ 'en', 'inline-start' ],
		[ 'ar', 'none' ],
		[ 'fa-IR', 'none' ],
	] ) {
		const float = await page.evaluate( ( lang ) => {
			document.documentElement.lang = lang;
			return window.getComputedStyle(
				document.querySelector( '.gunnr-long-story > p' ),
				'::first-letter'
			).float;
		}, language );
		check(
			`The drop cap fits the letters in ${ language }`,
			float === expected,
			float
		);
	}

	for ( const [ width, height, density ] of [
		[ 390, 844, 1 ],
		[ 390, 844, 2 ],
		[ 390, 844, 3 ],
		[ 1280, 900, 1 ],
	] ) {
		const screen = await browser.newPage( {
			viewport: { width, height },
			deviceScaleFactor: density,
		} );
		await screen.goto( urls.opener );
		const file = await screen.evaluate( chosenFile );
		// Browsers settle for a file that is slightly too small.
		check(
			`A long read opens on a sharp picture, ${ width } wide at ${ density }x`,
			file.width >= Math.min( file.needed * 0.8, file.largest ),
			JSON.stringify( file )
		);
		check(
			`It is no larger than that takes, ${ width } wide at ${ density }x`,
			file.smaller < file.needed,
			JSON.stringify( file )
		);
		await screen.close();
	}

	const front = await browser.newPage( {
		viewport: { width: 1280, height: 900 },
	} );
	await front.goto( SITE );
	const layout = await front.evaluate( () => {
		const box = ( selector ) =>
			document.querySelector( selector ).getBoundingClientRect();
		return {
			clearance:
				box( '.gunnr-lead-text' ).top -
				box( '.gunnr-lead-picture' ).bottom,
			room:
				box( '.wp-block-columns:has(> * .gunnr-dated)' ).width -
				box( '.gunnr-ruled:has(.gunnr-dated)' ).width,
			footer: [ ...document.querySelectorAll( '.gunnr-footer-head' ) ]
				.filter( ( heading ) => heading.checkVisibility() )
				.map( ( heading ) => heading.textContent )
				.join(),
		};
	} );
	check(
		'A lead headline of one line keeps the text below the picture',
		layout.clearance >= 0,
		layout.clearance
	);
	check(
		'More stories take the room when nothing is beside them',
		Math.abs( layout.room ) < 1,
		layout.room
	);
	check(
		'The footer has no heading without a list',
		layout.footer === 'Latest',
		layout.footer
	);
	for ( const [ width, expected ] of [
		[ 1100, 1 ],
		[ 1200, 2 ],
	] ) {
		await front.setViewportSize( { width, height: 900 } );
		const columns = await front.evaluate(
			() =>
				new Set(
					[ ...document.querySelectorAll( '.gunnr-dated' ) ].map(
						( row ) => row.getBoundingClientRect().left
					)
				).size
		);
		check(
			`More stories in ${ expected === 1 ? 'one column' : 'two columns' }, ${ width } wide`,
			columns === expected,
			columns
		);
	}
	await front.setViewportSize( { width: 1280, height: 900 } );
	const wordmark = front.locator( 'header .gunnr-wordmark' );
	const resting = await wordmark.screenshot();
	await front.keyboard.press( 'Tab' );
	await wordmark.locator( 'a' ).focus();
	check(
		'The site title shows that it has the focus',
		! resting.equals( await wordmark.screenshot() ),
		'no outline'
	);
	wp( 'eval-file', fixtures, 'sections' );
	await front.goto( SITE );
	const links = await front.evaluate( categoryLinks );
	for ( const kind of [ 'kicker', 'label' ] ) {
		const found = links.filter( ( link ) => link.kind === kind );
		check(
			`Category links in the ${ kind } style are large enough to tap`,
			found.length > 0 && found.every( ( { tappable } ) => tappable ),
			JSON.stringify( found )
		);
	}
	const types = path.join( import.meta.dirname, '../styles/typography' );
	for ( const file of fs.readdirSync( types ) ) {
		const { title, settings } = JSON.parse(
			fs.readFileSync( path.join( types, file ), 'utf8' )
		);
		const offset = await front.evaluate(
			belowNumeral,
			settings.custom.typography
		);
		check(
			`Titles start at the height of their numeral, type of ${ title }`,
			Math.abs( offset ) < 1,
			offset
		);
	}
	for ( const direction of [ 'ltr', 'rtl' ] ) {
		for ( const width of [ 320, 1280 ] ) {
			await front.setViewportSize( { width, height: 900 } );
			await front.goto( SITE );
			await front.evaluate( ( dir ) => {
				document.documentElement.dir = dir;
			}, direction );
			const spare = await front.evaluate( spareColor );
			check(
				`The color behind a title of two lines fits it, ${ width } wide, ${ direction }`,
				spare < 1,
				spare
			);
		}
	}
	// On a new site, WooCommerce adds its icons to the header after a first visit to the dashboard.
	await ( await signIn( browser ) ).close();
	await front.setViewportSize( { width: 320, height: 900 } );
	for ( const name of [ 'The Harbor Post', 'Neighborhoodly' ] ) {
		wp( 'option', 'update', 'blogname', name );
		await front.goto( SITE );
		for ( const size of [ '100%', '200%' ] ) {
			await front.addStyleTag( {
				content: `html { font-size: ${ size } }`,
			} );
			const header = await front.evaluate( crampedHeader );
			check(
				`With a store, "${ name }" keeps its words whole on a phone, text at ${ size }`,
				header.icons === 2 &&
					! header.broken.length &&
					header.overflow <= 0,
				JSON.stringify( header )
			);
		}
	}
	await front.setViewportSize( { width: 1100, height: 900 } );
	await front.goto( SITE );
	await front.addStyleTag( { content: 'html { font-size: 200% }' } );
	await front.click( '.gunnr-header-search button' );
	await front.locator( '.gunnr-header-search input' ).waitFor();
	const stretched = await front.evaluate( openSearch );
	check(
		'The open search stays on the page beside the menu, with text of twice the size',
		stretched.within && stretched.overflow <= 0,
		JSON.stringify( stretched )
	);
	await front.close();

	// Readers set a larger text in the browser, and breakpoints in em follow it.
	const largeText = await chromium.launch( {
		args: [ '--blink-settings=defaultFontSize=32' ],
	} );
	try {
		const enlarged = await largeText.newPage( {
			viewport: { width: 1280, height: 900 },
		} );
		await enlarged.goto( SITE );
		await enlarged.click( '.gunnr-header-search button' );
		await enlarged.locator( '.gunnr-header-search input' ).waitFor();
		const compact = await enlarged.evaluate( openSearch );
		check(
			'Readers with text of twice the size get the compact header sooner',
			compact.menuButton && compact.within && compact.overflow <= 0,
			JSON.stringify( compact )
		);
	} finally {
		await largeText.close();
	}

	const admin = await signIn( browser );
	await admin.setViewportSize( { width: 390, height: 844 } );
	await admin.goto( SITE );
	await admin.click( '.wp-block-navigation__responsive-container-open' );
	const closed = await admin
		.click( '.wp-block-navigation-overlay-close', { timeout: 3000 } )
		.then(
			() => true,
			() => false
		);
	check(
		'The menu closes with its button on a phone, below the toolbar of WordPress too',
		closed && ( await admin.locator( '#wpadminbar' ).isVisible() ),
		closed
	);
	await admin.close();

	await page.goto( urls.masthead );
	await page.keyboard.press( 'Tab' );
	const title = page.locator( '.gunnr-masthead-title a' );
	await title.focus();
	const ring = await title.evaluate( ( link ) => {
		const { outlineOffset, outlineWidth } = window.getComputedStyle( link );
		const outside =
			parseFloat( outlineOffset ) + parseFloat( outlineWidth );
		const box = link.getBoundingClientRect();
		const band = link.closest( '.gunnr-masthead' ).getBoundingClientRect();
		return {
			above: band.top - ( box.top - outside ),
			below: box.bottom + outside - band.bottom,
		};
	} );
	check(
		'The focus outline of the title across the page is inside its band',
		ring.above <= 0 && ring.below <= 0,
		JSON.stringify( ring )
	);

	await page.goto( urls.product );
	const sale = await page
		.locator(
			'.gunnr-product-price .wc-block-components-product-sale-badge'
		)
		.evaluate( ( badge ) => {
			const context = document
				.createElement( 'canvas' )
				.getContext( '2d' );
			const luminance = ( color ) => {
				context.fillStyle = color;
				context.fillRect( 0, 0, 1, 1 );
				const [ r, g, b ] = [
					...context.getImageData( 0, 0, 1, 1 ).data,
				]
					.slice( 0, 3 )
					.map( ( value ) => {
						const c = value / 255;
						return c <= 0.04045
							? c / 12.92
							: ( ( c + 0.055 ) / 1.055 ) ** 2.4;
					} );
				return 0.2126 * r + 0.7152 * g + 0.0722 * b;
			};
			const style = window.getComputedStyle( badge );
			const [ dark, light ] = [
				luminance( style.color ),
				luminance( style.backgroundColor ),
			].sort( ( a, b ) => a - b );
			return ( light + 0.05 ) / ( dark + 0.05 );
		} );
	check( 'The badge of a sale can be read', sale >= 4.5, sale );

	await page.goto( urls.product );
	const storeSpace = await page.evaluate( spaceUnderHeader );
	check(
		'A product page has space under the header',
		storeSpace >= 24,
		storeSpace
	);

	await page.goto( urls.checkout );
	await page.waitForSelector( '.wc-block-components-text-input label' );
	for ( const scheme of [ 'light', 'dark' ] ) {
		await page.evaluate( ( value ) => {
			document.documentElement.style.setProperty(
				'--wp--custom--color-scheme',
				value
			);
		}, scheme );
		await page.waitForTimeout( 500 );
		const label = await page.evaluate( weakestLabel );
		check(
			`Checkout labels can be read in their fields, ${ scheme }`,
			label >= 4.5,
			label
		);
	}

	// The menu for a small screen is in the header also while it is closed, with all that somebody adds to it.
	wp( 'plugin', 'deactivate', 'woocommerce' );
	for ( const pattern of [ 'story-grid', 'page-subscribe-price' ] ) {
		wp( 'eval-file', fixtures, 'menu', pattern );
		for ( const width of [ 320, 390, 782, 1280 ] ) {
			await page.setViewportSize( { width, height: 900 } );
			await page.goto( SITE );
			const button = page.locator(
				'header .wp-block-navigation__responsive-container-open'
			);
			const isShown = await button.isVisible();
			const box = isShown ? await button.boundingBox() : null;
			const scrolled = await page.evaluate(
				() => document.documentElement.scrollWidth
			);
			let isOpen = false;
			if ( isShown ) {
				await button.click();
				isOpen = await page
					.locator(
						'header .wp-block-navigation__responsive-container.is-menu-open'
					)
					.isVisible();
			}
			check(
				`The menu with ${ pattern } leaves the header as it is, ${ width } wide`,
				scrolled <= width &&
					( width < 1280
						? isOpen && box.x >= 0 && box.x + box.width <= width
						: ! isShown ),
				JSON.stringify( { scrolled, box, isOpen } )
			);
		}
	}
} finally {
	await browser.close();
	stop();
	wp( 'eval-file', fixtures, 'remove' );
	wp( 'plugin', 'activate', 'woocommerce' );
}

for ( const { name, passed, found } of results ) {
	console.log(
		`${ passed ? 'ok' : 'FAILED' }  ${ name }${ passed ? '' : ` (${ found })` }`
	);
}
process.exitCode = results.every( ( { passed } ) => passed ) ? 0 : 1;
