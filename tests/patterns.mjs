/**
 * A page for each pattern, with stories and products for them, for the tests that
 * look at all patterns. What it adds to the site, it removes again.
 */

import path from 'node:path';
import { SITE, wp } from './site.mjs';

const fixtures = path.join( import.meta.dirname, 'axe.php' );
const PAGES_AT_ONCE = 5;

// The last line, because PHP or WP-CLI may print notices before it.
const answer = ( ...args ) =>
	JSON.parse(
		wp( 'eval-file', fixtures, ...args )
			.split( '\n' )
			.pop()
	);

// WP-CLI blocks the script, so this is when Ctrl+C can get through.
const listen = () => new Promise( setImmediate );

/**
 * Puts a header, a footer or the small-screen menu in place of the part it is made for.
 *
 * @param {Object} pattern      Pattern with an area.
 * @param {string} pattern.name Name.
 * @param {string} pattern.area Area of the part.
 */
export const putPart = ( { name, area } ) =>
	wp( 'eval-file', fixtures, 'part', name, area );

export const removePart = () => wp( 'eval-file', fixtures, 'clean', 'part' );

/**
 * Makes the pages.
 *
 * @param {string[]}   names Names of patterns. Without any, all that the inserter offers.
 * @param {() => void} after What else to put back at the end.
 * @return {Promise<Object>} The patterns, and a function that removes everything. It
 *                           also runs when Ctrl+C ends the script.
 */
export async function makePages( names = [], after = () => {} ) {
	let added = true;
	const remove = () => {
		if ( added ) {
			added = false;
			wp( 'eval-file', fixtures, 'clean' );
			after();
		}
	};
	process.once( 'exit', remove );

	// WordPress registers the cached patterns before the code of an eval runs, so
	// the list has to come from a run of its own.
	wp( 'eval', 'wp_get_theme()->delete_pattern_cache();' );
	await listen();
	const patterns = answer( 'setup', ...names );
	const pages = patterns.filter( ( { area } ) => ! area );
	const urls = {};
	for ( let start = 0; start < pages.length; start += PAGES_AT_ONCE ) {
		await listen();
		const some = pages.slice( start, start + PAGES_AT_ONCE );
		Object.assign(
			urls,
			answer( 'page', ...some.map( ( { name } ) => name ) )
		);
	}
	await listen();
	return {
		patterns: patterns.map( ( pattern ) => ( {
			...pattern,
			url: urls[ pattern.name ] ?? SITE,
		} ) ),
		remove,
	};
}
