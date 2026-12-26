<?php
/**
 * Self-test for the glossary's filing letters (inc/content/tools.php). WordPress is stubbed.
 * Run: php tests/journal-test.php
 *
 * @since 1.11.0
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
function remove_accents( $s ) { return strtr( $s, array( 'Ā' => 'A', 'ā' => 'a', 'Ṭ' => 'T', 'ṭ' => 't', 'Ḥ' => 'H', 'ḥ' => 'h' ) ); }
// phpcs:enable
require dirname( __DIR__ ) . '/inc/content/tools.php';

$failed = 0;
foreach ( array( 'Āya' => 'A', 'ʿAbd al-Jabbār' => 'A', 'Ṭabarī' => 'T', 'al-Zabūr' => 'A', '1 John 5:7' => '1–9' ) as $term => $letter ) {
	$got = islamicdilemma_glossary_letter( $term );
	echo ( $got === $letter ? 'ok   ' : 'FAIL ' ) . "$term files under $letter\n";
	$failed += $got === $letter ? 0 : 1;
}

echo $failed ? "\n$failed failed\n" : "\nAll passed\n";
exit( $failed ? 1 : 0 );
