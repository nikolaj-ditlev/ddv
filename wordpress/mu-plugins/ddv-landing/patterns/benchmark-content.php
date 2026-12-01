<?php
/**
 * Benchmark-siden - selve indholdet (ikke heroen, som allerede er stylet).
 * Erstatter den tidligere rå tekstblok med DDV's egne komponenter: en
 * værdi-sektion (hvorfor benchmarking er værdifuldt), sprogvalg, 4
 * nummererede trin, og de 2 visningsmuligheder som sammenligningskort.
 * CTA-båndet i bunden er literally den eksisterende "cta-banner"-pattern,
 * genbrugt uændret, som vi gør på de andre sider.
 */
return array(
	'slug'       => 'benchmark-content',
	'title'      => __( 'Benchmark-siden – Indhold', 'ddv-landing' ),
	'categories' => array( 'ddv-landing' ),
	'content'    => <<<'HTML'
<!-- wp:group {"align":"wide","className":"ddv-section"} -->
<div class="wp-block-group alignwide ddv-section">

<!-- wp:columns {"verticalAlignment":"center"} -->
<div class="wp-block-columns are-vertically-aligned-center">
<!-- wp:column {"width":"55%"} -->
<div class="wp-block-column" style="flex-basis:55%">
<!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading">Se, hvor I står i forhold til branchen</h2>
<!-- /wp:heading -->
</div>
<!-- /wp:column -->
<!-- wp:column {"width":"45%"} -->
<div class="wp-block-column" style="flex-basis:45%">
<!-- wp:paragraph -->
<p>Benchmarking giver jer et objektivt billede af, hvor jeres vedligehold står stærkt, og hvor der er plads til forbedring – sammenlignet med andre danske virksomheder i jeres branche.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->

<!-- wp:columns {"verticalAlignment":"top"} -->
<div class="wp-block-columns are-vertically-aligned-top">

<!-- wp:column {"verticalAlignment":"top"} -->
<div class="wp-block-column is-vertically-aligned-top">
<!-- wp:paragraph -->
<p>Til DDV Analysen er der udviklet et benchmarking-værktøj, hvor jeres eget resultat vises op imod branchens samlede resultat. Værktøjet findes på både dansk og engelsk.</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p>Jo flere besvarelser vi får ind, jo større er sammenligningsfeltet – det forbehold skal I tage, når I bruger værktøjet.</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"ddv-eyebrow","fontSize":"small"} -->
<p class="ddv-eyebrow has-small-font-size">Kun for DDV-medlemmer</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"top"} -->
<div class="wp-block-column is-vertically-aligned-top">
<!-- wp:group {"className":"ddv-card ddv-card--cream"} -->
<div class="wp-block-group ddv-card ddv-card--cream">
<!-- wp:paragraph {"className":"ddv-card__eyebrow"} -->
<p class="ddv-card__eyebrow">DERFOR ER BENCHMARKING VÆRDIFULDT</p>
<!-- /wp:paragraph -->
<!-- wp:list {"className":"ddv-check-list"} -->
<ul class="wp-block-list ddv-check-list">
<!-- wp:list-item --><li>Sammenlign jeres score direkte med branchens gennemsnit</li><!-- /wp:list-item -->
<!-- wp:list-item --><li>Se jeres stærkeste og svageste områder i forhold til andre virksomheder</li><!-- /wp:list-item -->
<!-- wp:list-item --><li>Få et objektivt, datadrevet beslutningsgrundlag for jeres vedligehold</li><!-- /wp:list-item -->
<!-- wp:list-item --><li>Baseret på svar fra en voksende base af danske virksomheder</li><!-- /wp:list-item -->
</ul>
<!-- /wp:list -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:column -->

</div>
<!-- /wp:columns -->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons">
<!-- wp:button {"backgroundColor":"ddv-yellow","style":{"border":{"radius":"999px"}}} -->
<div class="wp-block-button"><a class="wp-block-button__link has-ddv-yellow-background-color has-background wp-element-button" style="border-radius:999px" href="https://app.powerbi.com/view?r=eyJrIjoiYmJmY2IyN2ItOTIyYi00MDVlLTg5YjktNjliNDQzMDMyMDlmIiwidCI6ImIyMTRiNWI3LTkzNGEtNGQzOC04ZDA5LWE1NzBjZWIxNzg0ZiIsImMiOjl9&pageName=3c7294a33c613d166d99">Dansk</a></div>
<!-- /wp:button -->
<!-- wp:button {"backgroundColor":"ddv-yellow","style":{"border":{"radius":"999px"}}} -->
<div class="wp-block-button"><a class="wp-block-button__link has-ddv-yellow-background-color has-background wp-element-button" style="border-radius:999px" href="https://app.powerbi.com/view?r=eyJrIjoiOGFkOGJiNmItZWM5Ny00ZmM3LTljNzEtM2UwNDkwMGJhNDk3IiwidCI6ImIyMTRiNWI3LTkzNGEtNGQzOC04ZDA5LWE1NzBjZWIxNzg0ZiIsImMiOjl9">English</a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->

<!-- wp:paragraph {"align":"center","fontSize":"small"} -->
<p class="has-text-align-center has-small-font-size"><em>Systemet opdateres på bestemte tider af døgnet. Er dit ID-nummer ikke med endnu, kan du prøve igen lidt senere.</em></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->

<!-- wp:group {"align":"wide","className":"ddv-section"} -->
<div class="wp-block-group alignwide ddv-section">

<!-- wp:paragraph {"align":"center","className":"ddv-card__eyebrow"} -->
<p class="has-text-align-center ddv-card__eyebrow">SÅDAN GØR DU</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":2,"textAlign":"center"} -->
<h2 class="wp-block-heading has-text-align-center">4 trin til jeres benchmark</h2>
<!-- /wp:heading -->

<!-- wp:columns -->
<div class="wp-block-columns">

<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:group {"className":"ddv-card ddv-card--yellow"} -->
<div class="wp-block-group ddv-card ddv-card--yellow">
<!-- wp:paragraph {"className":"ddv-card__badge"} -->
<p class="ddv-card__badge">1</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":3,"fontSize":"medium"} -->
<h3 class="wp-block-heading has-medium-font-size">Vælg sprog</h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Dansk eller engelsk – vælg den version, der passer jer bedst.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:group {"className":"ddv-card ddv-card--sage"} -->
<div class="wp-block-group ddv-card ddv-card--sage">
<!-- wp:paragraph {"className":"ddv-card__badge"} -->
<p class="ddv-card__badge">2</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":3,"fontSize":"medium"} -->
<h3 class="wp-block-heading has-medium-font-size">Find jeres ID-nummer</h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Det står på den rapport, I har modtaget. Vælg det i rullemenuen, eller indtast det direkte.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:group {"className":"ddv-card ddv-card--blue"} -->
<div class="wp-block-group ddv-card ddv-card--blue">
<!-- wp:paragraph {"className":"ddv-card__badge"} -->
<p class="ddv-card__badge">3</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":3,"fontSize":"medium"} -->
<h3 class="wp-block-heading has-medium-font-size">Se jeres pyramide</h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Jeres resultat vises automatisk på skærmen, så snart ID-nummeret er fundet.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:group {"className":"ddv-card ddv-card--tan"} -->
<div class="wp-block-group ddv-card ddv-card--tan">
<!-- wp:paragraph {"className":"ddv-card__badge"} -->
<p class="ddv-card__badge">4</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":3,"fontSize":"medium"} -->
<h3 class="wp-block-heading has-medium-font-size">Vælg visning</h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Skift mellem graf og pyramide, alt efter hvad der giver jer det bedste overblik.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:column -->

</div>
<!-- /wp:columns -->

</div>
<!-- /wp:group -->

<!-- wp:group {"align":"wide","className":"ddv-section"} -->
<div class="wp-block-group alignwide ddv-section">

<!-- wp:paragraph {"align":"center","className":"ddv-card__eyebrow"} -->
<p class="has-text-align-center ddv-card__eyebrow">TO MÅDER AT SE JERES BENCHMARK PÅ</p>
<!-- /wp:paragraph -->

<!-- wp:columns {"verticalAlignment":"top"} -->
<div class="wp-block-columns are-vertically-aligned-top">

<!-- wp:column {"verticalAlignment":"top"} -->
<div class="wp-block-column is-vertically-aligned-top">
<!-- wp:group {"className":"ddv-card ddv-card--cream"} -->
<div class="wp-block-group ddv-card ddv-card--cream">
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Benchmark med branchen (graf)</h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>To grafer viser jeres og branchens gennemsnitlige score på hvert spørgsmål, side om side – godt til at spotte konkrete forskelle.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"top"} -->
<div class="wp-block-column is-vertically-aligned-top">
<!-- wp:group {"className":"ddv-card ddv-card--dark"} -->
<div class="wp-block-group ddv-card ddv-card--dark">
<!-- wp:heading {"level":3,"textColor":"ddv-white"} -->
<h3 class="wp-block-heading has-ddv-white-color has-text-color">Benchmark med branche (pyramide)</h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"textColor":"ddv-white"} -->
<p class="has-ddv-white-color has-text-color">Pyramiden viser jeres og branchens samlede score sat op mod hinanden – godt til det overordnede billede.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:column -->

</div>
<!-- /wp:columns -->

<!-- wp:paragraph {"align":"center","fontSize":"small"} -->
<p class="has-text-align-center has-small-font-size">Skal I tjekke et andet ID-nummer? Vælg "Dit resultat (Hjem)" for at starte forfra.</p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->
HTML
	,
);
