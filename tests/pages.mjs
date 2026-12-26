/**
 * Looks at pages in a browser whose layout depends on what is in them: a long
 * name, a missing picture, joined letters and the fields of WooCommerce.
 *
 * Run bin/install-wordpress.sh first.
 *
 * Usage: node tests/pages.mjs
 */

/* eslint-disable no-console -- command-line script. */
import path from 'node:path';
import { chromium } from 'playwright';
import { serve, wp } from './site.mjs';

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

// Runs in the browser. How light the labels are in the empty fields of the checkout, from 0 to 255.
function lightestLabel() {
	const context = document.createElement( 'canvas' ).getContext( '2d' );
	const labels = document.querySelectorAll(
		'.wc-block-components-text-input label, .wc-blocks-components-select__label'
	);
	return Math.max(
		...[ ...labels ].map( ( label ) => {
			context.fillStyle = window.getComputedStyle( label ).color;
			context.fillRect( 0, 0, 1, 1 );
			return Math.max(
				...context.getImageData( 0, 0, 1, 1 ).data.slice( 0, 3 )
			);
		} )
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
		const label = await page.evaluate(
			`document.documentElement.style.setProperty( '--wp--custom--color-scheme', '${ scheme }' ); ( ${ lightestLabel } )()`
		);
		check(
			`Checkout labels are dark on their white fields, ${ scheme }`,
			label < 90,
			label
		);
	}
} finally {
	await browser.close();
	stop();
	wp( 'eval-file', fixtures, 'remove' );
}

for ( const { name, passed, found } of results ) {
	console.log(
		`${ passed ? 'ok' : 'FAILED' }  ${ name }${ passed ? '' : ` (${ found })` }`
	);
}
process.exitCode = results.every( ( { passed } ) => passed ) ? 0 : 1;
