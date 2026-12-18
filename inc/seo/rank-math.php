<?php
/**
 * Rank Math, when it is active, prints the head tags. This file hands it the
 * theme's own values, so the pages meet .claude/SEO.md with the plugin on:
 *
 * - the title tag from islamicdilemma_title_parts(): the short page part from
 *   inc/data/seo-titles.json, a vertical bar, then the site title;
 * - the meta description, og:description and twitter:description from
 *   islamicdilemma_meta_description() (the excerpt);
 * - the theme's share image where Rank Math finds none;
 * - the author's name in the "Written by" label, and no labels on the front page;
 * - the theme's JSON-LD graph (Person, never Organization) in place of Rank Math's.
 *
 * A title or description typed into Rank Math's box on a post, page or term
 * wins over the theme's. Filter islamicdilemma_rank_math_bridge to false to
 * leave Rank Math's output alone.
 *
 * Hooks checked against Rank Math 1.0.284: rank_math/frontend/title and
 * rank_math/frontend/description (Paper), rank_math/opengraph/{network}/{tag}
 * (OpenGraph::tag), rank_math/opengraph/{network}/add_additional_images
 * (Image), rank_math/opengraph/slack_enhanced_data (Slack) and
 * rank_math/json_ld (JsonLD, which prints nothing when the data is empty).
 *
 * @package islamicdilemma
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Whether the theme feeds Rank Math its values.
 *
 * @return bool
 */
function islamicdilemma_rank_math_bridge() {
	return defined( 'RANK_MATH_VERSION' ) && (bool) apply_filters( 'islamicdilemma_rank_math_bridge', true );
}

/**
 * Whether the owner typed a value for this field into Rank Math's box on the
 * current post, page or term.
 *
 * @param string $field Rank Math meta field without its prefix: title, description.
 * @return bool
 */
function islamicdilemma_rank_math_own( $field ) {
	$key = 'rank_math_' . $field;
	if ( is_home() && ! is_front_page() ) {
		$id = (int) get_option( 'page_for_posts' );
		return $id && '' !== trim( (string) get_post_meta( $id, $key, true ) );
	}
	if ( is_singular() ) {
		return '' !== trim( (string) get_post_meta( get_queried_object_id(), $key, true ) );
	}
	if ( is_category() || is_tag() || is_tax() ) {
		return '' !== trim( (string) get_term_meta( get_queried_object_id(), $key, true ) );
	}
	return false;
}

/**
 * Short-circuit value for pre_get_document_title while the theme builds its
 * own title: empty, so WordPress builds the title from its parts.
 *
 * @return string
 */
function islamicdilemma_rank_math_core_title() {
	return '';
}

/**
 * The title tag: the theme's format in place of Rank Math's template.
 *
 * Rank Math answers pre_get_document_title with this filter's result. To build
 * the theme's title, WordPress builds the title from its parts once more, with
 * islamicdilemma_title_parts() switched on and Rank Math's answer set aside.
 * The inner pass reaches this filter again and is let through unchanged.
 *
 * @param string $title Rank Math's title.
 * @return string
 */
function islamicdilemma_rank_math_title( $title ) {
	static $busy = false;
	if ( $busy || ! islamicdilemma_rank_math_bridge() || is_feed() || is_404() || islamicdilemma_rank_math_own( 'title' ) ) {
		return $title;
	}
	$busy = true;
	islamicdilemma_seo_shaping( true );
	add_filter( 'pre_get_document_title', 'islamicdilemma_rank_math_core_title', PHP_INT_MAX );
	$ours = wp_get_document_title();
	remove_filter( 'pre_get_document_title', 'islamicdilemma_rank_math_core_title', PHP_INT_MAX );
	islamicdilemma_seo_shaping( false );
	$busy = false;
	// Rank Math escapes the title itself; hand it plain text.
	$ours = trim( html_entity_decode( wp_strip_all_tags( $ours ), ENT_QUOTES, 'UTF-8' ) );
	return '' !== $ours ? $ours : $title;
}
add_filter( 'rank_math/frontend/title', 'islamicdilemma_rank_math_title', 20 );

/**
 * The description: the theme's, from the excerpt, for the meta tag and for
 * the Open Graph and Twitter tags alike.
 *
 * @param string $description Rank Math's description.
 * @return string
 */
function islamicdilemma_rank_math_description( $description ) {
	if ( ! islamicdilemma_rank_math_bridge() || is_404() || islamicdilemma_rank_math_own( 'description' ) ) {
		return $description;
	}
	$ours = islamicdilemma_meta_description();
	return '' !== $ours ? $ours : $description;
}
add_filter( 'rank_math/frontend/description', 'islamicdilemma_rank_math_description', 20 );
add_filter( 'rank_math/opengraph/facebook/og_description', 'islamicdilemma_rank_math_description', 20 );
add_filter( 'rank_math/opengraph/twitter/twitter_description', 'islamicdilemma_rank_math_description', 20 );

/**
 * The theme's share image (islamicdilemma_page_image()) when Rank Math has
 * none for the page, as on the front page, whose sections come from patterns.
 *
 * @param object $images Rank Math's image list for one network.
 */
function islamicdilemma_rank_math_image( $images ) {
	if ( ! islamicdilemma_rank_math_bridge() || ! is_object( $images ) || ! method_exists( $images, 'has_images' ) || ! method_exists( $images, 'add_image' ) ) {
		return;
	}
	if ( $images->has_images() ) {
		return;
	}
	$image = islamicdilemma_page_image();
	if ( empty( $image['url'] ) ) {
		return;
	}
	$images->add_image(
		array(
			'url'    => $image['url'],
			'width'  => $image['width'],
			'height' => $image['height'],
			'alt'    => $image['alt'],
		)
	);
}
add_action( 'rank_math/opengraph/facebook/add_additional_images', 'islamicdilemma_rank_math_image' );
add_action( 'rank_math/opengraph/twitter/add_additional_images', 'islamicdilemma_rank_math_image' );

/**
 * The labels Slack and X show under a shared link: the author's name in
 * "Written by" in place of the login name, and none on the front page, whose
 * text comes from patterns and has no reading time of its own.
 *
 * @param array $data Label => value.
 * @return array
 */
function islamicdilemma_rank_math_labels( $data ) {
	if ( ! islamicdilemma_rank_math_bridge() || ! is_array( $data ) ) {
		return $data;
	}
	if ( is_front_page() ) {
		return array();
	}
	$written = __( 'Written by', 'seo-by-rank-math' ); // phpcs:ignore WordPress.WP.I18n.TextDomainMismatch
	if ( isset( $data[ $written ] ) && islamicdilemma_has_author() ) {
		$data[ $written ] = islamicdilemma_author()['name'];
	}
	return $data;
}
add_filter( 'rank_math/opengraph/slack_enhanced_data', 'islamicdilemma_rank_math_labels', 20 );

/**
 * No Rank Math graph: islamicdilemma_seo_head() prints the theme's instead,
 * so the page carries one graph, with the author as a Person.
 *
 * @param array $data Rank Math's schema nodes.
 * @return array
 */
function islamicdilemma_rank_math_json_ld( $data ) {
	return islamicdilemma_rank_math_bridge() ? array() : $data;
}
add_filter( 'rank_math/json_ld', 'islamicdilemma_rank_math_json_ld', PHP_INT_MAX );
