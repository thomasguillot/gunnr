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
const words = ( text, x, y, size, c, more = '' ) => '<text x="' + x + '" y="' + y + '" font-size="' + size + '" class="' + c + '" ' + more + '>' + text + '</text>';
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

/* A plain shirt with a number, 200 wide and 220 high around its center. */
const shirt = ( number, body, sleeve, figure ) =>
	path( 'M-60 -100 L-118 -58 L-88 -8 L-62 -28 V108 H62 V-28 L88 -8 L118 -58 L60 -100 Z', sleeve ) +
	path( 'M-60 -100 L-62 -28 V108 H62 V-28 L60 -100 H34 Q0 -66 -34 -100 Z', body ) +
	path( 'M-34 -100 Q0 -66 34 -100', 'line', 'style="stroke:var(--' + sleeve + ');stroke-width:9"' ) +
	words( number, 0, 66, 132, figure + ' numbers', 'text-anchor="middle"' );

/* A scarf: stripes along its length and a fringe at both ends. */
const scarf = ( length, width, colors ) => {
	let out = rect( -length / 2, -width / 2, length, width, colors[ 0 ] );
	const band = width * 0.62;
	for ( let x = -length / 2 + band, i = 0; x < length / 2 - band * 0.5; x += band * 1.6, i++ ) {
		out += rect( x, -width / 2, band * 0.8, width, colors[ 1 + ( i % ( colors.length - 1 ) ) ] );
	}
	for ( let y = -width / 2; y < width / 2 - 1; y += 7 ) {
		out += rect( -length / 2 - 26, y, 26, 3.5, colors[ 0 ] ) + rect( length / 2, y, 26, 3.5, colors[ 0 ] );
	}
	return out;
};

/* A whole pitch in lines, 105 by 68, drawn from its top left corner. */
const markings = ( scale, c = 'line' ) => {
	const s = ( v ) => ( v * scale ).toFixed( 1 );
	const box = ( x, y, w, h ) => 'M' + s( x ) + ' ' + s( y ) + 'h' + s( w ) + 'v' + s( h ) + 'h' + s( -w ) + 'z';
	return path( box( 0, 0, 105, 68 ) + box( 0, 13.84, 16.5, 40.32 ) + box( 88.5, 13.84, 16.5, 40.32 ) + box( 0, 24.84, 5.5, 18.32 ) + box( 99.5, 24.84, 5.5, 18.32 ) +
		'M' + s( 52.5 ) + ' 0V' + s( 68 ) + 'M' + s( 43.35 ) + ' ' + s( 34 ) + 'a' + s( 9.15 ) + ' ' + s( 9.15 ) + ' 0 1 0 ' + s( 18.3 ) + ' 0a' + s( 9.15 ) + ' ' + s( 9.15 ) + ' 0 1 0 ' + s( -18.3 ) + ' 0' +
		'M' + s( 16.5 ) + ' ' + s( 26.7 ) + 'a' + s( 9.15 ) + ' ' + s( 9.15 ) + ' 0 0 1 0 ' + s( 14.6 ) + 'M' + s( 88.5 ) + ' ' + s( 26.7 ) + 'a' + s( 9.15 ) + ' ' + s( 9.15 ) + ' 0 0 0 0 ' + s( 14.6 ), c ) +
		circle( s( 11 ), s( 34 ), s( 0.5 ), 'chalk' ) + circle( s( 94 ), s( 34 ), s( 0.5 ), 'chalk' ) + circle( s( 52.5 ), s( 34 ), s( 0.6 ), 'chalk' );
};

/* Bands of mown grass across the picture. */
const mown = ( count = 9, turn = 0 ) => {
	let out = '';
	for ( let i = 0; i < count; i += 2 ) {
		out += rect( -300 + i * 1500 / count, -300, 1500 / count, 1200, 'turf' );
	}
	return '<g transform="rotate(' + turn + ' 450 300)">' + out + '</g>';
};

const arrow = ( data, tip, turn, c = 'chalk', line = '' ) => path( data, 'line bold ' + line ) + at( tip[ 0 ], tip[ 1 ], 1, turn, poly( [ [ -26, -22 ], [ 20, 0 ], [ -26, 22 ] ], c ) );
