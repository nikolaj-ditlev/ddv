<?php
/**
 * Vedligehold (bogen) – Introtekst + foto (skakbrikker). Teksten er hentet
 * ordret fra vedligehold.nu. Billedet (vedligehold-bog-skakbrikker.jpg) skal
 * uploades til wp-content/uploads af jer - se GUIDE.md.
 */
return array(
	'slug'       => 'vedligehold-bog-intro',
	'title'      => __( 'Vedligehold (bogen) – Introtekst + foto', 'ddv-landing' ),
	'categories' => array( 'ddv-landing' ),
	'content'    => <<<'HTML'
<!-- wp:group {"align":"wide","className":"ddv-section"} -->
<div class="wp-block-group alignwide ddv-section">

<!-- wp:columns {"verticalAlignment":"center"} -->
<div class="wp-block-columns are-vertically-aligned-center">

<!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center">

<!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading">Vedligehold – Asset Maintenance Management</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><em>Vedligehold</em> er det danske standardværk for strategisk vedligehold af produktions- og procesanlæg på tværs af brancher og industrier. <em>Vedligehold</em> kan anvendes alle steder, hvor der er anlæg – assets – som skal omfattes af en overordnet plan for vedligeholdelsesindsatsen og tilhørende investeringer.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><em>Vedligehold</em> har en klar ledelsesvinkel på vedligeholdsopgaver og optimering af disse. Bogen bevæger sig på et overordnet niveau, hvor vedligehold planlægges, og hvor der lægges strategier og skal foretages investeringer. <em>Vedligehold</em> belyser argumenterne for, hvorfor investeringer i optimering af vedligehold kan være en rigtig god business case, som samtidig bidrager til virksomhedens overordnede mål og strategi.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><em>Vedligehold</em> kan anvendes i forbindelse med konkrete opgaver i virksomheder, men også som lærebog på blandt andet maskinmesteruddannelsen, ingeniøruddannelser og på diplomuddannelsen i vedligehold. <em>Vedligehold</em> er ikke nødvendigvis en bog, der skal læses fra start til slut, men er udformet som et opslagsværk, man kan konsultere efter behov og den konkrete opgave.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons">
<!-- wp:button {"backgroundColor":"ddv-red","textColor":"ddv-white","style":{"border":{"radius":"999px"}}} -->
<div class="wp-block-button"><a class="wp-block-button__link has-ddv-white-color has-ddv-red-background-color has-text-color has-background wp-element-button" style="border-radius:999px" href="https://vedligehold.nu/">Køb bogen</a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline ddv-btn-outline-petrol"} -->
<div class="wp-block-button is-style-outline ddv-btn-outline-petrol"><a class="wp-block-button__link wp-element-button" href="https://vedligehold.nu/">Læs mere</a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->

</div>
<!-- /wp:column -->

<!-- wp:column {"className":"ddv-vedligehold-pawns-col"} -->
<div class="wp-block-column ddv-vedligehold-pawns-col"></div>
<!-- /wp:column -->

</div>
<!-- /wp:columns -->

</div>
<!-- /wp:group -->
HTML
	,
);
