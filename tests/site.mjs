/**
 * The WordPress site that bin/install-wordpress.sh sets up, for the tests that
 * need a browser. GUNNR_TESTS_DIR is the folder it is in.
 */

import net from 'node:net';
import path from 'node:path';
import { execFileSync, spawn } from 'node:child_process';

export const SLUG = 'gunnr';
export const PORT = 8889;
export const SITE = `http://127.0.0.1:${ PORT }`;

const wordpress = path.join(
	process.env.GUNNR_TESTS_DIR ?? `/tmp/${ SLUG }-tests`,
	'wordpress'
);

// Ctrl+C also reaches the commands that a script started. WP-CLI ignores it, so the
// script itself can end what it began.
export const wp = ( ...args ) =>
	execFileSync(
		'sh',
		[
			'-c',
			'trap "" HUP INT TERM; exec wp "$@"',
			'wp',
			`--path=${ wordpress }`,
			...args,
		],
		{
			encoding: 'utf8',
			stdio: [ 'ignore', 'pipe', 'inherit' ],
		}
	).trim();

const answers = ( port ) =>
	new Promise( ( resolve ) => {
		const socket = net.connect( port, '127.0.0.1' );
		socket.once( 'connect', () => {
			socket.destroy();
			resolve( true );
		} );
		socket.once( 'error', () => resolve( false ) );
	} );

/**
 * Serves a folder with PHP until the returned function is called, or this
 * script ends.
 *
 * PHP leaves its workers running when only the first process is stopped, so the
 * server gets a process group of its own, and the whole group is stopped.
 *
 * @param {string} folder Folder to serve.
 * @param {number} port   Port, which has to be free: a server left there would answer for another folder.
 * @return {Promise<() => void>} Stops the server.
 */
export async function serve( folder = wordpress, port = PORT ) {
	if ( await answers( port ) ) {
		throw new Error(
			`Port ${ port } is in use. Stop what runs there first.`
		);
	}

	const server = spawn(
		'php',
		[ '-S', `127.0.0.1:${ port }`, '-t', folder ],
		{
			detached: true,
			env: { ...process.env, PHP_CLI_SERVER_WORKERS: '4' },
			stdio: 'ignore',
		}
	);
	let running = true;
	server.once( 'error', () => ( running = false ) );
	server.once( 'exit', () => ( running = false ) );

	const stop = () => {
		if ( running ) {
			running = false;
			process.kill( -server.pid );
		}
	};
	process.once( 'exit', stop );
	// Stays in place after the first signal: without it, a second one would end the
	// script in the middle of what runs on exit.
	for ( const signal of [ 'SIGINT', 'SIGTERM', 'SIGHUP' ] ) {
		process.on( signal, () => process.exit( 1 ) );
	}

	while ( ! ( await answers( port ) ) ) {
		if ( ! running ) {
			throw new Error( `PHP could not serve ${ folder }.` );
		}
		await new Promise( ( resolve ) => setTimeout( resolve, 50 ) );
	}
	return stop;
}

/**
 * Gives the pages of a browser a scrollbar that takes room, as on Windows and Linux.
 * On other systems it lies over the page, and the browser of the tests has none at all.
 *
 * @param {Object} browser Browser, started with SCROLLBAR.
 * @return {Object} The browser. A new page has the scrollbar.
 */
export function withScrollbar( browser ) {
	const open = browser.newPage.bind( browser );
	browser.newPage = async ( options ) => {
		const page = await open( options );
		await page.addInitScript( () => {
			const bar = new window.CSSStyleSheet();
			bar.replaceSync(
				'html { overflow-y: scroll } html::-webkit-scrollbar { width: 17px }'
			);
			document.adoptedStyleSheets = [ bar ];
		} );
		return page;
	};
	return browser;
}

export const SCROLLBAR = { ignoreDefaultArgs: [ '--hide-scrollbars' ] };

/**
 * Signs in as the administrator of the site.
 *
 * @param {Object} browser Browser.
 * @return {Promise<Object>} A page of the dashboard.
 */
export async function signIn( browser ) {
	const page = await browser.newPage();
	await page.goto( `${ SITE }/wp-login.php` );
	await page.fill( '#user_login', 'admin' );
	await page.fill( '#user_pass', 'password' );
	await page.click( '#wp-submit' );
	await page.waitForURL( /wp-admin/ );
	return page;
}

/**
 * Names texts that have room for a letter or two only. Runs in the browser.
 *
 * @return {string[]} The start of each text.
 */
export function squeezed() {
	return [ ...document.querySelectorAll( 'main *' ) ]
		.filter( ( element ) => {
			const text = [ ...element.childNodes ]
				.filter( ( node ) => node.nodeType === 3 )
				.map( ( node ) => node.data.trim() )
				.join( '' );
			const { fontSize, display, clipPath } =
				window.getComputedStyle( element );
			const box = display === 'inline' ? element.parentElement : element;
			return (
				text.length > 5 &&
				clipPath === 'none' &&
				! element.closest( '.screen-reader-text' ) &&
				element.checkVisibility() &&
				box.clientWidth > 1 &&
				box.clientWidth < parseFloat( fontSize ) * 2 &&
				box.clientHeight > parseFloat( fontSize ) * 4
			);
		} )
		.map( ( element ) => element.textContent.trim().slice( 0, 30 ) );
}

/**
 * Names words that break inside, not at a hyphen or a slash. A word of more than 14 letters
 * may, and one in a button never. Runs in the browser.
 *
 * @param {string} where Selector of the elements to look at. Without it, all buttons.
 * @return {string[]} Each word, with the text around it.
 */
export function brokenWords( where ) {
	const BUTTONS = 'button, .button, .wp-element-button';
	const found = [];
	for ( const element of document.querySelectorAll( where ?? BUTTONS ) ) {
		if ( ! element.checkVisibility() ) {
			continue;
		}
		const texts = document.createTreeWalker(
			element,
			window.NodeFilter.SHOW_TEXT
		);
		while ( texts.nextNode() ) {
			const { data, parentElement } = texts.currentNode;
			if (
				! parentElement.checkVisibility() ||
				parentElement.closest(
					'.screen-reader-text, script, style, option'
				) ||
				parentElement.clientWidth === 1 ||
				// A name that is cut off with dots.
				( window.getComputedStyle( parentElement ).webkitLineClamp !==
					'none' &&
					parentElement.scrollHeight >
						parentElement.clientHeight + 4 ) ||
				window.getComputedStyle( parentElement ).clipPath !== 'none'
			) {
				continue;
			}
			for ( const { 0: word, index } of data.matchAll(
				/[^\s\p{Pd}/]+/gu
			) ) {
				const range = document.createRange();
				range.setStart( texts.currentNode, index );
				range.setEnd( texts.currentNode, index + word.length );
				const lines = new Set(
					[ ...range.getClientRects() ]
						.filter( ( { width } ) => width > 1 )
						.map( ( { top } ) => Math.round( top ) )
				);
				const hasDropCap =
					data.slice( 0, index ).trim() === '' &&
					window.getComputedStyle( parentElement, '::first-letter' )
						.float !== 'none';
				const mayBreak =
					word.length > 14 && ! parentElement.closest( BUTTONS );
				if ( lines.size > 1 && ! hasDropCap && ! mayBreak ) {
					found.push(
						`"${ word }" in "${ data.trim().slice( 0, 40 ) }"`
					);
				}
			}
		}
	}
	return [ ...new Set( found ) ];
}
