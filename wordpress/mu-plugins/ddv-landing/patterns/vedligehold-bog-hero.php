<?php
/**
 * Vedligehold (bogen) – Hero. Baseret på vedligehold.nu, genbygget med DDV's
 * egne komponenter/klasser. Bogomslaget (vedligehold-bog-forside.jpg) skal
 * uploades til wp-content/uploads af jer - se GUIDE.md.
 */
return array(
	'slug'       => 'vedligehold-bog-hero',
	'title'      => __( 'Vedligehold (bogen) – Hero', 'ddv-landing' ),
	'categories' => array( 'ddv-landing' ),
	'content'    => <<<'HTML'
<!-- wp:group {"align":"wide","className":"ddv-section ddv-vedligehold-hero"} -->
<div class="wp-block-group alignwide ddv-section ddv-vedligehold-hero">

<!-- wp:columns {"verticalAlignment":"center","className":"ddv-vedligehold-hero-row"} -->
<div class="wp-block-columns are-vertically-aligned-center ddv-vedligehold-hero-row">

<!-- wp:column {"verticalAlignment":"center","className":"ddv-vedligehold-cover-col"} -->
<div class="wp-block-column is-vertically-aligned-center ddv-vedligehold-cover-col">
<!-- wp:image {"className":"ddv-vedligehold-cover-image"} -->
<figure class="wp-block-image ddv-vedligehold-cover-image"><img src="https://ddv.org/wp-content/uploads/2026/11/vedligehold-bog-forside.jpg" alt="Bogen Vedligehold - Asset Maintenance Management, 6. udgave"/></figure>
<!-- /wp:image -->
</div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center">

<!-- wp:heading {"level":1,"className":"ddv-display-heading"} -->
<h1 class="wp-block-heading ddv-display-heading"><mark class="ddv-vedligehold-title-highlight">VEDLIGEHOLD</mark><br/>– ASSET MAINTENANCE MANAGEMENT</h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"ddv-vedligehold-edition"} -->
<p class="ddv-vedligehold-edition">6. udgave fra Den Danske Vedligeholdsforening</p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"className":"ddv-vedligehold-hero-buttons"} -->
<div class="wp-block-buttons ddv-vedligehold-hero-buttons">
<!-- wp:button {"backgroundColor":"ddv-red","textColor":"ddv-white","style":{"border":{"radius":"999px"}}} -->
<div class="wp-block-button"><a class="wp-block-button__link has-ddv-white-color has-ddv-red-background-color has-text-color has-background wp-element-button" style="border-radius:999px" href="https://vedligehold.nu/">Køb bogen</a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline ddv-btn-outline-petrol"} -->
<div class="wp-block-button is-style-outline ddv-btn-outline-petrol"><a class="wp-block-button__link wp-element-button" href="https://vedligehold.nu/">Læs mere</a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline ddv-btn-outline-petrol"} -->
<div class="wp-block-button is-style-outline ddv-btn-outline-petrol"><a class="wp-block-button__link wp-element-button" href="#uddrag">Læs uddrag af bogen</a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->

</div>
<!-- /wp:column -->

</div>
<!-- /wp:columns -->

<!-- wp:shortcode -->
[ddv_scroll_indicator color="dark"]
<!-- /wp:shortcode -->

</div>
<!-- /wp:group -->
HTML
	,
);
