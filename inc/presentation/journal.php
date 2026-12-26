<?php
/**
 * The journal layer outside single articles: hero, inner page headers, home sections, article
 * lists and the glossary (assets/css/journal.css).
 *
 * @since 1.11.0
 * @package islamicdilemma
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Stylesheet. The inner page header is on every view, so it loads everywhere.
 */
function islamicdilemma_journal_assets() {
	wp_enqueue_style( 'islamicdilemma-journal', get_stylesheet_directory_uri() . '/assets/css/journal.css', array( 'islamicdilemma-theme', 'islamicdilemma-mobile' ), islamicdilemma_asset_version( 'assets/css/journal.css' ) );
}
add_action( 'wp_enqueue_scripts', 'islamicdilemma_journal_assets', 31 );
