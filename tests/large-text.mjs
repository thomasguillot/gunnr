/**
 * Looks at the magazine with larger text in the settings of the browser: the front
 * page, a story, a long read, a section, the search and a page made from each
 * pattern, with text of 100, 150 and 200 percent. Nothing scrolls sideways, no button breaks
 * inside a word, with text of 100 percent no other word of up to 14 letters does, and no text
 * is left with room for a letter or two. At 320 pixels the names in the table of products
 * and in a row of covers stay large enough to read. Buttons keep their padding where there is room. The scrollbar takes room, as on Windows.
 * The other typesets are checked in small windows, where their wider letters matter.
 *
 * Run bin/install-wordpress.sh first.
 *
 * Usage: node tests/large-text.mjs
 */

/* eslint-disable no-console -- command-line script. */
import fs from 'node:fs';
import path from 'node:path';
import { chromium } from 'playwright';
import { makePages } from './patterns.mjs';
import {
	SCROLLBAR,
	brokenWords,
	SITE,
	serve,
	squeezed,
	withScrollbar,
	wp,
} from './site.mjs';

const styles = path.join( import.meta.dirname, 'page-patterns.php' );
const SMALL = [ 390, 360, 320 ];
const WIDTHS = [ 1280, 1024, ...SMALL ];
const OTHERS = fs
	.readdirSync( path.join( import.meta.dirname, '../styles/typography' ) )
	.map( ( file ) => file.split( '-' )[ 1 ] );
// A typeset, the size of text in the browser, and the widths of the window.
const ROUNDS = [
	...[ 16, 24, 32 ].map( ( size ) => [ 'default', size, WIDTHS ] ),
	...OTHERS.flatMap( ( set ) =>
		[ 16, 32 ].map( ( size ) => [ set, size, SMALL ] )
	),
];

// Runs in the browser. Names in the table and in a row of covers that had to get very small to stay in one piece.
function smallNames() {
	const least =
		0.65 *
		parseFloat(
			window.getComputedStyle( document.documentElement ).fontSize
		);
	return [
		...document.querySelectorAll(
			':is(.gunnr-table, .gunnr-rack) .wp-block-post-title'
		),
	]
		.map( ( name ) => [
			parseFloat( window.getComputedStyle( name ).fontSize ),
			name.textContent.trim(),
		] )
		.filter( ( [ size ] ) => size < least )
		.map( ( [ size, name ] ) => `${ name } (${ size.toFixed( 1 ) })` );
}

// Runs in the browser. Buttons without room beside their text. Those of a table and of the filters are in narrow places, and wide ones have it anyway.
function bareButtons() {
	return [ ...document.querySelectorAll( 'main .wp-element-button' ) ]
		.filter(
			( button ) =>
				button.checkVisibility() &&
				button.textContent.trim() &&
				! button.closest(
					'.gunnr-table-row, .gunnr-filter-keys, .gunnr-wide-button'
				) &&
				parseFloat( window.getComputedStyle( button ).paddingLeft ) < 12
		)
		.map( ( button ) => button.textContent.trim().slice( 0, 30 ) );
}

const stop = await serve();
wp( 'plugin', 'activate', 'woocommerce' );
const problems = [];
let looked = 0;
let browser;
let remove;
try {
	const made = await makePages( [], () =>
		wp( 'eval-file', styles, 'style', 'home' )
	);
	remove = made.remove;
	const patterns = made.patterns.filter( ( { area } ) => ! area );
	const pages = {
		'The front page': SITE,
		'A story': `${ SITE }/axe-test-story-0/`,
		'A long read': `${ SITE }/axe-test-story-4/`,
		'A section': `${ SITE }/category/axe-test-news/`,
		'The search': `${ SITE }/?s=harbor`,
		...Object.fromEntries(
			patterns.map( ( { name, url } ) => [ name, url ] )
		),
	};
	for ( const [ set, size, widths ] of ROUNDS ) {
		wp(
			'eval-file',
			styles,
			'style',
			'home',
			...( set === 'default' ? [] : [ set ] )
		);
		// Playwright would end the script itself, before the pages are removed.
		browser = withScrollbar(
			await chromium.launch( {
				...SCROLLBAR,
				handleSIGINT: false,
				handleSIGTERM: false,
				args: [ `--blink-settings=defaultFontSize=${ size }` ],
			} )
		);
		const page = await browser.newPage();
		for ( const [ name, url ] of Object.entries( pages ) ) {
			const response = await page.goto( url );
			if ( response.status() !== 200 ) {
				problems.push( `${ name } answered ${ response.status() }` );
			}
			// The sample has one digit, and 30 is the widest date. From ten entries on, the ranks take more room.
			await page.evaluate( () => {
				for ( const day of window.document.querySelectorAll(
					'.gunnr-day'
				) ) {
					day.textContent = '30';
				}
				for ( const list of window.document.querySelectorAll(
					'.gunnr-numbered'
				) ) {
					while ( list.children.length < 10 ) {
						list.append( list.lastElementChild.cloneNode( true ) );
					}
				}
			} );
			for ( const width of widths ) {
				await page.setViewportSize( { width, height: 900 } );
				const reaches = await page.evaluate(
					() =>
						document.documentElement.scrollWidth -
						document.documentElement.clientWidth
				);
				const texts = await page.evaluate( squeezed );
				const broken = await page.evaluate(
					brokenWords,
					size === 16
						? 'main'
						: 'button, .button, .wp-element-button, .gunnr-numbered, .gunnr-table'
				);
				looked++;
				const bare =
					width > 360 || size < 32
						? await page.evaluate( bareButtons )
						: [];
				if ( bare.length ) {
					problems.push(
						`${ name }, ${ set }, text of ${ size } pixels, ${ width } wide has buttons without padding: ${ bare.join( ', ' ) }`
					);
				}
				const small =
					width === 320 ? await page.evaluate( smallNames ) : [];
				if ( small.length ) {
					problems.push(
						`${ name }, ${ set }, text of ${ size } pixels, ${ width } wide has very small names: ${ small.join( ', ' ) }`
					);
				}
				const { innerWidth, clientWidth } = await page.evaluate(
					() => ( {
						innerWidth: window.innerWidth,
						clientWidth: document.documentElement.clientWidth,
					} )
				);
				if ( innerWidth - clientWidth !== 17 ) {
					problems.push( `${ name } has no scrollbar of 17 pixels` );
				}
				if ( broken.length ) {
					problems.push(
						`${ name }, ${ set }, text of ${ size } pixels, ${ width } wide breaks words: ${ broken.join( ', ' ) }`
					);
				}
				if ( reaches > 0 || texts.length ) {
					problems.push(
						`${ name }, ${ set }, text of ${ size } pixels, ${ width } wide: ${ [ reaches, ...texts ].join( ', ' ) }`
					);
				}
			}
		}
		await browser.close();
	}
	if ( ! patterns.length ) {
		problems.push( 'No pattern found' );
	}
} finally {
	await browser?.close();
	remove?.();
	stop();
}

console.error( problems.join( '\n' ) );
console.log(
	`${ looked } views with larger text, ${ problems.length } problems`
);
process.exitCode = problems.length ? 1 : 0;
