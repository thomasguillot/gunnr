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
import { serve, SITE, wp } from './site.mjs';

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
	await front.setViewportSize( { width: 320, height: 900 } );
	for ( const name of [ 'The Ellery Post', 'Neighborhoodly' ] ) {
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
	await front.close();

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
