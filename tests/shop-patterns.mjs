/**
 * Looks at a page made from each shop pattern, in shops with 0, 1, 5, 60 and 240
 * products: it has one main heading, shows no section without content, and nothing
 * sticks out from 320 to 1440 pixels, and the largest prices stay on one line. The products have very long names, high prices
 * and no pictures, and some are on sale or out of stock.
 *
 * Run bin/install-wordpress.sh first.
 *
 * Usage: node tests/shop-patterns.mjs
 */

/* eslint-disable no-console -- command-line script. */
import path from 'node:path';
import { chromium } from 'playwright';
import { serve, wp } from './site.mjs';

const fixtures = path.join( import.meta.dirname, 'shop-patterns.php' );
const styles = path.join( import.meta.dirname, 'page-patterns.php' );
const STYLES = {
	0: [ 'home' ],
	1: [ 'home' ],
	5: [ 'home' ],
	60: [ 'away', 'third', 'fourth', 'goalkeeper', 'home' ],
	240: [ 'home' ],
};
const WIDTHS = [ 320, 390, 600, 601, 781, 782, 960, 961, 1100, 1280, 1440 ];

// Runs in the browser. What ends outside the window or its own section.
function sticksOut() {
	const reaches = document.documentElement.scrollWidth - window.innerWidth;
	const texts = [ ...document.querySelectorAll( 'main *' ) ]
		.filter(
			( element ) =>
				! element.closest( '.screen-reader-text' ) &&
				element.checkVisibility() &&
				window.getComputedStyle( element ).clipPath === 'none' &&
				[ ...element.childNodes ].some(
					( node ) => node.nodeType === 3 && node.data.trim()
				)
		)
		.filter( ( element ) => {
			const range = document.createRange();
			range.selectNodeContents( element );
			const { left, right } = range.getBoundingClientRect();
			const place = element
				.closest(
					'.wp-block-term, .wc-block-product, .gunnr-shop-panel, .gunnr-panel, .wp-block-column'
				)
				?.getBoundingClientRect();
			// The large numerals start a little before the edge of the text.
			return (
				right > window.innerWidth + 1 ||
				left < -4 ||
				( place && right > place.right + 4 )
			);
		} )
		.map( ( element ) => element.textContent.trim().slice( 0, 40 ) );
	return reaches > 0 || texts.length
		? [ reaches, ...texts ].join( ', ' )
		: '';
}

// Runs in the browser. Large prices that take two lines, or more room than there is.
function brokenPrices() {
	return [
		...document.querySelectorAll(
			'.gunnr-spread .wc-block-components-product-price'
		),
	]
		.filter( ( price ) => {
			const parts = [ ...price.children ].filter(
				( part ) => ! part.matches( 'del, .screen-reader-text' )
			);
			const tops = parts.map( ( part ) =>
				Math.round( part.getBoundingClientRect().top )
			);
			return (
				Math.max( ...tops ) - Math.min( ...tops ) > 2 ||
				price.scrollWidth > price.clientWidth + 1
			);
		} )
		.map( ( price ) => price.textContent.trim().replace( /\s+/g, ' ' ) );
}

const stop = await serve();
wp( 'plugin', 'activate', 'woocommerce' );
const browser = await chromium.launch();
const problems = [];
let looked = 0;
try {
	const page = await browser.newPage();
	for ( const [ number, names ] of Object.entries( STYLES ) ) {
		const urls = JSON.parse(
			wp( 'eval-file', fixtures, number ).split( '\n' ).pop()
		);
		for ( const style of names ) {
			wp( 'eval-file', styles, 'style', style );
			for ( const [ name, url ] of Object.entries( urls ) ) {
				const where = `${ name }, ${ number } products, ${ style }`;
				await page.goto( url );
				const { headings, empty } = await page.evaluate( () => ( {
					headings: document.querySelectorAll( 'h1' ).length,
					empty: [
						...document.querySelectorAll(
							'.gunnr-shop-part, .gunnr-rail, .gunnr-department'
						),
					].filter( ( part ) => ! part.textContent.trim() ).length,
				} ) );
				if ( headings !== 1 ) {
					problems.push( `${ where }: ${ headings } main headings` );
				}
				if ( empty ) {
					problems.push( `${ where }: ${ empty } empty sections` );
				}
				for ( const width of WIDTHS ) {
					await page.setViewportSize( { width, height: 900 } );
					const found = [
						await page.evaluate( sticksOut ),
						...( await page.evaluate( brokenPrices ) ),
					]
						.filter( Boolean )
						.join( ', ' );
					looked++;
					if ( found ) {
						problems.push(
							`${ where }, ${ width } pixels: ${ found }`
						);
					}
				}
			}
		}
	}
	if ( ! looked ) {
		problems.push( 'No shop pattern found' );
	}
} finally {
	await browser.close();
	wp( 'eval-file', fixtures, 'remove' );
	wp( 'eval-file', styles, 'style', 'home' );
	stop();
}

console.error( problems.join( '\n' ) );
console.log(
	`${ looked } views of shop patterns, ${ problems.length } problems`
);
process.exitCode = problems.length ? 1 : 0;
