<?php
/**
 * Pullquotes: the framed card style, loaded only where a pullquote appears,
 * and hidden from screen readers when it repeats words already in the post.
 *
 * @package islamicdilemma
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Load assets/css/pullquote.css with the core pullquote block, on the front
 * end and in the editor, and only on a page that has one.
 */
function islamicdilemma_pullquote_style() {
	wp_enqueue_block_style(
		'core/pullquote',
		array(
			'handle' => 'islamicdilemma-pullquote',
			'src'    => get_stylesheet_directory_uri() . '/assets/css/pullquote.css',
			'path'   => get_stylesheet_directory() . '/assets/css/pullquote.css',
			'ver'    => islamicdilemma_asset_version( 'assets/css/pullquote.css' ),
		)
	);
}
add_action( 'init', 'islamicdilemma_pullquote_style' );

/**
 * The plain text of a piece of markup, with its spacing collapsed.
 *
 * @param string $html Markup.
 * @return string
 */
function islamicdilemma_pullquote_plain( $html ) {
	$text = html_entity_decode( wp_strip_all_tags( (string) $html ), ENT_QUOTES | ENT_HTML5, 'UTF-8' );
	return trim( (string) preg_replace( '/\s+/u', ' ', $text ) );
}

/**
 * A pullquote that repeats a sentence of the post is read once, in the text:
 * it gets aria-hidden. A pullquote whose words are not found elsewhere in the
 * post (a quotation from another source, say) stays readable.
 *
 * @param string $content Rendered block.
 * @param array  $block   Parsed block.
 * @return string
 */
function islamicdilemma_pullquote_repeat( $content, $block ) {
	$post = get_post();
	if ( ! $post ) {
		return $content;
	}
	$quote = islamicdilemma_pullquote_plain( preg_replace( '#<cite\b.*?</cite>#is', '', (string) ( $block['innerHTML'] ?? $content ) ) );
	if ( '' === $quote ) {
		return $content;
	}
	// The post without its pullquotes: the quote must appear in the text itself.
	$text = islamicdilemma_pullquote_plain( preg_replace( '#<!-- wp:pullquote.*?<!-- /wp:pullquote -->#s', ' ', (string) $post->post_content ) );
	if ( false === mb_strpos( $text, $quote ) ) {
		return $content;
	}
	$tags = new WP_HTML_Tag_Processor( $content );
	if ( $tags->next_tag( 'figure' ) ) {
		$tags->set_attribute( 'aria-hidden', 'true' );
	}
	return $tags->get_updated_html();
}
add_filter( 'render_block_core/pullquote', 'islamicdilemma_pullquote_repeat', 10, 2 );
