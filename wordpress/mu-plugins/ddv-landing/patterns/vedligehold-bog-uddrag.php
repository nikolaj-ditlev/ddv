<?php
/**
 * Vedligehold (bogen) – "Læs uddrag af bogen": kapitellisten er lavet om til
 * en accordion (WordPress' indbyggede "Detaljer"-blok, samme ".ddv-faq"-
 * styling som bruges andre steder på sitet - ingen ny JS nødvendig). Hvert
 * kapitel kan foldes ud og viser et kort uddrag + et link til hele artiklen
 * på optimering.nu.
 *
 * VIGTIGT - skal rettes af jer: jeg har kun den rigtige tekst til Kapitel 1
 * og 2 (fra jeres skærmbilleder). De øvrige 16 har en kort pladsholdertekst,
 * og ALLE "Læs hele kapitlet"-knapper peger midlertidigt på
 * https://optimering.nu/viden/ (den generelle Viden-side), da jeg ikke
 * kender de enkelte artikel-URL'er. Ret teksten/linkene direkte i Site
 * Editor, eller send mig URL'erne så retter jeg dem her i koden.
 *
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

<!-- wp:group {"className":"ddv-faq"} -->
<div class="wp-block-group ddv-faq">

<!-- wp:details -->
<details class="wp-block-details"><summary>Kapitel 1: Indledning</summary>
<!-- wp:paragraph -->
<p>Vedligehold er det danske standardværk for strategisk vedligehold af produktions- og procesanlæg – på tværs af brancher og industrier. Vedligehold kan anvendes alle steder, hvor der er anlæg – assets – som skal omfattes af en overordnet plan for vedligeholdelsesindsatsen og tilhørende investeringer.</p>
<!-- /wp:paragraph -->
<!-- wp:buttons -->
<div class="wp-block-buttons">
<!-- wp:button {"className":"is-style-outline ddv-btn-outline-petrol"} -->
<div class="wp-block-button is-style-outline ddv-btn-outline-petrol"><a class="wp-block-button__link wp-element-button" href="https://optimering.nu/viden/">Læs hele kapitlet</a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details"><summary>Kapitel 2: Asset Management – ledelse af aktiver</summary>
<!-- wp:paragraph -->
<p>Store som små virksomheder i alle typer brancher har brug for at kunne håndtere deres aktiver, uanset om de er fysiske, økonomiske, menneskelige, informations- eller immaterielle (image, moral, intellektuel ejendom, goodwill osv.), og det gælder for den offentlige såvel som den private sektor.</p>
<!-- /wp:paragraph -->
<!-- wp:buttons -->
<div class="wp-block-buttons">
<!-- wp:button {"className":"is-style-outline ddv-btn-outline-petrol"} -->
<div class="wp-block-button is-style-outline ddv-btn-outline-petrol"><a class="wp-block-button__link wp-element-button" href="https://optimering.nu/viden/">Læs hele kapitlet</a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details"><summary>Kapitel 3: Total Produktiv Vedligehold – TPM</summary>
<!-- wp:paragraph -->
<p>Uddrag af dette kapitel tilføjes snarest.</p>
<!-- /wp:paragraph -->
<!-- wp:buttons -->
<div class="wp-block-buttons">
<!-- wp:button {"className":"is-style-outline ddv-btn-outline-petrol"} -->
<div class="wp-block-button is-style-outline ddv-btn-outline-petrol"><a class="wp-block-button__link wp-element-button" href="https://optimering.nu/viden/">Læs hele kapitlet</a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details"><summary>Kapitel 4: Vedligeholdsaftaler</summary>
<!-- wp:paragraph -->
<p>Uddrag af dette kapitel tilføjes snarest.</p>
<!-- /wp:paragraph -->
<!-- wp:buttons -->
<div class="wp-block-buttons">
<!-- wp:button {"className":"is-style-outline ddv-btn-outline-petrol"} -->
<div class="wp-block-button is-style-outline ddv-btn-outline-petrol"><a class="wp-block-button__link wp-element-button" href="https://optimering.nu/viden/">Læs hele kapitlet</a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details"><summary>Kapitel 5: Mennesket og vedligehold</summary>
<!-- wp:paragraph -->
<p>Uddrag af dette kapitel tilføjes snarest.</p>
<!-- /wp:paragraph -->
<!-- wp:buttons -->
<div class="wp-block-buttons">
<!-- wp:button {"className":"is-style-outline ddv-btn-outline-petrol"} -->
<div class="wp-block-button is-style-outline ddv-btn-outline-petrol"><a class="wp-block-button__link wp-element-button" href="https://optimering.nu/viden/">Læs hele kapitlet</a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details"><summary>Kapitel 6: Industri 4.0</summary>
<!-- wp:paragraph -->
<p>Uddrag af dette kapitel tilføjes snarest.</p>
<!-- /wp:paragraph -->
<!-- wp:buttons -->
<div class="wp-block-buttons">
<!-- wp:button {"className":"is-style-outline ddv-btn-outline-petrol"} -->
<div class="wp-block-button is-style-outline ddv-btn-outline-petrol"><a class="wp-block-button__link wp-element-button" href="https://optimering.nu/viden/">Læs hele kapitlet</a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details"><summary>Kapitel 7: IT-vedligeholdssystemer</summary>
<!-- wp:paragraph -->
<p>Uddrag af dette kapitel tilføjes snarest.</p>
<!-- /wp:paragraph -->
<!-- wp:buttons -->
<div class="wp-block-buttons">
<!-- wp:button {"className":"is-style-outline ddv-btn-outline-petrol"} -->
<div class="wp-block-button is-style-outline ddv-btn-outline-petrol"><a class="wp-block-button__link wp-element-button" href="https://optimering.nu/viden/">Læs hele kapitlet</a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details"><summary>Kapitel 8: Vedligeholdsøkonomi</summary>
<!-- wp:paragraph -->
<p>Uddrag af dette kapitel tilføjes snarest.</p>
<!-- /wp:paragraph -->
<!-- wp:buttons -->
<div class="wp-block-buttons">
<!-- wp:button {"className":"is-style-outline ddv-btn-outline-petrol"} -->
<div class="wp-block-button is-style-outline ddv-btn-outline-petrol"><a class="wp-block-button__link wp-element-button" href="https://optimering.nu/viden/">Læs hele kapitlet</a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details"><summary>Kapitel 9: Teknikker til tilstandskontrol</summary>
<!-- wp:paragraph -->
<p>Uddrag af dette kapitel tilføjes snarest.</p>
<!-- /wp:paragraph -->
<!-- wp:buttons -->
<div class="wp-block-buttons">
<!-- wp:button {"className":"is-style-outline ddv-btn-outline-petrol"} -->
<div class="wp-block-button is-style-outline ddv-btn-outline-petrol"><a class="wp-block-button__link wp-element-button" href="https://optimering.nu/viden/">Læs hele kapitlet</a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details"><summary>Kapitel 10: Reservedelstyring</summary>
<!-- wp:paragraph -->
<p>Uddrag af dette kapitel tilføjes snarest.</p>
<!-- /wp:paragraph -->
<!-- wp:buttons -->
<div class="wp-block-buttons">
<!-- wp:button {"className":"is-style-outline ddv-btn-outline-petrol"} -->
<div class="wp-block-button is-style-outline ddv-btn-outline-petrol"><a class="wp-block-button__link wp-element-button" href="https://optimering.nu/viden/">Læs hele kapitlet</a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details"><summary>Kapitel 11: Grundårsagsanalyser</summary>
<!-- wp:paragraph -->
<p>Uddrag af dette kapitel tilføjes snarest.</p>
<!-- /wp:paragraph -->
<!-- wp:buttons -->
<div class="wp-block-buttons">
<!-- wp:button {"className":"is-style-outline ddv-btn-outline-petrol"} -->
<div class="wp-block-button is-style-outline ddv-btn-outline-petrol"><a class="wp-block-button__link wp-element-button" href="https://optimering.nu/viden/">Læs hele kapitlet</a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details"><summary>Kapitel 12: Vedligeholdsplanlægning</summary>
<!-- wp:paragraph -->
<p>Uddrag af dette kapitel tilføjes snarest.</p>
<!-- /wp:paragraph -->
<!-- wp:buttons -->
<div class="wp-block-buttons">
<!-- wp:button {"className":"is-style-outline ddv-btn-outline-petrol"} -->
<div class="wp-block-button is-style-outline ddv-btn-outline-petrol"><a class="wp-block-button__link wp-element-button" href="https://optimering.nu/viden/">Læs hele kapitlet</a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details"><summary>Kapitel 13: Reliability Centered Maintenance, RCM</summary>
<!-- wp:paragraph -->
<p>Uddrag af dette kapitel tilføjes snarest.</p>
<!-- /wp:paragraph -->
<!-- wp:buttons -->
<div class="wp-block-buttons">
<!-- wp:button {"className":"is-style-outline ddv-btn-outline-petrol"} -->
<div class="wp-block-button is-style-outline ddv-btn-outline-petrol"><a class="wp-block-button__link wp-element-button" href="https://optimering.nu/viden/">Læs hele kapitlet</a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details"><summary>Kapitel 14: Organisation</summary>
<!-- wp:paragraph -->
<p>Uddrag af dette kapitel tilføjes snarest.</p>
<!-- /wp:paragraph -->
<!-- wp:buttons -->
<div class="wp-block-buttons">
<!-- wp:button {"className":"is-style-outline ddv-btn-outline-petrol"} -->
<div class="wp-block-button is-style-outline ddv-btn-outline-petrol"><a class="wp-block-button__link wp-element-button" href="https://optimering.nu/viden/">Læs hele kapitlet</a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details"><summary>Kapitel 15: Vedligeholdsstrategi</summary>
<!-- wp:paragraph -->
<p>Uddrag af dette kapitel tilføjes snarest.</p>
<!-- /wp:paragraph -->
<!-- wp:buttons -->
<div class="wp-block-buttons">
<!-- wp:button {"className":"is-style-outline ddv-btn-outline-petrol"} -->
<div class="wp-block-button is-style-outline ddv-btn-outline-petrol"><a class="wp-block-button__link wp-element-button" href="https://optimering.nu/viden/">Læs hele kapitlet</a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details"><summary>Kapitel 16: Måling og KPI'er som ledelsesværktøj</summary>
<!-- wp:paragraph -->
<p>Uddrag af dette kapitel tilføjes snarest.</p>
<!-- /wp:paragraph -->
<!-- wp:buttons -->
<div class="wp-block-buttons">
<!-- wp:button {"className":"is-style-outline ddv-btn-outline-petrol"} -->
<div class="wp-block-button is-style-outline ddv-btn-outline-petrol"><a class="wp-block-button__link wp-element-button" href="https://optimering.nu/viden/">Læs hele kapitlet</a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details"><summary>Kapitel 17: Risikoledelse</summary>
<!-- wp:paragraph -->
<p>Uddrag af dette kapitel tilføjes snarest.</p>
<!-- /wp:paragraph -->
<!-- wp:buttons -->
<div class="wp-block-buttons">
<!-- wp:button {"className":"is-style-outline ddv-btn-outline-petrol"} -->
<div class="wp-block-button is-style-outline ddv-btn-outline-petrol"><a class="wp-block-button__link wp-element-button" href="https://optimering.nu/viden/">Læs hele kapitlet</a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details"><summary>Kapitel 18: Grundlæggende vedligehold</summary>
<!-- wp:paragraph -->
<p>Uddrag af dette kapitel tilføjes snarest.</p>
<!-- /wp:paragraph -->
<!-- wp:buttons -->
<div class="wp-block-buttons">
<!-- wp:button {"className":"is-style-outline ddv-btn-outline-petrol"} -->
<div class="wp-block-button is-style-outline ddv-btn-outline-petrol"><a class="wp-block-button__link wp-element-button" href="https://optimering.nu/viden/">Læs hele kapitlet</a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</details>
<!-- /wp:details -->

</div>
<!-- /wp:group -->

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
