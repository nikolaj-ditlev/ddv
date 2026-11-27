<?php
/**
 * Fuld side: Vedligehold (bogen) - landingsside bygget efter Figma-framet
 * (node 5171:842, en kopi genbrugt som udgangspunkt) med indhold fra
 * vedligehold.nu. Sammensat af sektions-patterns, så du enten kan indsætte
 * hele siden på én gang, eller indsætte sektionerne enkeltvis og selv
 * omarrangere dem i editoren.
 */
$sections = array( 'vedligehold-bog-hero', 'vedligehold-bog-intro', 'vedligehold-bog-uddrag', 'vedligehold-bog-cta' );

$content = array();
foreach ( $sections as $slug ) {
	$section = include __DIR__ . '/' . $slug . '.php';
	$content[] = $section['content'];
}

return array(
	'slug'       => 'page-vedligehold-bog',
	'title'      => __( 'FULD SIDE – Vedligehold (bogen)', 'ddv-landing' ),
	'categories' => array( 'ddv-landing' ),
	'content'    => implode( "\n\n", $content ),
);
