/**
 * Looks at the site in each typeset: its font files and no others, the preload, the
 * numerals of the ranks, the header, the edge of the picture below the lead headline,
 * scoreboards of Gaffr in a narrow column and with larger text, and words that stay whole. Every typeset in
 * Home, and one more in each other style. On phones, whether the header takes one row,
 * with the shop and without it. And in WebKit from right to left, where padding goes
 * missing, the color behind the lines of a headline.
 *
 * Run bin/install-wordpress.sh first.
 *
 * Usage: node tests/typesets.mjs
 */

/* eslint-disable no-console -- command-line script. */
import fs from 'node:fs';
import path from 'node:path';
import { chromium, webkit } from 'playwright';
import { makePages, putPart, removePart } from './patterns.mjs';
import { brokenWords, serve, signIn, SITE, wp } from './site.mjs';

const root = path.join( import.meta.dirname, '..' );
const styles = path.join( import.meta.dirname, 'page-patterns.php' );
const read = ( file ) =>
	JSON.parse( fs.readFileSync( path.join( root, file ), 'utf8' ) );

// The files of a typeset, and the one that its headlines use.
function filesOf( settings ) {
	const families = settings.typography.fontFamilies;
	const slug = /--font-family--([a-z]+)/.exec(
		settings.custom.typography.head
	);
	const sources = ( faces ) =>
		faces.flatMap( ( { src } ) =>
			src.map( ( file ) => file.replace( 'file:./', '' ) )
		);
	return {
		all: families.flatMap( ( { fontFace } ) => sources( fontFace ) ),
		headline: sources(
			families.find( ( family ) => family.slug === slug[ 1 ] ).fontFace
		)[ 0 ],
	};
}

const SETS = {
	default: filesOf( read( 'theme.json' ).settings ),
	...Object.fromEntries(
		fs
			.readdirSync( path.join( root, 'styles/typography' ) )
			.map( ( file ) => {
				const { title, settings } = read(
					`styles/typography/${ file }`
				);
				return [ title.toLowerCase(), filesOf( settings ) ];
			} )
	),
};
const COMBINATIONS = [
	...Object.keys( SETS ).map( ( set ) => [ 'home', set ] ),
	[ 'away', 'stadium' ],
	[ 'third', 'numbers' ],
	[ 'goalkeeper', 'encore' ],
];

// Runs in the browser. How far the first title in the numbered list starts below its numeral.
async function belowNumeral() {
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

// Runs in the browser. Gives a list ten entries, and says whether the widest rank of two digits has its room.
function rankOfTen( selector ) {
	const list = document.querySelector( selector );
	while ( list.children.length < 10 ) {
		list.append( list.lastElementChild.cloneNode( true ) );
	}
	const item = list.lastElementChild;
	const rank = window.getComputedStyle( item, '::before' );
	const context = document.createElement( 'canvas' ).getContext( '2d' );
	context.font = `${ rank.fontWeight } ${ rank.fontSize } ${ rank.fontFamily }`;
	const widest = Math.max(
		...[ ...'0123456789' ].map(
			( digit ) => context.measureText( digit.repeat( 2 ) ).width
		)
	);
	const { gridTemplateColumns, columnGap } = window.getComputedStyle( item );
	return {
		// A rank may reach into the gap, but not as far as the title.
		room: parseFloat( gridTemplateColumns ) + parseFloat( columnGap ) / 2,
		widest,
		wrap: rank.whiteSpace,
	};
}

// Runs in the browser. The number of lines of the menu in the header.
function menuLines() {
	return new Set(
		[
			...document.querySelector(
				'header .wp-block-navigation__container'
			).children,
		].map( ( item ) => item.offsetTop )
	).size;
}

// Runs in the browser. The widest gap between the icons in the header, in pixels.
function iconGap() {
	const places = [
		...document.querySelectorAll(
			'.gunnr-tools > :not(.wp-block-navigation)'
		),
	].map( ( icon ) => icon.getBoundingClientRect() );
	return Math.max(
		...places
			.slice( 1 )
			.map( ( { left }, index ) => left - places[ index ].right )
	);
}

// Runs in the browser. Whether the tools of the header are beside the title, and the space between them.
function phoneHeader() {
	const title = document.querySelector( '.gunnr-bar-row > .gunnr-wordmark' );
	const tools = document.querySelector( '.gunnr-bar-row > .gunnr-tools' );
	return {
		oneRow:
			tools.getBoundingClientRect().top <
			title.getBoundingClientRect().bottom - 2,
		gap: window.getComputedStyle( tools ).columnGap,
		icons: tools.querySelectorAll(
			'.wc-block-mini-cart, .wp-block-woocommerce-customer-account'
		).length,
	};
}

// Runs in the browser. Gives the search of the masthead a field that always shows, and says how far apart its rows are.
function mastheadRows() {
	const top = document.querySelector( '.gunnr-masthead-top' );
	top.querySelector( '.gunnr-header-search' ).classList.remove(
		'wp-block-search__button-only'
	);
	return {
		gap: window.getComputedStyle( top ).rowGap,
		icons: top.querySelectorAll(
			':scope > :is(.wc-block-mini-cart, .wp-block-woocommerce-customer-account)'
		).length,
	};
}

// Runs in the browser. Gives the lead a headline of two lines, and says how much of the picture shows below its color.
function pictureBelow() {
	const headline = document.querySelector(
		'.gunnr-lead .is-style-highlight'
	);
	headline.querySelector( 'a' ).innerHTML = 'Port Ellery are<br>clear again';
	const { top, bottom } = [ ...headline.getClientRects() ].pop();
	const height =
		parseFloat(
			window
				.getComputedStyle( headline )
				.getPropertyValue(
					'--wp--custom--typography--highlight-leading'
				)
		) *
			parseFloat( window.getComputedStyle( headline ).fontSize ) +
		1;
	return (
		document.querySelector( '.gunnr-lead-picture' ).getBoundingClientRect()
			.bottom -
		( top + bottom ) / 2 -
		height / 2
	);
}

// Runs in the browser. Loads what the theme has for Gaffr, which the tests do not install.
async function loadGaffrStyles() {
	const sheet = document.createElement( 'link' );
	sheet.rel = 'stylesheet';
	sheet.href = '/wp-content/themes/gunnr/assets/css/gaffr.css';
	const loaded = new Promise( ( resolve ) => {
		sheet.onload = resolve;
	} );
	document.head.append( sheet );
	await loaded;
}

// Runs in the browser. Builds a scoreboard with the score between the names, as Gaffr does
// where there is room, and says how far it is too wide.
async function scoreboardExcess( width ) {
	const box = document.createElement( 'div' );
	box.style.cssText = `container-type: inline-size; width: ${ width }px`;
	const name =
		'font: 700 var(--gaffr-font-size-team)/1 var(--wp--custom--typography--head)';
	const score =
		'display: flex; gap: 0.15em; font: var(--gaffr-font-weight-numeric) var(--gaffr-font-size-score)/1 var(--gaffr-font-numeric)';
	box.innerHTML = `<div class="wp-block-gaffr-scoreboard" style="display: grid; font-size: 1rem; gap: clamp(0.5rem, 3cqi, 1rem); grid-template-columns: minmax(min-content, 1fr) auto minmax(min-content, 1fr)"><span style="${ name }">Saltmarsh</span><span style="${ score }"><span>0</span><span>–</span><span>0</span></span><span style="${ name }">Ellery</span></div>`;
	document.querySelector( 'main' ).append( box );
	await document.fonts.ready;
	const excess =
		box.firstElementChild.scrollWidth - box.firstElementChild.clientWidth;
	box.remove();
	return excess;
}

// Runs in the browser. Builds the row of a team as Gaffr does in a small window, where the
// crest and a word take their room before the score. Gives the sizes of the name and the
// score, and the room that is left.
async function scoreboardRoom( width ) {
	const box = document.createElement( 'div' );
	box.style.cssText = `container-type: inline-size; width: ${ width }px`;
	box.innerHTML =
		'<div class="wp-block-gaffr-scoreboard"><span style="font: 800 var(--gaffr-font-size-team)/1 var(--wp--custom--typography--head)">Saltmarsh</span><span style="font: var(--gaffr-font-weight-numeric) var(--gaffr-font-size-score)/1 var(--gaffr-font-numeric)">1</span></div>';
	document.querySelector( 'main' ).append( box );
	await document.fonts.ready;
	const [ name, score ] = box.querySelectorAll( 'span' );
	const em = parseFloat(
		window.getComputedStyle( document.documentElement ).fontSize
	);
	const room = {
		size: parseFloat( window.getComputedStyle( name ).fontSize ),
		scoreSize: parseFloat( window.getComputedStyle( score ).fontSize ),
		left:
			width -
			2.9 * em -
			name.getBoundingClientRect().width -
			score.getBoundingClientRect().width,
	};
	box.remove();
	return room;
}

// Runs in the browser. Turns the page around and hides the letters of its headline. Gives the lines, and the padding.
function turnHeadline() {
	document.documentElement.dir = 'rtl';
	const headline = document.querySelector(
		'.gunnr-lead .is-style-highlight'
	);
	const link = headline.querySelector( 'a' );
	link.textContent = 'Port Ellery win again at the harbor in the rain';
	link.style.setProperty( 'color', 'transparent', 'important' );
	headline.scrollIntoView( { block: 'center', behavior: 'instant' } );
	const range = document.createRange();
	range.selectNodeContents( link );
	return {
		padding:
			0.16 * parseFloat( window.getComputedStyle( headline ).fontSize ),
		lines: [ ...range.getClientRects() ].map(
			( { left, right, top, bottom } ) => [
				left,
				right,
				( top + bottom ) / 2,
			]
		),
	};
}

// Runs in the browser. How far the color in a picture of the page reaches past both ends of each line.
async function colorPast( [ picture, lines ] ) {
	const image = new window.Image();
	image.src = `data:image/png;base64,${ picture }`;
	await image.decode();
	const canvas = document.createElement( 'canvas' );
	canvas.width = image.width;
	canvas.height = image.height;
	const context = canvas.getContext( '2d' );
	context.drawImage( image, 0, 0 );
	return lines.flatMap( ( [ left, right, middle ] ) => {
		const row = context.getImageData(
			0,
			Math.round( middle ),
			image.width,
			1
		).data;
		const color = ( x ) => row.slice( x * 4, x * 4 + 3 ).join();
		const inside = Math.round( ( left + right ) / 2 );
		let start = inside;
		let end = inside;
		while ( start > 0 && color( start - 1 ) === color( inside ) ) {
			start--;
		}
		while ( end < image.width && color( end ) === color( inside ) ) {
			end++;
		}
		return [ left - start, end - right ];
	} );
}

const problems = [];
let checked = 0;
const check = ( name, passed, found ) => {
	checked++;
	if ( ! passed ) {
		problems.push( `${ name }: ${ JSON.stringify( found ) }` );
	}
};

const stop = await serve();
wp( 'plugin', 'activate', 'woocommerce' );
let browser;
let remove;
try {
	const made = await makePages( [ 'shop-table' ], () =>
		wp( 'eval-file', styles, 'style', 'home' )
	);
	remove = made.remove;
	const table = made.patterns[ 0 ].url;
	browser = await chromium.launch();
	for ( const [ style, set ] of COMBINATIONS ) {
		const where = `${ set } in ${ style }`;
		wp(
			'eval-file',
			styles,
			'style',
			style,
			...( set === 'default' ? [] : [ set ] )
		);
		const page = await browser.newPage( {
			viewport: { width: 1280, height: 900 },
		} );
		const loaded = new Map();
		page.on( 'response', ( response ) => {
			const file = response.url().split( '/themes/gunnr/' )[ 1 ];
			if ( file?.includes( '.woff2' ) ) {
				loaded.set( file.split( '?' )[ 0 ], response.status() );
			}
		} );

		await page.goto( SITE, { waitUntil: 'networkidle' } );
		const preloads = await page.evaluate( () =>
			[
				...document.querySelectorAll(
					'link[rel="preload"][as="font"]'
				),
			].map( ( { href } ) => href.split( '/themes/gunnr/' )[ 1 ] )
		);
		check(
			`The headline file alone is preloaded, ${ where }`,
			preloads.join() === SETS[ set ].headline,
			preloads
		);
		const offset = await page.evaluate( belowNumeral );
		check(
			`Titles start at the height of their numeral, ${ where }`,
			Math.abs( offset ) < 1,
			offset
		);
		for ( const width of [ 1024, 1280, 1600 ] ) {
			await page.setViewportSize( { width, height: 900 } );
			const strip = await page.evaluate( pictureBelow );
			check(
				`No thin strip of the picture shows below the lead headline, ${ width } wide, ${ where }`,
				strip < -4 || strip > 8,
				strip
			);
		}
		for ( const width of [ 1100, 1280 ] ) {
			await page.setViewportSize( { width, height: 900 } );
			const lines = await page.evaluate( menuLines );
			check(
				`The menu takes one line, ${ width } wide, ${ where }`,
				lines === 1,
				lines
			);
			const gap = await page.evaluate( iconGap );
			check(
				`The icons of the header stay together, ${ width } wide, ${ where }`,
				gap <= 4.5,
				gap
			);
		}

		for ( const [ name, url, list ] of [
			[ 'front page', SITE, '.gunnr-numbered' ],
			[ 'story', `${ SITE }/axe-test-story-0/` ],
			[ 'shop table', table, '.gunnr-table .wc-block-product-template' ],
		] ) {
			await page.goto( url, { waitUntil: 'networkidle' } );
			for ( const width of [ 320, 390, 1280 ] ) {
				await page.setViewportSize( { width, height: 900 } );
				const over = await page.evaluate(
					() =>
						document.documentElement.scrollWidth -
						document.documentElement.clientWidth
				);
				const broken = await page.evaluate(
					brokenWords,
					'main :is(h1, h2, h3, button, .wp-element-button), header a'
				);
				check(
					`The ${ name } fits, ${ width } wide, ${ where }`,
					over <= 0 && ! broken.length,
					{ over, broken }
				);
				if ( list ) {
					const rank = await page.evaluate( rankOfTen, list );
					check(
						`A rank of ten stays on one line, ${ name }, ${ width } wide, ${ where }`,
						rank.wrap === 'nowrap' && rank.room >= rank.widest,
						rank
					);
				}
			}
		}

		const wrong = [ ...loaded ].filter(
			( [ file, status ] ) =>
				status !== 200 || ! SETS[ set ].all.includes( file )
		);
		check(
			`Only the font files of the typeset load, ${ where }`,
			loaded.size > 0 && ! wrong.length,
			wrong
		);

		await page.evaluate( loadGaffrStyles );
		// A column of 25 percent beside a story.
		const { size, scoreSize } = await page.evaluate( scoreboardRoom, 160 );
		check(
			`A scoreboard in a narrow column can be read, ${ where }`,
			size >= 12 && scoreSize >= 36,
			{ size, scoreSize }
		);
		await page.close();
	}

	// With text of twice the size, in windows of 320 and 390 pixels.
	await browser.close();
	browser = await chromium.launch( {
		args: [ '--blink-settings=defaultFontSize=32' ],
	} );
	for ( const set of Object.keys( SETS ) ) {
		wp(
			'eval-file',
			styles,
			'style',
			'home',
			...( set === 'default' ? [] : [ set ] )
		);
		const page = await browser.newPage();
		await page.goto( SITE, { waitUntil: 'networkidle' } );
		await page.evaluate( loadGaffrStyles );
		for ( const width of [ 256, 326 ] ) {
			const { size, left } = await page.evaluate( scoreboardRoom, width );
			check(
				`The name of a team ends before its score with larger text, ${ width } pixels of room, ${ set }`,
				left > 0 && size >= 15,
				{ size, left }
			);
		}
		await page.close();
	}

	// On a new site, WooCommerce adds its icons to the header after a first visit to the dashboard.
	await ( await signIn( browser ) ).close();
	await browser.close();
	for ( const [ shop, title, size, widths ] of [
		[ true, 'Gunnr', 16, [ 320, 344, 360, 390 ] ],
		[ true, 'Gunnr', 20, [ 360, 390 ] ],
		[ false, 'The Harbor Post', 24, [ 360, 390 ] ],
	] ) {
		wp( 'option', 'update', 'blogname', title );
		wp( 'plugin', shop ? 'activate' : 'deactivate', 'woocommerce' );
		browser = await chromium.launch( {
			args: [ `--blink-settings=defaultFontSize=${ size }` ],
		} );
		for ( const set of Object.keys( SETS ) ) {
			wp(
				'eval-file',
				styles,
				'style',
				'home',
				...( set === 'default' ? [] : [ set ] )
			);
			const page = await browser.newPage();
			await page.goto( SITE, { waitUntil: 'networkidle' } );
			for ( const width of widths ) {
				await page.setViewportSize( { width, height: 900 } );
				const header = await page.evaluate( phoneHeader );
				check(
					`The header takes one row ${ shop ? 'with' : 'without' } the shop, text of ${ size } pixels, ${ width } wide, ${ set }`,
					header.oneRow &&
						header.icons === ( shop ? 2 : 0 ) &&
						( ! shop || header.gap === '0px' ),
					header
				);
			}
			if ( size === 20 ) {
				await page.evaluate( loadGaffrStyles );
				// A window of 350 pixels, without the space at its sides.
				const excess = await page.evaluate( scoreboardExcess, 310 );
				check(
					`A scoreboard fits a phone with text of 20 pixels, ${ set }`,
					excess <= 0,
					excess
				);
			}
			await page.close();
		}
		await browser.close();
	}
	wp( 'plugin', 'activate', 'woocommerce' );
	wp( 'option', 'update', 'blogname', 'Gunnr' );
	putPart( { name: 'header-masthead', area: 'header' } );
	browser = await chromium.launch();
	const phone = await browser.newPage( {
		viewport: { width: 390, height: 900 },
	} );
	await phone.goto( SITE );
	const rows = await phone.evaluate( mastheadRows );
	check(
		'The search below the masthead on phones keeps its distance with the shop',
		rows.icons > 0 && rows.gap === '12px',
		rows
	);
	removePart();

	await browser.close();
	browser = await webkit.launch();
	for ( const set of [ 'default', 'stadium' ] ) {
		wp(
			'eval-file',
			styles,
			'style',
			'home',
			...( set === 'default' ? [] : [ set ] )
		);
		const page = await browser.newPage( {
			viewport: { width: 390, height: 900 },
		} );
		await page.goto( SITE, { waitUntil: 'networkidle' } );
		const { padding, lines } = await page.evaluate( turnHeadline );
		const picture = await page.screenshot();
		const past = await page.evaluate( colorPast, [
			picture.toString( 'base64' ),
			lines,
		] );
		check(
			`The color behind a headline reaches past both ends of its lines in WebKit, from right to left, ${ set }`,
			lines.length > 1 &&
				past.every( ( room ) => Math.abs( room - padding ) < 1.5 ),
			{ padding, past }
		);
		await page.close();
	}
} finally {
	await browser?.close();
	wp( 'plugin', 'activate', 'woocommerce' );
	wp( 'option', 'update', 'blogname', 'Gunnr' );
	remove?.();
	stop();
}

console.log( problems.join( '\n' ) );
console.log( `${ checked } checks, ${ problems.length } failed` );
process.exitCode = problems.length ? 1 : 0;
