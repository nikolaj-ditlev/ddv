<?php
/**
 * Vedligehold (bogen) – Netværks-CTA ("Skal du med i et stærkt netværk?").
 */
return array(
	'slug'       => 'vedligehold-bog-cta',
	'title'      => __( 'Vedligehold (bogen) – Netværks-CTA', 'ddv-landing' ),
	'categories' => array( 'ddv-landing' ),
	'content'    => <<<'HTML'
<!-- wp:group {"align":"wide","className":"ddv-section"} -->
<div class="wp-block-group alignwide ddv-section">

<!-- wp:group {"layout":{"type":"constrained","contentSize":"640px"}} -->
<div class="wp-block-group">

<!-- wp:heading {"level":2,"textAlign":"center"} -->
<h2 class="wp-block-heading has-text-align-center">Skal du med i et stærkt netværk?</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center">Vores vision er at være Danmarks primære omdrejningspunkt til optimering af drift gennem vedligehold. Det arbejder vi løbende på at blive ved med at iværksætte mange slags arrangementer og udvikle medlemmernes viden.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons">
<!-- wp:button {"className":"is-style-outline ddv-btn-outline-petrol"} -->
<div class="wp-block-button is-style-outline ddv-btn-outline-petrol"><a class="wp-block-button__link wp-element-button" href="/om-ddv/">Læs mere om DDV</a></div>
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
