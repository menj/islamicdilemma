<?php
/**
 * Self-test for the built-in Abstract Box (inc/abstract-box.php) and Citations (inc/citepress.php):
 * the citation text in each style, the author string, the in-text form, and the abstract box markup
 * and text extraction. WordPress is stubbed. Run: php tests/academic-test.php
 *
 * @package islamicdilemma
 */

if ( 'cli' !== PHP_SAPI ) {
	http_response_code( 404 );
	exit;
}

// WordPress supplies str_contains() on PHP 7.4; the stubbed run must do the same.
if ( ! function_exists( 'str_contains' ) ) {
	function str_contains( $haystack, $needle ) {
		return '' === $needle || false !== strpos( $haystack, $needle );
	}
}

define( 'ABSPATH', __DIR__ . '/' );
define( 'ISLAMICDILEMMA_VERSION', 'test' );
$GLOBALS['t_opt'] = array( 'cite_et_al' => 3, 'cite_formats' => array( 'apa', 'mla', 'wikipedia', 'oscola' ), 'cite_author' => '', 'abstract_style' => 'modern', 'abstract_radius' => 8, 'abstract_hover' => 1 );
function islamicdilemma_get_option( $k ) {
	return $GLOBALS['t_opt'][ $k ] ?? null;
}
function islamicdilemma_pick( $in, $key, $allowed, $default ) {
	$v = $in[ $key ] ?? $default;
	return in_array( $v, $allowed, true ) ? $v : $default;
}
function __( $s ) {
	return $s;
}
function esc_html( $s ) {
	return htmlspecialchars( (string) $s, ENT_QUOTES );
}
function esc_attr( $s ) {
	return htmlspecialchars( (string) $s, ENT_QUOTES );
}
function apply_filters( $t, $v ) {
	return $v;
}
function add_filter() {}
function add_action() {}
function add_shortcode() {}
function sanitize_hex_color( $c ) {
	return preg_match( '/^#[0-9a-f]{6}$/i', (string) $c ) ? $c : '';
}
function sanitize_key( $k ) {
	return preg_replace( '/[^a-z0-9_\-]/', '', strtolower( (string) $k ) );
}
function sanitize_text_field( $s ) {
	return trim( strip_tags( (string) $s ) );
}
function wp_kses_post( $s ) {
	return $s;
}
function wp_enqueue_style() {}
function wp_style_is() {
	return true;
}
function get_stylesheet_directory_uri() {
	return 'https://example.org/theme';
}
function wp_strip_all_tags( $s, $b = false ) {
	return trim( strip_tags( (string) $s ) );
}
function do_shortcode( $s ) {
	return $s;
}
function has_block() {
	return false;
}
function has_shortcode( $c, $tag ) {
	return str_contains( $c, '[' . $tag );
}
function get_shortcode_regex( $tags ) {
	return '\\[(\\[?)(' . implode( '|', $tags ) . ')(?![\\w-])([^\\]\\/]*(?:\\/(?!\\])[^\\]\\/]*)*?)(?:(\\/)\\]|\\](?:([^\\[]*+(?:\\[(?!\\/\\2\\])[^\\[]*+)*+)\\[\\/\\2\\])?)(\\]?)';
}

require dirname( __DIR__ ) . '/inc/content/citepress.php';
require dirname( __DIR__ ) . '/inc/content/abstract-box.php';

$pass = 0;
$fail = 0;
function t_is( $what, $got, $want ) {
	global $pass, $fail;
	if ( $got === $want ) {
		++$pass;
	} else {
		++$fail;
		echo "FAIL: $what\n  got:  " . var_export( $got, true ) . "\n  want: " . var_export( $want, true ) . "\n";
	}
}

$d = array(
	'authors' => array( 'Mohd Elfie Nieshaem Juferi' ), 'author' => 'Mohd Elfie Nieshaem Juferi', 'title' => 'On "Q 5:48" & the Gospel', 'sitename' => 'The Injil',
	'permalink' => 'https://injil.help/x/', 'date' => 'December 17, 2026', 'date_dmy' => '17 December 2026', 'publication' => 'March 2, 2026',
	'publication_dmy' => '2 March 2026', 'publication_iso' => '2026-03-02', 'modified' => 'April 1, 2026', 'year' => '2026', 'language' => 'en',
);
t_is( 'APA', islamicdilemma_cite_format( 'apa', $d ), 'Mohd Elfie Nieshaem Juferi. (March 2, 2026). On &quot;Q 5:48&quot; &amp; the Gospel. <em>The Injil</em>. https://injil.help/x/' );
t_is( 'MLA', islamicdilemma_cite_format( 'mla', $d ), 'Mohd Elfie Nieshaem Juferi. "On &quot;Q 5:48&quot; &amp; the Gospel." <em>The Injil</em>, March 2, 2026, https://injil.help/x/' );
t_is( 'Wikipedia template keeps its braces and fills its tokens', str_contains( islamicdilemma_cite_format( 'wikipedia', $d ), '{{cite web |url=https://injil.help/x/ |title=On &quot;Q 5:48&quot; &amp; the Gospel |website=The Injil |author=Mohd Elfie Nieshaem Juferi |date=2 March 2026 |access-date=17 December 2026 |language=en}}' ), true );
t_is( 'OSCOLA', str_contains( islamicdilemma_cite_format( 'oscola', $d ), '&lt;https://injil.help/x/&gt; accessed December 17, 2026' ), true );
t_is( 'unknown style', islamicdilemma_cite_format( 'nope', $d ), '' );
t_is( 'twenty styles', count( islamicdilemma_cite_styles() ), 20 );
t_is( 'no stray token left in any style', array_filter( array_keys( islamicdilemma_cite_styles() ), static fn( $k ) => preg_match( '/(?<!\{)\{[a-z_]+\}/', islamicdilemma_cite_format( $k, $d ) ) ), array() );

t_is( 'one author', islamicdilemma_cite_author_string( array( 'A B' ) ), 'A B' );
t_is( 'two authors', islamicdilemma_cite_author_string( array( 'A B', 'C D' ) ), 'A B & C D' );
t_is( 'three authors', islamicdilemma_cite_author_string( array( 'A B', 'C D', 'E F' ) ), 'A B, C D & E F' );
t_is( 'four authors, et al.', islamicdilemma_cite_author_string( array( 'A B', 'C D', 'E F', 'G H' ) ), 'A B et al.' );
t_is( 'surnames', islamicdilemma_cite_author_string( array( 'Mohd Juferi', 'Ann Lee' ), true ), 'Juferi & Lee' );

t_is( 'enabled styles keep the ticked ones in order', islamicdilemma_cite_enabled_styles(), array( 'apa', 'mla', 'wikipedia', 'oscola' ) );
t_is( 'a shortcode list narrows them', islamicdilemma_cite_enabled_styles( 'mla, bogus, apa' ), array( 'apa', 'mla' ) );
$GLOBALS['t_opt']['cite_formats'] = array();
t_is( 'none ticked falls back to APA', islamicdilemma_cite_enabled_styles(), array( 'apa' ) );

// Abstract box.
$html = islamicdilemma_abstract_render( array( 'title' => 'Abstract', 'title_tag' => 'h2', 'style' => 'academic', 'accent_color' => '#8a1f1f' ), '<p>The text.</p>' );
t_is( 'abstract has the look class', str_contains( $html, 'isd-abstract--academic' ), true );
t_is( 'abstract has the hover class', str_contains( $html, 'isd-abstract--hover' ), true );
t_is( 'abstract title element', str_contains( $html, '<h2 class="isd-abstract__title">Abstract</h2>' ), true );
t_is( 'abstract accent variable', str_contains( $html, '--isd-ab-accent:#8a1f1f;' ), true );
t_is( 'abstract radius variable', str_contains( $html, '--isd-ab-radius:8px;' ), true );
t_is( 'a bad hex is dropped', str_contains( islamicdilemma_abstract_render( array( 'bg_color' => 'red' ), 'x' ), '--isd-ab-bg:' ), false );
t_is( 'a bad title element becomes a div', str_contains( islamicdilemma_abstract_render( array( 'title_tag' => 'script' ), 'x' ), '<div class="isd-abstract__title">' ), true );
t_is( 'unknown look falls back to modern', str_contains( islamicdilemma_abstract_render( array( 'style' => 'zz' ), 'x' ), 'isd-abstract--modern' ), true );
t_is( 'text from a shortcode', islamicdilemma_abstract_text( "Intro.\n[abstract title=\"A\"]First   line.\n<b>Second</b>[/abstract]" ), 'First line. Second' );

echo "\n$pass passed, $fail failed\n";
exit( $fail ? 1 : 0 );
