<?php
/**
 * Self-test for inc/seo/rank-math.php. Run: php tests/rank-math-bridge-test.php
 *
 * WordPress and Rank Math are stood in for by the few functions the bridge
 * touches. The stand-in for Rank Math copies the order of the real plugin
 * (1.0.284): it answers pre_get_document_title at priority 15 with a title
 * that passed through rank_math/frontend/title, and caches it. The test
 * checks that the title tag comes out in the theme's format, that the
 * nested title pass does not loop, that a title typed into Rank Math's box
 * wins, and that the description, share image, labels and schema follow.
 *
 * @package islamicdilemma
 */

if ( 'cli' !== PHP_SAPI ) {
	exit;
}

define( 'ABSPATH', __DIR__ );
define( 'RANK_MATH_VERSION', '1.0.284' );

$GLOBALS['rmt_hooks'] = array();
$GLOBALS['rmt_view']  = 'front';
$GLOBALS['rmt_meta']  = array();

function add_filter( $hook, $cb, $priority = 10, $args = 1 ) {
	$GLOBALS['rmt_hooks'][ $hook ][ $priority ][] = array( $cb, $args );
	return true;
}
function add_action( $hook, $cb, $priority = 10, $args = 1 ) {
	return add_filter( $hook, $cb, $priority, $args );
}
function remove_filter( $hook, $cb, $priority = 10 ) {
	foreach ( $GLOBALS['rmt_hooks'][ $hook ][ $priority ] ?? array() as $i => $entry ) {
		if ( $entry[0] === $cb ) {
			unset( $GLOBALS['rmt_hooks'][ $hook ][ $priority ][ $i ] );
		}
	}
	return true;
}
function apply_filters( $hook, $value, ...$rest ) {
	$list = $GLOBALS['rmt_hooks'][ $hook ] ?? array();
	ksort( $list );
	foreach ( $list as $entries ) {
		foreach ( $entries as $entry ) {
			$value = call_user_func_array( $entry[0], array_slice( array_merge( array( $value ), $rest ), 0, $entry[1] ) );
		}
	}
	return $value;
}
function do_action( $hook, ...$args ) {
	$list = $GLOBALS['rmt_hooks'][ $hook ] ?? array();
	ksort( $list );
	foreach ( $list as $entries ) {
		foreach ( $entries as $entry ) {
			call_user_func_array( $entry[0], $args );
		}
	}
}
function __( $text ) {
	return $text;
}
function esc_html( $text ) {
	return htmlspecialchars( (string) $text, ENT_QUOTES, 'UTF-8' );
}
function wp_strip_all_tags( $text ) {
	return trim( strip_tags( (string) $text ) );
}
function wp_html_excerpt( $text, $length, $more = '' ) {
	return mb_strlen( $text ) > $length ? mb_substr( $text, 0, $length ) . $more : $text;
}
function is_front_page() {
	return 'front' === $GLOBALS['rmt_view'];
}
function is_singular( $types = '' ) {
	return in_array( $GLOBALS['rmt_view'], array( 'front', 'page' ), true );
}
function is_page() {
	return is_singular();
}
function is_feed() {
	return false;
}
function is_404() {
	return false;
}
function is_search() {
	return false;
}
function is_home() {
	return 'posts' === $GLOBALS['rmt_view'];
}
function is_category() {
	return false;
}
function is_tag() {
	return false;
}
function is_tax() {
	return false;
}
function get_queried_object_id() {
	return is_front_page() ? 1 : 2;
}
function get_queried_object() {
	return get_post( get_queried_object_id() );
}
function get_post( $id ) {
	$posts = array(
		1 => (object) array( 'ID' => 1, 'post_type' => 'page', 'post_name' => 'home', 'post_title' => 'Home', 'post_excerpt' => 'Front page excerpt.', 'post_content' => '' ),
		2 => (object) array( 'ID' => 2, 'post_type' => 'page', 'post_name' => 'muslim-response', 'post_title' => 'The Islamic Dilemma, answered in full', 'post_excerpt' => 'Response excerpt.', 'post_content' => '' ),
	);
	return $posts[ $id ] ?? null;
}
function get_option( $name ) {
	return 'page_on_front' === $name ? 1 : ( 'page_for_posts' === $name ? 3 : '' );
}
function get_post_meta( $id, $key ) {
	return $GLOBALS['rmt_meta'][ $id ][ $key ] ?? '';
}
function get_term_meta() {
	return '';
}
function get_bloginfo( $what ) {
	return 'name' === $what ? 'Islamic Dilemma Is No Dilemma' : 'A Muslim reply to the “Islamic Dilemma” argument';
}
function get_stylesheet_directory() {
	return dirname( __DIR__ );
}
function get_stylesheet_directory_uri() {
	return 'https://example.test/wp-content/themes/islamicdilemma';
}
function get_post_thumbnail_id() {
	return 0;
}
function islamicdilemma_has_author() {
	return true;
}
function islamicdilemma_author() {
	return array( 'name' => 'Mohd Elfie Nieshaem Juferi' );
}

/** WordPress's wp_get_document_title(), cut down to the parts these views use. */
function wp_get_document_title() {
	$title = apply_filters( 'pre_get_document_title', '' );
	if ( ! empty( $title ) ) {
		return $title;
	}
	$post  = get_queried_object();
	$parts = is_front_page()
		? array( 'title' => get_bloginfo( 'name' ), 'tagline' => get_bloginfo( 'description' ) )
		: array( 'title' => $post->post_title, 'site' => get_bloginfo( 'name' ) );
	$sep   = apply_filters( 'document_title_separator', '-' );
	$parts = apply_filters( 'document_title_parts', $parts );
	return esc_html( implode( " $sep ", array_filter( $parts ) ) );
}

/** Rank Math's Paper and Head, in the order the plugin runs them. */
final class RMT_Paper {
	public static $title = null;
	public static $calls = 0;
	public static function title() {
		++self::$calls;
		if ( null !== self::$title ) {
			return self::$title;
		}
		$post        = get_queried_object();
		$computed    = apply_filters( 'rank_math/frontend/title', ( is_front_page() ? 'Home' : $post->post_title ) . ' | Islamic Dilemma.info' );
		self::$title = esc_html( wp_strip_all_tags( $computed ) );
		return self::$title;
	}
}
add_filter(
	'pre_get_document_title',
	static function ( $title ) {
		$generated = RMT_Paper::title();
		return '' !== $generated ? $generated : $title;
	},
	15
);

/** Rank Math's image list for one network. */
final class RMT_Images {
	public $images = array();
	public function has_images() {
		return ! empty( $this->images );
	}
	public function add_image( $attachment ) {
		$this->images[ $attachment['url'] ] = $attachment;
	}
}

$rmt_fail = 0;
function rmt_check( $ok, $label ) {
	global $rmt_fail;
	echo ( $ok ? 'ok   ' : 'FAIL ' ) . $label . "\n";
	if ( ! $ok ) {
		++$rmt_fail;
	}
}

require dirname( __DIR__ ) . '/inc/seo/seo.php';
require dirname( __DIR__ ) . '/inc/seo/rank-math.php';

rmt_check( ! islamicdilemma_seo_enabled(), 'the theme stands down for Rank Math' );
rmt_check( islamicdilemma_rank_math_bridge(), 'the bridge is on' );

// Front page: the short part from seo-titles.json, then the site title.
$short = json_decode( (string) file_get_contents( dirname( __DIR__ ) . '/inc/data/seo-titles.json' ), true )['titles'];
$title = html_entity_decode( wp_get_document_title(), ENT_QUOTES, 'UTF-8' );
rmt_check( $short['front_page'] . ' | Islamic Dilemma Is No Dilemma' === $title, "front page title is \"$title\"" );
rmt_check( RMT_Paper::$calls <= 3, 'the nested title pass ends (' . RMT_Paper::$calls . ' calls)' );
rmt_check( ! islamicdilemma_seo_shaping(), 'shaping is off again afterwards' );
rmt_check( 'Front page excerpt.' === apply_filters( 'rank_math/frontend/description', '' ), 'front page description is the excerpt' );
rmt_check( 'Front page excerpt.' === apply_filters( 'rank_math/opengraph/twitter/twitter_description', '' ), 'twitter description follows' );
rmt_check( array() === apply_filters( 'rank_math/opengraph/slack_enhanced_data', array( 'Written by' => 'islamicdilemma' ) ), 'no labels on the front page' );

$images = new RMT_Images();
do_action( 'rank_math/opengraph/facebook/add_additional_images', $images );
rmt_check( 1 === count( $images->images ) && false !== strpos( (string) key( $images->images ), 'og-default.webp' ), 'front page gets the default share image' );
rmt_check( array() === apply_filters( 'rank_math/json_ld', array( 'Organization' => array() ) ), 'Rank Math prints no graph' );

// An inner page: short part, and the owner's own Rank Math title wins.
$GLOBALS['rmt_view'] = 'page';
RMT_Paper::$title    = null;
$title = html_entity_decode( wp_get_document_title(), ENT_QUOTES, 'UTF-8' );
rmt_check( $short['page:muslim-response'] . ' | Islamic Dilemma Is No Dilemma' === $title, "inner page title is \"$title\"" );
rmt_check( array( 'Written by' => 'Mohd Elfie Nieshaem Juferi' ) === apply_filters( 'rank_math/opengraph/slack_enhanced_data', array( 'Written by' => 'islamicdilemma' ) ), 'author name in the Written by label' );

$GLOBALS['rmt_meta'][2]['rank_math_title'] = 'Typed in Rank Math';
RMT_Paper::$title = null;
$title = html_entity_decode( wp_get_document_title(), ENT_QUOTES, 'UTF-8' );
rmt_check( 'Typed in Rank Math | Islamic Dilemma.info' !== $title && false === strpos( $title, 'Islamic Dilemma Is No Dilemma' ), "a title typed into Rank Math wins (\"$title\")" );

$GLOBALS['rmt_view'] = 'posts';
$GLOBALS['rmt_meta'][3]['rank_math_title'] = 'Enrichment title';
$GLOBALS['rmt_meta'][3]['rank_math_description'] = ' ';
rmt_check( islamicdilemma_rank_math_own( 'title' ) && ! islamicdilemma_rank_math_own( 'description' ), 'Posts page overrides are independent per field' );
$GLOBALS['rmt_meta'][3]['rank_math_description'] = 'Custom summary';
rmt_check( 'Custom summary' === apply_filters( 'rank_math/frontend/description', 'Custom summary' ), 'Posts page keeps its Rank Math description' );
rmt_check( 'Enrichment title' === apply_filters( 'rank_math/frontend/title', 'Enrichment title' ), 'Posts page keeps its Rank Math title' );

echo $rmt_fail ? "\n$rmt_fail failed\n" : "\nAll passed\n";
exit( $rmt_fail ? 1 : 0 );
