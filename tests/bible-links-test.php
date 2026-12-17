<?php
/**
 * Self-test for the Bible reference links (inc/content/bible-links.php): which references become links to
 * thebible.exposed, to which address, and which text is left alone. WordPress is stubbed.
 * Run: php tests/bible-links-test.php
 *
 * @package islamicdilemma
 */

if ( 'cli' !== PHP_SAPI ) {
	http_response_code( 404 );
	exit;
}

define( 'ABSPATH', __DIR__ . '/' );
function add_filter() {}
function apply_filters( $tag, $value ) {
	return $value;
}
function untrailingslashit( $s ) {
	return rtrim( $s, '/' );
}
function esc_url( $u ) {
	return htmlspecialchars( $u, ENT_QUOTES );
}
function esc_attr( $s ) {
	return htmlspecialchars( (string) $s, ENT_QUOTES );
}

require dirname( __DIR__ ) . '/inc/content/bible-links.php';

$pass = 0;
$fail = 0;
function t_hrefs( string $html ): array {
	preg_match_all( '#<a class="bible-ref" href="([^"]+)"[^>]*>(.*?)</a>#s', $html, $m, PREG_SET_ORDER );
	return array_map( static fn( $x ) => $x[2] . ' => ' . $x[1], $m );
}
function t_is( string $name, $got, $want ): void {
	global $pass, $fail;
	if ( $got === $want ) {
		++$pass;
		return;
	}
	++$fail;
	echo "FAIL $name\n  got:  " . json_encode( $got, JSON_UNESCAPED_UNICODE ) . "\n  want: " . json_encode( $want, JSON_UNESCAPED_UNICODE ) . "\n";
}
$B = 'https://thebible.exposed/bible/';

t_is( 'verse', t_hrefs( islamicdilemma_bibleref_apply( '<p>See John 3:16 now.</p>' ) ), array( "John 3:16 => {$B}john/3/#v16" ) );
t_is( 'range', t_hrefs( islamicdilemma_bibleref_apply( '<p>Matthew 5:17-19.</p>' ) ), array( "Matthew 5:17-19 => {$B}matthew/5/#v17" ) );
t_is( 'en dash entity', t_hrefs( islamicdilemma_bibleref_apply( '<p>Luke 1:1&#8211;4</p>' ) ), array( "Luke 1:1&#8211;4 => {$B}luke/1/#v1" ) );
t_is( 'cross chapter', t_hrefs( islamicdilemma_bibleref_apply( '<p>Mark 14:1–16:8</p>' ) ), array( "Mark 14:1–16:8 => {$B}mark/14/#v1" ) );
t_is( 'chapter only', t_hrefs( islamicdilemma_bibleref_apply( '<p>Acts 15 records it.</p>' ) ), array( "Acts 15 => {$B}acts/15/" ) );
t_is( 'chapter range', t_hrefs( islamicdilemma_bibleref_apply( '<p>Mark 14-16</p>' ) ), array( "Mark 14-16 => {$B}mark/14/" ) );
t_is( 'numbered', t_hrefs( islamicdilemma_bibleref_apply( '<p>1 Corinthians 15:7 and 1 John 4:2.</p>' ) ), array( "1 Corinthians 15:7 => {$B}1-corinthians/15/#v7", "1 John 4:2 => {$B}1-john/4/#v2" ) );
t_is( 'roman numeral', t_hrefs( islamicdilemma_bibleref_apply( '<p>II Timothy 3:16</p>' ) ), array( "II Timothy 3:16 => {$B}2-timothy/3/#v16" ) );
t_is( 'abbreviation', t_hrefs( islamicdilemma_bibleref_apply( '<p>Matt. 8:14; Mk 1:30</p>' ) ), array( "Matt. 8:14 => {$B}matthew/8/#v14", "Mk 1:30 => {$B}mark/1/#v30" ) );
t_is( 'no-break space', t_hrefs( islamicdilemma_bibleref_apply( '<p>John&nbsp;1:1</p>' ) ), array( "John&nbsp;1:1 => {$B}john/1/#v1" ) );
t_is( 'continuation', t_hrefs( islamicdilemma_bibleref_apply( '<p>(Mark 3:21, 31-35; John 7:5)</p>' ) ), array( "Mark 3:21 => {$B}mark/3/#v21", "31-35 => {$B}mark/3/#v31", "John 7:5 => {$B}john/7/#v5" ) );
t_is( 'new chapter', t_hrefs( islamicdilemma_bibleref_apply( '<p>Mark 3:21; 6:3</p>' ) ), array( "Mark 3:21 => {$B}mark/3/#v21", "6:3 => {$B}mark/6/#v3" ) );
t_is( 'comma no space', t_hrefs( islamicdilemma_bibleref_apply( '<p>Mark 14:26,32</p>' ) ), array( "Mark 14:26 => {$B}mark/14/#v26", "32 => {$B}mark/14/#v32" ) );
t_is( 'number then word is prose', t_hrefs( islamicdilemma_bibleref_apply( '<p>Mark 6:3, 4 brothers</p>' ) ), array( "Mark 6:3 => {$B}mark/6/#v3" ) );
t_is( 'one-chapter book', t_hrefs( islamicdilemma_bibleref_apply( '<p>Jude 3 and Jude 1:5</p>' ) ), array( "Jude 3 => {$B}jude/1/#v3", "Jude 1:5 => {$B}jude/1/#v5" ) );
t_is( 'verse letter', t_hrefs( islamicdilemma_bibleref_apply( '<p>Romans 3:23a</p>' ) ), array( "Romans 3:23a => {$B}romans/3/#v23" ) );
t_is( 'psalm', t_hrefs( islamicdilemma_bibleref_apply( '<p>Psalm 22:1 and Ps 110</p>' ) ), array( "Psalm 22:1 => {$B}psalms/22/#v1", "Ps 110 => {$B}psalms/110/" ) );
t_is( 'extra writing', t_hrefs( islamicdilemma_bibleref_apply( '<p>1 Enoch 46:1 and 1 Clement 46:8</p>' ) ), array( "1 Enoch 46:1 => {$B}1-enoch/46/#v1", "1 Clement 46:8 => {$B}1-clement/46/#v8" ) );

// Left alone.
foreach ( array(
	'chapter out of range'  => '<p>John 22:1 and Mark 99</p>',
	'Qur\'an'               => '<p>Qur\'an 4:157 and Q 3:45</p>',
	'not a book'            => '<p>Thomas 22 and Barnabas 7:11 and Didache 8:2</p>',
	'no space'              => '<p>Mark6:3</p>',
	'word after name'       => '<p>Marker 3 and Johnson 3:16</p>',
	'existing link'         => '<p><a href="/x/">John 3:16</a></p>',
	'heading'               => '<h2>John 3:16</h2>',
	'code'                  => '<p><code>John 3:16</code></p>',
	'rtl'                   => '<p dir="rtl">John 3:16</p>',
	'arabic class'          => '<p class="is-style-arabic">John 3:16</p>',
	'gospel columns'        => '<div class="wp-block-group is-style-bible"><p>John 3:16</p></div>',
	'footnote ref'          => '<sup class="ref">John 3:16</sup>',
	'attribute'             => '<p title="John 3:16">x</p>',
	'comment'               => '<!-- John 3:16 --><p>x</p>',
) as $name => $html ) {
	t_is( 'untouched: ' . $name, islamicdilemma_bibleref_apply( $html ), $html );
}

// Text around a link is kept exactly, and a skip region closes where it should.
$in  = '<p>Before <b>Mark 1:1</b> after.</p><h3>John 1:1 <em>x</em></h3><p>John 2:1</p>';
$out = islamicdilemma_bibleref_apply( $in );
t_is( 'inline tags', t_hrefs( $out ), array( "Mark 1:1 => {$B}mark/1/#v1", "John 2:1 => {$B}john/2/#v1" ) );
t_is( 'text kept', preg_replace( '#<a [^>]*>|</a>#', '', $out ), $in );

// Range ends are checked like the start; an invalid numbered book never links its suffix.
foreach ( array( '<p>John 3:16-999</p>', '<p>Mark 14-99</p>', '<p>John 3:16-5</p>', '<p>1 John 9:1</p>', '<p>John 3:16-0</p>', '<p>Mark 14-0</p>', '<p>Mark 14:1-0:8</p>', '<p>Mark 14:1-17:2</p>' ) as $html ) {
	t_is( 'bad range or book: ' . $html, islamicdilemma_bibleref_apply( $html ), $html );
}
t_is( 'range end kept', t_hrefs( islamicdilemma_bibleref_apply( '<p>John 3:16-18; Jude 3-5</p>' ) ), array( "John 3:16-18 => {$B}john/3/#v16", "Jude 3-5 => {$B}jude/1/#v3" ) );
t_is( 'chapter after cross-chapter range', t_hrefs( islamicdilemma_bibleref_apply( '<p>Mark 14:1-16:8, 12</p>' ) ), array( "Mark 14:1-16:8 => {$B}mark/14/#v1", "12 => {$B}mark/16/#v12" ) );
$o = islamicdilemma_bibleref_apply( '<p>Mark 3:21, 31-35</p>' );
t_is( 'continuation name', 1 === preg_match( '#>31-35</a>#', $o ) && false !== strpos( $o, 'aria-label="Read Mark 3:31-35 on The Bible Exposed"' ), true );

t_is( 'continuation end 99:0', t_hrefs( islamicdilemma_bibleref_apply( '<p>John 3:16, 17-99:0</p>' ) ), array( "John 3:16 => {$B}john/3/#v16" ) );

$o = islamicdilemma_bibleref_apply( '<p>John 3:16, 17a</p>' );
t_is( 'letter in name, no title', false !== strpos( $o, 'aria-label="Read John 3:17a on The Bible Exposed"' ) && false === strpos( $o, ' title=' ), true );

// The base address can be changed with the filter's default intact here.
t_is( 'base', islamicdilemma_bibleref_base(), 'https://thebible.exposed' );

echo "\n$pass passed, $fail failed\n";
exit( $fail ? 1 : 0 );
