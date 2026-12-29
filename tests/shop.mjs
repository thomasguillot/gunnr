/**
 * Walks through a shop in a browser: long names, products without a picture and
 * without stock at every width, the filters with the keyboard, and a purchase
 * from the size to the confirmation.
 *
 * Run bin/install-wordpress.sh first.
 *
 * Usage: node tests/shop.mjs
 */

/* eslint-disable no-console -- command-line script. */
import path from 'node:path';
import { chromium } from 'playwright';
import { serve, wp } from './site.mjs';

const fixtures = path.join( import.meta.dirname, 'shop.php' );
const WIDTHS = [ 320, 390, 782, 960, 1100, 1440 ];
const problems = [];
let checked = 0;
const check = ( name, passed, found ) => {
	checked++;
	if ( ! passed ) {
		problems.push( `${ name }: ${ JSON.stringify( found ) }` );
	}
};

// Runs in the page. Names what is wider than its place, or cut off.
function tooWide() {
	const width = document.documentElement.clientWidth;
	const found = [];
	if ( document.documentElement.scrollWidth > width ) {
		found.push( `the page, ${ document.documentElement.scrollWidth }px` );
	}
	for ( const element of document.querySelectorAll(
		'main :is(h1, h2, h3, p, td, button, input, select, .wc-block-components-product-price, .gunnr-no-picture > span)'
	) ) {
		if (
			! element.checkVisibility() ||
			element.closest(
				'.screen-reader-text, .wc-block-product-filters__overlay, .wc-block-product-gallery-thumbnails, [style*="clip"]'
			)
		) {
			continue;
		}
		const { left, right, width: own } = element.getBoundingClientRect();
		if ( own > 1 && right > 0 && ( left < -12 || right > width + 1 ) ) {
			found.push(
				`${ element.tagName } "${ element.textContent.trim().slice( 0, 30 ) }"`
			);
		}
	}
	return found;
}

// Runs in the page. Whether the element with the focus shows it.
function showsFocus() {
	for (
		let element = document.querySelector( ':focus' );
		element && element !== document.body;
		element = element.parentElement
	) {
		const { outlineStyle, outlineWidth, boxShadow } =
			window.getComputedStyle( element );
		if (
			( outlineStyle !== 'none' && parseFloat( outlineWidth ) >= 1 ) ||
			boxShadow !== 'none'
		) {
			return true;
		}
	}
	return false;
}

const stop = await serve();
wp( 'plugin', 'activate', 'woocommerce' );
const urls = JSON.parse( wp( 'eval-file', fixtures ).split( '\n' ).pop() );
const browser = await chromium.launch();
try {
	const page = await browser.newPage();
	const fits = async ( name ) => {
		for ( const width of WIDTHS ) {
			await page.setViewportSize( { width, height: 900 } );
			await page.waitForTimeout( 150 );
			const found = await page.evaluate( tooWide );
			check( `${ name } fits, ${ width } wide`, ! found.length, found );
		}
		await page.setViewportSize( { width: 1440, height: 900 } );
	};
	const open = ( url ) => page.goto( url, { waitUntil: 'networkidle' } );

	for ( const name of [
		'shop',
		'rail',
		'search',
		'plain',
		'long',
		'gone',
		'toread',
		'sizes',
		'account',
	] ) {
		await open( urls[ name ] );
		await fits( `The page "${ name }"` );
	}

	// The filters, with the keyboard alone.
	await open( urls.shop );
	const key = page.locator( '.gunnr-filter-key:visible' ).first();
	await key.focus();
	check(
		'A filter button shows its focus',
		await page.evaluate( showsFocus ),
		'no outline'
	);
	await page.keyboard.press( 'Enter' );
	const panel = page.locator( '.gunnr-filter-panel:popover-open' );
	check(
		'A filter opens with the keyboard',
		( await panel.count() ) === 1,
		'closed'
	);
	const [ button, box ] = await Promise.all( [
		key.boundingBox(),
		panel.boundingBox(),
	] );
	check(
		'It opens below its button',
		Math.abs( box.y - button.y - button.height ) < 24 &&
			box.x >= 0 &&
			box.x + box.width <= 1440,
		{ button, box }
	);
	await page.keyboard.press( 'Escape' );
	check(
		'Escape closes it, and the button has the focus again',
		( await panel.count() ) === 0 &&
			( await key.evaluate( ( element ) =>
				element.matches( ':focus' )
			) ),
		'open'
	);
	await page.setViewportSize( { width: 390, height: 844 } );
	await page.click( '.wc-block-product-filters__open-overlay:visible' );
	await page.waitForTimeout( 500 );
	check(
		'On a phone the filters are in a panel, without the buttons',
		( await page.locator( '.gunnr-filter-panel:visible' ).count() ) > 0 &&
			( await page.locator( '.gunnr-filter-key:visible' ).count() ) === 0,
		'buttons'
	);
	await page.setViewportSize( { width: 1440, height: 900 } );

	// A purchase.
	await open( urls.sizes );
	const size = ( name ) =>
		page.locator(
			`.wc-block-product-filter-chips__item[value="${ name }"]`
		);
	check(
		'A size without stock is struck out',
		( await size( 'S' ).evaluate(
			( element ) => window.getComputedStyle( element ).textDecorationLine
		) ) === 'line-through',
		'plain'
	);
	await size( 'M' ).focus();
	await page.keyboard.press( 'Space' );
	check(
		'A size is chosen with the keyboard',
		( await size( 'M' ).getAttribute( 'aria-checked' ) ) === 'true',
		'not chosen'
	);
	const buy = async () => {
		const added = page.waitForResponse( ( response ) =>
			/store\/v1\/(batch|cart)/.test(
				decodeURIComponent( response.url() )
			)
		);
		await page.click(
			'.wc-block-add-to-cart-with-options .wc-block-components-product-button__button'
		);
		await added;
		await page.waitForTimeout( 500 );
	};
	await buy();
	await open( urls.long );
	await buy();

	await page.click( '.wc-block-mini-cart__button' );
	const close = page.locator( '.wc-block-components-drawer__close' );
	await close.waitFor();
	await page.waitForTimeout( 500 );
	check(
		'The mini cart holds both products',
		( await page
			.locator( '.wc-block-mini-cart__drawer .wc-block-cart-items__row' )
			.count() ) === 2,
		'not two'
	);
	await close.click();

	await open( urls.cart );
	await page.locator( '.wc-block-cart-items__row' ).first().waitFor();
	await fits( 'The cart' );
	await open( urls.checkout );
	await page.locator( '#email' ).waitFor();
	await fits( 'The checkout' );
	for ( const [ id, value ] of Object.entries( {
		email: 'reader@example.test',
		'billing-first_name': 'Petra',
		'billing-last_name': 'Lowell',
		'billing-address_1': '6 Mill Lane',
		'billing-city': 'Port Ellery',
		'billing-postcode': '97035',
	} ) ) {
		await page.fill( `#${ id }`, value );
	}
	await page.waitForTimeout( 1500 );
	await page.click( '.wc-block-components-checkout-place-order-button' );
	await page.waitForURL( /order-received/, { timeout: 30000 } );
	await fits( 'The confirmation' );
	check(
		'The confirmation shows what was bought',
		( await page.locator( '.gunnr-order-picture' ).count() ) === 2,
		'not two'
	);

	const plain = await browser.newPage( { javaScriptEnabled: false } );
	await plain.goto( urls.shop );
	check(
		'The products show without JavaScript',
		( await plain.locator( '.wc-block-product' ).count() ) >= 5,
		'none'
	);
} finally {
	wp( 'eval-file', fixtures, 'remove' );
	await browser.close();
	stop();
}

console.log( problems.join( '\n' ) );
console.log( `${ checked } checks, ${ problems.length } failed` );
process.exitCode = problems.length ? 1 : 0;
