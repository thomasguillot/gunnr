/**
 * Runs axe-core on patterns and pages, in all five styles, at 1280, 390 and 320
 * pixels, and looks for sideways scrolling.
 *
 * A pattern is put alone on a page of its own, between the header and the footer.
 * A header, a footer or the small-screen menu takes the place of the part it is
 * made for. An address is opened as it is. Without a name, every pattern that the
 * inserter offers is checked, and what somebody can open: the menu, the search, the
 * filters and the cart. What the script adds to the site, it removes again.
 *
 * Run bin/install-wordpress.sh first. It needs no other setup.
 *
 * Usage: node tests/axe.mjs [pattern, address or open-...]
 * Such as: node tests/axe.mjs section-row open-filters /sample-page/
 */

/* eslint-disable no-console -- command-line script. */
import path from 'node:path';
import { createRequire } from 'node:module';
import { chromium } from 'playwright';
import { makePages, putPart, removePart } from './patterns.mjs';
import { SITE, SLUG, serve, wp } from './site.mjs';

const AXE = createRequire( import.meta.url ).resolve( 'axe-core' );
const styles = path.join( import.meta.dirname, 'page-patterns.php' );
// The rules that accessibility.txt names.
const TAGS = [
	'wcag2a',
	'wcag2aa',
	'wcag21a',
	'wcag21aa',
	'wcag22aa',
	'best-practice',
];
// Home is the last one, because the other tests expect it.
const STYLES = [ 'away', 'third', 'fourth', 'goalkeeper', 'home' ];
const WIDTHS = [ 1280, 390, 320 ];
const PAGES_AT_ONCE = 4;

// What somebody opens on a page: where it is, how to open it, and what shows then.
const OPENED = {
	'open-menu': {
		path: '/',
		widths: [ 390, 320 ],
		press: [
			'header .wp-block-navigation__responsive-container-open:visible',
		],
		shows: '.wp-block-navigation__responsive-container.is-menu-open',
	},
	'open-search': {
		path: '/',
		widths: [ 1280 ],
		press: [ '.gunnr-header-search .wp-block-search__button' ],
		shows: '.gunnr-header-search:not(.wp-block-search__searchfield-hidden) input',
	},
	'open-filters': {
		path: '/?post_type=product',
		widths: [ 390, 320 ],
		press: [ '.wc-block-product-filters__open-overlay' ],
		shows: '.is-overlay-opened .gunnr-filter-panel',
	},
	'open-filter': {
		path: '/?post_type=product',
		widths: [ 1280 ],
		press: [ '.gunnr-filter-key:visible' ],
		shows: '.gunnr-filter-panel:popover-open',
	},
	'open-cart': {
		path: '/product/axe-test-thing-1/',
		widths: WIDTHS,
		press: [
			'main .wc-block-components-product-button__button, main .single_add_to_cart_button',
			'.wc-block-mini-cart__button',
		],
		shows: '.wc-block-mini-cart__drawer .wc-block-cart-items__row',
	},
};

// Reports that do not come from the theme. A selector limits one to the elements
// whose markup matches, and closed to patterns that do not open a page.
const EXPECTED = [
	{
		rule: 'page-has-heading-one',
		closed: true,
		why: 'a pattern that does not open a page brings no level 1 heading',
	},
	{
		rule: 'aria-prohibited-attr',
		selector: /rating/,
		why: 'the stars of a rating are markup of WooCommerce',
	},
	{
		rule: 'region',
		selector: /a11y-speak/,
		why: 'a hidden line that WordPress adds for screen readers',
	},
];

const isAddress = ( name ) => name.startsWith( '/' ) || name.includes( '://' );

// Runs in the browser. Asks axe-core, and measures how far the page scrolls sideways.
async function inspect( tags ) {
	const results = await window.axe.run( document, {
		runOnly: { type: 'tag', values: tags },
		resultTypes: [ 'violations', 'incomplete' ],
	} );
	const { clientWidth, scrollWidth } = document.documentElement;
	const reports = ( { id, help, nodes } ) => ( {
		id,
		help,
		nodes: nodes.map( ( { target, html } ) => [
			target.join( ' ' ),
			html,
		] ),
	} );
	return {
		violations: results.violations.map( reports ),
		incomplete: results.incomplete.map( reports ),
		sideways: scrollWidth - clientWidth,
	};
}

const stop = await serve();
wp( 'plugin', 'activate', 'woocommerce' );
const started = Date.now();
const args = process.argv.slice( 2 );
const opened = Object.keys( OPENED ).filter(
	( name ) => ! args.length || args.includes( name )
);
const names = args
	.filter( ( name ) => ! isAddress( name ) && ! OPENED[ name ] )
	.map( ( name ) => name.replace( `${ SLUG }/`, '' ) );
const found = new Map();
let browser;
let looked = 0;
let remove;
try {
	const made = await makePages( names, () =>
		wp( 'eval-file', styles, 'style', 'home' )
	);
	const { patterns } = made;
	remove = made.remove;
	const unknown = names.filter(
		( name ) => ! patterns.some( ( pattern ) => pattern.name === name )
	);
	if ( unknown.length ) {
		throw new Error(
			`No pattern called ${ unknown.join(
				', '
			) }. A new one is on the test site after npm run release:archive.`
		);
	}
	const checked = args.length && ! names.length ? [] : patterns;
	const pages = [
		...args.filter( isAddress ).map( ( url ) => ( {
			name: url,
			url: new URL( url, SITE ).href,
			opens: true,
		} ) ),
		...opened.map( ( name ) => ( {
			name,
			url: new URL( OPENED[ name ].path, SITE ).href,
			opens: true,
		} ) ),
		...checked.filter( ( { area } ) => ! area ),
	];
	const parts = checked.filter( ( { area } ) => area );
	for ( const { name } of [ ...pages, ...parts ] ) {
		found.set( name, { reports: new Map(), open: new Map() } );
	}

	// Playwright would end the script itself, before the server is stopped.
	browser = await chromium.launch( {
		handleSIGINT: false,
		handleSIGTERM: false,
	} );
	const audit = async ( { name, url, area }, style ) => {
		const { reports, open } = found.get( name );
		const add = ( key, place, nodes = [] ) => {
			const report = reports.get( key ) ?? {
				places: new Set(),
				nodes: new Map(),
			};
			report.places.add( place );
			nodes.forEach( ( [ target, html ] ) =>
				report.nodes.set( target, html )
			);
			reports.set( key, report );
		};
		const { widths = WIDTHS, press = [], shows } = OPENED[ name ] ?? {};
		for ( const width of widths ) {
			const tab = await browser.newPage( {
				viewport: { width, height: width > 600 ? 900 : 844 },
				reducedMotion: 'reduce',
			} );
			const response = await tab.goto( url, { waitUntil: 'load' } );
			if ( response.status() >= 400 && response.status() !== 404 ) {
				throw new Error( `${ url } answered ${ response.status() }.` );
			}
			await tab.evaluate( () => window.document.fonts.ready );
			await tab.waitForLoadState( 'networkidle' );
			if ( area === 'navigation-overlay' ) {
				const button = tab
					.locator(
						'header .wp-block-navigation__responsive-container-open:visible'
					)
					.first();
				if ( await button.count() ) {
					await button.click();
				}
			}
			for ( const button of press ) {
				await tab.locator( button ).first().click();
				await tab.waitForLoadState( 'networkidle' );
			}
			if ( shows ) {
				await tab.locator( shows ).first().waitFor();
				await tab.waitForTimeout( 500 );
			}
			await tab.addScriptTag( { path: AXE } );
			const { violations, incomplete, sideways } = await tab.evaluate(
				inspect,
				TAGS
			);
			looked++;
			const place = `${ style } ${ width }`;
			for ( const { id, help, nodes } of violations ) {
				add( `${ id }: ${ help }`, place, nodes );
			}
			for ( const { id, nodes } of incomplete ) {
				open.set(
					id,
					new Set( [
						...( open.get( id ) ?? [] ),
						...nodes.map( ( [ target ] ) => target ),
					] )
				);
			}
			if ( sideways > 0 ) {
				add( 'sideways scrolling', place );
			}
			await tab.close();
		}
	};

	const visit = async ( pattern, style ) => {
		try {
			await audit( pattern, style );
		} catch ( error ) {
			const reason = error.message.split( '\n' )[ 0 ];
			found
				.get( pattern.name )
				.reports.set( `not checked to the end: ${ reason }`, {
					places: new Set( [ style ] ),
					nodes: new Map(),
				} );
		}
	};
	const inEveryStyle = async ( check ) => {
		for ( const style of STYLES ) {
			wp( 'eval-file', styles, 'style', style );
			await check( style );
		}
	};
	// Pages of their own can be checked side by side.
	await inEveryStyle( async ( style ) => {
		const queue = [ ...pages ];
		await Promise.all(
			Array.from( { length: PAGES_AT_ONCE }, async () => {
				while ( queue.length ) {
					await visit( queue.shift(), style );
				}
			} )
		);
	} );
	// A part shows on every page, so these go one at a time.
	for ( const pattern of parts ) {
		putPart( pattern );
		await inEveryStyle( ( style ) => visit( pattern, style ) );
		removePart();
	}

	let count = 0;
	for ( const { name, opens } of [ ...pages, ...parts ] ) {
		const { reports, open } = found.get( name );
		const lines = [];
		let wrong = 0;
		for ( const [ key, { places, nodes } ] of reports ) {
			const expected = EXPECTED.find(
				( { rule, closed, selector } ) =>
					key.startsWith( `${ rule }:` ) &&
					( ! closed || ! opens ) &&
					( ! selector ||
						[ ...nodes.values() ].every( ( html ) =>
							selector.test( html )
						) )
			);
			if ( expected ) {
				lines.push(
					`  expected, ${ expected.rule }: ${ expected.why }`
				);
				continue;
			}
			wrong++;
			const where =
				places.size ===
				STYLES.length * ( OPENED[ name ]?.widths ?? WIDTHS ).length
					? 'everywhere'
					: [ ...places ].join( ', ' );
			lines.push(
				`  ${ key } (${ where })`,
				...[ ...nodes.keys() ]
					.slice( 0, 5 )
					.map( ( target ) => `    ${ target }` )
			);
		}
		for ( const [ rule, targets ] of open ) {
			lines.push(
				`  not decided, ${ rule }: ${ targets.size } ${ targets.size === 1 ? 'element' : 'elements' }`
			);
		}
		count += wrong;
		console.log(
			[ `${ name }: ${ wrong || 'ok' }`, ...lines ].join( '\n' )
		);
	}
	if ( ! looked ) {
		count++;
	}
	console.log(
		`${ pages.length + parts.length } checked in ${ looked } views and ${ Math.round(
			( Date.now() - started ) / 1000
		) } seconds, ${ count } reports`
	);
	process.exitCode = count ? 1 : 0;
} finally {
	await browser?.close();
	remove?.();
	stop();
}
