const W = 900;
const H = 600;
const root = document.querySelector( 'svg' );
root.setAttribute( 'viewBox', '0 0 ' + W + ' ' + H );
root.setAttribute( 'preserveAspectRatio', 'xMidYMid slice' );

let seed = 7;
const random = () => ( seed = ( seed * 16807 ) % 2147483647 ) / 2147483647;
const add = ( markup ) => root.insertAdjacentHTML( 'beforeend', markup );
const rect = ( x, y, w, h, c, more = '' ) => '<rect x="' + x + '" y="' + y + '" width="' + w + '" height="' + h + '" class="' + c + '" ' + more + '/>';
const circle = ( x, y, r, c, more = '' ) => '<circle cx="' + x + '" cy="' + y + '" r="' + r + '" class="' + c + '" ' + more + '/>';
const path = ( data, c, more = '' ) => '<path d="' + data + '" class="' + c + '" ' + more + '/>';
const poly = ( points, c, more = '' ) => '<polygon points="' + points.map( ( p ) => p.join() ).join( ' ' ) + '" class="' + c + '" ' + more + '/>';
const at = ( x, y, scale, turn, inner ) => '<g transform="translate(' + x + ' ' + y + ') rotate(' + turn + ') scale(' + scale + ')">' + inner + '</g>';
const ground = ( c ) => add( rect( 0, 0, W, H, c ) );

/* A screen of dots that grow where weight( x, y ), from 0 to 1, is high. */
const dots = ( c, weight, step = 11, box = [ 0, 0, W, H ] ) => {
	let out = '';
	for ( let row = 0, y = box[ 1 ]; y < box[ 1 ] + box[ 3 ] + step; y += step * 0.866, row++ ) {
		for ( let x = box[ 0 ] + ( row % 2 ) * step / 2; x < box[ 0 ] + box[ 2 ] + step; x += step ) {
			const r = Math.min( 1, Math.max( 0, weight( x, y ) ) ) * step * 0.62;
			if ( r > 0.5 ) {
				out += 'M' + ( x - r ).toFixed( 1 ) + ' ' + y.toFixed( 1 ) + 'a' + r.toFixed( 1 ) + ' ' + r.toFixed( 1 ) + ' 0 1 0 ' + ( 2 * r ).toFixed( 1 ) + ' 0a' + r.toFixed( 1 ) + ' ' + r.toFixed( 1 ) + ' 0 1 0 ' + ( -2 * r ).toFixed( 1 ) + ' 0';
			}
		}
	}
	return path( out, c );
};

/* The ball: twelve pentagons and the seams between them, turned in space and seen from the front. */
const ball = ( cx, cy, r, turn = [ 0.5, 0.4, 0.2 ], shade = 'ink' ) => {
	const g = ( 1 + Math.sqrt( 5 ) ) / 2;
	const corners = [];
	for ( const a of [ -1, 1 ] ) {
		for ( const b of [ -g, g ] ) {
			corners.push( [ 0, a, b ], [ a, b, 0 ], [ b, 0, a ] );
		}
	}
	const spin = ( [ x, y, z ] ) => {
		const [ a, b, c ] = turn;
		[ y, z ] = [ y * Math.cos( a ) - z * Math.sin( a ), y * Math.sin( a ) + z * Math.cos( a ) ];
		[ x, z ] = [ x * Math.cos( b ) + z * Math.sin( b ), z * Math.cos( b ) - x * Math.sin( b ) ];
		[ x, y ] = [ x * Math.cos( c ) - y * Math.sin( c ), x * Math.sin( c ) + y * Math.cos( c ) ];
		const l = Math.hypot( x, y, z );
		return [ x / l, y / l, z / l ];
	};
	const points = corners.map( spin );
	const mix = ( p, q, t ) => {
		const m = p.map( ( v, i ) => v * ( 1 - t ) + q[ i ] * t );
		const l = Math.hypot( ...m );
		return m.map( ( v ) => v / l );
	};
	const near = ( p, q ) => p !== q && p[ 0 ] * q[ 0 ] + p[ 1 ] * q[ 1 ] + p[ 2 ] * q[ 2 ] > 0.4;
	const flat = ( p ) => [ ( cx + p[ 0 ] * r ).toFixed( 1 ), ( cy + p[ 1 ] * r ).toFixed( 1 ) ];
	let patches = '';
	let seams = '';
	points.forEach( ( p, i ) => {
		const ring = points.filter( ( q ) => near( p, q ) ).map( ( q ) => mix( p, q, 0.345 ) );
		const side = mix( p, ring[ 0 ], 1 );
		const u = side.map( ( v, k ) => v - p[ k ] * ( side[ 0 ] * p[ 0 ] + side[ 1 ] * p[ 1 ] + side[ 2 ] * p[ 2 ] ) );
		const w = [ p[ 1 ] * u[ 2 ] - p[ 2 ] * u[ 1 ], p[ 2 ] * u[ 0 ] - p[ 0 ] * u[ 2 ], p[ 0 ] * u[ 1 ] - p[ 1 ] * u[ 0 ] ];
		const angle = ( q ) => Math.atan2( q[ 0 ] * w[ 0 ] + q[ 1 ] * w[ 1 ] + q[ 2 ] * w[ 2 ], q[ 0 ] * u[ 0 ] + q[ 1 ] * u[ 1 ] + q[ 2 ] * u[ 2 ] );
		ring.sort( ( a, b ) => angle( a ) - angle( b ) );
		if ( p[ 2 ] > -0.12 ) {
			patches += poly( ring.map( ( q ) => flat( q[ 2 ] < 0 ? mix( q, [ q[ 0 ], q[ 1 ], 0.0001 ], 1 ) : q ) ), shade );
		}
		points.slice( i + 1 ).filter( ( q ) => near( p, q ) ).forEach( ( q ) => {
			const [ a, b ] = [ mix( p, q, 0.345 ), mix( p, q, 0.655 ) ];
			if ( a[ 2 ] > 0 && b[ 2 ] > 0 ) {
				seams += 'M' + flat( a ) + 'L' + flat( b );
			}
		} );
	} );
	const id = 'ball' + Math.round( cx ) + Math.round( cy ) + Math.round( r );
	return '<clipPath id="' + id + '"><circle cx="' + cx + '" cy="' + cy + '" r="' + r + '"/></clipPath>' + circle( cx, cy, r, 'chalk' ) +
		'<g clip-path="url(#' + id + ')">' + patches + path( seams, 'line dark', 'style="stroke-width:' + r / 22 + '"' ) +
		dots( shade, ( x, y ) => ( ( x - cx ) * 0.5 + ( y - cy ) * 0.85 ) / r * 1.25 - 0.55, 8, [ cx - r, cy - r, 2 * r, 2 * r ] ) + '</g>';
};

/* Heads and shoulders in rows. Some raise their arms. */
const crowd = ( top, rows, size, colors, arms = 0.25 ) => {
	let out = '';
	let near = [];
	for ( let row = 0; row < rows; row++ ) {
		near = near.slice( -Math.ceil( W / size ) );
		const s = size * ( 1 + row * 0.18 );
		const y = top + row * size * 0.95;
		for ( let x = -s + ( row % 2 ) * s * 0.6; x < W + s; x += s * 1.15 ) {
			const free = colors.filter( ( color ) => ! near.some( ( [ nx, ncolor ] ) => color === ncolor && Math.abs( nx - x ) < s * 1.3 ) );
			const c = ( free.length ? free : colors )[ Math.floor( random() * ( free.length || colors.length ) ) ];
			near.push( [ x, c ] );
			const dy = ( random() - 0.5 ) * s * 0.35;
			out += circle( x.toFixed( 0 ), ( y + dy ).toFixed( 0 ), ( s * 0.27 ).toFixed( 1 ), c ) + rect( ( x - s * 0.1 ).toFixed( 0 ), ( y + dy + s * 0.18 ).toFixed( 0 ), ( s * 0.2 ).toFixed( 0 ), ( s * 0.3 ).toFixed( 0 ), c ) + path( 'M' + ( x - s * 0.52 ).toFixed( 0 ) + ' ' + ( y + dy + s * 1.7 ).toFixed( 0 ) + 'v' + ( -s * 0.95 ).toFixed( 0 ) + 'q0 ' + ( -s * 0.38 ).toFixed( 0 ) + ' ' + ( s * 0.52 ).toFixed( 0 ) + ' ' + ( -s * 0.38 ).toFixed( 0 ) + 't' + ( s * 0.52 ).toFixed( 0 ) + ' ' + ( s * 0.38 ).toFixed( 0 ) + 'v' + ( s * 0.95 ).toFixed( 0 ) + 'z', c );
			if ( random() < arms ) {
				out += path( 'M' + ( x - s * 0.42 ).toFixed( 0 ) + ' ' + ( y + dy + s * 0.75 ).toFixed( 0 ) + 'l' + ( -s * 0.22 ).toFixed( 0 ) + ' ' + ( -s * 1.15 ).toFixed( 0 ) + 'M' + ( x + s * 0.42 ).toFixed( 0 ) + ' ' + ( y + dy + s * 0.75 ).toFixed( 0 ) + 'l' + ( s * 0.24 ).toFixed( 0 ) + ' ' + ( -s * 1.2 ).toFixed( 0 ), '', 'style="fill:none;stroke-linecap:round;stroke:var(--' + c + ');stroke-width:' + ( s * 0.2 ).toFixed( 1 ) + '"' );
			}
		}
	}
	return out;
};

/* Water: rows of short waves that get longer toward the bottom. */
const waves = ( top, c, rows = 7, low = H ) => {
	let out = '';
	for ( let row = 0; row < rows; row++ ) {
		const t = row / rows;
		const y = top + ( low - top ) * ( t * 0.6 + t * t * 0.4 ) + 14;
		const l = 26 + 60 * t;
		for ( let x = -80 + random() * 80; x < W + 40; x += l * ( 1.8 + random() * 1.6 ) ) {
			out += 'M' + x.toFixed( 0 ) + ' ' + y.toFixed( 0 ) + 'q' + ( l / 4 ).toFixed( 0 ) + ' ' + ( -5 - 7 * t ).toFixed( 0 ) + ' ' + ( l / 2 ).toFixed( 0 ) + ' 0t' + ( l / 2 ).toFixed( 0 ) + ' 0';
		}
	}
	return path( out, 'line thin', 'style="stroke:var(--' + c + ')"' );
};

/* A round tree with a trunk, standing on y. */
const tree = ( x, y, r, c, shade ) => rect( x - r * 0.09, y - r * 1.2, r * 0.18, r * 1.2, 'ink' ) + circle( x, y - r * 1.6, r, c ) +
	dots( shade, ( a, b ) => Math.hypot( a - x, b - y + r * 1.6 ) < r * 0.88 ? ( a - x + b - y + r * 1.6 ) / r * 0.7 : 0, Math.min( 11, r / 5 ), [ x - r, y - r * 2.6, 2 * r, 2 * r ] );

/* A player around the hips, about 230 high, facing right. A pose lists the joints: head, shoulders, elbows, hands, knees and feet. */
const poses = {
	stand: [ 0, -128, 0, -92, -34, -56, -36, -12, 34, -56, 36, -12, -14, 48, -18, 100, 14, 48, 18, 100 ],
	kick: [ -16, -122, -10, -88, -52, -96, -90, -76, 32, -72, 62, -98, -10, 50, -28, 102, 44, 22, 94, 6 ],
	run: [ 16, -124, 9, -88, -32, -66, -12, -34, 44, -62, 58, -94, -22, 46, -68, 62, 42, 32, 36, 90 ],
	cheer: [ 0, -130, 0, -92, -42, -122, -48, -172, 42, -122, 48, -172, -22, 48, -34, 100, 22, 48, 34, 100 ],
	jump: [ 14, -130, 4, -92, -42, -86, -76, -108, 46, -84, 76, -66, -28, 38, -54, 80, 20, 44, 2, 94 ],
	reach: [ 0, -128, 0, -92, -41, -132, -32, -188, 41, -132, 30, -190, -20, 46, -46, 92, 16, 50, 20, 104 ],
	sit: [ 4, -128, 0, -92, -30, -56, -44, -8, 26, -56, 50, -28, 46, -10, 50, 46, 60, -6, 74, 50 ],
	rest: [ 4, -124, -4, -88, -34, -52, -46, 2, 30, -56, 52, -34, 40, -38, 66, 6, 58, -34, 88, 8 ],
	dive: [ 5, -110, 0, -90, -40, -126, -24, -184, 41, -122, 18, -186, -12, 50, -20, 102, 26, 42, 20, 92 ],
};
const player = ( x, y, scale, pose, { shirt = 'red', shorts = 'chalk', socks = shirt, skin = 'clay', hair = 'ink', cut = 'short', sleeves = 'short', apron = '', turn = 0, flip = false } = {} ) => {
	const p = Array.isArray( pose ) ? pose : poses[ pose ];
	const j = ( i ) => p[ i * 2 ] + ' ' + p[ i * 2 + 1 ];
	const limb = ( from, to, c, w ) => path( 'M' + from + 'L' + to, 'line', 'style="stroke:var(--' + c + ');stroke-width:' + w + '"' );
	const arm = ( a, b, side ) => limb( j( a ), j( b ), sleeves === 'long' ? shirt : skin, sleeves === 'long' ? 17 : 15 ) + ( sleeves === 'long' ? circle( p[ b * 2 ], p[ b * 2 + 1 ], 9, skin ) : '' ) + limb( ( p[ 2 ] + side * 21 ) + ' ' + ( p[ 3 ] + 6 ), j( a ), shirt, 20 );
	const leg = ( a, b, side ) => {
		const [ kx, ky, fx, fy ] = [ p[ a * 2 ], p[ a * 2 + 1 ], p[ b * 2 ], p[ b * 2 + 1 ] ];
		return limb( side * 11 + ' 4', j( a ), shorts === socks ? socks : skin, 21 ) + limb( j( a ), j( b ), socks, 17 ) + limb( side * 11 + ' 2', ( side * 11 + ( kx - side * 11 ) * 0.62 ) + ' ' + ky * 0.62, shorts, 29 ) + limb( ( fx - 3 ) + ' ' + ( fy + 5 ), ( fx + 17 ) + ' ' + ( fy + 5 ), 'ink', 13 );
	};
	const [ hx, hy, sx, sy ] = p;
	return '<g transform="translate(' + x + ' ' + y + ') rotate(' + turn + ') scale(' + ( flip ? -scale : scale ) + ' ' + scale + ')">' + arm( 2, 3, -1 ) + leg( 6, 7, -1 ) + leg( 8, 9, 1 ) +
		( cut === 'long' ? path( 'M' + ( hx - 23 ) + ' ' + hy + 'C' + ( hx - 34 ) + ' ' + ( hy + 26 ) + ' ' + ( hx - 32 ) + ' ' + ( hy + 40 ) + ' ' + ( hx - 24 ) + ' ' + ( hy + 52 ) + 'H' + ( hx + 6 ) + 'V' + hy + 'Z', hair ) : '' ) +
		path( 'M' + ( sx - 30 ) + ' ' + ( sy + 2 ) + 'Q' + sx + ' ' + ( sy - 12 ) + ' ' + ( sx + 30 ) + ' ' + ( sy + 2 ) + 'L25 6H-25Z', shirt ) +
		limb( sx + ' ' + ( sy - 8 ), ( hx + sx ) / 2 + ' ' + ( hy + 18 ), skin, 14 ) + circle( hx, hy, 21, skin ) + path( 'M' + ( hx - 22 ) + ' ' + ( hy + 2 ) + 'a22 22 0 0 1 43 -8q-20 -2 -26 -1q-6 2 -8 12z', hair ) + ( cut === 'bun' ? circle( hx - 19, hy - 17, 11, hair ) : '' ) + ( apron ? path( 'M' + ( sx - 15 ) + ' ' + ( sy + 14 ) + 'H' + ( sx + 15 ) + 'L24 34H-24Z', apron ) : '' ) + arm( 4, 5, 1 ) + '</g>';
};

/* Grass with a soft shade toward the bottom. */
const grass = ( top = 0, c = 'leaf', shade = 'sea' ) => rect( 0, top, W, H - top, c ) + dots( shade, ( x, y ) => ( y - top ) / ( H - top ) * 0.75 - 0.1 + x / 6000, 12, [ 0, top, W, H - top ] );

/* A lamp tower: a mast with a frame of lights, and its glow. */
const lights = ( x, y, s = 1, foot = H ) => dots( 'gold', ( a, b ) => 0.75 - Math.hypot( a - x, b - y ) / ( 190 * s ), 12, [ x - 200 * s, y - 200 * s, 400 * s, 400 * s ] ) + rect( x - 6 * s, y, 12 * s, foot - y, 'ink' ) + at( x, y, s, 0, rect( -62, -36, 124, 72, 'ink', 'rx="6"' ) + [ -40, 0, 40 ].map( ( a ) => circle( a, -15, 13, 'chalk' ) + circle( a, 17, 13, 'chalk' ) ).join( '' ) );

/* A cup with two handles, standing on y. */
const cup = ( x, y, s, c = 'gold', shade = 'clay' ) => at( x, y, s, 0, path( 'M-62 -186C-122 -190 -112 -98 -44 -96M62 -186C122 -190 112 -98 44 -96', 'line', 'style="stroke:var(--' + c + ');stroke-width:15"' ) + path( 'M-72 -210H72C72 -116 48 -76 16 -66V-40H-16V-66C-48 -76 -72 -116 -72 -210Z', c ) + path( 'M20 -210H72C72 -116 48 -76 16 -66V-40H4V-66C24 -90 26 -150 20 -210Z', shade ) + rect( -78, -220, 156, 16, c, 'rx="6"' ) + rect( -44, -42, 88, 18, c ) + rect( -58, -26, 116, 28, 'ink' ) );

/* Paper scraps in the air above y. */
const confetti = ( n, low, colors ) => Array.from( { length: n }, () => at( ( random() * W ).toFixed( 0 ), ( random() * low ).toFixed( 0 ), 1, ( random() * 180 ).toFixed( 0 ), rect( -7, -4, 14, 8, colors[ Math.floor( random() * colors.length ) ] ) ) ).join( '' );

/* A writer from the chest up, in the middle 600 of the box. Hair has a part behind the head and one in front. */
/* Round shapes that touch, as one path: [ x, y, radius ]. */
const puffs = ( list ) => list.map( ( [ x, y, r ] ) => 'M' + ( x - r ) + ' ' + y + 'a' + r + ' ' + r + ' 0 1 0 ' + 2 * r + ' 0a' + r + ' ' + r + ' 0 1 0 ' + -2 * r + ' 0' ).join( '' );
const strands = ( list ) => list.map( ( [ x, top, low ] ) => 'M' + ( x - 15 ) + ' ' + top + 'a15 15 0 0 1 30 0V' + low + 'a15 15 0 0 1 -30 0Z' ).join( '' );
const hairs = {
	waves: [ 'M450 88C346 88 310 160 318 236C322 284 282 316 290 372C296 416 340 440 380 428H520C560 440 604 416 610 372C618 316 578 284 582 236C590 160 554 88 450 88Z', 'M344 262C326 136 396 98 452 98C522 98 576 140 556 262C548 214 500 196 428 146C414 194 366 208 344 262Z' ],
	swept: [ '', 'M350 250C332 204 330 138 380 114C430 86 520 88 550 128C574 160 566 206 550 250C550 222 542 194 522 174C496 179 440 176 398 148C374 172 354 206 350 250Z' ],
	quiff: [ '', 'M350 244C328 200 330 138 370 122C392 76 508 70 544 110C578 134 566 200 550 244C548 214 540 192 526 176C480 188 424 180 392 158C388 186 362 206 350 244Z' ],
	wavy: [ '', 'M350 248C336 214 330 176 344 152C340 120 372 96 402 104C420 78 462 74 484 92C514 78 550 98 554 130C574 152 568 212 550 248C550 216 542 194 522 176C504 188 484 184 468 168C450 184 422 184 404 166C392 188 362 206 350 248Z' ],
	bob: [ 'M450 88C342 88 316 158 316 240V322C316 350 346 354 372 346H528C554 354 584 350 584 322V240C584 158 558 88 450 88Z', 'M344 250C334 132 396 98 450 98C504 98 566 132 556 250C552 230 549 216 545 204C500 216 400 216 355 204C351 216 348 230 344 250Z' ],
	pixie: [ '', 'M350 244C322 200 326 138 368 114C392 74 484 64 540 96C586 122 582 178 554 218C552 200 542 188 522 172C500 206 440 222 382 194C370 206 358 222 350 244Z' ],
	afro: [ 'M450 58C338 54 282 132 292 222C298 276 326 300 356 292H544C574 300 602 276 608 222C618 132 562 54 450 58Z', 'M344 252C340 186 376 150 450 148C524 150 560 186 556 252C574 150 536 92 450 90C364 92 326 150 344 252Z' ],
	curls: [ puffs( [ [ 450, 190, 130 ], [ 330, 152, 44 ], [ 374, 106, 44 ], [ 430, 84, 44 ], [ 490, 86, 44 ], [ 538, 112, 44 ], [ 572, 158, 44 ], [ 588, 214, 44 ], [ 592, 272, 44 ], [ 584, 328, 44 ], [ 556, 374, 38 ], [ 312, 214, 44 ], [ 308, 272, 44 ], [ 316, 328, 44 ], [ 344, 374, 38 ], [ 396, 330, 60 ], [ 504, 330, 60 ] ] ), puffs( [ [ 366, 158, 30 ], [ 404, 138, 30 ], [ 446, 130, 30 ], [ 490, 134, 30 ], [ 530, 154, 30 ], [ 352, 196, 20 ], [ 548, 194, 20 ] ] ) ],
	locs: [ strands( [ [ 326, 170, 330 ], [ 350, 130, 372 ], [ 374, 110, 380 ], [ 526, 110, 380 ], [ 550, 130, 372 ], [ 574, 170, 330 ] ] ), 'M346 250C328 128 392 96 450 96C508 96 572 128 554 250C548 200 520 168 450 160C380 168 352 200 346 250Z' ],
	cropped: [ '', 'M364 172C340 188 334 224 352 266H364C374 236 374 202 364 172ZM536 172C560 188 566 224 548 266H536C526 236 526 202 536 172Z' ],
};
const sleeve = path( 'M619.5 430Q712.5 490 720 640H640Q640 524 619.5 430Z', 'ink', 'opacity=".22"' );
const tops = {
	jacket: ( c, shade, shirt ) => path( 'M352 398Q450 500 548 398L560 640H340Z', shirt ) + path( 'M180 640Q190 432 356 396L450 560V640ZM720 640Q710 432 544 396L450 560V640Z', c ) + path( 'M356 396L322 470L362 484L450 560ZM544 396L578 470L538 484L450 560Z', shade ),
	zip: ( c, shade, trim ) => path( 'M180 640Q190 440 352 398H548Q710 440 720 640Z', c ) + path( 'M360 372Q450 420 540 372L556 424Q450 484 344 424Z', shade ) + path( 'M450 440V640', 'line', 'style="stroke:var(--' + trim + ');stroke-width:12"' ),
	roll: ( c, shade ) => path( 'M180 640Q190 440 352 400Q380 392 400 386H500Q520 392 548 400Q710 440 720 640Z', c ) + sleeve + rect( 374, 354, 152, 78, c, 'rx="22"' ) + path( 'M380 412Q450 446 520 412', 'line', 'style="stroke:var(--' + shade + ');stroke-width:9"' ),
	shirt: ( c, collar, tie ) => path( 'M180 640Q190 440 352 400L450 470L548 400Q710 440 720 640Z', c ) + sleeve + path( 'M432 450H468L474 484L466 640H434L426 484Z', tie ) + path( 'M378 384L450 452L406 508L346 408ZM522 384L450 452L494 508L554 408Z', collar ),
	crew: ( c, trim ) => path( 'M180 640Q190 440 352 400Q450 500 548 400Q710 440 720 640Z', c ) + sleeve + path( 'M346 404Q450 500 554 404', 'line', 'style="stroke:var(--' + trim + ');stroke-width:20"' ),
};
const portrait = ( { skin = 'clay', hair = 'waves', color = 'ink', beard = '', stubble = false, top = [ 'jacket', 'sea', 'ink', 'chalk' ], glasses = '', earrings = '', older = false, grin = false, cap = '', moustache = '' } = {} ) => {
	const ink = ( data, w = 8, c = 'ink' ) => path( data, 'line', 'style="stroke:var(--' + c + ');stroke-width:' + w + '"' );
	const [ behind, front ] = hairs[ hair ];
	const [ kind, ...colors ] = top;
	return at( 450, 306, 1.24, 0, '<g transform="translate(-450 -254)">' + path( behind, color ) +
		path( 'M384 320V386Q380 400 350 404Q450 520 550 404Q520 400 516 386V320Z', skin ) + path( 'M384 330H516V366Q450 418 384 366Z', 'ink', 'opacity=".22"' ) + tops[ kind ]( ...colors ) +
		( [ 'waves', 'bob', 'curls' ].includes( hair ) ? '' : circle( 354, 254, 21, skin ) + circle( 546, 254, 21, skin ) + ( [ 'afro', 'locs' ].includes( hair ) ? '' : rect( 350, 206, 200, 48, skin ) ) ) + rect( 356, 128, 188, 236, skin, 'rx="92"' ) +
		( beard ? path( 'M352 236Q362 290 398 294Q450 278 502 294Q538 290 548 236V276C548 338 506 378 450 378S352 338 352 276Z', beard ) : '' ) + ( stubble ? path( 'M356 236Q364 290 398 294Q450 278 502 294Q536 290 544 236V272A92 92 0 0 1 356 272Z', 'ink', 'opacity=".3"' ) : '' ) + path( front, color ) +
		( cap ? path( 'M338 184C334 118 392 86 460 86C530 86 570 122 566 184C500 164 404 164 338 184Z', cap ) + path( 'M330 196C324 184 332 178 344 174C412 154 500 156 566 180C582 188 584 198 574 204C500 180 412 178 344 202C338 204 333 202 330 196Z', cap ) + path( 'M338 184C404 164 500 164 566 184', 'line', 'style="stroke:var(--ink);stroke-width:4;opacity:.35"' ) : '' ) +
		( older ? ink( beard ? 'M422 184Q450 177 478 184' : 'M398 296Q392 306 396 316M502 296Q508 306 504 316', 5 ) : '' ) +
		circle( 412, 246, 10.5, 'ink' ) + circle( 488, 246, 10.5, 'ink' ) + ( glasses ? '' : ink( 'M392 220Q410 210 430 218M470 218Q490 210 508 220', 9, color ) ) + ink( 'M451 252L442 284H459', 7 ) +
		( moustache ? path( 'M402 306C414 288 438 286 450 294C462 286 486 288 498 306C484 312 462 308 450 304C438 308 416 312 402 306Z', moustache ) : '' ) +
		( grin ? path( 'M412 304Q450 316 488 304Q482 342 450 342T412 304Z', 'chalk' ) + ink( 'M412 304Q450 316 488 304Q482 342 450 342T412 304Z', 6 ) : ink( 'M420 312Q450 334 482 310', 8, beard === 'ink' ? 'paper' : 'ink' ) ) +
		( glasses ? [ 410, 490 ].map( ( x ) => circle( x, 246, 32, '', 'fill="none" stroke="var(--' + glasses + ')" stroke-width="10"' ) ).join( '' ) + ink( 'M442 242Q450 236 458 242M378 240L358 234M522 240L542 234', 9, glasses ) : '' ) +
		( earrings ? [ 346, 554 ].map( ( x ) => circle( x, 298, 17, '', 'fill="none" stroke="var(--' + earrings + ')" stroke-width="9"' ) ).join( '' ) : '' ) + '</g>' );
};

/* A plain ground with a dot screen toward the corners and a disc behind the head. */
const backdrop = ( c, shade, disc ) => {
	ground( c );
	add( dots( shade, ( x, y ) => Math.hypot( x - 450, y - 300 ) / 430 - 0.18, 14 ) + circle( 450, 290, 244, disc ) );
};
