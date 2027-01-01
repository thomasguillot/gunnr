<?php
/**
 * What seed-gaffr.php adds to the demo, apart from the block markup.
 *
 * @package Gunnr
 */

return array(
	// Pages that the footer lists too.
	'footer'  => array( 'fixtures', 'league-table' ),
	// The table before matchday 18: played, won, drawn, lost, goals for, goals against and points.
	'league'  => array(
		'slug'  => 'seaboard-league',
		'title' => 'Seaboard League',
		'round' => 18,
		'teams' => array(
			'port-ellery'       => array( 'Port Ellery', 17, 11, 4, 2, 36, 18, 37 ),
			'lakemont-athletic' => array( 'Lakemont Athletic', 17, 10, 4, 3, 30, 15, 34 ),
			'fort-adeline'      => array( 'Fort Adeline', 17, 10, 2, 5, 31, 20, 32 ),
			'bell-river'        => array( 'Bell River', 17, 7, 5, 5, 24, 18, 26 ),
			'quarry-town'       => array( 'Quarry Town', 17, 6, 5, 6, 22, 20, 23 ),
			'three-pines'       => array( 'Three Pines', 17, 4, 6, 7, 17, 20, 18 ),
			'saltmarsh'         => array( 'Saltmarsh', 17, 3, 4, 10, 13, 27, 13 ),
			'ashgrove'          => array( 'Ashgrove', 17, 1, 2, 14, 8, 43, 5 ),
		),
		// Name, first place and last place.
		'zones' => array(
			array( 'Champions', 1, 1 ),
			array( 'Coast Cup', 2, 3 ),
			array( 'Relegation', 7, 8 ),
		),
	),
	// Matches without a live blog: home team, away team, how many minutes ago it kicked off, and what has happened.
	'typed'   => array(
		array(
			'fort-adeline',
			'bell-river',
			82,
			array(
				'status' => 'live',
				'home'   => array( 'score' => 1 ),
				'away'   => array( 'score' => 0 ),
			),
		),
		array(
			'three-pines',
			'ashgrove',
			82,
			array(
				'status' => 'postponed',
				'note'   => 'Flooded field. New date to come.',
			),
		),
	),
	// Matches with a live blog. Each kicked off so many minutes ago, and its story is some minutes older.
	'matches' => array(
		'live-tabs'  => array(
			'slug'     => 'saltmarsh-quarry-town-as-it-happened',
			'title'    => 'Saltmarsh 1–1 Quarry Town, as it happened',
			'author'   => 'wes',
			'category' => 'match-reports',
			'tags'     => array( 'saltmarsh', 'seaboard league' ),
			'image'    => 'penalty-save',
			'excerpt'  => 'A point each, a goal off the wind, and a field that the river wanted back.',
			'liveblog' => 'gunnr-demo-tabs-match',
			'status'   => 'ended',
			'kickoff'  => 232,
			'posted'   => 250,
			// Minute, kind, text, whether it is pinned, how many minutes ago it was written, team, player and the player who goes off.
			'entries'  => array(
				array( '', 'update', 'It is raining sideways at Reed Lane, and the field is where the river would like to be.', false, 245 ),
				array( "1'", 'kick-off', 'We are off. Quarry Town have the wind.', false, 231 ),
				array( "11'", '', 'Hovask hits a corner that the wind takes behind the goal. Nobody blames him.', false, 221 ),
				array( "24'", 'goal', '<strong>Saltmarsh 0–1 Quarry Town.</strong> Tilmarsk comes out, thinks again, and Fennarrow rolls it past him.', true, 208, 'away', 'Fennarrow' ),
				array( "36'", 'yellow-card', 'Brisk is late on Corvandle, and slides a long way after it.', false, 196, 'home', 'Brisk' ),
				array( "45+1'", 'half-time', 'Dry socks for everyone.', false, 186 ),
				array( "46'", 'kick-off', 'Saltmarsh have the wind now.', false, 170 ),
				array( "51'", 'goal', '<strong>1–1.</strong> Bramsett crosses, the wind does the rest, and Sorvick is there.', true, 165, 'home', 'Sorvick' ),
				array( "60'", 'substitution', 'Fresh legs in the middle.', false, 156, 'home', 'Dornvay', 'Brisk' ),
				array( "66'", '', 'Garnold holds on to one at the second attempt. The ball is like soap.', false, 150 ),
				array( "78'", 'substitution', 'Yarrowby has run through more water than anybody, and gets a blanket.', false, 138, 'away', 'Penhale', 'Yarrowby' ),
				array( "89'", '', 'Wick is through, and then the ball is in a puddle and he is not.', false, 127 ),
				array( "90+3'", 'full-time', 'A point each. Saltmarsh are four from safety, and Quarry Town are six without defeat.', false, 123 ),
			),
		),
		'live-match' => array(
			'slug'     => 'lakemont-athletic-port-ellery-live',
			'title'    => 'Live: Lakemont Athletic v Port Ellery',
			'author'   => 'marisol',
			'category' => 'match-reports',
			'tags'     => array( 'port ellery', 'lakemont athletic', 'live' ),
			'image'    => 'radio',
			'alt'      => 'Photo-style picture of a microphone with a red foam windshield on a frosty press desk, with a soccer field and floodlights blurred behind it',
			'excerpt'  => 'First against second at Mill Reach. The champions can go six points clear of Lakemont. Follow it as it happens.',
			'liveblog' => 'gunnr-demo-live-match',
			'status'   => 'live',
			'kickoff'  => 82,
			'posted'   => 100,
			'entries'  => array(
				array( '', 'update', 'Good afternoon from Mill Reach, where the river is higher than the visitors’ bench. The champions are three points clear. Lakemont Athletic would like that to stop.', false, 97 ),
				array( '', 'update', 'Team news: Mateus Quelm is back from suspension and goes straight in for Sandreck. <strong>Lakemont are unchanged.</strong>', false, 90 ),
				array( "1'", 'kick-off', 'We are off. Lakemont are playing toward the mill in the first half.', false, 82 ),
				array( "6'", '', 'Galmorrow shoots from so far out that Wexley has time to change his mind about how to catch it.', false, 77 ),
				array( "14'", '', 'A corner for Lakemont, and there it is: nobody on either post. Dembinski heads it clear.', false, 69 ),
				array( "19'", 'yellow-card', 'Osei-Hart, for a pull on Brandvold’s shirt that could be seen from the parking lot.', false, 64, 'home', 'Osei-Hart' ),
				array( "23'", 'goal', '<strong>Lakemont Athletic 0–1 Port Ellery.</strong> Venn passes right! Morvy has been making that run since August, and his low cross goes in off Molina-Tate.', true, 60, 'away', 'Molina-Tate (og)' ),
				array( "29'", '', 'Morvy is still pointing at Venn. Venn is still laughing. Molina-Tate is not.', false, 54 ),
				array( "35'", '', 'Lakemont’s best spell. Prindow hits the side netting, and half the ground celebrates before the other half can explain.', false, 48 ),
				array( "41'", 'goal', '<strong>1–1.</strong> Kerrowby, the captain, at the back post, from a corner. The question about the posts will be asked again.', true, 42, 'home', 'Kerrowby' ),
				array( "45+2'", 'half-time', 'Level. The line for soup is longer than the one for coffee, which tells you about the wind.', false, 37 ),
				array( '', 'update', 'Halftime numbers: Lakemont have had 58% of the ball and one more shot. Port Ellery have had the better ones.', false, 30 ),
				array( "46'", 'kick-off', 'Back under way, no changes.', false, 21 ),
				array( "51'", '', 'Wexley, low to his left. That was going in.', false, 16 ),
				array( "58'", 'goal', '<strong>Lakemont Athletic 1–2 Port Ellery.</strong> Osterman takes the throw quickly, Brandvold rolls the defender, and you have read this report before.', true, 9, 'away', 'Brandvold' ),
				array( "60'", 'substitution', 'A defender for a midfielder, and Lakemont go to three at the back.', false, 7, 'home', 'Solbrisk', 'Fenwold' ),
				array( "62'", 'yellow-card', 'Ahldane stops a break near halfway and does not argue.', false, 5, 'away', 'Ahldane' ),
				array( "64'", 'substitution', 'Morvy gets a hand from Venn and a look that says dinner.', false, 3, 'away', 'Hartmoss', 'Morvy' ),
				array( "65'", 'review', 'Kerrowby catches Venn late. The referee is asked to come and look at the screen. He looks for a long time.', false, 2 ),
				array( "66'", 'red-card', 'Kerrowby, studs up on Venn, and it is a straight red. The equalizer and the early shower, 25 minutes apart. <strong>Lakemont are down to ten.</strong>', true, 1, 'home', 'Kerrowby' ),
				array( "67'", '', 'Rosa Whitfield is rearranging her defense with a water bottle and two cones.', false, 0 ),
			),
		),
	),
);
