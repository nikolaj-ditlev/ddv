<?php
/**
 * Benchmark-siden - CTA-bånd. Samme visuelle komponent som "cta-banner"
 * (rød, ddv-cta-banner ddv-card--red), men med tekstforfatterens
 * Benchmark-specifikke tekst og knaplabel.
 */
return array(
	'slug'       => 'benchmark-cta',
	'title'      => __( 'Benchmark-siden – CTA-bånd', 'ddv-landing' ),
	'categories' => array( 'ddv-landing' ),
	'content'    => <<<'HTML'
<!-- wp:group {"align":"wide","className":"ddv-section","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignwide ddv-section">
<!-- wp:group {"className":"ddv-cta-banner ddv-card--red","style":{"spacing":{"padding":{"top":"4rem","bottom":"4rem","left":"2rem","right":"2rem"}}},"layout":{"type":"constrained","contentSize":"640px"}} -->
<div class="wp-block-group ddv-cta-banner ddv-card--red" style="padding-top:4rem;padding-right:2rem;padding-bottom:4rem;padding-left:2rem">
<!-- wp:paragraph {"align":"center","className":"ddv-card__eyebrow"} -->
<p class="has-text-align-center ddv-card__eyebrow">START NU</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":2,"textAlign":"center"} -->
<h2 class="wp-block-heading has-text-align-center">Et klart billede af jeres drift og af, hvor I står i branchen</h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center">Jeres tid er godt givet ud: Når I tager DDV Analysen, får I jeres tal, jeres benchmark og et solidt grundlag for næste skridt.</p>
<!-- /wp:paragraph -->
<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons">
<!-- wp:button {"backgroundColor":"ddv-dark-teal","textColor":"ddv-white","style":{"border":{"radius":"999px"}}} -->
<div class="wp-block-button"><a class="wp-block-button__link has-ddv-white-color has-ddv-dark-teal-background-color has-text-color has-background wp-element-button" style="border-radius:999px">Tag DDV Analysen</a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
HTML
	,
);
