<?php
/**
 * Benchmark-siden - selve indholdet (ikke heroen, som allerede er stylet).
 * Tekstindhold fra tekstforfatterens udkast (benchmark-fbo.docx), sat op med
 * DDV's egne komponenter: stat-grid, "hvad kan I sammenligne"-kort,
 * værdikort, 4 trin, 2 sammenligningskort, citat og FAQ.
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
<p>Benchmarking giver jer et klart billede af, hvor jeres vedligehold står stærkt, og hvor der er plads til forbedring, sammenlignet med andre danske virksomheder i jeres branche.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->

</div>
<!-- /wp:group -->

<!-- wp:group {"align":"wide","className":"ddv-section"} -->
<div class="wp-block-group alignwide ddv-section">

<!-- wp:heading {"level":2,"textAlign":"center"} -->
<h2 class="wp-block-heading has-text-align-center">Et stærkt sammenligningsgrundlag</h2>
<!-- /wp:heading -->

<!-- wp:columns -->
<div class="wp-block-columns">

<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:group {"className":"ddv-card ddv-card--yellow"} -->
<div class="wp-block-group ddv-card ddv-card--yellow">
<!-- wp:paragraph {"className":"ddv-card__stat"} -->
<p class="ddv-card__stat">524</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p>gange er DDV Analysen brugt, siden den blev taget i brug i juli 2021.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:group {"className":"ddv-card ddv-card--sage"} -->
<div class="wp-block-group ddv-card ddv-card--sage">
<!-- wp:paragraph {"className":"ddv-card__stat"} -->
<p class="ddv-card__stat">388</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p>besvarelser fra 131 organisationer ligger bag Det Danske Vedligeholdsbarometer 2025.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:group {"className":"ddv-card ddv-card--blue"} -->
<div class="wp-block-group ddv-card ddv-card--blue">
<!-- wp:paragraph {"className":"ddv-card__stat"} -->
<p class="ddv-card__stat">128</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p>spørgsmål danner grundlaget for sammenligningen.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:group {"className":"ddv-card ddv-card--tan"} -->
<div class="wp-block-group ddv-card ddv-card--tan">
<!-- wp:paragraph {"className":"ddv-card__stat"} -->
<p class="ddv-card__stat">25</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p>kategorier fordelt på fem niveauer i modenhedspyramiden.</p>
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

<!-- wp:columns {"verticalAlignment":"center"} -->
<div class="wp-block-columns are-vertically-aligned-center">
<!-- wp:column {"width":"55%"} -->
<div class="wp-block-column" style="flex-basis:55%">
<!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading">Hvad kan I sammenligne?</h2>
<!-- /wp:heading -->
</div>
<!-- /wp:column -->
<!-- wp:column {"width":"45%"} -->
<div class="wp-block-column" style="flex-basis:45%">
<!-- wp:paragraph -->
<p>Benchmark tager udgangspunkt i det, der kendetegner jer. Om de andre virksomheder fremgår kun branche og størrelse.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->

<!-- wp:columns -->
<div class="wp-block-columns">

<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:group {"className":"ddv-card ddv-card--cream"} -->
<div class="wp-block-group ddv-card ddv-card--cream">
<!-- wp:paragraph {"className":"ddv-card__eyebrow"} -->
<p class="ddv-card__eyebrow">BRANCHE</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p>I vælger branche fra en fast liste, som DDV har udviklet sammen med forskere fra DTU. For at sikre anonymiteten vises en branche først, når mindst fem har svaret.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:group {"className":"ddv-card ddv-card--cream"} -->
<div class="wp-block-group ddv-card ddv-card--cream">
<!-- wp:paragraph {"className":"ddv-card__eyebrow"} -->
<p class="ddv-card__eyebrow">STØRRELSE</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p>Størrelsen på jeres vedligeholdsorganisation efter EU's inddeling, fra under ti til 250 og flere fuldtidsansatte.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:group {"className":"ddv-card ddv-card--cream"} -->
<div class="wp-block-group ddv-card ddv-card--cream">
<!-- wp:paragraph {"className":"ddv-card__eyebrow"} -->
<p class="ddv-card__eyebrow">MODENHED</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p>Jeres placering i pyramidens fem niveauer, fra planlagt vedligehold til Maintenance Excellence.</p>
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

<!-- wp:columns {"verticalAlignment":"top"} -->
<div class="wp-block-columns are-vertically-aligned-top">

<!-- wp:column {"verticalAlignment":"top"} -->
<div class="wp-block-column is-vertically-aligned-top">
<!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading">Benchmark-værktøjet til DDV Analysen</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Til DDV Analysen er der udviklet et benchmarking-værktøj, hvor I som medlemmer af DDV kan se jeres eget resultat op imod branchens samlede resultat. Værktøjet findes på både dansk og engelsk.</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p>Jo flere besvarelser vi får ind, jo større er sammenligningsfeltet. Det forbehold skal I tage, når I bruger værktøjet.</p>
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
<!-- wp:list-item --><li>Få et datadrevet beslutningsgrundlag for jeres vedligehold</li><!-- /wp:list-item -->
<!-- wp:list-item --><li>Baseret på svar fra en voksende base af danske virksomheder</li><!-- /wp:list-item -->
</ul>
<!-- /wp:list -->
</div>
<!-- /wp:group -->

<!-- wp:group {"className":"ddv-card ddv-card--sage","style":{"spacing":{"margin":{"top":"1.5rem"}}}} -->
<div class="wp-block-group ddv-card ddv-card--sage" style="margin-top:1.5rem">
<!-- wp:paragraph {"className":"ddv-card__eyebrow"} -->
<p class="ddv-card__eyebrow">TAG ANALYSEN SOM TEAM</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p>Når flere fra samme virksomhed svarer hver for sig, kan besvarelserne samles. Så ser I både jeres gennemsnit, og hvor enige I er.</p>
<!-- /wp:paragraph -->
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
<p class="has-text-align-center has-small-font-size"><em>Systemet opdateres på bestemte tider af døgnet. Er jeres ID-nummer ikke med endnu, kan I prøve igen lidt senere.</em></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->

<!-- wp:group {"align":"wide","className":"ddv-section"} -->
<div class="wp-block-group alignwide ddv-section">

<!-- wp:paragraph {"align":"center","className":"ddv-card__eyebrow"} -->
<p class="has-text-align-center ddv-card__eyebrow">SÅDAN GØR I</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":2,"textAlign":"center"} -->
<h2 class="wp-block-heading has-text-align-center">Fire trin til jeres benchmark</h2>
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
<p>Dansk eller engelsk: Vælg den version, der passer jer bedst.</p>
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
<p>Jeres resultat vises på skærmen, så snart I har valgt ID-nummeret.</p>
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
<p>To grafer viser jeres og branchens gennemsnitlige score på hvert spørgsmål side om side. Godt til at spotte konkrete forskelle.</p>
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
<h3 class="wp-block-heading has-ddv-white-color has-text-color">Benchmark med branchen (pyramide)</h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"textColor":"ddv-white"} -->
<p class="has-ddv-white-color has-text-color">Pyramiden viser jeres og branchens samlede score sat op mod hinanden. Godt til det overordnede billede.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:column -->

</div>
<!-- /wp:columns -->

<!-- wp:paragraph {"align":"center","fontSize":"small"} -->
<p class="has-text-align-center has-small-font-size">Skal I tjekke et andet ID-nummer? Vælg »Dit resultat (Hjem)« for at starte forfra.</p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->

<!-- wp:group {"align":"wide","className":"ddv-section"} -->
<div class="wp-block-group alignwide ddv-section">
<!-- wp:group {"className":"ddv-quote"} -->
<div class="wp-block-group ddv-quote">
<!-- wp:quote -->
<blockquote class="wp-block-quote"><p>»Det er jo lidt sjovt at se, at han synes, noget fungerer, hvor jeg synes, noget andet fungerer bedre. Vi har alle sammen vores egen virkelighed og oplever tingene forskelligt.«</p><cite>Lotte Køhn, Service Supporter, Royal Unibrew</cite></blockquote>
<!-- /wp:quote -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->

<!-- wp:group {"align":"wide","className":"ddv-section"} -->
<div class="wp-block-group alignwide ddv-section">
<!-- wp:columns -->
<div class="wp-block-columns">

<!-- wp:column {"width":"60%"} -->
<div class="wp-block-column" style="flex-basis:60%">
<!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading">Det vi oftest bliver spurgt om</h2>
<!-- /wp:heading -->

<!-- wp:group {"className":"ddv-faq"} -->
<div class="wp-block-group ddv-faq">

<!-- wp:details -->
<details class="wp-block-details"><summary>Kan andre se vores resultat?</summary>
<!-- wp:paragraph -->
<p>Nej. Den enkelte virksomhed kan ikke identificeres i tallene. Al data hostes i EU, og vi efterlever GDPR. I ejer jeres egne data og kan altid få dem slettet.</p>
<!-- /wp:paragraph -->
</details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details"><summary>Hvor kommer sammenligningsdataene fra?</summary>
<!-- wp:paragraph -->
<p>Fra andre virksomheders besvarelser af DDV Analysen. Alle besvarelser er anonymiserede, og det eneste, der fremgår om de andre virksomheder, er branche og organisationens størrelse.</p>
<!-- /wp:paragraph -->
</details>
<!-- /wp:details -->

</div>
<!-- /wp:group -->
</div>
<!-- /wp:column -->

<!-- wp:column {"width":"40%"} -->
<div class="wp-block-column" style="flex-basis:40%">
<!-- wp:paragraph {"className":"ddv-card__eyebrow"} -->
<p class="ddv-card__eyebrow">MANGLER DU SVAR?</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p>Skriv til <a href="mailto:ddv@ddv.org">ddv@ddv.org</a> – vi svarer typisk samme dag.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->

</div>
<!-- /wp:columns -->
</div>
<!-- /wp:group -->
HTML
	,
);
