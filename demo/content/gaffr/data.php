<?php
/**
 * What seed-gaffr.php adds to the demo, apart from the block markup.
 *
 * @package Gunnr
 */

return array(
	'liveblog' => 'gunnr-demo-live-match',
	'live'     => array(
		'slug'     => 'lakemont-athletic-port-ellery-live',
		'title'    => 'Live: Lakemont Athletic v Port Ellery',
		'author'   => 'marisol',
		'category' => 'match-reports',
		'tags'     => array( 'port ellery', 'lakemont athletic', 'live' ),
		'image'    => 'radio',
		'alt'      => 'Drawing of a red radio, with sound waves drawn as white and gold circles',
		'excerpt'  => 'First against second at Mill Reach. The champions can go six points clear. Follow it as it happens.',
	),
	'score'    => array(
		'homeScore'   => '1',
		'awayScore'   => '2',
		'status'      => "67'",
		'homeScorers' => array( array( 'text' => "Harker 41'" ) ),
		'awayScorers' => array( array( 'text' => "Venn 23'" ), array( 'text' => "Brandvold 58'" ) ),
	),
	// Minute, kind, text, whether it is pinned, and how many minutes ago it was written.
	'entries'  => array(
		array( '', 'update', 'Good afternoon from Mill Reach, where the river is higher than the visitors’ bench. The champions are three points clear. Lakemont Athletic would like that to stop.', false, 97 ),
		array( '', 'update', 'Team news: Mateus Quill is back from suspension and goes straight in for Sandoval. <strong>Lakemont are unchanged.</strong>', false, 90 ),
		array( "1'", 'kick-off', 'We are off. Lakemont are playing toward the mill in the first half.', false, 82 ),
		array( "6'", '', 'Garrity shoots from so far out that Wexley has time to change his mind about how to catch it.', false, 77 ),
		array( "14'", '', 'A corner for Lakemont, and there it is: nobody on either post. Dembinski heads it clear.', false, 69 ),
		array( "19'", 'yellow-card', 'Kerrigan, for a pull on Brandvold’s shirt that could be seen from the parking lot.', false, 64 ),
		array( "23'", 'goal', '<strong>Lakemont Athletic 0–1 Port Ellery.</strong> Venn passes right! Marsh has been making that run since August, and he cuts it back for Venn to finish.', true, 60 ),
		array( "29'", '', 'Marsh is still pointing at Venn. Venn is still laughing.', false, 54 ),
		array( "35'", '', 'Lakemont’s best spell. Pryor hits the side netting, and half the ground celebrates before the other half can explain.', false, 48 ),
		array( "41'", 'goal', '<strong>1–1.</strong> Harker, at the back post, from a corner. The question about the posts will be asked again.', true, 42 ),
		array( "45+2'", 'half-time', 'Level. The line for soup is longer than the one for coffee, which tells you about the wind.', false, 37 ),
		array( '', 'update', 'Halftime numbers: Lakemont have had 58% of the ball and one more shot. Port Ellery have had the better ones.', false, 30 ),
		array( "46'", 'kick-off', 'Back under way, no changes.', false, 21 ),
		array( "51'", '', 'Wexley, low to his left. That was going in.', false, 16 ),
		array( "58'", 'goal', '<strong>Lakemont Athletic 1–2 Port Ellery.</strong> Osterman takes the throw quickly, Brandvold rolls the defender, and you have read this report before.', true, 9 ),
		array( "60'", 'substitution', 'Solano on for Fenn as Lakemont go to three at the back.', false, 7 ),
		array( "62'", 'yellow-card', 'Ahlgren stops a break near halfway and does not argue.', false, 5 ),
		array( "64'", 'substitution', 'Hartigan for Marsh, who gets a hand from Venn and a look that says dinner.', false, 3 ),
		array( "66'", 'red-card', 'Kerrigan again, late on Venn, and that is a second yellow. <strong>Lakemont are down to ten.</strong>', true, 1 ),
		array( "67'", '', 'Rosa Whitfield is rearranging her defense with a water bottle and two cones.', false, 0 ),
	),
);
