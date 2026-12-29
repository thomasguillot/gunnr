/**
 * Checks the contrast of text and focus colors in every style and palette, in
 * both color schemes: 4.5:1 for text, 3:1 for focus rings and field edges.
 *
 * Reads theme.json and styles/, and needs no WordPress.
 *
 * Usage: node tests/contrast.mjs
 */

/* eslint-disable no-console -- command-line script. */
import fs from 'node:fs';
import path from 'node:path';
import { chromium } from 'playwright';

const preset = ( slug ) => `var(--wp--preset--color--${ slug })`;
const custom = ( name ) => `var(--wp--custom--color--${ name })`;

const TEXT = 4.5;
const EDGE = 3;

// What can be on the page itself and in any section. Ink also draws the focus ring.
const COLORS = [
	[ preset( 'ink' ), TEXT ],
	[ preset( 'muted' ), TEXT ],
	[ preset( 'link' ), TEXT ],
	[ custom( 'field' ), EDGE ],
];

const SURFACES = [
	{
		name: 'the page',
		text: preset( 'ink' ),
		background: preset( 'base' ),
		colors: COLORS,
		pairs: true,
	},
	{
		name: 'a panel',
		text: preset( 'ink' ),
		background: preset( 'surface' ),
		colors: COLORS.slice( 0, 3 ),
	},
	{
		name: 'a spot',
		text: preset( 'spot-ink' ),
		background: preset( 'spot' ),
		colors: [ [ preset( 'spot-ink' ), TEXT ] ],
	},
];

const root = path.join( import.meta.dirname, '..' );
const read = ( file ) =>
	JSON.parse( fs.readFileSync( path.join( root, file ), 'utf8' ) );
const list = ( dir ) =>
	fs
		.readdirSync( path.join( root, 'styles', dir ), {
			withFileTypes: true,
		} )
		.filter( ( entry ) => entry.isFile() )
		.map( ( entry ) => path.join( 'styles', dir, entry.name ) );

// Names a value of settings.custom the way WordPress does: inputBorder becomes input-border.
const kebab = ( key ) =>
	key.replace( /([a-z0-9])([A-Z])/g, '$1-$2' ).toLowerCase();

// Turns settings.custom into a flat list of custom properties.
function flatten( values, prefix = '--wp--custom' ) {
	return Object.entries( values ).flatMap( ( [ key, value ] ) => {
		const name = `${ prefix }--${ kebab( key ) }`;
		return typeof value === 'object'
			? flatten( value, name )
			: [ `${ name }:${ value }` ];
	} );
}

// The custom properties WordPress prints for the color settings of a file.
function properties( { settings = {} } ) {
	const palette = settings.color?.palette ?? [];
	return [
		...palette.map(
			( { slug, color } ) => `--wp--preset--color--${ slug }:${ color }`
		),
		...flatten( settings.custom ?? {} ),
	].join( ';' );
}

// Every pair of a text and a background color that a node sets, hover and pressed included.
function ownPairs( name, node ) {
	const states = [ '', ':hover', ':focus', ':active' ];
	return states.flatMap( ( state ) => {
		const color = ( state ? node[ state ] : node )?.color;
		const text = color?.text ?? node.color?.text;
		return color?.background && text
			? [ { name: name + state, text, background: color.background } ]
			: [];
	} );
}

// Runs in the browser, which resolves light-dark(), color-mix() and oklch() itself.
function measure( { style, scheme, base, surfaces, pairs } ) {
	const canvas = document.createElement( 'canvas' );
	canvas.width = canvas.height = 1;
	const context = canvas.getContext( '2d', { willReadFrequently: true } );
	const paint = ( colors ) => {
		for ( const color of colors ) {
			context.fillStyle = color;
			context.fillRect( 0, 0, 1, 1 );
		}
		return [ ...context.getImageData( 0, 0, 1, 1 ).data ].slice( 0, 3 );
	};
	const luminance = ( rgb ) => {
		const [ r, g, b ] = rgb.map( ( value ) => {
			const c = value / 255;
			return c <= 0.04045 ? c / 12.92 : ( ( c + 0.055 ) / 1.055 ) ** 2.4;
		} );
		return 0.2126 * r + 0.7152 * g + 0.0722 * b;
	};
	const ratio = ( a, b ) => {
		const [ dark, light ] = [ luminance( a ), luminance( b ) ].sort(
			( x, y ) => x - y
		);
		return ( light + 0.05 ) / ( dark + 0.05 );
	};

	document.head.innerHTML = '<style></style>';
	document.body.innerHTML = '';
	const sheet = document.querySelector( 'style' );
	sheet.textContent = `:root{${ base };${ style };color-scheme:${ scheme };--wp--custom--color-scheme:${ scheme };--wp--custom--color-scheme-inverse:${
		scheme === 'light' ? 'dark' : 'light'
	}}`;

	const add = ( parent, color, background, css = '' ) => {
		const element = parent.appendChild( document.createElement( 'div' ) );
		element.id = `e${ document.querySelectorAll( 'div' ).length }`;
		sheet.textContent += `#${ element.id }{color:${ color };background-color:${ background }}`;
		sheet.textContent += css.replaceAll( '&', `:where(#${ element.id })` );
		return element;
	};

	const checks = [];
	for ( const surface of surfaces ) {
		const element = add(
			document.body,
			surface.text,
			surface.background,
			surface.css
		);
		for ( const [ color, least ] of surface.colors ) {
			checks.push( {
				name: `${ color } on ${ surface.name }`,
				element: add( element, color, 'transparent' ),
				least,
			} );
		}
		for ( const pair of surface.pairs ? pairs : [] ) {
			checks.push( {
				name: `${ pair.name } on ${ surface.name }`,
				element: add( element, pair.text, pair.background ),
				least: 4.5,
			} );
		}
	}

	return checks.map( ( { name, element, least } ) => {
		const grounds = [];
		for ( let node = element; node; node = node.parentElement ) {
			grounds.unshift( window.getComputedStyle( node ).backgroundColor );
		}
		const color = window.getComputedStyle( element ).color;
		const measured = ratio(
			paint( [ 'white', ...grounds ] ),
			paint( [ 'white', ...grounds, color ] )
		);
		return { name, least, measured };
	} );
}

const theme = read( 'theme.json' );

// Most textures are thin lines or dots. Stripes are wide enough for words, so they
// are a background of their own, and the palette of any style can be under them.
const shares = [ 'theme.json', ...list( '' ) ].flatMap( ( file ) =>
	[
		...read( file ).settings.custom.shape.texture.matchAll(
			/currentColor (\d+)%, transparent\) calc\(clamp\(/g
		),
	].map( ( [ , share ] ) => Number( share ) )
);
if ( shares.length ) {
	SURFACES.push( {
		name: 'a textured section',
		text: custom( 'brand-ink' ),
		background: `color-mix(in oklab, ${ custom( 'brand-ink' ) } ${ Math.max( ...shares ) }%, ${ custom( 'brand' ) })`,
		colors: [ [ custom( 'brand-ink' ), TEXT ] ],
	} );
	SURFACES.push( {
		name: 'a product without a picture',
		text: custom( 'deep-ink' ),
		background: `color-mix(in oklab, ${ custom( 'deep-ink' ) } ${ Math.max( ...shares ) }%, ${ custom( 'deep' ) })`,
		colors: [ [ custom( 'deep-ink' ), TEXT ] ],
	} );
}

const blocks = list( 'blocks' ).map( read );
const pairs = [
	// The chosen size or filter in a shop, and the mark in a ticked box.
	{
		name: 'a chosen button',
		text: preset( 'base' ),
		background: preset( 'ink' ),
	},
	{
		name: 'a sale label',
		text: preset( 'accent-ink' ),
		background: preset( 'accent' ),
	},
	...ownPairs( 'button', theme.styles.elements.button ),
	...Object.entries(
		theme.styles.blocks[ 'core/button' ]?.variations ?? {}
	).flatMap( ( [ name, node ] ) => ownPairs( `button ${ name }`, node ) ),
	...blocks
		.filter( ( { blockTypes } ) => ! blockTypes.includes( 'core/group' ) )
		.flatMap( ( { slug, styles } ) => ownPairs( slug, styles ) ),
];
const surfaces = [
	...SURFACES,
	...blocks
		.filter(
			( { blockTypes, styles } ) =>
				blockTypes.includes( 'core/group' ) && styles.color?.background
		)
		.map( ( { slug, styles } ) => ( {
			name: slug,
			text: styles.color.text,
			background: styles.color.background,
			css: styles.css,
			colors: COLORS,
			pairs: true,
		} ) ),
];

const browser = await chromium.launch();
const page = await browser.newPage();
let checked = 0;
let failed = 0;
const styles = [ 'theme.json', ...list( '' ) ];
const cases = [ ...styles, ...list( 'colors' ) ].flatMap( ( file ) =>
	[ 'light', 'dark' ].map( ( scheme ) => ( {
		name: `${ file }, ${ scheme }`,
		style: properties( read( file ) ),
		scheme,
	} ) )
);
// A palette on a style keeps its own color scheme.
for ( const style of styles ) {
	for ( const palette of list( 'colors' ) ) {
		cases.push( {
			name: `${ palette } on ${ style }`,
			style: `${ properties( read( style ) ) };${ properties( read( palette ) ) }`,
			scheme: read( palette ).settings.custom.color.scheme,
		} );
	}
}

for ( const { name: set, style, scheme } of cases ) {
	const results = await page.evaluate( measure, {
		base: properties( theme ),
		style,
		scheme,
		surfaces,
		pairs,
	} );
	checked += results.length;
	for ( const { name, least, measured } of results ) {
		if ( measured < least ) {
			failed++;
			console.error(
				`${ set }: ${ name } is ${ measured.toFixed( 2 ) }:1, needs ${ least }:1`
			);
		}
	}
}
await browser.close();

console.log( `${ checked } colors checked, ${ failed } too weak` );
process.exitCode = failed ? 1 : 0;
