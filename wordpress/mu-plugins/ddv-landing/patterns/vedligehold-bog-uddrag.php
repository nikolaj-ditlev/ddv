<?php
/**
 * Vedligehold (bogen) – "Læs uddrag af bogen": kapitelliste + foto.
 * Billedet (vedligehold-bog-preview.jpg) skal uploades til wp-content/uploads
 * af jer - se GUIDE.md. Hvid sektionsbaggrund og petrol-knap, så den matcher
 * det reviderede Figma-design (node 5171:842).
 */
return array(
	'slug'       => 'vedligehold-bog-uddrag',
	'title'      => __( 'Vedligehold (bogen) – Uddrag/kapitelliste', 'ddv-landing' ),
	'categories' => array( 'ddv-landing' ),
	'content'    => <<<'HTML'
<!-- wp:group {"align":"wide","className":"ddv-section ddv-vedligehold-section","anchor":"uddrag"} -->
<div class="wp-block-group alignwide ddv-section ddv-vedligehold-section" id="uddrag">

<!-- wp:columns {"verticalAlignment":"center"} -->
<div class="wp-block-columns are-vertically-aligned-center">

<!-- wp:column {"className":"ddv-vedligehold-preview-col"} -->
<div class="wp-block-column ddv-vedligehold-preview-col"></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center">

<!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading">Læs uddrag af bogen</h2>
<!-- /wp:heading -->

<!-- wp:list {"className":"ddv-vedligehold-chapter-list"} -->
<ul class="wp-block-list ddv-vedligehold-chapter-list">
<!-- wp:list-item --><li>Kapitel 1: Indledning</li><!-- /wp:list-item -->
<!-- wp:list-item --><li>Kapitel 2: Asset Management – ledelse af aktiver</li><!-- /wp:list-item -->
<!-- wp:list-item --><li>Kapitel 3: Total Produktiv Vedligehold – TPM</li><!-- /wp:list-item -->
<!-- wp:list-item --><li>Kapitel 4: Vedligeholdsaftaler</li><!-- /wp:list-item -->
<!-- wp:list-item --><li>Kapitel 5: Mennesket og vedligehold</li><!-- /wp:list-item -->
<!-- wp:list-item --><li>Kapitel 6: Industri 4.0</li><!-- /wp:list-item -->
<!-- wp:list-item --><li>Kapitel 7: IT-vedligeholdssystemer</li><!-- /wp:list-item -->
<!-- wp:list-item --><li>Kapitel 8: Vedligeholdsøkonomi</li><!-- /wp:list-item -->
<!-- wp:list-item --><li>Kapitel 9: Teknikker til tilstandskontrol</li><!-- /wp:list-item -->
<!-- wp:list-item --><li>Kapitel 10: Reservedelstyring</li><!-- /wp:list-item -->
<!-- wp:list-item --><li>Kapitel 11: Grundårsagsanalyser</li><!-- /wp:list-item -->
<!-- wp:list-item --><li>Kapitel 12: Vedligeholdsplanlægning</li><!-- /wp:list-item -->
<!-- wp:list-item --><li>Kapitel 13: Reliability Centered Maintenance, RCM</li><!-- /wp:list-item -->
<!-- wp:list-item --><li>Kapitel 14: Organisation</li><!-- /wp:list-item -->
<!-- wp:list-item --><li>Kapitel 15: Vedligeholdsstrategi</li><!-- /wp:list-item -->
<!-- wp:list-item --><li>Kapitel 16: Måling og KPI'er som ledelsesværktøj</li><!-- /wp:list-item -->
<!-- wp:list-item --><li>Kapitel 17: Risikoledelse</li><!-- /wp:list-item -->
<!-- wp:list-item --><li>Kapitel 18: Grundlæggende vedligehold</li><!-- /wp:list-item -->
</ul>
<!-- /wp:list -->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons">
<!-- wp:button {"backgroundColor":"ddv-dark-teal","textColor":"ddv-white","style":{"border":{"radius":"999px"}}} -->
<div class="wp-block-button"><a class="wp-block-button__link has-ddv-white-color has-ddv-dark-teal-background-color has-text-color has-background wp-element-button" style="border-radius:999px" href="https://vedligehold.nu/">Køb bogen</a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->

</div>
<!-- /wp:column -->

</div>
<!-- /wp:columns -->

</div>
<!-- /wp:group -->
HTML
	,
);
