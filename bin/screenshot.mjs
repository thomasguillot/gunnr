/**
 * Takes screenshot.png on a new WordPress Playground site with this checkout as
 * the theme. Needs `npm install` and `npx playwright install chromium`.
 *
 * Usage: node bin/screenshot.mjs
 */

import { spawn } from 'node:child_process';
import fs from 'node:fs';
import os from 'node:os';
import path from 'node:path';
import { chromium } from 'playwright';

const root = path.join( import.meta.dirname, '..' );
const temporary = fs.mkdtempSync( path.join( os.tmpdir(), 'gunnr-shot-' ) );
const blueprint = path.join( temporary, 'blueprint.json' );
const theme = root;

// The demo sets its own title and style, so both are put back afterwards.
const steps = [
	{
		step: 'installPlugin',
		pluginData: {
			resource: 'wordpress.org/plugins',
			slug: 'simple-local-avatars',
		},
		options: { activate: true },
	},
	{
		step: 'wp-cli',
		command:
			'wp eval-file /wordpress/wp-content/themes/gunnr/demo/seed.php two-blocks-over',
	},
	{
		step: 'runPHP',
		code: `<?php require '/wordpress/wp-load.php';
			update_option( 'blogname', 'Gunnr' );
			wp_delete_post( WP_Theme_JSON_Resolver::get_user_global_styles_post_id(), true );`,
	},
];

fs.writeFileSync(
	blueprint,
	JSON.stringify( {
		preferredVersions: { php: '8.3', wp: '7.2' },
		steps: [
			{ step: 'activateTheme', themeFolderName: 'gunnr' },
			...steps,
		],
	} )
);

const server = spawn(
	'npx',
	[
		'-y',
		'@wp-playground/cli@latest',
		'server',
		'--port=9471',
		`--blueprint=${ blueprint }`,
		`--mount=${ theme }:/wordpress/wp-content/themes/gunnr`,
	],
	{ detached: true, stdio: [ 'ignore', 'pipe', 'inherit' ] }
);

try {
	await new Promise( ( resolve, reject ) => {
		server.stdout.on( 'data', ( chunk ) => {
			process.stdout.write( chunk );
			if ( chunk.includes( 'Ready!' ) ) {
				resolve();
			}
		} );
		server.once( 'exit', () =>
			reject( new Error( 'Playground did not start.' ) )
		);
	} );

	const browser = await chromium.launch();
	const page = await browser.newPage( {
		viewport: { width: 1200, height: 900 },
	} );
	await page.goto( 'http://127.0.0.1:9471/', { waitUntil: 'networkidle' } );
	await page.evaluate( async () => {
		const { document } = window;
		await document.fonts.ready;
		await Promise.all(
			[ ...document.images ].map( ( image ) => {
				image.loading = 'eager';
				return image.decode().catch( () => {} );
			} )
		);
	} );
	await page.screenshot( { path: path.join( root, 'screenshot.png' ) } );
	await browser.close();
} finally {
	if ( server.exitCode === null ) {
		process.kill( -server.pid );
	}
	fs.rmSync( temporary, { recursive: true, force: true } );
}
