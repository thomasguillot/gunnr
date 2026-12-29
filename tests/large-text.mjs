/**
 * Looks at the magazine with larger text in the settings of the browser: the front
 * page, a story, a long read, a section, the search and a page made from each
 * pattern, with text of 100, 150 and 200 percent. Nothing scrolls sideways, no button breaks
 * inside a word, with text of 100 percent no other word of up to 14 letters does, and no text
 * is left with room for a letter or two. The scrollbar takes room, as on Windows.
 *
 * Run bin/install-wordpress.sh first.
 *
 * Usage: node tests/large-text.mjs
 */

/* eslint-disable no-console -- command-line script. */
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

const SIZES = [ 16, 24, 32 ];
const WIDTHS = [ 1280, 1024, 390, 360, 320 ];

const stop = await serve();
wp( 'plugin', 'activate', 'woocommerce' );
const problems = [];
let looked = 0;
let browser;
let remove;
try {
	const made = await makePages();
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
	for ( const size of SIZES ) {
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
			// The sample has one digit, and 30 is the widest date.
			await page.evaluate( () => {
				for ( const day of window.document.querySelectorAll(
					'.gunnr-day'
				) ) {
					day.textContent = '30';
				}
			} );
			for ( const width of WIDTHS ) {
				await page.setViewportSize( { width, height: 900 } );
				const reaches = await page.evaluate(
					() =>
						document.documentElement.scrollWidth -
						document.documentElement.clientWidth
				);
				const texts = await page.evaluate( squeezed );
				const broken = await page.evaluate(
					brokenWords,
					size === 16 ? 'main' : undefined
				);
				looked++;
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
						`${ name }, text of ${ size } pixels, ${ width } wide breaks words: ${ broken.join( ', ' ) }`
					);
				}
				if ( reaches > 0 || texts.length ) {
					problems.push(
						`${ name }, text of ${ size } pixels, ${ width } wide: ${ [ reaches, ...texts ].join( ', ' ) }`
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
