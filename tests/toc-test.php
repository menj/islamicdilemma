<?php
/**
 * Self-test for the "On this page" list.
 * Run: php tests/toc-test.php
 *
 * Loads inc/content/shortcodes.php with small stand-ins for the WordPress
 * functions it calls, then builds the list for stored pages. The list holds
 * the main column's level-two sections only: never a heading inside a sidebar
 * box, never a box title, never the notes heading, and never a level-three
 * heading. Class names match whole, so a look-alike class is kept. Every
 * stored page with sidebar boxes is checked for list entries without an anchor.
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
function __( $text ) { return $text; }
function esc_html( $text ) { return htmlspecialchars( $text, ENT_QUOTES ); }
function esc_attr( $text ) { return htmlspecialchars( $text, ENT_QUOTES ); }
function wp_strip_all_tags( $text ) { return trim( strip_tags( $text ) ); }
function sanitize_title( $text ) { return trim( preg_replace( '/[^a-z0-9]+/', '-', strtolower( $text ) ), '-' ); }
function shortcode_atts( $pairs, $atts ) { return array_merge( $pairs, (array) $atts ); }
function get_post() { return $GLOBALS['toc_post']; }

/**
 * A stand-in for parse_blocks(): block comments to nested arrays, with the
 * keys the collector reads (blockName, attrs, innerHTML, innerBlocks).
 */
function parse_blocks( $html ) {
	preg_match_all( '/<!-- (\/)?wp:([a-z0-9\/-]+)(?: (\{.*?\}))? ?(\/)?-->/s', $html, $tags, PREG_SET_ORDER | PREG_OFFSET_CAPTURE );
	$root  = array( 'innerBlocks' => array() );
	$stack = array( &$root );
	foreach ( $tags as $tag ) {
		$name = false === strpos( $tag[2][0], '/' ) ? 'core/' . $tag[2][0] : $tag[2][0];
		$top  = &$stack[ count( $stack ) - 1 ];
		if ( '' !== $tag[1][0] && -1 !== $tag[1][1] ) {
			$top['innerHTML'] = substr( $html, $top['start'], $tag[0][1] - $top['start'] );
			array_pop( $stack );
			continue;
		}
		$block = array(
			'blockName'   => $name,
			'attrs'       => isset( $tag[3] ) && -1 !== $tag[3][1] ? json_decode( $tag[3][0], true ) : array(),
			'innerHTML'   => '',
			'innerBlocks' => array(),
			'start'       => $tag[0][1] + strlen( $tag[0][0] ),
		);
		$top['innerBlocks'][] = $block;
		if ( ! isset( $tag[4] ) || -1 === $tag[4][1] ) {
			$stack[] = &$top['innerBlocks'][ count( $top['innerBlocks'] ) - 1 ];
		}
		unset( $top );
	}
	return $root['innerBlocks'];
}
// phpcs:enable

require dirname( __DIR__ ) . '/inc/content/shortcodes.php';

$toc_fail = 0;
function toc_check( $ok, $label ) {
	global $toc_fail;
	if ( ! $ok ) {
		++$toc_fail;
		echo "FAIL: $label\n";
	}
}

function toc_labels( $slug ) {
	$page = json_decode( file_get_contents( dirname( __DIR__ ) . "/content/pages/$slug.json" ), true );
	return array_map(
		function ( $heading ) {
			return $heading[1];
		},
		islamicdilemma_collect_headings( parse_blocks( $page['content'] ) )
	);
}

// Pages whose sidebar has boxes: no box title reaches the list.
foreach ( array( 'glossary', 'reading-list', 'verse-index', 'muslim-response', 'faq' ) as $slug ) {
	$labels = toc_labels( $slug );
	foreach ( array( 'Margin notes', 'Read next', 'Notes' ) as $box ) {
		toc_check( ! in_array( $box, $labels, true ), "$slug: \"$box\" is not a section" );
	}
}
toc_check( array( 'Glossary' ) === toc_labels( 'glossary' ), 'glossary: its one section' );
toc_check( array( 'Reading list' ) === toc_labels( 'reading-list' ), 'reading-list: its one section' );
toc_check( count( toc_labels( 'muslim-response' ) ) > 5, 'muslim-response: its sections are listed' );

// A built-up page: sections in order, anchors kept, side boxes, notes and level three left out.
$GLOBALS['toc_post'] = (object) array(
	'post_content' => '<!-- wp:columns --><div><!-- wp:column --><div>'
		. '<!-- wp:heading {"anchor":"one"} --><h2 id="one" class="wp-block-heading">First Q 5:48</h2><!-- /wp:heading -->'
		. '<!-- wp:heading {"level":3} --><h3 class="wp-block-heading">Inside</h3><!-- /wp:heading -->'
		. '<!-- wp:heading --><h2 class="wp-block-heading">Second part</h2><!-- /wp:heading -->'
		. '<!-- wp:heading {"className":"notes-title"} --><h2 class="wp-block-heading notes-title">Notes</h2><!-- /wp:heading -->'
		. '</div><!-- /wp:column --><!-- wp:column --><div>'
		. '<!-- wp:group {"className":"is-style-side-box"} --><div class="wp-block-group is-style-side-box">'
		. '<!-- wp:heading {"className":"side-title"} --><h2 class="wp-block-heading side-title">Margin notes</h2><!-- /wp:heading -->'
		. '</div><!-- /wp:group -->'
		. '</div><!-- /wp:column --></div><!-- /wp:columns -->',
);
$toc = islamicdilemma_toc( array() );
toc_check( false !== strpos( $toc, '<a href="#one">First</a><a href="#second-part">Second part</a></nav>' ), 'sections, in order, with their anchors' );
toc_check( false === strpos( $toc, 'Margin notes' ) && false === strpos( $toc, 'Inside' ) && false === strpos( $toc, '>Notes<' ), 'no side box, level three or notes heading' );

// One section is not worth a list.
$GLOBALS['toc_post'] = (object) array( 'post_content' => '<!-- wp:heading --><h2 class="wp-block-heading">Only</h2><!-- /wp:heading --><!-- wp:heading {"className":"side-title"} --><h2 class="wp-block-heading side-title">Read next</h2><!-- /wp:heading -->' );
toc_check( '' === islamicdilemma_toc( array() ), 'one section and a side box: no list' );

// Built blocks: a box at any depth or on any block, and whole class names only.
$toc_h = function ( $text, $class = '', $id = '' ) {
	$html = '<h2 class="wp-block-heading' . ( $class ? ' ' . $class : '' ) . '"' . ( $id ? ' id="' . $id . '"' : '' ) . '>' . $text . '</h2>';
	return array( 'blockName' => 'core/heading', 'attrs' => $class ? array( 'className' => $class ) : array(), 'innerBlocks' => array(), 'innerHTML' => $html );
};
$toc_b = function ( $name, $class, $inner ) {
	return array( 'blockName' => $name, 'attrs' => $class ? array( 'className' => $class ) : array(), 'innerBlocks' => $inner, 'innerHTML' => '' );
};
$toc_ids = array_map(
	function ( $heading ) {
		return $heading[0];
	},
	islamicdilemma_collect_headings(
		array(
			$toc_h( 'First section', '', 'first' ),
			$toc_b( 'core/group', '', array( $toc_h( 'Second section', '', 'second' ) ) ),
			$toc_h( 'Loose side title', 'side-title' ),
			$toc_b( 'core/group', 'is-style-side-box', array( $toc_h( 'Plain heading in a box' ) ) ),
			$toc_b( 'core/group', 'is-style-side-box', array( $toc_b( 'core/group', '', array( $toc_h( 'Nested in a box' ) ) ) ) ),
			$toc_b( 'core/column', 'extra is-style-side-box', array( $toc_h( 'Box on a column' ) ) ),
			$toc_h( 'Look-alike class', 'inside-title', 'third' ),
			$toc_b( 'core/group', 'is-style-side-boxed', array( $toc_h( 'Look-alike box', '', 'fourth' ) ) ),
		)
	)
);
toc_check( array( 'first', 'second', 'third', 'fourth' ) === $toc_ids, 'built blocks: only main-column headings (' . implode( ', ', $toc_ids ) . ')' );

// Every stored page or post with sidebar boxes: each listed heading has its anchor on the page.
$toc_pages = 0;
foreach ( glob( dirname( __DIR__ ) . '/content/{pages,posts}/*.json', GLOB_BRACE ) as $toc_file ) {
	$toc_html = (string) ( json_decode( file_get_contents( $toc_file ), true )['content'] ?? '' );
	if ( false === strpos( $toc_html, 'is-style-side-box' ) ) {
		continue;
	}
	++$toc_pages;
	foreach ( islamicdilemma_collect_headings( parse_blocks( $toc_html ) ) as $toc_item ) {
		toc_check( false !== strpos( $toc_html, 'id="' . $toc_item[0] . '"' ), basename( $toc_file, '.json' ) . ': "' . $toc_item[1] . '" has an anchor' );
	}
}
toc_check( $toc_pages >= 3, "stored pages with sidebar boxes were checked ($toc_pages)" );

echo $toc_fail ? "$toc_fail failed\n" : "All passed\n";
exit( $toc_fail ? 1 : 0 );
