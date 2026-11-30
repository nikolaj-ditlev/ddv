<?php
/**
 * Vedligehold (bogen) – Hero. Opdateret til at matche det reviderede
 * Figma-design (node 5171:842): kun eyebrow + titel + undertekst, ingen
 * knapper og intet bogomslag i selve heroen (bogomslaget sidder nu i
 * introsektionen i stedet, se vedligehold-bog-intro.php).
 */
return array(
	'slug'       => 'vedligehold-bog-hero',
	'title'      => __( 'Vedligehold (bogen) – Hero', 'ddv-landing' ),
	'categories' => array( 'ddv-landing' ),
	'content'    => <<<'HTML'
<!-- wp:group {"align":"wide","className":"ddv-section ddv-vedligehold-hero","textColor":"ddv-white"} -->
<div class="wp-block-group alignwide ddv-section ddv-vedligehold-hero has-ddv-white-color has-text-color">

<!-- wp:paragraph {"className":"ddv-eyebrow ddv-eyebrow--solid"} -->
<p class="ddv-eyebrow ddv-eyebrow--solid">6. UDGAVE</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"fontSize":"x-large"} -->
<h1 class="wp-block-heading has-x-large-font-size">VEDLIGEHOLD – ASSET MAINTENANCE MANAGEMENT</h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"ddv-vedligehold-edition"} -->
<p class="ddv-vedligehold-edition">6. udgave fra Den Danske Vedligeholdsforening</p>
<!-- /wp:paragraph -->

<!-- wp:shortcode -->
[ddv_scroll_indicator color="white"]
<!-- /wp:shortcode -->

</div>
<!-- /wp:group -->
HTML
	,
);
