/*
 * Things for sale, each drawn in a field of 400 by 400 in the middle of a square picture.
 * Lists crop it to 4:5 or 3:2, so nothing but the ground is outside the field.
 *
 * Every thing has four colors: --m is the thing itself, --n the second color, --l its lines,
 * and --d the disc and the dots behind it on the ground --f.
 */
const SIDE = 520;
root.setAttribute(
	'viewBox',
	200 - SIDE / 2 + ' ' + ( 200 - SIDE / 2 ) + ' ' + SIDE + ' ' + SIDE
);

const ways = {
	gold: [ 'gold', 'honey', 'red', 'chalk', 'ink' ],
	sea: [ 'sea', 'tide', 'red', 'chalk', 'night' ],
	red: [ 'red', 'ember', 'chalk', 'sea', 'ink' ],
	sky: [ 'sky', 'frost', 'sea', 'gold', 'night' ],
};

const things = {
	shirt: '<path d="M146 92 L112 106 L58 164 L98 206 L122 184 V318 Q200 328 278 318 V184 L302 206 L342 164 L288 106 L254 92 Q200 128 146 92Z" style="fill:var(--m)"/><rect x="122" y="196" width="156" height="26" style="fill:var(--n)"/><path d="M146 92 Q200 128 254 92 L244 88 Q200 114 156 88Z" style="fill:var(--n)"/><path d="M70 151 L110 193" style="fill:none;stroke:var(--n);stroke-width:11;stroke-linecap:round;stroke-linejoin:round"/><path d="M330 151 L290 193" style="fill:none;stroke:var(--n);stroke-width:11;stroke-linecap:round;stroke-linejoin:round"/><path d="M122 184 L130 158 M278 184 L270 158" style="fill:none;stroke:var(--l);stroke-width:4;stroke-linecap:round;stroke-linejoin:round" opacity=".45"/>',
	sash: '<path d="M146 92 L112 106 L58 164 L98 206 L122 184 V318 Q200 328 278 318 V184 L302 206 L342 164 L288 106 L254 92 Q200 128 146 92Z" style="fill:var(--m)"/><path d="M122 262 L254 100 L280 118 L122 312Z" style="fill:var(--n)"/><path d="M146 92 Q200 128 254 92 L244 88 Q200 114 156 88Z" style="fill:var(--n)"/><path d="M70 151 L110 193" style="fill:none;stroke:var(--n);stroke-width:11;stroke-linecap:round;stroke-linejoin:round"/><path d="M330 151 L290 193" style="fill:none;stroke:var(--n);stroke-width:11;stroke-linecap:round;stroke-linejoin:round"/><path d="M122 184 L130 158 M278 184 L270 158" style="fill:none;stroke:var(--l);stroke-width:4;stroke-linecap:round;stroke-linejoin:round" opacity=".45"/>',
	retro: '<path d="M146 92 L112 106 L58 164 L98 206 L122 184 V318 Q200 328 278 318 V184 L302 206 L342 164 L288 106 L254 92 Q200 128 146 92Z" style="fill:var(--m)"/><path d="M148 110V320M174 114V323M226 114V323M252 110V320M200 118V324" style="fill:none;stroke:var(--n);stroke-width:11;stroke-linecap:round;stroke-linejoin:round"/><path d="M146 92 Q200 128 254 92 L244 88 Q200 114 156 88Z" style="fill:var(--n)"/><path d="M70 151 L110 193" style="fill:none;stroke:var(--n);stroke-width:11;stroke-linecap:round;stroke-linejoin:round"/><path d="M330 151 L290 193" style="fill:none;stroke:var(--n);stroke-width:11;stroke-linecap:round;stroke-linejoin:round"/><path d="M122 184 L130 158 M278 184 L270 158" style="fill:none;stroke:var(--l);stroke-width:4;stroke-linecap:round;stroke-linejoin:round" opacity=".45"/>',
	keeper: '<path d="M148 88 L112 104 L60 296 L96 308 L124 206 V320 Q200 330 276 320 V206 L304 308 L340 296 L288 104 L252 88 Q200 122 148 88Z" style="fill:var(--m)"/><path d="M148 88 Q200 122 252 88 L242 84 Q200 108 158 84Z" style="fill:var(--n)"/><path d="M66 274 L102 286 M334 274 L298 286" style="fill:none;stroke:var(--n);stroke-width:14;stroke-linecap:round;stroke-linejoin:round"/><path d="M124 150 H276 L276 176 H124Z" style="fill:var(--n)"/>',
	jacket: '<path d="M150 104 L110 120 L62 318 L102 326 L122 230 V344 Q200 352 278 344 V230 L298 326 L338 318 L290 120 L250 104Z" style="fill:var(--m)"/><path d="M150 104 Q148 56 200 54 Q252 56 250 104 Q200 132 150 104Z" style="fill:var(--n)"/><path d="M168 98 Q168 74 200 72 Q232 74 232 98 Q200 114 168 98Z" style="fill:var(--l)"/><path d="M200 118 V346" style="fill:none;stroke:var(--l);stroke-width:5;stroke-linecap:round;stroke-linejoin:round"/><path d="M146 268 L172 256 M254 268 L228 256" style="fill:none;stroke:var(--n);stroke-width:8;stroke-linecap:round;stroke-linejoin:round"/>',
	scarf: '<path d="M124 96 Q200 40 276 96 L262 136 Q200 92 138 136Z" style="fill:var(--m)"/><path d="M128 92 H184 V316 H128Z" style="fill:var(--m)"/><path d="M216 92 H272 V286 H216Z" style="fill:var(--m)"/><path d="M128 132h56v20h-56zM128 172h56v20h-56zM128 268h56v20h-56zM216 132h56v20h-56zM216 238h56v20h-56z" style="fill:var(--n)"/><path d="M134 318v24M148 318v24M162 318v24M178 318v24M222 288v24M236 288v24M250 288v24M266 288v24" style="fill:none;stroke:var(--n);stroke-width:6;stroke-linecap:round;stroke-linejoin:round"/>',
	cap: '<path d="M98 232 Q96 122 196 118 Q292 118 296 232 Q196 206 98 232Z" style="fill:var(--m)"/><path d="M98 232 Q196 200 296 232 Q366 244 352 272 Q230 240 104 262Z" style="fill:var(--n)"/><path d="M196 118 Q166 164 164 218 M196 118 Q228 164 230 218" style="fill:none;stroke:var(--l);stroke-width:4;stroke-linecap:round;stroke-linejoin:round" opacity=".45"/><circle cx="196" cy="118" r="9" style="fill:var(--n)"/>',
	beanie: '<circle cx="200" cy="92" r="28" style="fill:var(--n)"/><path d="M108 246 Q100 112 200 110 Q300 112 292 246Z" style="fill:var(--m)"/><path d="M112 176 Q200 158 288 176 L291 204 Q200 186 109 204Z" style="fill:var(--n)"/><rect x="94" y="238" width="212" height="58" rx="14" style="fill:var(--m)"/><path d="M122 246v42M148 246v42M174 246v42M200 246v42M226 246v42M252 246v42M278 246v42" style="fill:none;stroke:var(--l);stroke-width:4;stroke-linecap:round;stroke-linejoin:round" opacity=".45"/>',
	socks: '<path d="M110 84 H178 V232 Q180 262 156 282 L120 314 Q92 330 76 308 Q64 286 90 268 L110 248Z" style="fill:var(--m)"/><path d="M222 84 H290 V248 L310 268 Q336 286 324 308 Q308 330 280 314 L244 282 Q220 262 222 232Z" style="fill:var(--m)"/><path d="M110 84h68v18h-68zM110 118h68v18h-68zM222 84h68v18h-68zM222 118h68v18h-68z" style="fill:var(--n)"/>',
	gloves: '<path d="M92 306 V210 L62 176 Q56 158 74 156 L96 172 V112 Q98 98 110 98 Q122 98 123 112 V92 Q125 78 137 78 Q149 78 150 92 V104 Q152 92 163 93 Q174 94 174 108 V130 Q176 120 184 122 Q194 124 193 138 V306Z" style="fill:var(--m)"/><path d="M308 306 V210 L338 176 Q344 158 326 156 L304 172 V112 Q302 98 290 98 Q278 98 277 112 V92 Q275 78 263 78 Q251 78 250 92 V104 Q248 92 237 93 Q226 94 226 108 V130 Q224 120 216 122 Q207 124 207 138 V306Z" style="fill:var(--m)"/><path d="M90 262h104v30H90zM206 262h104v30H206z" style="fill:var(--n)"/>',
	mug: '<path d="M262 156 H290 Q330 160 328 206 Q326 252 284 254 H262" style="fill:none;stroke:var(--m);stroke-width:20;stroke-linecap:round;stroke-linejoin:round"/><path d="M104 130 H268 V290 Q266 314 242 316 H130 Q106 314 104 290Z" style="fill:var(--m)"/><path d="M104 196h164v46H104z" style="fill:var(--n)"/><path d="M150 108 Q138 90 150 74 T150 44 M196 108 Q184 90 196 74 T196 44" style="fill:none;stroke:var(--n);stroke-width:7;stroke-linecap:round;stroke-linejoin:round"/>',
	flask: '<rect x="142" y="112" width="116" height="222" rx="20" style="fill:var(--m)"/><path d="M152 60 H248 V112 H152Z" style="fill:var(--n)"/><path d="M142 196h116v34H142z" style="fill:var(--n)"/><path d="M152 78h96M152 94h96" style="fill:none;stroke:var(--l);stroke-width:4;stroke-linecap:round;stroke-linejoin:round" opacity=".45"/>',
	tote: '<path d="M152 164 Q152 66 200 66 Q248 66 248 164" style="fill:none;stroke:var(--n);stroke-width:13;stroke-linecap:round;stroke-linejoin:round"/><path d="M104 150 H296 L308 336 H92Z" style="fill:var(--m)"/><circle cx="200" cy="244" r="48" style="fill:var(--n)"/><path d="M200 196v96M152 244h96M166 210l68 68M234 210l-68 68" style="fill:none;stroke:var(--m);stroke-width:7;stroke-linecap:round;stroke-linejoin:round"/>',
	pin: '<circle cx="200" cy="200" r="98" style="fill:var(--n)"/><circle cx="200" cy="200" r="80" style="fill:var(--m)"/><path d="M200 136v128M136 200h128M155 155l90 90M245 155l-90 90" style="fill:none;stroke:var(--n);stroke-width:9;stroke-linecap:round;stroke-linejoin:round"/><circle cx="200" cy="200" r="20" style="fill:var(--n)"/>',
	pennant:
		'<path d="M112 70 V340" style="fill:none;stroke:var(--l);stroke-width:12;stroke-linecap:round;stroke-linejoin:round"/><path d="M118 90 L336 160 L118 230Z" style="fill:var(--m)"/><path d="M118 90 L156 102 V218 L118 230Z" style="fill:var(--n)"/>',
	ball: '<circle cx="200" cy="200" r="112" style="fill:var(--n)"/><path d="M200 156 L242 187 L226 236 H174 L158 187Z" style="fill:var(--l)"/><path d="M200 88 V156 M242 187 L306 166 M226 236 L266 290 M174 236 L134 290 M158 187 L94 166" style="fill:none;stroke:var(--l);stroke-width:6;stroke-linecap:round;stroke-linejoin:round"/><path d="M172 92 Q200 110 228 92 Q216 88 200 88 Q184 88 172 92ZM310 178 Q290 190 294 224 L308 226 Q314 200 310 178ZM90 178 Q110 190 106 224 L92 226 Q86 200 90 178ZM256 298 Q240 284 268 272 L282 276 Q272 290 256 298ZM144 298 Q160 284 132 272 L118 276 Q128 290 144 298Z" style="fill:var(--l)"/>',
	notebook:
		'<rect x="118" y="70" width="176" height="262" rx="6" style="fill:var(--m)"/><path d="M118 70h34v262h-34z" style="fill:var(--l)" opacity=".35"/><rect x="176" y="112" width="92" height="56" style="fill:var(--n)"/><path d="M276 70v262" style="fill:none;stroke:var(--n);stroke-width:8;stroke-linecap:round;stroke-linejoin:round"/><path d="M190 132h64M190 148h42" style="fill:none;stroke:var(--l);stroke-width:5;stroke-linecap:round;stroke-linejoin:round"/>',
	book: '<path d="M112 78 L126 64 H300 V322 L286 336 H112Z" style="fill:var(--l)"/><rect x="112" y="78" width="174" height="258" style="fill:var(--m)"/><path d="M112 78h22v258h-22z" style="fill:var(--n)"/><path d="M172 150h74v34q0 38-37 42q-37-4-37-42zM202 226h14v24h-14zM184 250h50v14h-50z" style="fill:var(--n)"/><path d="M172 160q-22 0-18 22t26 20M246 160q22 0 18 22t-26 20" style="fill:none;stroke:var(--n);stroke-width:8;stroke-linecap:round;stroke-linejoin:round"/><path d="M154 296h112" style="fill:none;stroke:var(--n);stroke-width:8;stroke-linecap:round;stroke-linejoin:round"/>',
	map: '<path d="M72 114 L136 88 L200 114 L264 88 L328 114 V304 L264 278 L200 304 L136 278 L72 304Z" style="fill:var(--n)"/><path d="M136 88v190M200 114v190M264 88v190" style="fill:none;stroke:var(--l);stroke-width:4;stroke-linecap:round;stroke-linejoin:round" opacity=".45"/><path d="M96 262 Q140 200 176 224 T250 172 T308 142" style="fill:none;stroke:var(--m);stroke-width:10;stroke-linecap:round;stroke-linejoin:round"/><circle cx="96" cy="262" r="13" style="fill:var(--m)"/><circle cx="308" cy="142" r="13" style="fill:var(--m)"/><circle cx="214" cy="200" r="10" style="fill:var(--l)"/>',
};
const numbered =
	'<path d="M146 92 L112 106 L58 164 L98 206 L122 184 V318 Q200 328 278 318 V184 L302 206 L342 164 L288 106 L254 92 Q200 128 146 92Z" style="fill:var(--m)"/><text x="200" y="272" text-anchor="middle" class="figure" style="fill:var(--n)">@@</text><path d="M146 92 Q200 128 254 92 L244 88 Q200 114 156 88Z" style="fill:var(--n)"/><path d="M70 151 L110 193" style="fill:none;stroke:var(--n);stroke-width:11;stroke-linecap:round;stroke-linejoin:round"/><path d="M330 151 L290 193" style="fill:none;stroke:var(--n);stroke-width:11;stroke-linecap:round;stroke-linejoin:round"/><path d="M122 184 L130 158 M278 184 L270 158" style="fill:none;stroke:var(--l);stroke-width:4;stroke-linecap:round;stroke-linejoin:round" opacity=".45"/>';

/* The dots grow with the distance from the middle. */
const screen = () => {
	let out = '';
	for (
		let row = 0, y = 200 - SIDE / 2;
		y < 200 + SIDE / 2 + 14;
		y += 14, row++
	) {
		for (
			let x = 200 - SIDE / 2 + ( row % 2 ) * 8;
			x < 200 + SIDE / 2 + 16;
			x += 16
		) {
			const r = Math.min(
				5.2,
				Math.hypot( x - 200, y - 200 ) * 0.0145 - 0.9
			);
			out +=
				'M' +
				( x - r ).toFixed( 1 ) +
				' ' +
				y +
				'a' +
				r.toFixed( 1 ) +
				' ' +
				r.toFixed( 1 ) +
				' 0 1 0 ' +
				( 2 * r ).toFixed( 1 ) +
				' 0a' +
				r.toFixed( 1 ) +
				' ' +
				r.toFixed( 1 ) +
				' 0 1 0 ' +
				( -2 * r ).toFixed( 1 ) +
				' 0';
		}
	}
	return '<path d="' + out + '" style="fill:var(--d)"/>';
};

/* A name from the list above or a number for the back of a shirt, on one of the four grounds. A closer look says how many times larger, and which point is in the middle. */
const thing = ( name, way, { scale = 1, x = 200, y = 200 } = {} ) => {
	const colors = ways[ way ]
		.map( ( color, i ) => '--' + 'fdmnl'[ i ] + ':var(--' + color + ')' )
		.join( ';' );
	const drawing =
		typeof name === 'number'
			? numbered.replace( '@@', name )
			: things[ name ];
	add(
		'<g style="' +
			colors +
			'"><rect x="-200" y="-200" width="800" height="800" style="fill:var(--f)"/><circle cx="200" cy="200" r="158" style="fill:var(--d)"/>' +
			screen() +
			'<g transform="translate(200 200) scale(' +
			scale +
			') translate(' +
			-x +
			' ' +
			-y +
			')">' +
			drawing +
			'</g></g>'
	);
};
