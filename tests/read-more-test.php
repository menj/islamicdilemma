<?php
/**
 * Self-test for the built-in read more gate (inc/content/read-more.php): when it applies, the markup it
 * appends, the colour schemes and the list helpers. WordPress is stubbed. Run: php tests/read-more-test.php
 *
 * @package islamicdilemma
 */

if ( 'cli' !== PHP_SAPI ) {
	http_response_code( 404 );
	exit;
}

define( 'ABSPATH', __DIR__ . '/' );
define( 'ISLAMICDILEMMA_VERSION', 'test' );
class WP_Post {
	public $ID = 5;
	public $post_content = '';
}
$GLOBALS['o'] = array(
	'gate' => 1, 'gate_types' => array( 'post' ), 'gate_min_words' => 5, 'gate_exclude_posts' => '', 'gate_exclude_terms' => '',
	'gate_skip_logged_in' => 0, 'gate_label' => 'Read Full Article', 'gate_scheme' => 'auto',
	'gate_fade' => '#aa0000', 'gate_button_bg' => '', 'gate_button_text' => '#00aa00', 'gate_button_border' => '', 'gate_hover_bg' => '', 'gate_hover_text' => '',
);
$GLOBALS['post']  = new WP_Post();
$GLOBALS['terms'] = false;
$GLOBALS['user']  = false;
function islamicdilemma_get_option( $k = null ) {
	return null === $k ? $GLOBALS['o'] : ( $GLOBALS['o'][ $k ] ?? null );
}
function islamicdilemma_option_defaults() {
	return array( 'gate_fade' => '#ffffff', 'gate_button_bg' => '#ffffff', 'gate_button_text' => '#111111', 'gate_button_border' => '#111111', 'gate_hover_bg' => '#111111', 'gate_hover_text' => '#ffffff' );
}
function add_action() {}
function add_filter() {}
function apply_filters( $t, $v ) {
	return $v;
}
function esc_html( $s ) {
	return htmlspecialchars( (string) $s, ENT_QUOTES );
}
function absint( $n ) {
	return abs( (int) $n );
}
function strip_shortcodes( $s ) {
	return $s;
}
function wp_strip_all_tags( $s ) {
	return trim( strip_tags( (string) $s ) );
}
function is_admin() {
	return false;
}
function did_action() {
	return 1;
}
function is_feed() {
	return false;
}
function is_singular() {
	return true;
}
function is_user_logged_in() {
	return $GLOBALS['user'];
}
function get_queried_object() {
	return $GLOBALS['post'];
}
function get_queried_object_id() {
	return $GLOBALS['post']->ID;
}
function get_the_ID() {
	return $GLOBALS['post']->ID;
}
function post_password_required() {
	return false;
}
function has_term() {
	return $GLOBALS['terms'];
}
function doing_action() {
	return false;
}
function doing_filter() {
	return false;
}
function wp_print_inline_script_tag() {}
$GLOBALS['islamicdilemma_loaded'] = array();

require dirname( __DIR__ ) . '/inc/content/read-more.php';

$pass = 0;
$fail = 0;
function t_is( $name, $got, $want ) {
	global $pass, $fail;
	if ( $got === $want ) {
		++$pass;
		echo "ok   $name\n";
	} else {
		++$fail;
		echo "FAIL $name\n  got:  " . var_export( $got, true ) . "\n  want: " . var_export( $want, true ) . "\n";
	}
}

t_is( 'ids', islamicdilemma_gate_ids( '3, 7 7;x 0,12' ), array( 3, 7, 12 ) );
t_is( 'words', islamicdilemma_gate_words( '<p>Bismillah ir rahman</p> ir rahim' ), 5 );
t_is( 'words arabic', islamicdilemma_gate_words( 'بسم الله الرحمن' ), 3 );

$s = islamicdilemma_gate_scheme( 'dark', $GLOBALS['o'] );
t_is( 'dark scheme', array( $s['fade'], $s['button-text'], $s['button-hover-text'] ), array( '#121212', '#f2f2f2', '#121212' ) );
$s = islamicdilemma_gate_scheme( 'custom', $GLOBALS['o'] );
t_is( 'custom scheme keeps saved colours and fills the rest', array( $s['fade'], $s['button-text'], $s['button-bg'] ), array( '#aa0000', '#00aa00', '#ffffff' ) );
$s = islamicdilemma_gate_scheme( 'theme', $GLOBALS['o'] );
t_is( 'theme scheme uses the palette and the pill', array( false !== strpos( $s['button-bg'], '--wp--preset--color--gold' ), false !== strpos( $s['fade'], '--wp--preset--color--paper' ), '999px' === $s['radius'] ), array( true, true, true ) );
$s = islamicdilemma_gate_scheme( 'auto', $GLOBALS['o'] );
t_is( 'auto scheme follows the palette', false !== strpos( $s['fade'], '--wp--preset--color--paper' ), true );

$GLOBALS['post']->post_content = 'one two three four five six seven eight';
t_is( 'applies to a long post', islamicdilemma_gate_applies(), true );
$out = islamicdilemma_gate_append( '<p>Text</p>' );
t_is( 'markup', $out, '<p>Text</p><div class="isd-gate" data-nosnippet><button type="button" class="isd-gate__button" aria-expanded="false">Read Full Article</button></div>' );
t_is( 'no second button', islamicdilemma_gate_append( $out ), $out );

$base = $GLOBALS['o'];
foreach ( array(
	'switched off'       => array( 'gate' => 0 ),
	'no post types'      => array( 'gate_types' => array() ),
	'too short'          => array( 'gate_min_words' => 9 ),
	'excluded post'      => array( 'gate_exclude_posts' => '3, 5' ),
	'signed in'          => array( 'gate_skip_logged_in' => 1 ),
	'excluded category'  => array( 'gate_exclude_terms' => '9' ),
) as $name => $over ) {
	$GLOBALS['o']    = array_merge( $base, $over );
	$GLOBALS['user'] = isset( $over['gate_skip_logged_in'] );
	$GLOBALS['terms'] = isset( $over['gate_exclude_terms'] );
	t_is( 'stands down: ' . $name, islamicdilemma_gate_decide(), false );
}
$GLOBALS['o']     = $base;
$GLOBALS['user']  = false;
$GLOBALS['terms'] = false;
t_is( 'decides true again', islamicdilemma_gate_decide(), true );

echo "\n$pass passed, $fail failed\n";
exit( $fail ? 1 : 0 );
