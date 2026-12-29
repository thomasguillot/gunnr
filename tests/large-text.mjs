/**
 * Looks at the magazine with larger text in the settings of the browser: the front
 * page, a story, a long read, a section, the search and a page made from each
 * pattern, with text of 150 and 200 percent. Nothing scrolls sideways, and no text
 * is left with room for a letter or two.
 *
 * Run bin/install-wordpress.sh first.
 *
 * Usage: node tests/large-text.mjs
 */

/* eslint-disable no-console -- command-line script. */
import path from 'node:path';
import { chromium } from 'playwright';
import { SITE, serve, squeezed, wp } from './site.mjs';

const fixtures = path.join( import.meta.dirname, 'axe.php' );
const SIZES = [ 24, 32 ];
const WIDTHS = [ 1280, 1024, 390 ];

const stop = await serve();
wp( 'plugin', 'activate', 'woocommerce' );
const problems = [];
let looked = 0;
let browser;
try {
	const patterns = JSON.parse(
		wp( 'eval-file', fixtures, 'setup' ).split( '\n' ).pop()
	).filter( ( { area } ) => ! area );
	const pages = {
		'The front page': SITE,
		'A story': `${ SITE }/story-0-about-the-harbor/`,
		'A long read': `${ SITE }/story-4-about-the-harbor/`,
		'A section': `${ SITE }/category/news/`,
		'The search': `${ SITE }/?s=harbor`,
		...Object.fromEntries(
			patterns.map( ( { name, url } ) => [ name, url ] )
		),
	};
	for ( const size of SIZES ) {
		browser = await chromium.launch( {
			args: [ `--blink-settings=defaultFontSize=${ size }` ],
		} );
		const page = await browser.newPage();
		for ( const [ name, url ] of Object.entries( pages ) ) {
			const response = await page.goto( url );
			if ( response.status() !== 200 ) {
				problems.push( `${ name } answered ${ response.status() }` );
			}
			for ( const width of WIDTHS ) {
				await page.setViewportSize( { width, height: 900 } );
				const reaches = await page.evaluate(
					() =>
						document.documentElement.scrollWidth - window.innerWidth
				);
				const texts = await page.evaluate( squeezed );
				looked++;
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
	wp( 'eval-file', fixtures, 'clean' );
	stop();
}

console.error( problems.join( '\n' ) );
console.log(
	`${ looked } views with larger text, ${ problems.length } problems`
);
process.exitCode = problems.length ? 1 : 0;
