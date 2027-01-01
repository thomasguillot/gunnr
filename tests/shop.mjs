/**
 * Walks through a shop in a browser: long names, products without a picture and
 * without stock at every width, the filters with the keyboard, and a purchase
 * from the size to the confirmation, also with larger text in the browser.
 *
 * Run bin/install-wordpress.sh first.
 *
 * Usage: node tests/shop.mjs
 */

/* eslint-disable no-console -- command-line script. */
import path from 'node:path';
import { chromium } from 'playwright';
import {
	SCROLLBAR,
	brokenWords,
	serve,
	signIn,
	squeezed,
	withScrollbar,
	wp,
} from './site.mjs';

const fixtures = path.join( import.meta.dirname, 'shop.php' );
const styles = path.join( import.meta.dirname, 'page-patterns.php' );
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

// Runs in the page. Focuses an element, and gives the outline of its frame before and after.
function focusOutline( [ selector, frame ] ) {
	const element = [ ...document.querySelectorAll( selector ) ].find(
		( candidate ) => candidate.checkVisibility()
	);
	const box = element.closest( frame );
	const outline = () => {
		const { outlineStyle, outlineWidth, outlineColor } =
			window.getComputedStyle( box );
		return {
			line: outlineStyle,
			width: outlineStyle === 'none' ? 0 : parseFloat( outlineWidth ),
			color: outlineColor,
		};
	};
	const before = outline();
	element.focus( { focusVisible: true } );
	const probe = box.parentElement.appendChild(
		document.createElement( 'i' )
	);
	probe.style.color = 'var(--wp--preset--color--ink)';
	const ink = window.getComputedStyle( probe ).color;
	probe.remove();
	return { before, after: outline(), ink };
}

// Runs in the page. The pictures of the cart: whether tall ones are whole, and whether
// products without one have the drawing in its place.
function cartPictures() {
	const boxes = [
		...document.querySelectorAll(
			'.wc-block-cart-item__image a, .wc-block-components-order-summary-item__image, .gunnr-order-picture'
		),
	].filter( ( box ) => box.checkVisibility() );
	return boxes.map( ( box ) => {
		const image = box.querySelector(
			'img:not([src*="woocommerce-placeholder"])'
		);
		if ( ! image ) {
			return window.getComputedStyle( box, '::after' ).maskImage ===
				'none'
				? 'empty'
				: 'drawing';
		}
		const whole =
			window.getComputedStyle( image ).objectFit === 'contain' &&
			image.naturalHeight > image.naturalWidth * 1.2;
		return whole ? 'whole' : 'cut';
	} );
}

// Runs in the page. The file of the picture that the gallery shows, or "drawing".
function shownPicture() {
	const list = document.querySelector(
		'.wc-block-product-gallery-large-image__container'
	);
	const middle = list.getBoundingClientRect().left + list.clientWidth / 2;
	const image = [ ...list.querySelectorAll( 'img' ) ].find( ( candidate ) => {
		const { left, right, width } = candidate.getBoundingClientRect();
		return width && left < middle && right > middle;
	} );
	if ( ! image ) {
		return 'none';
	}
	const drawing =
		window.getComputedStyle( image.parentElement, '::after' ).maskImage !==
			'none' && window.getComputedStyle( image ).opacity === '0';
	return drawing
		? 'drawing'
		: image.currentSrc.replace( /.*gunnr-test-(\w+?)(-\d.*)?\.png/, '$1' );
}

const stop = await serve();
wp( 'plugin', 'activate', 'woocommerce' );
const FILTER =
	'.wc-block-product-filters__overlay-content > [class*="wp-block-woocommerce-product-filter-"]';

// Runs in the page. Says why somebody could not see or press what is in a filter.
function hiddenFilter( filter ) {
	const panel = filter.querySelector( '.gunnr-filter-panel' ) ?? filter;
	const control = [
		...filter.querySelectorAll( 'input, button:not(.gunnr-filter-key)' ),
	]
		.map( ( element ) => element.closest( 'label' ) ?? element )
		.find( ( element ) => element.checkVisibility() );
	if ( ! control ) {
		return [ 'nothing to press' ];
	}
	control.scrollIntoView( { block: 'center', behavior: 'instant' } );
	let opacity = 1;
	for ( let element = control; element; element = element.parentElement ) {
		opacity *= window.getComputedStyle( element ).opacity;
	}
	const { width, height } = panel.getBoundingClientRect();
	const place = control.getBoundingClientRect();
	const top = document.elementFromPoint(
		place.left + place.width / 2,
		place.top + place.height / 2
	);
	return [
		...( opacity < 1 ? [ `opacity ${ opacity }` ] : [] ),
		...( width < 100 || height < 24 ? [ `${ width } x ${ height }` ] : [] ),
		...( panel.contains( top ) ? [] : [ 'covered or outside' ] ),
	];
}

const urls = JSON.parse( wp( 'eval-file', fixtures ).split( '\n' ).pop() );
const browser = withScrollbar( await chromium.launch( SCROLLBAR ) );
try {
	const page = await browser.newPage();
	const fits = async ( name, widths = WIDTHS, where = 'main, .button' ) => {
		for ( const width of widths ) {
			await page.setViewportSize( { width, height: 900 } );
			await page.waitForTimeout( 150 );
			const found = [
				...( await page.evaluate( tooWide ) ),
				...( await page.evaluate( brokenWords, where ) ),
			];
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
		'cover',
		'colors',
		'account',
	] ) {
		await open( urls[ name ] );
		await fits( `The page "${ name }"` );
	}

	// One Product, Full Width starts and ends at the line of the header.
	check(
		'The scrollbar takes room',
		( await page.evaluate(
			() => window.innerWidth - document.documentElement.clientWidth
		) ) === 17,
		'none'
	);
	await open( urls.things );
	for ( const width of [ 1280, 1440, 1920 ] ) {
		await page.setViewportSize( { width, height: 900 } );
		const lines = await page.evaluate( () => {
			const edges = ( element ) => {
				const { left, right } = element.getBoundingClientRect();
				const { paddingLeft, paddingRight } =
					window.getComputedStyle( element );
				return [
					left + parseFloat( paddingLeft ),
					right - parseFloat( paddingRight ),
				];
			};
			const [ first, second ] =
				document.querySelectorAll( '.gunnr-spread-text' );
			const [ left, right ] = edges(
				document.querySelector( 'header .alignwide' )
			);
			return [ edges( first )[ 1 ] - right, edges( second )[ 0 ] - left ];
		} );
		check(
			`One product across the page ends at the line of the header, ${ width } wide`,
			lines.every( ( line ) => Math.abs( line ) < 1 ),
			lines
		);
	}
	await page.setViewportSize( { width: 1440, height: 900 } );

	await open( urls.colors );
	const seen = [ await page.evaluate( shownPicture ) ];
	for ( const color of [ 'Blue', 'Green', 'Red', 'Green' ] ) {
		await page.click(
			`.wc-block-product-filter-chips__item[value="${ color }"]`
		);
		await page.waitForTimeout( 800 );
		seen.push( await page.evaluate( shownPicture ) );
	}
	check(
		'The gallery starts with the first variation, and a variation without a picture shows none of another',
		seen.join() === 'Red,Blue,drawing,Red,drawing',
		seen
	);

	const BUTTON = '.wc-block-components-product-button__button';
	const THUMBNAIL = '.wc-block-product-gallery-thumbnails__thumbnail__image';
	const LARGE = '.wc-block-product-gallery-large-image';
	for ( const [ name, url, selector, frame ] of [
		[ 'add to cart in a list', urls.table, BUTTON, BUTTON ],
		[ 'add to cart of a product', urls.colors, BUTTON, BUTTON ],
		[ 'the large picture', urls.cover, `${ LARGE }__container`, LARGE ],
		[
			'the chosen small picture',
			urls.cover,
			`${ THUMBNAIL }--is-active`,
			THUMBNAIL,
		],
	] ) {
		await open( url );
		const found = await page.evaluate( focusOutline, [ selector, frame ] );
		const { before, after, ink } = found;
		check(
			`The focus of ${ name } has a line of its own`,
			after.line === 'solid' &&
				after.width >= 3 &&
				after.width > before.width &&
				after.color === ink,
			found
		);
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
	await page.keyboard.press( 'Enter' );
	const inside = [];
	for ( let presses = 0; presses < 40; presses++ ) {
		await page.keyboard.press( 'Tab' );
		const [ within, isOpen ] = await page.evaluate( () => [
			!! document.querySelector( '.gunnr-filter-panel :focus' ),
			!! document.querySelector( '.gunnr-filter-panel:popover-open' ),
		] );
		inside.push( [ within, isOpen ] );
		if ( ! within ) {
			break;
		}
	}
	check(
		'The filter stays open inside, and closes when the focus moves on',
		inside.length > 1 &&
			inside.every( ( [ within, isOpen ] ) => within === isOpen ),
		inside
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

	// A block that measures its own width has none to give to a Stack or a Row.
	await open( urls.flex );
	for ( const width of [ 390, 1440 ] ) {
		await page.setViewportSize( { width, height: 900 } );
		const shares = await page.evaluate( () =>
			[ ...document.querySelectorAll( '.gunnr-test-flex' ) ].map(
				( flex ) =>
					Math.round(
						( 100 *
							flex.firstElementChild.getBoundingClientRect()
								.width ) /
							flex.getBoundingClientRect().width
					)
			)
		);
		check(
			`Patterns keep their width in a Stack and a Row, ${ width } wide`,
			shares.length === 35 && shares.every( ( share ) => share > 98 ),
			shares
		);
	}
	await page.setViewportSize( { width: 1440, height: 900 } );

	// A name in the table gets smaller before a word in it breaks.
	await page.setViewportSize( { width: 320, height: 700 } );
	await open( urls.table );
	const inTable = '.gunnr-table-name .wp-block-post-title';
	const gloves = await page
		.locator( inTable, { hasText: 'Goalkeepers' } )
		.count();
	const broken = ( await page.evaluate( brokenWords, inTable ) ).filter(
		( word ) => word.includes( 'Goalkeepers' )
	);
	check(
		'A long name in the table stays in one piece, 320 wide',
		gloves === 1 && broken.length === 0,
		{ gloves, broken }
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
	await open( urls.cover );
	await buy();
	const pictures = async ( place ) => {
		await page
			.locator( '.wc-block-components-skeleton__element:visible' )
			.first()
			.waitFor( { state: 'hidden', timeout: 10000 } );
		const found = await page.evaluate( cartPictures );
		check(
			`${ place } shows covers whole and a drawing for no picture`,
			found.toSorted().join() === 'drawing,drawing,whole',
			found
		);
	};

	await page.click( '.wc-block-mini-cart__button' );
	const close = page.locator( '.wc-block-components-drawer__close' );
	await close.waitFor();
	await page.waitForTimeout( 500 );
	check(
		'The mini cart holds all products',
		( await page
			.locator( '.wc-block-mini-cart__drawer .wc-block-cart-items__row' )
			.count() ) === 3,
		'not three'
	);
	await pictures( 'The mini cart' );
	await page.setViewportSize( { width: 320, height: 900 } );
	check(
		'The rows of the mini cart fit in a window of 320 pixels',
		await page
			.locator( '.wc-block-mini-cart__items' )
			.evaluate( ( items ) => items.scrollWidth <= items.clientWidth ),
		'they scroll sideways'
	);
	await page.setViewportSize( { width: 1440, height: 900 } );
	await close.click();

	await open( urls.cart );
	await page.locator( '.wc-block-cart-items__row' ).first().waitFor();
	await fits( 'The cart' );
	await pictures( 'The cart' );
	await open( urls.checkout );
	await page.locator( '#email' ).waitFor();
	await fits( 'The checkout' );
	await pictures( 'The checkout' );

	const session = await page.context().storageState();
	const phone = withScrollbar(
		await chromium.launch( {
			...SCROLLBAR,
			args: [ '--blink-settings=defaultFontSize=32' ],
		} )
	);
	for ( const set of [
		'default',
		'stadium',
		'fanzine',
		'numbers',
		'tabloid',
		'encore',
	] ) {
		wp(
			'eval-file',
			styles,
			'style',
			'home',
			...( set === 'default' ? [] : [ set ] )
		);
		const visit = await browser.newPage( { storageState: session } );
		await visit.goto( urls.checkout, { waitUntil: 'networkidle' } );
		for ( const width of [ 337, 390 ] ) {
			await visit.setViewportSize( { width, height: 900 } );
			const rows = await visit.evaluate( () => {
				const [ name, link ] = [
					'.gunnr-checkout-header .gunnr-wordmark',
					'.gunnr-checkout-header .wc-block-cart-link',
				].map( ( part ) =>
					document.querySelector( part ).getBoundingClientRect()
				);
				return [ name.bottom, link.top ];
			} );
			check(
				`The header of the checkout takes one row, ${ width } wide, ${ set }`,
				rows[ 1 ] < rows[ 0 ] - 10,
				rows
			);
		}
		await visit.close();
		const issue = await phone.newPage();
		await issue.goto( urls.issue, { waitUntil: 'networkidle' } );
		for ( const width of [ 320, 360, 390 ] ) {
			await issue.setViewportSize( { width, height: 900 } );
			const found = await issue.evaluate( tooWide );
			check(
				`An issue fits with text of 32 pixels, ${ width } wide, ${ set }`,
				! found.length,
				found
			);
		}
		await issue.close();
		const cart = await phone.newPage( { storageState: session } );
		await cart.setViewportSize( { width: 560, height: 900 } );
		await cart.goto( urls.cart, { waitUntil: 'networkidle' } );
		const submit = cart.locator( '.wc-block-cart__submit-button' ).first();
		await submit.waitFor();
		const lines = await submit.evaluate( ( { firstElementChild } ) => {
			const text = document.createRange();
			text.selectNodeContents( firstElementChild );
			return new Set(
				[ ...text.getClientRects() ].map( ( { top } ) =>
					Math.round( top )
				)
			).size;
		} );
		check(
			`The button below the cart takes one line with text of 32 pixels, ${ set }`,
			lines === 1,
			lines
		);
		await cart.close();
	}
	await phone.close();
	wp( 'eval-file', styles, 'style', 'home' );
	for ( const [ text, width ] of [
		[ 32, 1280 ],
		[ 32, 1024 ],
		[ 32, 480 ],
		[ 32, 390 ],
		[ 32, 320 ],
		[ 24, 1280 ],
		[ 24, 1024 ],
	] ) {
		const enlarged = withScrollbar(
			await chromium.launch( {
				...SCROLLBAR,
				args: [ `--blink-settings=defaultFontSize=${ text }` ],
			} )
		);
		const large = await enlarged.newPage( {
			storageState: session,
			viewport: { width, height: 900 },
		} );
		for ( const [ name, item ] of [
			[ 'cart', '.wc-block-cart-items__row' ],
			[ 'checkout', '#email' ],
		] ) {
			// The price of seven figures with cents is wider than this.
			if ( name === 'checkout' && text === 32 && width === 320 ) {
				continue;
			}
			await large.goto( urls[ name ], { waitUntil: 'networkidle' } );
			await large.locator( item ).first().waitFor();
			await large.waitForTimeout( 500 );
			const found = [
				...( await large.evaluate( brokenWords ) ),
				...( await large.evaluate( squeezed ) ),
				...( await large.evaluate( tooWide ) ),
			];
			check(
				`The ${ name } fits with text of ${ text } pixels, ${ width } wide`,
				! found.length,
				found
			);
		}
		for ( const name of [
			'shop',
			'rail',
			'search',
			'long',
			'toread',
			'sizes',
			'cover',
			'account',
		] ) {
			await large.goto( urls[ name ], { waitUntil: 'networkidle' } );
			const found = [
				...( await large.evaluate( brokenWords ) ),
				...( await large.evaluate( squeezed ) ),
				...( await large.evaluate( tooWide ) ),
			];
			check(
				`The page "${ name }" fits with text of ${ text } pixels, ${ width } wide`,
				! found.length,
				found
			);
		}
		const signedIn = await signIn( enlarged );
		await signedIn.setViewportSize( { width, height: 900 } );
		for ( const name of [ 'form', 'address' ] ) {
			await signedIn.goto( urls[ name ], { waitUntil: 'networkidle' } );
			const found = await signedIn.evaluate( tooWide );
			check(
				`The page "${ name }" of the account fits with text of ${ text } pixels, ${ width } wide`,
				! found.length,
				found
			);
		}
		await large.click( '.wc-block-mini-cart__button' );
		await large
			.locator( '.wc-block-mini-cart__drawer .wc-block-cart-items__row' )
			.first()
			.waitFor();
		await large.waitForTimeout( 1000 );
		const outside = await large.evaluate( () => {
			const drawer = document.querySelector(
				'.wc-block-mini-cart__drawer'
			);
			const { left, right } = drawer.getBoundingClientRect();
			return [
				...( left < 0 || right > window.innerWidth
					? [ `the panel, ${ left } to ${ right }` ]
					: [] ),
				...[ ...drawer.querySelectorAll( '*' ) ]
					.filter( ( element ) => {
						const place = element.getBoundingClientRect();
						return (
							element.checkVisibility() &&
							! element.closest( '.screen-reader-text' ) &&
							place.width > 1 &&
							( place.left < left - 1 || place.right > right + 1 )
						);
					} )
					.map( ( element ) =>
						element.textContent.trim().slice( 0, 30 )
					),
			];
		} );
		check(
			`The mini cart is on the screen with text of ${ text } pixels, ${ width } wide`,
			! outside.length,
			outside
		);
		await enlarged.close();
	}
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
	// Prices of seven figures with cents need all of 320 pixels, beside the scrollbar.
	// They also leave no room for a name.
	await fits(
		'The confirmation',
		[ 337, ...WIDTHS.slice( 1 ) ],
		'button, .button, .wp-element-button'
	);
	await pictures( 'The confirmation' );
	const bigger = withScrollbar(
		await chromium.launch( {
			...SCROLLBAR,
			args: [ '--blink-settings=defaultFontSize=32' ],
		} )
	);
	const receipt = await bigger.newPage( {
		storageState: await page.context().storageState(),
		viewport: { width: 390, height: 900 },
	} );
	await receipt.goto( page.url(), { waitUntil: 'networkidle' } );
	const spilled = await receipt.evaluate( tooWide );
	check(
		'The confirmation fits with text of 32 pixels, 390 wide',
		( await receipt
			.locator( '.wc-block-order-confirmation-totals__product' )
			.count() ) > 0 && ! spilled.length,
		spilled
	);
	await bigger.close();

	const member = await signIn( browser );
	await member.goto( urls.form, { waitUntil: 'networkidle' } );
	const cut = await member.evaluate( () =>
		[ ...document.querySelectorAll( '.select2-selection--single' ) ]
			.filter( ( field ) => {
				const text = document.createRange();
				text.selectNodeContents(
					field.querySelector( '.select2-selection__rendered' )
				);
				return (
					text.getBoundingClientRect().bottom >
					field.getBoundingClientRect().bottom
				);
			} )
			.map( ( field ) => field.textContent )
	);
	check(
		'Country and state can be read in the address form',
		( await member.locator( '.select2-selection--single' ).count() ) > 0 &&
			! cut.length,
		cut
	);
	await member.goto( urls.address, { waitUntil: 'networkidle' } );
	const starts = await member.evaluate( () =>
		[ ...document.querySelectorAll( '.addresses .title' ) ].map(
			( title ) =>
				title.querySelector( 'h2, h3' ).getBoundingClientRect().left -
				title.getBoundingClientRect().left
		)
	);
	check(
		'The titles of the addresses start at the edge',
		starts.length === 2 && starts.every( ( start ) => start < 1 ),
		starts
	);

	// Every filter in both designs, in the panel of small screens and beside the list.
	for ( const [ text, motions ] of [
		[ 16, [ 'no-preference', 'reduce' ] ],
		[ 32, [ 'reduce' ] ],
	] ) {
		const sized = withScrollbar(
			await chromium.launch( {
				...SCROLLBAR,
				args: [ `--blink-settings=defaultFontSize=${ text }` ],
			} )
		);
		for ( const reducedMotion of motions ) {
			const tab = await sized.newPage( { reducedMotion } );
			for ( const design of [ 'shop', 'rail' ] ) {
				for ( const width of [ 390, 600, 781, 960, 961, 1440 ] ) {
					await tab.setViewportSize( { width, height: 900 } );
					await tab.goto( urls[ design ], {
						waitUntil: 'networkidle',
					} );
					const opener = tab.locator(
						'.wc-block-product-filters__open-overlay'
					);
					if ( await opener.isVisible() ) {
						await opener.click();
						await tab.waitForTimeout( 600 );
					}
					const filters = tab
						.locator( FILTER )
						.filter( { visible: true } );
					const count = await filters.count();
					const hidden = [];
					for ( let index = 0; index < count; index++ ) {
						const filter = filters.nth( index );
						const itsKey = filter.locator( '.gunnr-filter-key' );
						const opens = await itsKey.isVisible();
						if ( opens ) {
							await itsKey.click();
							await tab.waitForTimeout( 400 );
						}
						const why = await filter.evaluate( hiddenFilter );
						if ( why.length ) {
							hidden.push( [ index, ...why ] );
						}
						if ( opens ) {
							await tab.keyboard.press( 'Escape' );
						}
					}
					const place = `in the design "${ design }", ${ width } wide, text of ${ text } pixels, motion ${ reducedMotion }`;
					check(
						`Every filter can be seen ${ place }`,
						count > 1 && ! hidden.length,
						{ count, hidden }
					);

					const choice = filters
						.filter( {
							has: tab.locator( 'input[type="checkbox"]' ),
						} )
						.first();
					const itsKey = choice.locator( '.gunnr-filter-key' );
					if ( await itsKey.isVisible() ) {
						await itsKey.click();
					}
					const before = tab.url();
					const used = await choice
						.locator( 'label' )
						.first()
						.click( { timeout: 5000 } )
						.then( () =>
							tab.waitForURL( ( { href } ) => href !== before, {
								timeout: 15000,
							} )
						)
						.then(
							() => '',
							( error ) => error.message.split( '\n' )[ 0 ]
						);
					check( `A filter works ${ place }`, ! used, used );
				}
			}
		}
		await sized.close();
	}

	// Product in a Story: the picture goes above the text before a button or a name breaks.
	for ( const style of [ 'away', 'third', 'goalkeeper', 'home' ] ) {
		wp( 'eval-file', styles, 'style', style );
		for ( const text of [ 16, 32 ] ) {
			const sized = withScrollbar(
				await chromium.launch( {
					...SCROLLBAR,
					args: [ `--blink-settings=defaultFontSize=${ text }` ],
				} )
			);
			const tab = await sized.newPage();
			await tab.goto( urls.panels, { waitUntil: 'networkidle' } );
			for ( const width of [ 320, 345, 360, 390, 480, 1280 ] ) {
				await tab.setViewportSize( { width, height: 900 } );
				await tab.waitForTimeout( 100 );
				const outside = await tab.evaluate( ( least ) => {
					const rows = [
						...document.querySelectorAll( '.gunnr-panel-row' ),
					];
					// A box of three or four letters cannot hold a word.
					rows.forEach( ( row ) =>
						row.classList.toggle( 'wide', row.clientWidth >= least )
					);
					return rows.length === 8
						? rows.flatMap( ( row ) =>
								row.classList.contains( 'wide' )
									? [ ...row.querySelectorAll( '*' ) ]
											.filter(
												( element ) =>
													element.checkVisibility() &&
													! element.closest(
														'.screen-reader-text'
													) &&
													element.getBoundingClientRect()
														.right >
														row.getBoundingClientRect()
															.right +
															1
											)
											.map(
												( { className } ) => className
											)
									: []
							)
						: [ 'not eight panels' ];
				}, text * 5 );
				const found = [
					...outside,
					...( await tab.evaluate(
						brokenWords,
						text === 16
							? '.wide'
							: '.wide :is(button, .button, .wp-element-button)'
					) ),
				];
				check(
					`Product in a Story is whole in ${ style }, ${ width } wide, text of ${ text } pixels`,
					! found.length,
					found
				);
			}
			await sized.close();
		}
	}

	// WooCommerce changes the label of the button when its animation ends, so that has to run.
	const still = await browser.newPage( { reducedMotion: 'reduce' } );
	await still.goto( urls.table, { waitUntil: 'networkidle' } );
	await still.evaluate( () => {
		window.gunnrTimes = [];
		document.addEventListener( 'animationstart', ( { target } ) =>
			window.gunnrTimes.push(
				parseFloat(
					window.getComputedStyle( target ).animationDuration
				)
			)
		);
	} );
	const add = still
		.locator( '.wc-block-product', { hasText: 'Brass whistle' } )
		.locator( 'button.wc-block-components-product-button__button' );
	await add.click();
	const label = await add
		.locator( ':text( "1 in cart" )' )
		.waitFor( { timeout: 10000 } )
		.then(
			() => 'changed',
			() => 'the same'
		);
	const times = await still.evaluate( () => window.gunnrTimes );
	check(
		'With reduced motion, the button says what is in the cart without moving',
		label === 'changed' &&
			times.length > 0 &&
			times.every( ( time ) => time < 0.001 ),
		{ label, times }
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
	wp( 'eval-file', styles, 'style', 'home' );
	await browser.close();
	stop();
}

console.log( problems.join( '\n' ) );
console.log( `${ checked } checks, ${ problems.length } failed` );
process.exitCode = problems.length ? 1 : 0;
