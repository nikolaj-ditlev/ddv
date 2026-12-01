<?php
/**
 * Fuld side: Benchmark - selve indholdet (ikke heroen) + det eksisterende
 * CTA-bånd til DDV Analysen, genbrugt uændret.
 */
$sections = array( 'benchmark-content', 'benchmark-cta' );

$content = array();
foreach ( $sections as $slug ) {
	$section = include __DIR__ . '/' . $slug . '.php';
	$content[] = $section['content'];
}

return array(
	'slug'       => 'page-benchmark',
	'title'      => __( 'FULD SIDE – Benchmark', 'ddv-landing' ),
	'categories' => array( 'ddv-landing' ),
	'content'    => implode( "\n\n", $content ),
);
