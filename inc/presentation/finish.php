<?php
/**
 * The last layer of the journal design: header, footer, tables and citation box
 * (assets/css/finish.css), the running head on articles (assets/js/running-head.js)
 * and the line that closes a printed article.
 *
 * @since 1.12.0
 * @package islamicdilemma
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Stylesheet on every view, script on articles only.
 */
function islamicdilemma_finish_assets() {
	wp_enqueue_style( 'islamicdilemma-finish', get_stylesheet_directory_uri() . '/assets/css/finish.css', array( 'islamicdilemma-theme', 'islamicdilemma-journal' ), islamicdilemma_asset_version( 'assets/css/finish.css' ) );
	if ( is_singular( 'post' ) ) {
		wp_enqueue_script(
			'islamicdilemma-running-head',
			get_stylesheet_directory_uri() . '/assets/js/running-head.js',
			array(),
			islamicdilemma_asset_version( 'assets/js/running-head.js' ),
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);
	}
}
add_action( 'wp_enqueue_scripts', 'islamicdilemma_finish_assets', 32 );

/**
 * The running head. It repeats the title and a section heading already on the page, so it is
 * hidden from assistive technology and left out of the tab order.
 */
function islamicdilemma_running_head() {
	if ( ! is_singular( 'post' ) ) {
		return;
	}
	printf(
		'<div class="id-runhead" aria-hidden="true" hidden><div><a href="#" tabindex="-1">%s</a><span></span></div></div>' . "\n",
		esc_html( wp_strip_all_tags( get_the_title() ) )
	);
}
add_action( 'wp_body_open', 'islamicdilemma_running_head' );

/**
 * Printed at the end of an article: the site, the address and the author. Hidden on screen.
 */
function islamicdilemma_print_line() {
	if ( ! is_singular( 'post' ) ) {
		return;
	}
	$parts = array( esc_html( get_bloginfo( 'name' ) ), esc_html( (string) get_permalink() ) );
	if ( islamicdilemma_has_author() ) {
		/* translators: %s: author name. */
		$parts[] = esc_html( sprintf( __( 'Written by %s', 'islamicdilemma' ), islamicdilemma_author()['name'] ) );
	}
	echo '<p class="id-printline">' . implode( ' · ', $parts ) . '</p>' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- each part is escaped above.
}
add_action( 'wp_footer', 'islamicdilemma_print_line', 5 );
