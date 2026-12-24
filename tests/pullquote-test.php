<?php
/**
 * Self-test for pullquotes.
 * Run: php tests/pullquote-test.php
 *
 * Every stored article (content/posts/*.json) holds at least one pullquote,
 * and every pullquote repeats a sentence that appears in the same article's
 * own text, word for word. The source of each article (tools/build/content)
 * carries the matching ::pull line. The stylesheet and its loader are present,
 * and the stylesheet takes its colours from theme tokens only.
 *
 * @since 1.8.0
 * @package islamicdilemma
 */

if ( 'cli' !== PHP_SAPI ) {
	exit;
}

$root   = dirname( __DIR__ );
$failed = 0;
$passed = 0;

/**
 * Record one check.
 *
 * @param bool   $ok   Result.
 * @param string $what Description.
 */
function pq_check( $ok, $what ) {
	global $failed, $passed;
	if ( $ok ) {
		++$passed;
	} else {
		++$failed;
		echo "FAIL: $what\n";
	}
}

/**
 * Plain text, entities decoded and spacing collapsed.
 *
 * @param string $html Markup.
 * @return string
 */
function pq_plain( $html ) {
	$text = html_entity_decode( strip_tags( (string) $html ), ENT_QUOTES | ENT_HTML5, 'UTF-8' );
	return trim( (string) preg_replace( '/\s+/u', ' ', $text ) );
}

$posts = glob( $root . '/content/posts/*.json' );
pq_check( count( $posts ) > 0, 'Stored articles found' );
foreach ( $posts as $file ) {
	$slug = basename( $file, '.json' );
	$post = json_decode( (string) file_get_contents( $file ), true );
	$html = (string) ( $post['content'] ?? '' );
	preg_match_all( '#<!-- wp:pullquote[^>]*-->(.*?)<!-- /wp:pullquote -->#s', $html, $m );
	pq_check( count( $m[1] ) >= 1, "$slug has at least one pullquote" );
	$text = pq_plain( preg_replace( '#<!-- wp:pullquote.*?<!-- /wp:pullquote -->#s', ' ', $html ) );
	foreach ( $m[1] as $quote ) {
		$quote = pq_plain( preg_replace( '#<cite\b.*?</cite>#is', '', $quote ) );
		pq_check( '' !== $quote && false !== mb_strpos( $text, $quote ), "$slug: pullquote repeats the article's own words: " . mb_substr( $quote, 0, 60 ) );
	}
}

foreach ( glob( $root . '/tools/build/content/post-*.txt' ) as $source ) {
	pq_check( (bool) preg_match( '/^::pull \S/m', (string) file_get_contents( $source ) ), basename( $source ) . ' has a ::pull line' );
}

$css = (string) @file_get_contents( $root . '/assets/css/pullquote.css' );
pq_check( '' !== $css, 'assets/css/pullquote.css exists' );
pq_check( ! preg_match( '/#[0-9a-f]{3,8}\b|rgba?\(/i', $css ), 'pullquote.css uses theme tokens, not literal colours' );
$php = (string) @file_get_contents( $root . '/inc/presentation/pullquote.php' );
pq_check( false !== strpos( $php, "wp_enqueue_block_style(\n\t\t'core/pullquote'" ), 'The stylesheet loads with the core pullquote block' );
pq_check( false !== strpos( (string) file_get_contents( $root . '/functions.php' ), "'/inc/presentation/pullquote.php'" ), 'functions.php loads inc/presentation/pullquote.php' );

echo $failed ? "$failed failed, $passed passed\n" : "$passed passed, 0 failed\n";
exit( $failed ? 1 : 0 );
