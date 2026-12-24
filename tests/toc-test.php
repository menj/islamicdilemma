<?php
/**
 * Self-test for the "On this page" heading collector.
 * Run: php tests/toc-test.php
 *
 * Loads inc/content/shortcodes.php with small stand-ins for the WordPress
 * functions it calls, then checks that the collector keeps main-column
 * level-two headings and leaves out the notes heading and every heading
 * in a sidebar box. It also reads the stored pages that carry sidebar
 * boxes and checks that each listed heading links to an id on that page.
 *
 * @since 1.7.4
 * @package islamicdilemma
 */

if ( 'cli' !== PHP_SAPI ) {
	exit;
}

define( 'ABSPATH', '/srv/site/' );
// phpcs:disable
function add_action() {}
function add_filter() {}
function add_shortcode() {}
function wp_strip_all_tags( $text ) { return trim( strip_tags( $text ) ); }
function sanitize_title( $text ) { return trim( preg_replace( '/[^a-z0-9]+/', '-', strtolower( $text ) ), '-' ); }
// phpcs:enable

require dirname( __DIR__ ) . '/inc/content/shortcodes.php';

$toc_fail = 0;
function toc_check( $ok, $label ) {
	global $toc_fail;
	echo ( $ok ? 'PASS ' : 'FAIL ' ) . $label . "\n";
	$toc_fail += $ok ? 0 : 1;
}

/**
 * A small stand-in for parse_blocks(): enough of the block grammar for
 * headings, groups and columns.
 *
 * @param string $content Serialised blocks.
 * @return array
 */
function toc_parse( $content ) {
	$root  = array( 'blockName' => null, 'attrs' => array(), 'innerBlocks' => array(), 'innerHTML' => '' );
	$stack = array( $root );
	$re    = '/<!--\s+(\/)?wp:([a-z][a-z0-9_-]*(?:\/[a-z][a-z0-9_-]*)?)\s+(\{.*?\}\s+)?(\/)?-->/s';
	$pos   = 0;
	preg_match_all( $re, $content, $all, PREG_SET_ORDER | PREG_OFFSET_CAPTURE );
	foreach ( $all as $m ) {
		$top                                  = count( $stack ) - 1;
		$stack[ $top ]['innerHTML']          .= substr( $content, $pos, $m[0][1] - $pos );
		$pos                                  = $m[0][1] + strlen( $m[0][0] );
		$name                                 = false === strpos( $m[2][0], '/' ) ? 'core/' . $m[2][0] : $m[2][0];
		if ( '' !== $m[1][0] ) {
			$done = array_pop( $stack );
			$stack[ count( $stack ) - 1 ]['innerBlocks'][] = $done;
			continue;
		}
		$attrs = isset( $m[3] ) && '' !== $m[3][0] ? json_decode( trim( $m[3][0] ), true ) : array();
		$block = array( 'blockName' => $name, 'attrs' => $attrs ? $attrs : array(), 'innerBlocks' => array(), 'innerHTML' => '' );
		if ( isset( $m[4] ) && '' !== $m[4][0] ) {
			$stack[ $top ]['innerBlocks'][] = $block;
		} else {
			$stack[] = $block;
		}
	}
	return $stack[0]['innerBlocks'];
}

$toc_h = function ( $text, $class = '', $id = '' ) {
	$attrs = $class ? array( 'className' => $class ) : array();
	$html  = '<h2 class="wp-block-heading' . ( $class ? ' ' . $class : '' ) . '"' . ( $id ? ' id="' . $id . '"' : '' ) . '>' . $text . '</h2>';
	return array( 'blockName' => 'core/heading', 'attrs' => $attrs, 'innerBlocks' => array(), 'innerHTML' => $html );
};
$toc_g = function ( $class, $inner ) {
	return array( 'blockName' => 'core/group', 'attrs' => $class ? array( 'className' => $class ) : array(), 'innerBlocks' => $inner, 'innerHTML' => '' );
};

$toc_blocks = array(
	$toc_h( 'First section', '', 'first' ),
	$toc_g( '', array( $toc_h( 'Second section', '', 'second' ) ) ),
	$toc_h( 'Notes', 'notes-title' ),
	$toc_h( 'Loose side title', 'side-title' ),
	$toc_g( 'is-style-side-box', array( $toc_h( 'Margin notes', 'side-title' ) ) ),
	$toc_g( 'is-style-side-box', array( $toc_h( 'Plain heading in a box' ) ) ),
	$toc_g( 'is-style-side-box', array( $toc_g( '', array( $toc_h( 'Nested in a box' ) ) ) ) ),
	$toc_h( 'Look-alike class', 'inside-title', 'third' ),
	$toc_g( 'is-style-side-boxed', array( $toc_h( 'Look-alike box', '', 'fourth' ) ) ),
	array(
		'blockName'   => 'core/column',
		'attrs'       => array( 'className' => 'extra is-style-side-box' ),
		'innerBlocks' => array( $toc_h( 'Box on a column' ) ),
		'innerHTML'   => '',
	),
);
$toc_got = toc_ids( islamicdilemma_collect_headings( $toc_blocks ) );
toc_check( array( 'first', 'second', 'third', 'fourth' ) === $toc_got, 'Only main-column headings are collected (' . implode( ', ', $toc_got ) . ')' );

/**
 * The ids of collected headings.
 *
 * @param array $headings List of array( id, text ).
 * @return array
 */
function toc_ids( $headings ) {
	return array_map(
		function ( $h ) {
			return $h[0];
		},
		$headings
	);
}

$toc_pages = 0;
$toc_most  = 0;
foreach ( glob( dirname( __DIR__ ) . '/content/{pages,posts}/*.json', GLOB_BRACE ) as $toc_file ) {
	$toc_page = json_decode( file_get_contents( $toc_file ), true );
	$toc_html = isset( $toc_page['content'] ) ? $toc_page['content'] : '';
	if ( false === strpos( $toc_html, 'is-style-side-box' ) ) {
		continue;
	}
	++$toc_pages;
	$toc_slug = basename( dirname( $toc_file ) ) . '/' . basename( $toc_file, '.json' );
	$toc_list = islamicdilemma_collect_headings( toc_parse( $toc_html ) );
	$toc_most = max( $toc_most, count( $toc_list ) );
	$toc_bad  = array();
	foreach ( $toc_list as $toc_item ) {
		if ( false === strpos( $toc_html, 'id="' . $toc_item[0] . '"' ) ) {
			$toc_bad[] = $toc_item[0];
		}
	}
	toc_check( ! $toc_bad, $toc_slug . ': ' . count( $toc_list ) . ' headings, each with an id on the page' . ( $toc_bad ? ' (missing: ' . implode( ', ', $toc_bad ) . ')' : '' ) );
}
toc_check( $toc_pages >= 3, "Stored pages with sidebar boxes were checked ({$toc_pages})" );
toc_check( $toc_most >= 2, "At least one of them still gets an On this page list ({$toc_most} headings at most)" );

echo $toc_fail ? "\n{$toc_fail} failed\n" : "\nAll passed\n";
exit( $toc_fail ? 1 : 0 );
