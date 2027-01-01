<?php
/**
 * What seed-gaffr.php adds to the demo, apart from the block markup.
 *
 * @package Gunnr
 */

return array(
	'liveblog' => 'gunnr-demo-live-match',
	// Pages that the footer lists too.
	'footer'   => array( 'fixtures', 'league-table' ),
	'live'     => array(
		'slug'     => 'lakemont-athletic-port-ellery-live',
		'title'    => 'Live: Lakemont Athletic v Port Ellery',
		'author'   => 'marisol',
		'category' => 'match-reports',
		'tags'     => array( 'port ellery', 'lakemont athletic', 'live' ),
		'image'    => 'radio',
		'alt'      => 'Photo-style picture of a microphone with a red foam windshield on a frosty press desk, with a soccer field and floodlights blurred behind it',
		'excerpt'  => 'First against second at Mill Reach. The champions can go six points clear. Follow it as it happens.',
	),
	// Minute, kind, text, whether it is pinned, how many minutes ago it was written, team, player and the player who goes off.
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
);
