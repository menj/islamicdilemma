<?php
/**
 * The reading layer on single posts: column and scale, the opening paragraph, numbered sections,
 * quotations and the contents list (assets/css/reading.css, assets/js/reading.js).
 *
 * @since 1.10.0
 * @package islamicdilemma
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Wrap the first words of the lead paragraph, to be set in letterspaced capitals. The words stay as
 * written. Three words, or four so that "the Islamic Dilemma" is not cut in two; the phrase ends
 * early at punctuation. A lead that opens with a tag or a quotation mark is left alone.
 *
 * @param string $content Content.
 * @return string
 */
function islamicdilemma_reading_opening( $content ) {
	$out = preg_replace_callback(
		'/(<p class="(?:[^"]* )?is-style-lead(?: [^"]*)?">)([^<]+)/u',
		static function ( $m ) {
			$text = $m[2];
			if ( ! preg_match( '/^[\p{L}\p{N}ʿʾ]/u', $text ) || ! preg_match( '/^(?:[^\s,.;:!?“”"(]+)(?:\s+[^\s,.;:!?“”"(]+){0,2}(?:(?<=Islamic)\s+Dilemma(?![\p{L}’\']))?/u', $text, $words ) ) {
				return $m[0];
			}
			return $m[1] . '<span class="id-opening">' . $words[0] . '</span>' . substr( $text, strlen( $words[0] ) );
		},
		$content,
		1
	);
	return null === $out ? $content : $out;
}

/**
 * The content filter. It runs before the contextual links, which may then link a phrase inside the span.
 *
 * @param string $content Content.
 * @return string
 */
function islamicdilemma_reading_content( $content ) {
	if ( ! is_singular( 'post' ) || ! in_the_loop() || ! is_main_query() ) {
		return $content;
	}
	return islamicdilemma_reading_opening( $content );
}
add_filter( 'the_content', 'islamicdilemma_reading_content', 12 );

/**
 * Stylesheet and contents marker.
 */
function islamicdilemma_reading_assets() {
	if ( ! is_singular( 'post' ) ) {
		return;
	}
	wp_enqueue_style( 'islamicdilemma-reading', get_stylesheet_directory_uri() . '/assets/css/reading.css', array( 'islamicdilemma-theme' ), islamicdilemma_asset_version( 'assets/css/reading.css' ) );
	wp_enqueue_script(
		'islamicdilemma-reading',
		get_stylesheet_directory_uri() . '/assets/js/reading.js',
		array(),
		islamicdilemma_asset_version( 'assets/js/reading.js' ),
		array( 'in_footer' => true, 'strategy' => 'defer' )
	);
}
add_action( 'wp_enqueue_scripts', 'islamicdilemma_reading_assets', 31 );
