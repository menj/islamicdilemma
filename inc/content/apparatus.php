<?php
/**
 * The scholarly apparatus: footnote numbers and notes, kinds of link, glossary previews and source labels.
 *
 * The content filter changes markup only; the words on the page stay as written. It adds a class to
 * links that leave the site, carries a tag's definition on links to its glossary entry, and wraps the
 * words "Checked", "Partly checked" and "Not checked" where they open a note on a source.
 *
 * @since 1.9.0
 * @package islamicdilemma
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Whether the apparatus belongs on this view.
 *
 * @return bool
 */
function islamicdilemma_apparatus_wanted() {
	return is_singular( array( 'post', 'page' ) ) && ! is_front_page();
}

/**
 * Label the words that say whether a source was checked. A label opens its own sentence and is
 * followed by punctuation (or "for the", "in the"), so "which are not checked" stays plain text.
 *
 * @param string $content Rendered content.
 * @return string
 */
function islamicdilemma_apparatus_labels( $content ) {
	$pieces = preg_split( '/(<[^>]+>)/', $content, -1, PREG_SPLIT_DELIM_CAPTURE );
	if ( false === $pieces ) {
		return $content;
	}
	$before = ''; // The text run so far in this block, so a sentence may end before a closing tag.
	foreach ( $pieces as $i => $piece ) {
		if ( '' !== $piece && '<' === $piece[0] ) {
			if ( preg_match( '#^</?(?:p|li|ol|ul|h[1-6]|div|blockquote|td)\b#i', $piece ) ) {
				$before = '';
			}
			continue;
		}
		$marked = preg_replace_callback(
			'/(Partly checked|Not checked|Checked)(?=[:.,;]| (?:for|in) the )/u',
			static function ( $m ) use ( $piece, $before ) {
				$lead = $before . substr( $piece, 0, $m[0][1] );
				if ( ! preg_match( '/[.!?](?:”|’|"|\'|»|&#8221;|&#8217;|\))?\s+$/u', $lead ) ) {
					return $m[0][0];
				}
				$kind = strtolower( strtok( $m[0][0], ' ' ) );
				return '<span class="id-check id-check--' . $kind . '">' . $m[0][0] . '</span>';
			},
			$piece,
			-1,
			$count,
			PREG_OFFSET_CAPTURE
		);
		$before .= $piece;
		if ( null !== $marked ) {
			$pieces[ $i ] = $marked;
		}
	}
	return implode( '', $pieces );
}

/**
 * Mark links by where they lead: another site, or a glossary entry with a definition.
 *
 * @param string   $content    Rendered content.
 * @param string   $home_host  This site's host.
 * @param callable $definition Receives a tag slug, returns array( name, definition ) or null.
 * @return string
 */
function islamicdilemma_apparatus_links( $content, $home_host, $definition ) {
	$out = preg_replace_callback(
		'/<a\b([^>]*?)\shref="([^"]*)"([^>]*)>/i',
		static function ( $m ) use ( $home_host, $definition ) {
			$attrs = $m[1] . $m[3];
			$url   = html_entity_decode( $m[2], ENT_QUOTES, 'UTF-8' );
			$host  = (string) wp_parse_url( $url, PHP_URL_HOST );
			$class = '';
			$extra = '';
			if ( preg_match( '/\bclass="[^"]*(?<![\w-])(?:bible-ref|wp-element-button|wp-block-button__link)(?![\w-])/i', $attrs ) ) {
				return $m[0];
			}
			if ( '' !== $host && preg_match( '#^(?:https?:)?//#i', $url ) && 0 !== strcasecmp( $host, $home_host ) ) {
				$class = 'id-ext';
			} elseif ( preg_match( '#/tag/([a-z0-9-]+)/?$#i', (string) wp_parse_url( $url, PHP_URL_PATH ), $tag ) ) {
				$entry = $definition( strtolower( $tag[1] ) );
				if ( $entry ) {
					$class = 'id-gloss';
					$extra = ' data-id-term="' . esc_attr( $entry[0] ) . '" data-id-def="' . esc_attr( $entry[1] ) . '"';
				}
			}
			if ( '' === $class ) {
				return $m[0];
			}
			$tag = $m[0];
			if ( preg_match( '/\bclass="/i', $tag ) ) {
				$tag = preg_replace( '/\bclass="/i', 'class="' . $class . ' ', $tag, 1 );
			} else {
				$tag = '<a class="' . $class . '"' . substr( $tag, 2 );
			}
			return substr( $tag, 0, -1 ) . $extra . '>';
		},
		$content
	);
	return null === $out ? $content : $out;
}

/**
 * A glossary entry's name and plain-text definition.
 *
 * @param string $slug Tag slug.
 * @return array|null
 */
function islamicdilemma_apparatus_definition( $slug ) {
	$term = get_term_by( 'slug', $slug, 'post_tag' );
	if ( ! $term ) {
		return null;
	}
	$text = (string) get_term_meta( $term->term_id, 'id_definition', true );
	$text = trim( str_replace( array( '*', '{', '}' ), '', $text ) );
	return '' === $text ? null : array( $term->name, $text );
}

/**
 * The content filter.
 *
 * @param string $content Rendered content.
 * @return string
 */
function islamicdilemma_apparatus_content( $content ) {
	if ( ! islamicdilemma_apparatus_wanted() || ! in_the_loop() || ! is_main_query() ) {
		return $content;
	}
	$content = islamicdilemma_apparatus_links( $content, (string) wp_parse_url( home_url( '/' ), PHP_URL_HOST ), 'islamicdilemma_apparatus_definition' );
	return islamicdilemma_apparatus_labels( $content );
}
add_filter( 'the_content', 'islamicdilemma_apparatus_content', 15 );

/**
 * Stylesheet and note preview script.
 */
function islamicdilemma_apparatus_assets() {
	if ( ! islamicdilemma_apparatus_wanted() ) {
		return;
	}
	wp_enqueue_style( 'islamicdilemma-apparatus', get_stylesheet_directory_uri() . '/assets/css/apparatus.css', array( 'islamicdilemma-theme' ), islamicdilemma_asset_version( 'assets/css/apparatus.css' ) );
	wp_enqueue_script(
		'islamicdilemma-apparatus',
		get_stylesheet_directory_uri() . '/assets/js/apparatus.js',
		array(),
		islamicdilemma_asset_version( 'assets/js/apparatus.js' ),
		array( 'in_footer' => true, 'strategy' => 'defer' )
	);
	wp_localize_script(
		'islamicdilemma-apparatus',
		'idApparatus',
		array(
			/* translators: %s: footnote number. */
			'note'     => __( 'Note %s', 'islamicdilemma' ),
			'go'       => __( 'Go to note', 'islamicdilemma' ),
			'glossary' => __( 'Glossary', 'islamicdilemma' ),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'islamicdilemma_apparatus_assets', 30 );
