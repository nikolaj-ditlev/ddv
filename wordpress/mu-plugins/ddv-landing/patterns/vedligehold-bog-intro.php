<?php
/**
 * Vedligehold (bogen) – Introtekst + bogomslag. Teksten er hentet ordret fra
 * vedligehold.nu. Opdateret til at matche det reviderede Figma-design (node
 * 5171:842): hvid sektionsbaggrund, kun én knap, og det rigtige bogomslag i
 * stedet for et foto. Billedet (vedligehold-bog-forside.jpg) skal uploades
 * til wp-content/uploads af jer - eksportér den beskårne visning direkte fra
 * Figma-noden "DDV_banner2-1 1" (5171:994), se GUIDE.md.
 */
return array(
	'slug'       => 'vedligehold-bog-intro',
	'title'      => __( 'Vedligehold (bogen) – Introtekst + bogomslag', 'ddv-landing' ),
	'categories' => array( 'ddv-landing' ),
	'content'    => <<<'HTML'
<!-- wp:group {"align":"wide","className":"ddv-section ddv-vedligehold-section"} -->
<div class="wp-block-group alignwide ddv-section ddv-vedligehold-section">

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
<!-- wp:button {"backgroundColor":"ddv-dark-teal","textColor":"ddv-white","style":{"border":{"radius":"999px"}}} -->
<div class="wp-block-button"><a class="wp-block-button__link has-ddv-white-color has-ddv-dark-teal-background-color has-text-color has-background wp-element-button" style="border-radius:999px" href="https://vedligehold.nu/">Køb bogen</a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->

</div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","className":"ddv-vedligehold-cover-col"} -->
<div class="wp-block-column is-vertically-aligned-center ddv-vedligehold-cover-col">
<!-- wp:image {"className":"ddv-vedligehold-cover-image"} -->
<figure class="wp-block-image ddv-vedligehold-cover-image"><img src="https://ddv.org/wp-content/uploads/2026/11/vedligehold-bog-forside.jpg" alt="Bogen Vedligehold - Asset Maintenance Management, 6. udgave"/></figure>
<!-- /wp:image -->
</div>
<!-- /wp:column -->

</div>
<!-- /wp:columns -->

</div>
<!-- /wp:group -->
HTML
	,
);
