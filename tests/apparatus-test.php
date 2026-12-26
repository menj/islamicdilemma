<?php
/**
 * Self-test for the scholarly apparatus (inc/content/apparatus.php): source labels and kinds of link.
 * WordPress is stubbed. Run: php tests/apparatus-test.php
 *
 * @since 1.9.0
 * @package islamicdilemma
 */

if ( 'cli' !== PHP_SAPI ) {
	exit;
}

define( 'ABSPATH', '/srv/site/' );
// phpcs:disable
function add_action() {}
function add_filter() {}
function wp_parse_url( $url, $part = -1 ) { return parse_url( $url, $part ); }
function esc_attr( $s ) { return htmlspecialchars( $s, ENT_QUOTES ); }
// phpcs:enable
require dirname( __DIR__ ) . '/inc/content/apparatus.php';

$failed = 0;
function id_check( $ok, $what ) {
	global $failed;
	echo ( $ok ? 'ok   ' : 'FAIL ' ) . $what . "\n";
	$failed += $ok ? 0 : 1;
}

$labelled = islamicdilemma_apparatus_labels( '<li>A claim. Checked: <em>Book</em>, p. 1. Other pages, which are not checked. Not checked. Partly checked: p. 2.</li>' );
id_check( 3 === substr_count( $labelled, 'class="id-check ' ), 'The three labels are marked' );
id_check( false !== strpos( $labelled, 'which are not checked.' ), 'A lower-case phrase stays plain' );
id_check( wp_strip( $labelled ) === 'A claim. Checked: Book, p. 1. Other pages, which are not checked. Not checked. Partly checked: p. 2.', 'The words are unchanged' );
id_check( false !== strpos( islamicdilemma_apparatus_labels( '<p>See <em>Book.</em> Checked.</p>' ), 'id-check--checked' ), 'A sentence may end inside a tag' );
id_check( false === strpos( islamicdilemma_apparatus_labels( '<p>Checked, it was not.</p>' ), 'id-check' ), 'A first word of a paragraph is not a label' );
id_check( false === strpos( islamicdilemma_apparatus_labels( '<p>I have Checked: it.</p>' ), 'id-check' ), 'Mid-sentence words are not labels' );

function wp_strip( $html ) { return preg_replace( '/<[^>]+>/', '', $html ); }

$none = static function () { return null; };
$def  = static function ( $slug ) { return 'tahrif' === $slug ? array( 'Taḥrīf', 'Altering "scripture".' ) : null; };
$host = 'islamicdilemma.info';

id_check( '<a class="id-ext" href="https://example.org/x">' === islamicdilemma_apparatus_links( '<a href="https://example.org/x">', $host, $none ), 'Another site is marked' );
id_check( '<a href="https://islamicdilemma.info/x/">' === islamicdilemma_apparatus_links( '<a href="https://islamicdilemma.info/x/">', $host, $none ), 'This site is left alone' );
id_check( '<a href="#n1" id="r1">' === islamicdilemma_apparatus_links( '<a href="#n1" id="r1">', $host, $none ), 'Footnote links are left alone' );
id_check( '<a class="bible-ref" href="https://thebible.exposed/">' === islamicdilemma_apparatus_links( '<a class="bible-ref" href="https://thebible.exposed/">', $host, $none ), 'Bible references keep their own style' );
id_check( '<a class="id-ext x" href="https://example.org">' === islamicdilemma_apparatus_links( '<a class="x" href="https://example.org">', $host, $none ), 'An existing class is kept' );
$gloss = islamicdilemma_apparatus_links( '<a href="https://islamicdilemma.info/tag/tahrif/">', $host, $def );
id_check( false !== strpos( $gloss, 'class="id-gloss"' ) && false !== strpos( $gloss, 'data-id-def="Altering &quot;scripture&quot;."' ), 'A glossary link carries its definition, escaped' );
id_check( false === strpos( islamicdilemma_apparatus_links( '<a href="/tag/none/">', $host, $def ), 'class=' ), 'A tag without a definition stays a plain link' );

echo $failed ? "\n$failed failed\n" : "\nAll passed\n";
exit( $failed ? 1 : 0 );
