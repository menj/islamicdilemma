<?php
/**
 * Self-test for the opening words of the lead paragraph (inc/content/reading.php).
 * WordPress is stubbed. Run: php tests/reading-test.php
 *
 * @since 1.10.0
 * @package islamicdilemma
 */

if ( 'cli' !== PHP_SAPI ) {
	exit;
}

define( 'ABSPATH', '/srv/site/' );
// phpcs:disable
function add_action() {}
function add_filter() {}
// phpcs:enable
require dirname( __DIR__ ) . '/inc/content/reading.php';

$failed = 0;
function id_check( $ok, $what ) {
	global $failed;
	echo ( $ok ? 'ok   ' : 'FAIL ' ) . $what . "\n";
	$failed += $ok ? 0 : 1;
}
function id_opening( $text ) {
	$out = islamicdilemma_reading_opening( '<p class="is-style-lead">' . $text . '</p>' );
	return preg_match( '#<span class="id-opening">(.*?)</span>#u', $out, $m ) ? $m[1] : '';
}

id_check( 'The Islamic Dilemma' === id_opening( 'The Islamic Dilemma reads the verses.' ), 'Three words' );
id_check( 'Alongside the Islamic Dilemma' === id_opening( 'Alongside the Islamic Dilemma, some say.' ), 'The name is not cut in two' );
id_check( 'Sam Shamoun’s post' === id_opening( 'Sam Shamoun’s post “Muhammad” says.' ), 'Possessives stay whole' );
id_check( 'However' === id_opening( 'However, it is so.' ), 'Punctuation ends the phrase' );
id_check( '' === id_opening( '“Quoted” words open this.' ), 'A quotation mark is left alone' );
id_check( '' === id_opening( '<em>Taḥrīf</em> is a word.' ), 'A tag is left alone' );
id_check( '<p>The Islamic Dilemma.</p>' === islamicdilemma_reading_opening( '<p>The Islamic Dilemma.</p>' ), 'Only the lead changes' );

$posts  = glob( dirname( __DIR__ ) . '/content/posts/*.json' );
$intact = 0;
foreach ( $posts as $file ) {
	$html = json_decode( file_get_contents( $file ), true )['content'];
	$out  = islamicdilemma_reading_opening( $html );
	$intact += preg_replace( '#<span class="id-opening">(.*?)</span>#u', '$1', $out ) === $html ? 1 : 0;
}
id_check( count( $posts ) === $intact, 'No stored article loses or gains a word' );

echo $failed ? "\n$failed failed\n" : "\nAll passed\n";
exit( $failed ? 1 : 0 );
