<?php
/**
 * Self-test for the end mark (inc/content/endmark.php) and the Academic settings
 * (inc/content/academic-options.php): where the mark goes, which paragraphs never take it, the
 * picture, and what the settings screen accepts. WordPress is stubbed.
 * Run: php tests/endmark-test.php
 *
 * @package islamicdilemma
 */

if ( 'cli' !== PHP_SAPI ) {
	http_response_code( 404 );
	exit;
}

define( 'ABSPATH', __DIR__ . '/' );
define( 'ISLAMICDILEMMA_VERSION', 'test' );
$GLOBALS['t_opt'] = array();
function __( $s ) {
	return $s;
}
function esc_html( $s ) {
	return htmlspecialchars( (string) $s, ENT_QUOTES );
}
function esc_url( $u ) {
	return htmlspecialchars( (string) $u, ENT_QUOTES );
}
function esc_url_raw( $u ) {
	return preg_match( '#^https?://#i', $u ) ? $u : '';
}
function wp_parse_url( $u, $c = -1 ) {
	return parse_url( $u, $c );
}
function absint( $n ) {
	return abs( (int) $n );
}
function sanitize_key( $k ) {
	return preg_replace( '/[^a-z0-9_\-]/', '', strtolower( (string) $k ) );
}
function sanitize_text_field( $s ) {
	return trim( strip_tags( (string) $s ) );
}
function sanitize_hex_color( $c ) {
	return preg_match( '/^#[0-9a-f]{6}$/i', (string) $c ) ? $c : '';
}
function wp_parse_args( $a, $d ) {
	return array_merge( $d, (array) $a );
}
function get_option() {
	return $GLOBALS['t_opt'];
}
function add_filter() {}
function add_action() {}
function add_shortcode() {}
function islamicdilemma_abstract_styles() {
	return array( 'modern' => 'Modern', 'academic' => 'Academic', 'minimal' => 'Minimal', 'card' => 'Card', 'ruled' => 'Ruled', 'editorial' => 'Editorial', 'summary' => 'Summary', 'bulletin' => 'Bulletin' );
}

require dirname( __DIR__ ) . '/inc/content/endmark.php';
// The real getter, reading the stubbed option.
require dirname( __DIR__ ) . '/inc/content/academic-options.php';

$pass = 0;
$fail = 0;
function t_check( $ok, $what ) {
	global $pass, $fail;
	if ( $ok ) {
		++$pass;
	} else {
		++$fail;
		echo "FAIL: $what\n";
	}
}

$mark = '<span class="isd-endmark" aria-hidden="true">✦</span>';

// The last running paragraph, before the Notes.
$body = "<p>First.</p>\n<p>Last paragraph.</p>\n<h2 class=\"wp-block-heading notes-title\">Notes</h2>\n<ol class=\"wp-block-list is-style-notes\"><li id=\"n1\">A note.</li></ol>";
$out  = islamicdilemma_endmark_insert( $body, '✦' );
t_check( str_contains( $out, 'Last paragraph.' . $mark . '</p>' ), 'mark closes the last paragraph before the Notes' );
t_check( 1 === substr_count( $out, 'isd-endmark' ), 'one mark only' );
t_check( ! str_contains( $out, 'A note.' . $mark ), 'no mark in the notes' );
$plain = "<p>One.</p>\n<p>Two.</p>";
t_check( str_contains( islamicdilemma_endmark_insert( $plain, '✦' ), 'Two.' . $mark . '</p>' ), 'mark at the end of a page with no notes' );

// Not inside a quotation, list, fold or figure.
foreach ( array( 'blockquote', 'ul', 'details', 'figure' ) as $tag ) {
	$html = "<p>Text.</p>\n<{$tag}><p>Inside.</p>";
	t_check( islamicdilemma_endmark_insert( $html, '✦' ) === $html, "no mark when the last paragraph is inside <$tag>" );
}
// Not inside a verse card, a column or an answer box.
foreach ( array( 'wp-block-group is-style-ayah', 'wp-block-column', 'wp-block-group answer-box' ) as $class ) {
	$html = "<p>Text.</p>\n<div class=\"{$class}\"><p>Inside.</p>";
	t_check( islamicdilemma_endmark_insert( $html, '✦' ) === $html, "no mark when the last paragraph is inside div.$class" );
}
// A closed card does not matter.
$closed = "<div class=\"wp-block-group is-style-ayah\"><p>Verse.</p></div>\n<p>After.</p>";
t_check( str_contains( islamicdilemma_endmark_insert( $closed, '✦' ), 'After.' . $mark . '</p>' ), 'a closed verse card does not block the mark' );
// Not after a lead, a verse reference or an Arabic line.
foreach ( array( 'is-style-lead', 'is-style-verse-ref', 'is-style-arabic', 'ayah-translation' ) as $class ) {
	$html = "<p>Text.</p>\n<p class=\"{$class}\">Line.</p>";
	t_check( islamicdilemma_endmark_insert( $html, '✦' ) === $html, "no mark after p.$class" );
}
t_check( islamicdilemma_endmark_insert( '<h2>Only a heading</h2>', '✦' ) === '<h2>Only a heading</h2>', 'no paragraph, no mark' );
t_check( str_contains( islamicdilemma_endmark_insert( '<p>A &amp; B.</p>', '<b>' ), '&lt;b&gt;' ), 'the glyph is escaped' );

// Placement: on its own line before the Notes, or at the end.
$notes = '<p>Text.</p><h2 class="wp-block-heading notes-title">Notes</h2><ol class="is-style-notes"><li>One.</li></ol>';
$out   = islamicdilemma_endmark_insert( $notes, '✦', 'notes' );
t_check( str_contains( $out, '<p class="isd-endmark-line">' . $mark . '</p><h2 class="wp-block-heading notes-title">' ), 'notes placement: its own line before the Notes' );
t_check( '<p>Text.</p><p class="isd-endmark-line">' . $mark . '</p>' === islamicdilemma_endmark_insert( '<p>Text.</p>', '✦', 'append' ), 'append placement: its own line at the end' );

// The mark as HTML.
$GLOBALS['t_opt'] = array( 'endmark_symbol' => 'star' );
t_check( str_contains( islamicdilemma_endmark_html(), '✦' ), 'the symbol mark' );
$GLOBALS['t_opt'] = array( 'endmark_type' => 'image', 'endmark_image' => 'https://example.org/m.png', 'endmark_image_size' => 20 );
t_check( str_contains( islamicdilemma_endmark_html(), '<img src="https://example.org/m.png" alt="" width="20" height="20"' ), 'the picture mark' );
$GLOBALS['t_opt']['endmark_image'] = 'https://example.org/m.svg';
t_check( ! str_contains( islamicdilemma_endmark_html(), '<img' ), 'an SVG picture is refused by default' );
$GLOBALS['t_opt']['endmark_svg'] = 1;
t_check( str_contains( islamicdilemma_endmark_html(), '<img' ), 'an SVG picture is allowed when switched on' );
t_check( array( 12, 40 ) === islamicdilemma_endmark_ids( '12, 40 12 x' ), 'ID lists are whole numbers without repeats' );

// The settings screen's input.
$s = islamicdilemma_sanitize_options(
	array(
		'endmark_placement' => 'notes', 'endmark_image' => 'javascript:alert(1)', 'endmark_image_size' => 200, 'endmark_margin' => '0.5em; color:red',
		'endmark_exclude_posts' => '3, 5 x 3', 'abstract_style' => 'bulletin', 'abstract_accent' => '#8a1f1f', 'abstract_bg' => 'red',
		'cite_formats' => array( 'mla', 'zzz', 'apa' ), 'cite_style' => 'ieee', 'cite_et_al' => 0, 'cite_types' => array( 'post', 'nope' ),
	)
);
t_check( 'notes' === $s['endmark_placement'], 'placement kept' );
t_check( '' === $s['endmark_image'], 'a javascript: picture address is dropped' );
t_check( 64 === $s['endmark_image_size'], 'picture size capped at 64' );
t_check( '' === $s['endmark_margin'], 'a margin with extra CSS is dropped' );
t_check( '3, 5' === $s['endmark_exclude_posts'], 'post IDs cleaned' );
t_check( 'bulletin' === $s['abstract_style'] && '#8a1f1f' === $s['abstract_accent'] && '' === $s['abstract_bg'], 'abstract look and colours' );
t_check( array( 'apa', 'mla' ) === $s['cite_formats'], 'citation styles keep the known ones in order' );
t_check( 'apa' === $s['cite_style'], 'a style that is not offered falls back to the first offered' );
t_check( 1 === $s['cite_et_al'] && array( 'post' ) === $s['cite_types'], 'et al. at least 1; unknown types dropped' );
t_check( 0 === $s['cite_auto'] && 0 === $s['endmark'], 'unchecked switches save as off' );

// The read more gate's input.
$g = islamicdilemma_sanitize_options( array( 'gate_height' => 99999, 'gate_breakpoint' => 5, 'gate_scheme' => 'neon', 'gate_fade' => 'red', 'gate_button_text' => '#abcdef', 'gate_label' => '', 'gate_exclude_posts' => '4, 4 z 9', 'gate_types' => array( 'page', 'nope' ), 'gate_devices' => 'tablet' ) );
t_check( 4000 === $g['gate_height'] && 320 === $g['gate_breakpoint'], 'gate height and phone width are clamped' );
t_check( 'theme' === $g['gate_scheme'] && 'all' === $g['gate_devices'], 'an unknown scheme or device falls back' );
t_check( '#ffffff' === $g['gate_fade'] && '#abcdef' === $g['gate_button_text'], 'a bad colour falls back to the default, a good one stays' );
t_check( 'Read Full Article' === $g['gate_label'] && '4, 9' === $g['gate_exclude_posts'] && array( 'page' ) === $g['gate_types'], 'label, IDs and types are cleaned' );
t_check( 0 === $g['gate'], 'an unchecked gate saves as off' );

echo "\n$pass passed, $fail failed\n";
exit( $fail ? 1 : 0 );
