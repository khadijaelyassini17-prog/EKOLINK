<?php
/**
 * Thème EKOLINK : chargement des styles.
 */

// 1. Sur le site : charge style.css puis la carte de mission.
add_action( 'wp_enqueue_scripts', function () {
  $version = wp_get_theme()->get( 'Version' );

  wp_enqueue_style(
    'eko-style',
    get_stylesheet_uri(),
    array(),
    $version
  );

  wp_enqueue_style(
    'eko-card',
    get_stylesheet_directory_uri() . '/assets/css/components/card.css',
    array( 'eko-style' ),
    $version
  );
} );

// 2. Dans l'éditeur Gutenberg : charge aussi la carte pour voir le rendu en direct.
add_action( 'after_setup_theme', function () {
  add_editor_style( 'assets/css/components/card.css' );
} );