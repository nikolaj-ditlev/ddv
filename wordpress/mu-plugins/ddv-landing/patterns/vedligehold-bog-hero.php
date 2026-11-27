<?php
/**
 * Vedligehold (bogen) – Hero. Opdateret til at matche det reviderede
 * Figma-design (node 5171:842): eyebrow + titel + undertekst i venstre
 * kolonne, og et grafisk element i højre kolonne - en forenklet "isbjerg-
 * model" (inspireret af bogens egen illustration af synlige vs. skjulte
 * vedligeholdsomkostninger), tegnet som ren SVG (ingen billedfil nødvendig).
 */
return array(
	'slug'       => 'vedligehold-bog-hero',
	'title'      => __( 'Vedligehold (bogen) – Hero', 'ddv-landing' ),
	'categories' => array( 'ddv-landing' ),
	'content'    => <<<'HTML'
<!-- wp:group {"align":"wide","className":"ddv-section ddv-vedligehold-hero","textColor":"ddv-white"} -->
<div class="wp-block-group alignwide ddv-section ddv-vedligehold-hero has-ddv-white-color has-text-color">

<!-- wp:columns {"verticalAlignment":"center"} -->
<div class="wp-block-columns are-vertically-aligned-center">

<!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center">

<!-- wp:group {"className":"ddv-hero-lead"} -->
<div class="wp-block-group ddv-hero-lead">

<!-- wp:paragraph {"className":"ddv-eyebrow ddv-eyebrow--solid"} -->
<p class="ddv-eyebrow ddv-eyebrow--solid">6. UDGAVE</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"fontSize":"x-large"} -->
<h1 class="wp-block-heading has-x-large-font-size">VEDLIGEHOLD – ASSET MAINTENANCE MANAGEMENT</h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"ddv-vedligehold-edition"} -->
<p class="ddv-vedligehold-edition">6. udgave fra Den Danske Vedligeholdsforening</p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->

</div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","className":"ddv-vedligehold-hero-visual-col"} -->
<div class="wp-block-column is-vertically-aligned-center ddv-vedligehold-hero-visual-col">

<!-- wp:html -->
<div class="ddv-vedligehold-iceberg-card">
	<p class="ddv-card__eyebrow">Fra bogen: Isbjergmodellen</p>
	<svg class="ddv-vedligehold-iceberg-svg" viewBox="0 0 320 300" xmlns="http://www.w3.org/2000/svg" role="img" aria-labelledby="ddvIcebergTitle">
		<title id="ddvIcebergTitle">Isbjergmodellen: synlige omkostninger over vandet, skjulte omkostninger under vandet</title>
		<polygon points="160,14 112,168 208,168" fill="#eef2ef" stroke="#3f5e5a" stroke-width="2"/>
		<polygon points="108,172 212,172 160,286" fill="#243c39"/>
		<path d="M30,172 C64,156 92,188 126,172 C152,160 170,186 196,172 C222,158 250,188 290,170" fill="none" stroke="#81c0d3" stroke-width="4" stroke-linecap="round"/>
		<text x="160" y="90" text-anchor="middle" class="ddv-vedligehold-iceberg-label ddv-vedligehold-iceberg-label--dark">SYNLIGT</text>
		<text x="160" y="238" text-anchor="middle" class="ddv-vedligehold-iceberg-label ddv-vedligehold-iceberg-label--light">SKJULT</text>
	</svg>
	<div class="ddv-vedligehold-iceberg-captions">
		<span>Let at måle, lille effekt på bundlinjen</span>
		<span>Svært at måle, stor effekt på bundlinjen</span>
	</div>
</div>
<!-- /wp:html -->

</div>
<!-- /wp:column -->

</div>
<!-- /wp:columns -->

<!-- wp:shortcode -->
[ddv_scroll_indicator color="white"]
<!-- /wp:shortcode -->

</div>
<!-- /wp:group -->
HTML
	,
);
