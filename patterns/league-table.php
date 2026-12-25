<?php
/**
 * Title: League Table
 * Slug: gunnr/league-table
 * Categories: gunnr-match-day, text
 * Keywords: table, standings, league, ranking, points
 * Viewport width: 1280
 * Description: Standings with rank, results, goal difference and points. The first row is the leader.
 *
 * @package Gunnr
 * @since Gunnr 1.0.0
 */

?>
<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide"><!-- wp:group {"align":"wide","className":"gunnr-head","style":{"spacing":{"blockGap":"0.5rem 1.5rem"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide gunnr-head"><!-- wp:heading {"className":"is-style-section"} -->
<h2 class="wp-block-heading is-style-section"><?php esc_html_e( 'League table', 'gunnr' ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:table {"hasFixedLayout":false,"className":"is-style-league"} -->
<figure class="wp-block-table is-style-league"><table><thead><tr><th><?php esc_html_e( 'Rank', 'gunnr' ); ?></th><th><?php esc_html_e( 'Club', 'gunnr' ); ?></th><th><?php esc_html_e( 'P', 'gunnr' ); ?></th><th><?php esc_html_e( 'W', 'gunnr' ); ?></th><th><?php esc_html_e( 'D', 'gunnr' ); ?></th><th><?php esc_html_e( 'L', 'gunnr' ); ?></th><th><?php esc_html_e( 'GD', 'gunnr' ); ?></th><th><?php esc_html_e( 'Pts', 'gunnr' ); ?></th></tr></thead><tbody><tr><td>1</td><td><?php esc_html_e( 'Port Ellery', 'gunnr' ); ?></td><td>17</td><td>11</td><td>4</td><td>2</td><td>+18</td><td>37</td></tr><tr><td>2</td><td><?php esc_html_e( 'Lakemont Athletic', 'gunnr' ); ?></td><td>17</td><td>10</td><td>4</td><td>3</td><td>+15</td><td>34</td></tr><tr><td>3</td><td><?php esc_html_e( 'Fort Adeline', 'gunnr' ); ?></td><td>17</td><td>10</td><td>2</td><td>5</td><td>+11</td><td>32</td></tr><tr><td>4</td><td><?php esc_html_e( 'Bell River', 'gunnr' ); ?></td><td>17</td><td>7</td><td>5</td><td>5</td><td>+6</td><td>26</td></tr><tr><td>5</td><td><?php esc_html_e( 'Quarry Town', 'gunnr' ); ?></td><td>17</td><td>6</td><td>5</td><td>6</td><td>+2</td><td>23</td></tr><tr><td>6</td><td><?php esc_html_e( 'Three Pines', 'gunnr' ); ?></td><td>17</td><td>4</td><td>6</td><td>7</td><td>−3</td><td>18</td></tr><tr><td>7</td><td><?php esc_html_e( 'Saltmarsh', 'gunnr' ); ?></td><td>17</td><td>3</td><td>4</td><td>10</td><td>−14</td><td>13</td></tr><tr><td>8</td><td><?php esc_html_e( 'Ashgrove', 'gunnr' ); ?></td><td>17</td><td>1</td><td>2</td><td>14</td><td>−35</td><td>5</td></tr></tbody></table><figcaption class="wp-element-caption"><?php esc_html_e( 'P played, W won, D drawn, L lost, GD goal difference, Pts points. After matchday 17.', 'gunnr' ); ?></figcaption></figure>
<!-- /wp:table --></div>
<!-- /wp:group -->
