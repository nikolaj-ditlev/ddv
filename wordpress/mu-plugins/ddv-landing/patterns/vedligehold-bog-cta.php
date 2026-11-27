<?php
/**
 * Vedligehold (bogen) – Netværks-CTA ("Skal du med i et stærkt netværk?").
 */
return array(
	'slug'       => 'vedligehold-bog-cta',
	'title'      => __( 'Vedligehold (bogen) – Netværks-CTA', 'ddv-landing' ),
	'categories' => array( 'ddv-landing' ),
	'content'    => <<<'HTML'
<!-- wp:group {"align":"wide","className":"ddv-section ddv-vedligehold-section"} -->
<div class="wp-block-group alignwide ddv-section ddv-vedligehold-section">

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
<!-- wp:button {"backgroundColor":"ddv-dark-teal","textColor":"ddv-white","style":{"border":{"radius":"999px"}}} -->
<div class="wp-block-button"><a class="wp-block-button__link has-ddv-white-color has-ddv-dark-teal-background-color has-text-color has-background wp-element-button" style="border-radius:999px" href="/om-ddv/">Læs mere om DDV</a></div>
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
