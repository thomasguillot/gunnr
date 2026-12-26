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
	for ( let row = 0; row < rows; row++ ) {
		const s = size * ( 1 + row * 0.18 );
		const y = top + row * size * 0.95;
		for ( let x = -s + ( row % 2 ) * s * 0.6; x < W + s; x += s * 1.15 ) {
			const c = colors[ Math.floor( random() * colors.length ) ];
			const dy = ( random() - 0.5 ) * s * 0.35;
			out += circle( x.toFixed( 0 ), ( y + dy ).toFixed( 0 ), ( s * 0.27 ).toFixed( 1 ), c ) + path( 'M' + ( x - s * 0.52 ).toFixed( 0 ) + ' ' + ( y + dy + s * 1.7 ).toFixed( 0 ) + 'v' + ( -s * 0.95 ).toFixed( 0 ) + 'q0 ' + ( -s * 0.38 ).toFixed( 0 ) + ' ' + ( s * 0.52 ).toFixed( 0 ) + ' ' + ( -s * 0.38 ).toFixed( 0 ) + 't' + ( s * 0.52 ).toFixed( 0 ) + ' ' + ( s * 0.38 ).toFixed( 0 ) + 'v' + ( s * 0.95 ).toFixed( 0 ) + 'z', c );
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
	dots( shade, ( a, b ) => Math.hypot( a - x, b - y + r * 1.6 ) < r * 0.94 ? ( a - x + b - y + r * 1.6 ) / r * 0.7 : 0, 11, [ x - r, y - r * 2.6, 2 * r, 2 * r ] );

/* A player around the hips, about 230 high, facing right. A pose lists the joints: head, shoulders, elbows, hands, knees and feet. */
const poses = {
	stand: [ 0, -128, 0, -92, -34, -56, -36, -12, 34, -56, 36, -12, -14, 48, -18, 100, 14, 48, 18, 100 ],
	kick: [ -16, -122, -10, -88, -52, -96, -90, -76, 32, -72, 62, -98, -10, 50, -28, 102, 44, 22, 94, 6 ],
	run: [ 16, -124, 9, -88, -32, -66, -12, -34, 44, -62, 58, -94, -22, 46, -68, 62, 42, 32, 36, 90 ],
	cheer: [ 0, -130, 0, -92, -42, -122, -48, -172, 42, -122, 48, -172, -22, 48, -34, 100, 22, 48, 34, 100 ],
	jump: [ 14, -130, 4, -92, -42, -86, -76, -108, 46, -84, 76, -66, -28, 38, -54, 80, 20, 44, 2, 94 ],
	reach: [ 0, -128, 0, -92, -20, -138, -26, -188, 22, -138, 20, -190, -20, 46, -46, 92, 16, 50, 20, 104 ],
	sit: [ 4, -128, 0, -92, -30, -56, -44, -8, 26, -56, 50, -28, 46, -10, 50, 46, 60, -6, 74, 50 ],
};
const player = ( x, y, scale, pose, { shirt = 'red', shorts = 'chalk', socks = shirt, skin = 'clay', hair = 'ink', turn = 0, flip = false } = {} ) => {
	const p = Array.isArray( pose ) ? pose : poses[ pose ];
	const j = ( i ) => p[ i * 2 ] + ' ' + p[ i * 2 + 1 ];
	const limb = ( from, to, c, w ) => path( 'M' + from + 'L' + to, 'line', 'style="stroke:var(--' + c + ');stroke-width:' + w + '"' );
	const arm = ( a, b, side ) => limb( j( a ), j( b ), skin, 15 ) + limb( ( p[ 2 ] + side * 21 ) + ' ' + ( p[ 3 ] + 6 ), j( a ), shirt, 20 );
	const leg = ( a, b, side ) => {
		const [ kx, ky, fx, fy ] = [ p[ a * 2 ], p[ a * 2 + 1 ], p[ b * 2 ], p[ b * 2 + 1 ] ];
		return limb( side * 11 + ' 4', j( a ), skin, 21 ) + limb( j( a ), j( b ), socks, 17 ) + limb( side * 11 + ' 2', ( side * 11 + ( kx - side * 11 ) * 0.62 ) + ' ' + ky * 0.62, shorts, 29 ) + limb( ( fx - 3 ) + ' ' + ( fy + 5 ), ( fx + 17 ) + ' ' + ( fy + 5 ), 'ink', 13 );
	};
	const [ hx, hy, sx, sy ] = p;
	return '<g transform="translate(' + x + ' ' + y + ') rotate(' + turn + ') scale(' + ( flip ? -scale : scale ) + ' ' + scale + ')">' + arm( 2, 3, -1 ) + leg( 6, 7, -1 ) + leg( 8, 9, 1 ) +
		path( 'M' + ( sx - 30 ) + ' ' + ( sy + 2 ) + 'Q' + sx + ' ' + ( sy - 12 ) + ' ' + ( sx + 30 ) + ' ' + ( sy + 2 ) + 'L25 6H-25Z', shirt ) +
		limb( sx + ' ' + ( sy - 4 ), ( hx + sx ) / 2 + ' ' + ( hy + 18 ), skin, 14 ) + circle( hx, hy, 21, skin ) + path( 'M' + ( hx - 22 ) + ' ' + ( hy + 2 ) + 'a22 22 0 0 1 43 -8q-20 -2 -26 -1q-6 2 -8 12z', hair ) + arm( 4, 5, 1 ) + '</g>';
};

/* Grass with a soft shade toward the bottom. */
const grass = ( top = 0, c = 'leaf', shade = 'sea' ) => rect( 0, top, W, H - top, c ) + dots( shade, ( x, y ) => ( y - top ) / ( H - top ) * 0.75 - 0.1 + x / 6000, 12, [ 0, top, W, H - top ] );

/* A lamp tower: a mast with a frame of lights, and its glow. */
const lights = ( x, y, s = 1, foot = H ) => dots( 'gold', ( a, b ) => 0.75 - Math.hypot( a - x, b - y ) / ( 190 * s ), 12, [ x - 200 * s, y - 200 * s, 400 * s, 400 * s ] ) + rect( x - 6 * s, y, 12 * s, foot - y, 'ink' ) + at( x, y, s, 0, rect( -62, -36, 124, 72, 'ink', 'rx="6"' ) + [ -40, 0, 40 ].map( ( a ) => circle( a, -15, 13, 'chalk' ) + circle( a, 17, 13, 'chalk' ) ).join( '' ) );

/* A cup with two handles, standing on y. */
const cup = ( x, y, s, c = 'gold', shade = 'clay' ) => at( x, y, s, 0, path( 'M-62 -186C-122 -190 -112 -98 -44 -96M62 -186C122 -190 112 -98 44 -96', 'line', 'style="stroke:var(--' + c + ');stroke-width:15"' ) + path( 'M-72 -210H72C72 -116 48 -76 16 -66V-40H-16V-66C-48 -76 -72 -116 -72 -210Z', c ) + path( 'M20 -210H72C72 -116 48 -76 16 -66V-40H4V-66C24 -90 26 -150 20 -210Z', shade ) + rect( -78, -220, 156, 16, c, 'rx="6"' ) + rect( -44, -42, 88, 18, c ) + rect( -58, -26, 116, 28, 'ink' ) );

/* Paper scraps in the air above y. */
const confetti = ( n, low, colors ) => Array.from( { length: n }, () => at( ( random() * W ).toFixed( 0 ), ( random() * low ).toFixed( 0 ), 1, ( random() * 180 ).toFixed( 0 ), rect( -7, -4, 14, 8, colors[ Math.floor( random() * colors.length ) ] ) ) ).join( '' );
