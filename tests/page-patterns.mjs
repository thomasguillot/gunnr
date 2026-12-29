/**
 * Looks at a page made from each full page pattern, in every style: it has one
 * main heading, no heading level is skipped, and nothing sticks out from 320 to
 * 1440 pixels, with its own text and with a very long word in every text.
 *
 * Run bin/install-wordpress.sh first.
 *
 * Usage: node tests/page-patterns.mjs
 */

/* eslint-disable no-console -- command-line script. */
import path from 'node:path';
import { chromium } from 'playwright';
import { serve, wp } from './site.mjs';

const fixtures = path.join( import.meta.dirname, 'page-patterns.php' );
const STYLES = [ 'away', 'third', 'fourth', 'goalkeeper', 'home' ];
const WIDTHS = [ 320, 390, 600, 601, 781, 782, 960, 961, 1100, 1280, 1440 ];

// Runs in the browser. What ends outside the window, but for tables, which scroll in a box of their own.
function sticksOut() {
	const reaches = document.documentElement.scrollWidth - window.innerWidth;
	const texts = [ ...document.querySelectorAll( 'main *' ) ]
		.filter(
			( element ) =>
				! element.closest( 'table, .screen-reader-text' ) &&
				[ ...element.childNodes ].some(
					( node ) => node.nodeType === 3 && node.data.trim()
				)
		)
		.filter( ( element ) => {
			const range = document.createRange();
			range.selectNodeContents( element );
			const { left, right } = range.getBoundingClientRect();
			// The large numerals start a little before the edge of the text.
			return right > window.innerWidth + 1 || left < -1;
		} )
		.map( ( element ) => element.textContent.slice( 0, 40 ) );
	return reaches > 0 || texts.length
		? [ reaches, ...texts ].join( ', ' )
		: '';
}

// Runs in the browser. Puts a very long word in front of every text but the large numerals.
function lengthen() {
	const walker = document.createTreeWalker(
		document.querySelector( 'main' ),
		4
	);
	while ( walker.nextNode() ) {
		const text = walker.currentNode;
		if (
			text.data.trim() &&
			! text.parentElement.closest(
				'.gunnr-figure, .is-style-number, .gunnr-initials, .gunnr-schedule td:first-child, .wp-block-site-title'
			)
		) {
			text.data = `Donaudampfschifffahrtsgesellschaft ${ text.data }`;
		}
	}
}

const stop = await serve();
const browser = await chromium.launch();
const problems = [];
let looked = 0;
try {
	wp( 'eval-file', fixtures, 'remove' );
	const urls = JSON.parse( wp( 'eval-file', fixtures ) );
	const page = await browser.newPage();

	for ( const style of STYLES ) {
		wp( 'eval-file', fixtures, 'style', style );
		for ( const [ name, url ] of Object.entries( urls ) ) {
			await page.goto( url );
			const levels = await page.evaluate( () =>
				[
					...document.querySelectorAll( 'h1, main :is(h2, h3, h4)' ),
				].map( ( heading ) => Number( heading.tagName[ 1 ] ) )
			);
			if (
				levels[ 0 ] !== 1 ||
				levels.some(
					( level, index ) =>
						index &&
						( level === 1 || level > levels[ index - 1 ] + 1 )
				)
			) {
				problems.push( `${ name }: headings ${ levels.join( ' ' ) }` );
			}

			for ( const words of [ 'its own text', 'a long word' ] ) {
				if ( words === 'a long word' ) {
					await page.evaluate( lengthen );
				}
				for ( const width of WIDTHS ) {
					await page.setViewportSize( { width, height: 900 } );
					const found = await page.evaluate( sticksOut );
					looked++;
					if ( found ) {
						problems.push(
							`${ name }, ${ style }, ${ width } pixels, ${ words }: ${ found }`
						);
					}
				}
			}
		}
	}
	if ( ! looked ) {
		problems.push( 'No full page pattern found' );
	}
} finally {
	await browser.close();
	wp( 'eval-file', fixtures, 'remove' );
	stop();
}

console.error( problems.join( '\n' ) );
console.log(
	`${ looked } views of full page patterns, ${ problems.length } problems`
);
process.exitCode = problems.length ? 1 : 0;
