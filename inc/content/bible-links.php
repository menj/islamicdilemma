<?php
/**
 * Bible references (1.5.1): a cited verse such as "John 3:16" or "Mark 3:21, 31-35" links to the
 * reader at https://thebible.exposed (the TBE theme, github.com/menj/TBE), at
 * /bible/{book}/{chapter}/#v{verse}. A chapter on its own ("Mark 14") links to the chapter. Only
 * the reference text is wrapped; nothing else in the page changes. Qur'an references, Arabic,
 * Hebrew and Greek text, headings, existing links, verse cards and code are left alone.
 * The filter islamicdilemma_bible_refs_enabled switches it off.
 *
 * @package islamicdilemma
 */

defined( 'ABSPATH' ) || exit;

/** The reader's address. Filter islamicdilemma_bible_ref_base to point it elsewhere. */
function islamicdilemma_bibleref_base(): string {
	return untrailingslashit( (string) apply_filters( 'islamicdilemma_bible_ref_base', 'https://thebible.exposed' ) );
}

/**
 * The books: slug (as at thebible.exposed) => array( chapters, the spellings that count, as written
 * in the text ). A number before a name may be written 1, I, First; the spelling list holds the
 * name only, with the number as the key's prefix.
 *
 * @return array<string, array{0:int, 1:string[]}>
 */
function islamicdilemma_bibleref_books(): array {
	static $books = null;
	if ( null !== $books ) {
		return $books;
	}
	$books = array(
		'genesis'         => array( 50, array( 'Genesis', 'Gen' ) ),
		'exodus'          => array( 40, array( 'Exodus', 'Exod', 'Exo' ) ),
		'leviticus'       => array( 27, array( 'Leviticus', 'Lev' ) ),
		'numbers'         => array( 36, array( 'Numbers', 'Num' ) ),
		'deuteronomy'     => array( 34, array( 'Deuteronomy', 'Deut' ) ),
		'joshua'          => array( 24, array( 'Joshua', 'Josh' ) ),
		'judges'          => array( 21, array( 'Judges', 'Judg' ) ),
		'ruth'            => array( 4, array( 'Ruth' ) ),
		'1-samuel'        => array( 31, array( '1 Samuel', '1 Sam', 'I Samuel', 'First Samuel' ) ),
		'2-samuel'        => array( 24, array( '2 Samuel', '2 Sam', 'II Samuel', 'Second Samuel' ) ),
		'1-kings'         => array( 22, array( '1 Kings', '1 Kgs', 'I Kings', 'First Kings' ) ),
		'2-kings'         => array( 25, array( '2 Kings', '2 Kgs', 'II Kings', 'Second Kings' ) ),
		'1-chronicles'    => array( 29, array( '1 Chronicles', '1 Chron', '1 Chr', 'I Chronicles', 'First Chronicles' ) ),
		'2-chronicles'    => array( 36, array( '2 Chronicles', '2 Chron', '2 Chr', 'II Chronicles', 'Second Chronicles' ) ),
		'ezra'            => array( 10, array( 'Ezra' ) ),
		'nehemiah'        => array( 13, array( 'Nehemiah', 'Neh' ) ),
		'esther'          => array( 10, array( 'Esther', 'Esth' ) ),
		'job'             => array( 42, array( 'Job' ) ),
		'psalms'          => array( 150, array( 'Psalms', 'Psalm', 'Pss', 'Ps' ) ),
		'proverbs'        => array( 31, array( 'Proverbs', 'Prov' ) ),
		'ecclesiastes'    => array( 12, array( 'Ecclesiastes', 'Eccl', 'Qoheleth' ) ),
		'song-of-solomon' => array( 8, array( 'Song of Solomon', 'Song of Songs' ) ),
		'isaiah'          => array( 66, array( 'Isaiah', 'Isa' ) ),
		'jeremiah'        => array( 52, array( 'Jeremiah', 'Jer' ) ),
		'lamentations'    => array( 5, array( 'Lamentations', 'Lam' ) ),
		'ezekiel'         => array( 48, array( 'Ezekiel', 'Ezek' ) ),
		'daniel'          => array( 12, array( 'Daniel', 'Dan' ) ),
		'hosea'           => array( 14, array( 'Hosea', 'Hos' ) ),
		'joel'            => array( 3, array( 'Joel' ) ),
		'amos'            => array( 9, array( 'Amos' ) ),
		'obadiah'         => array( 1, array( 'Obadiah', 'Obad' ) ),
		'jonah'           => array( 4, array( 'Jonah' ) ),
		'micah'           => array( 7, array( 'Micah', 'Mic' ) ),
		'nahum'           => array( 3, array( 'Nahum', 'Nah' ) ),
		'habakkuk'        => array( 3, array( 'Habakkuk', 'Hab' ) ),
		'zephaniah'       => array( 3, array( 'Zephaniah', 'Zeph' ) ),
		'haggai'          => array( 2, array( 'Haggai', 'Hag' ) ),
		'zechariah'       => array( 14, array( 'Zechariah', 'Zech' ) ),
		'malachi'         => array( 4, array( 'Malachi', 'Mal' ) ),
		'matthew'         => array( 28, array( 'Matthew', 'Matt', 'Mt' ) ),
		'mark'            => array( 16, array( 'Mark', 'Mk' ) ),
		'luke'            => array( 24, array( 'Luke', 'Lk' ) ),
		'john'            => array( 21, array( 'John', 'Jn' ) ),
		'acts'            => array( 28, array( 'Acts' ) ),
		'romans'          => array( 16, array( 'Romans', 'Rom' ) ),
		'1-corinthians'   => array( 16, array( '1 Corinthians', '1 Cor', 'I Corinthians', 'First Corinthians' ) ),
		'2-corinthians'   => array( 13, array( '2 Corinthians', '2 Cor', 'II Corinthians', 'Second Corinthians' ) ),
		'galatians'       => array( 6, array( 'Galatians', 'Gal' ) ),
		'ephesians'       => array( 6, array( 'Ephesians', 'Eph' ) ),
		'philippians'     => array( 4, array( 'Philippians', 'Phil' ) ),
		'colossians'      => array( 4, array( 'Colossians', 'Col' ) ),
		'1-thessalonians' => array( 5, array( '1 Thessalonians', '1 Thess', 'I Thessalonians', 'First Thessalonians' ) ),
		'2-thessalonians' => array( 3, array( '2 Thessalonians', '2 Thess', 'II Thessalonians', 'Second Thessalonians' ) ),
		'1-timothy'       => array( 6, array( '1 Timothy', '1 Tim', 'I Timothy', 'First Timothy' ) ),
		'2-timothy'       => array( 4, array( '2 Timothy', '2 Tim', 'II Timothy', 'Second Timothy' ) ),
		'titus'           => array( 3, array( 'Titus' ) ),
		'philemon'        => array( 1, array( 'Philemon', 'Philem' ) ),
		'hebrews'         => array( 13, array( 'Hebrews', 'Heb' ) ),
		'james'           => array( 5, array( 'James', 'Jas' ) ),
		'1-peter'         => array( 5, array( '1 Peter', '1 Pet', 'I Peter', 'First Peter' ) ),
		'2-peter'         => array( 3, array( '2 Peter', '2 Pet', 'II Peter', 'Second Peter' ) ),
		'1-john'          => array( 5, array( '1 John', '1 Jn', 'I John', 'First John' ) ),
		'2-john'          => array( 1, array( '2 John', '2 Jn', 'II John', 'Second John' ) ),
		'3-john'          => array( 1, array( '3 John', '3 Jn', 'III John', 'Third John' ) ),
		'jude'            => array( 1, array( 'Jude' ) ),
		'revelation'      => array( 22, array( 'Revelation', 'Rev' ) ),
		// Writings beyond the 66 that thebible.exposed also carries and this site cites.
		'1-enoch'         => array( 108, array( '1 Enoch', 'Enoch' ) ),
		'1-clement'       => array( 65, array( '1 Clement', 'I Clement' ) ),
		'2-clement'       => array( 20, array( '2 Clement', 'II Clement' ) ),
	);
	return $books;
}

/** Spelling (lower case, spaces and dots removed) => slug. */
function islamicdilemma_bibleref_aliases(): array {
	static $map = null;
	if ( null !== $map ) {
		return $map;
	}
	$map = array();
	foreach ( islamicdilemma_bibleref_books() as $slug => $book ) {
		foreach ( $book[1] as $name ) {
			$map[ strtolower( str_replace( array( ' ', '.' ), '', $name ) ) ] = $slug;
		}
	}
	return $map;
}

/** The pattern for a book name, longest spelling first, so "1 John" wins over "John". */
function islamicdilemma_bibleref_name_pattern(): string {
	static $pattern = null;
	if ( null !== $pattern ) {
		return $pattern;
	}
	$names = array(); // Spelling => whether a full stop may follow (an abbreviation, not the first, full spelling).
	foreach ( islamicdilemma_bibleref_books() as $book ) {
		foreach ( $book[1] as $i => $name ) {
			$names[ $name ] = $i > 0;
		}
	}
	uksort(
		$names,
		static function ( $a, $b ) {
			return strlen( $b ) <=> strlen( $a );
		}
	);
	$parts = array();
	foreach ( $names as $name => $abbr ) {
		// A space inside a name may be an ordinary or a no-break space, as the editor leaves it.
		$parts[] = str_replace( ' ', '(?:\s|&nbsp;|&#160;)', preg_quote( $name, '/' ) ) . ( $abbr ? '\.?' : '' );
	}
	$pattern = '(?:' . implode( '|', $parts ) . ')';
	return $pattern;
}

/** Resolve the book as written to its slug, or '' when it is not one. */
function islamicdilemma_bibleref_slug( string $written ): string {
	$key = strtolower( preg_replace( '/(?:\s|&nbsp;|&#160;|\.)+/u', '', $written ) );
	$map = islamicdilemma_bibleref_aliases();
	return $map[ $key ] ?? '';
}

/** The address of a chapter, or of a verse in it. */
function islamicdilemma_bibleref_url( string $slug, int $chapter, int $verse = 0 ): string {
	$url = islamicdilemma_bibleref_base() . '/bible/' . $slug . '/' . $chapter . '/';
	return $verse > 0 ? $url . '#v' . $verse : $url;
}

/** One link. $label is the text as written; $text is what a screen reader hears of the target. */
function islamicdilemma_bibleref_link( string $label, string $slug, int $chapter, int $verse, string $title ): string {
	return '<a class="bible-ref" href="' . esc_url( islamicdilemma_bibleref_url( $slug, $chapter, $verse ) ) . '" rel="noopener" aria-label="' . esc_attr( $title ) . '">' . $label . '</a>';
}

/**
 * Link the references in one piece of text (no tags in it). Returns the piece and the count.
 *
 * Forms handled: "John 3:16", "John 3:16-18", "John 3:16a", "Mark 14:1–16:8" (links to the first
 * verse), "Mark 14", "Mark 14-16" (links to the first chapter), "Jude 3" (the books of one chapter
 * take a bare number as the verse), and, after a verse, "; 6:3" (a new chapter of the same book)
 * and ", 31-35" or ",32" (more verses of the same chapter).
 */
function islamicdilemma_bibleref_text( string $text, int &$count ): string {
	if ( ! preg_match( '/\d/', $text ) ) {
		return $text;
	}
	$name = islamicdilemma_bibleref_name_pattern();
	$sp   = '(?:\s|&nbsp;|&#160;)';
	$dash = '(?:-|–|—|&#8211;|&#8212;|&ndash;|&mdash;)';
	$re   = '/(?<![\p{L}\p{N}])(' . $name . ')' . $sp . '(\d{1,3})(?::(\d{1,3})([a-c](?![A-Za-z]))?(?:' . $sp . '?' . $dash . $sp . '?(?:(\d{1,3}):)?(\d{1,3}))?|(?:' . $sp . '?' . $dash . $sp . '?(\d{1,3}))?)(?![\p{L}\p{N}])/u';

	$books = islamicdilemma_bibleref_books();
	$out   = '';
	$pos   = 0;
	$len   = strlen( $text );
	while ( $pos < $len && preg_match( $re, $text, $m, PREG_OFFSET_CAPTURE, $pos ) ) {
		$whole = $m[0][0];
		$at    = $m[0][1];
		$slug  = islamicdilemma_bibleref_slug( $m[1][0] );
		if ( '' === $slug ) {
			$out .= substr( $text, $pos, $at + 1 - $pos );
			$pos  = $at + 1;
			continue;
		}
		$chapters = $books[ $slug ][0];
		$first    = (int) $m[2][0];
		$has_v    = isset( $m[3] ) && '' !== $m[3][0];
		$chapter  = $first;
		$verse    = 0;
		if ( $has_v ) {
			$verse = (int) $m[3][0];
		} elseif ( 1 === $chapters ) {
			// "Jude 3": the number is the verse of the only chapter.
			$verse   = $first;
			$chapter = 1;
		}
		// The end of a range: "John 3:16-18", "Mark 14:1-16:8", "Mark 14-16", "Jude 3-5".
		$end_chapter = null;
		$end_verse   = null;
		if ( $has_v ) {
			if ( isset( $m[6] ) && '' !== $m[6][0] ) {
				$end_verse   = (int) $m[6][0];
				$end_chapter = isset( $m[5] ) && '' !== $m[5][0] ? (int) $m[5][0] : $chapter;
			}
		} elseif ( isset( $m[7] ) && '' !== $m[7][0] ) {
			if ( 1 === $chapters ) {
				$end_verse   = (int) $m[7][0];
				$end_chapter = 1;
			} else {
				$end_chapter = (int) $m[7][0];
			}
		}
		$ok = $chapter >= 1 && $chapter <= $chapters && ( 0 === $verse || ( $verse >= 1 && $verse <= 176 ) );
		if ( $ok && null !== $end_chapter ) {
			$ok = $end_chapter <= $chapters && $end_chapter >= $chapter
				&& ( null === $end_verse || ( $end_verse >= 1 && $end_verse <= 176 && ( $end_chapter > $chapter || $end_verse >= $verse ) ) );
		}
		if ( ! $ok ) {
			// Leave the whole match alone, so "1 John 9:1" is never read again as "John 9:1".
			$out .= substr( $text, $pos, $at + strlen( $whole ) - $pos );
			$pos  = $at + strlen( $whole );
			continue;
		}
		$out  .= substr( $text, $pos, $at - $pos );
		$label = $whole;
		$out  .= islamicdilemma_bibleref_link( $label, $slug, $chapter, $verse, 'Read ' . trim( strip_tags( html_entity_decode( $label ) ) ) . ' on The Bible Exposed' );
		++$count;
		$pos = $at + strlen( $whole );
		if ( $has_v && null !== $end_chapter ) {
			$chapter = $end_chapter; // "Mark 14:1-16:8, 12" goes on in chapter 16.
		}

		// More verses after a verse: ", 31-35" and "; 6:3".
		if ( $verse > 0 && $has_v || ( $verse > 0 && 1 === $chapters ) ) {
			$cont = '/\G(' . $sp . '?[,;]' . $sp . '?)(?:(\d{1,3}):(\d{1,3})([a-c](?![A-Za-z]))?|(\d{1,3})([a-c](?![A-Za-z]))?)(?:' . $sp . '?' . $dash . $sp . '?(?:(\d{1,3}):)?(\d{1,3}))?(?![\p{L}\p{N}:])(?!' . $sp . '?[A-Za-z])/u';
			while ( $pos < $len && preg_match( $cont, $text, $c, PREG_OFFSET_CAPTURE, $pos ) ) {
				$new_chapter = isset( $c[2] ) && '' !== $c[2][0] ? (int) $c[2][0] : $chapter;
				$new_verse   = isset( $c[3] ) && '' !== $c[3][0] ? (int) $c[3][0] : ( isset( $c[5] ) && '' !== $c[5][0] ? (int) $c[5][0] : 0 );
				$to_chapter  = isset( $c[7] ) && '' !== $c[7][0] ? (int) $c[7][0] : null;
				$to_verse    = isset( $c[8] ) && '' !== $c[8][0] ? (int) $c[8][0] : null;
				if ( $new_chapter < 1 || $new_chapter > $chapters || $new_verse < 1 || $new_verse > 176 ) {
					break;
				}
				if ( null !== $to_verse ) {
					$last = $to_chapter ?? $new_chapter;
					if ( $last > $chapters || $last < $new_chapter || $to_verse < 1 || $to_verse > 176 || ( $last === $new_chapter && $to_verse < $new_verse ) ) {
						break;
					}
				}
				$letter = isset( $c[4] ) && '' !== $c[4][0] ? $c[4][0] : ( isset( $c[6] ) && '' !== $c[6][0] ? $c[6][0] : '' );
				$ref    = $new_chapter . ':' . $new_verse . $letter . ( null !== $to_verse ? '-' . ( null !== $to_chapter && $to_chapter !== $new_chapter ? $to_chapter . ':' : '' ) . $to_verse : '' );
				$sep    = $c[1][0];
				$seg    = substr( $c[0][0], strlen( $sep ) );
				$out   .= $sep . islamicdilemma_bibleref_link( $seg, $slug, $new_chapter, $new_verse, 'Read ' . trim( strip_tags( html_entity_decode( $books[ $slug ][1][0] ) ) ) . ' ' . $ref . ' on The Bible Exposed' );
				++$count;
				$chapter = $to_chapter ?? $new_chapter;
				$pos    += strlen( $c[0][0] );
			}
		}
	}
	return $out . substr( $text, $pos );
}

/** Whether a tag opens an element that no link may be made inside. */
function islamicdilemma_bibleref_forbids( string $tag, string $piece ): bool {
	static $tags    = array( 'a', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'code', 'pre', 'kbd', 'samp', 'sup', 'sub', 'nav', 'button', 'label', 'select', 'textarea', 'summary', 'script', 'style', 'svg', 'math', 'title' );
	// Arabic, the Qur'an, hadith, the verse cards, Qur'an reference badges and links already made.
	static $classes = array( 'is-style-ayah', 'is-style-arabic', 'is-style-quran', 'is-style-hadith', 'is-style-bible', 'is-style-verse-ref', 'ayah-translation', 'ref', 'ar-h', 'bible-ref', 'ctx-link' );
	if ( in_array( $tag, $tags, true ) ) {
		return true;
	}
	if ( preg_match( '/\blang\s*=\s*["\']?(?:ar|he|el|grc|syr|syc)\b/i', $piece ) || preg_match( '/\bdir\s*=\s*["\']?rtl\b/i', $piece ) ) {
		return true;
	}
	if ( preg_match( '/\bclass\s*=\s*"([^"]*)"/i', $piece, $m ) || preg_match( "/\\bclass\\s*=\\s*'([^']*)'/i", $piece, $m ) ) {
		return (bool) array_intersect( preg_split( '/\s+/', trim( $m[1] ) ), $classes );
	}
	return false;
}

/**
 * Link the references in rendered content.
 *
 * @param string $content Rendered content.
 * @return string
 */
function islamicdilemma_bibleref_apply( string $content, int &$count = 0 ): string {
	if ( '' === $content || ! preg_match( '/\d/', $content ) ) {
		return $content;
	}
	$pieces = preg_split( '/(<!--.*?-->|<[^>]+>)/s', $content, -1, PREG_SPLIT_DELIM_CAPTURE );
	if ( false === $pieces ) {
		return $content;
	}
	$stack = array();
	$void  = array( 'br', 'img', 'hr', 'wbr', 'input', 'source', 'meta', 'link', 'col', 'area', 'embed', 'track' );
	$out   = '';
	foreach ( $pieces as $piece ) {
		if ( '' === $piece ) {
			continue;
		}
		if ( '<' === $piece[0] ) {
			if ( preg_match( '#^<(/?)([a-zA-Z][a-zA-Z0-9]*)#', $piece, $m ) ) {
				$tag = strtolower( $m[2] );
				if ( '/' === $m[1] ) {
					for ( $i = count( $stack ) - 1; $i >= 0; $i-- ) {
						if ( $stack[ $i ] === $tag ) {
							array_splice( $stack, $i );
							break;
						}
					}
				} elseif ( ! in_array( $tag, $void, true ) && '/' !== substr( $piece, -2, 1 ) ) {
					// Inside a skip region every element is tracked, so a nested element of
					// the same name cannot close the region early.
					if ( $stack || islamicdilemma_bibleref_forbids( $tag, $piece ) ) {
						$stack[] = $tag;
					}
				}
			}
			$out .= $piece;
			continue;
		}
		$out .= $stack ? $piece : islamicdilemma_bibleref_text( $piece, $count );
	}
	return $out;
}

/** Whether the references on this view are linked. */
function islamicdilemma_bibleref_wanted(): bool {
	if ( is_admin() || is_feed() || ! is_main_query() || doing_filter( 'get_the_excerpt' ) || ! is_singular() ) {
		return false;
	}
	return (bool) apply_filters( 'islamicdilemma_bible_refs_enabled', true );
}

/*
 * Priority 26: after the contextual links (25), whose own links are skipped. The text is scanned as rendered HTML, so shortcodes and blocks have already run.
 */
add_filter(
	'the_content',
	static function ( $content ) {
		if ( ! is_string( $content ) || ! islamicdilemma_bibleref_wanted() ) {
			return $content;
		}
		$count = 0;
		$out   = islamicdilemma_bibleref_apply( $content, $count );
		if ( $count > 0 ) {
			wp_enqueue_style( 'islamicdilemma-bibleref', get_stylesheet_directory_uri() . '/assets/css/bibleref.css', array( 'islamicdilemma-theme' ), islamicdilemma_asset_version( 'assets/css/bibleref.css' ) );
		}
		return $out;
	},
	26
);

