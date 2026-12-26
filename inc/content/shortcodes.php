<?php
/**
 * Shortcodes used inside templates (through the Shortcode block) for parts
 * core blocks don't cover: breadcrumbs, an "On this page" list, reading time
 * and related reading.
 *
 * @package islamicdilemma
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The breadcrumb trail for the current view, as array( label, url ) pairs.
 * The last item, the current page, has an empty URL. Also used for the
 * BreadcrumbList structured data.
 *
 * @return array
 */
function islamicdilemma_breadcrumb_trail() {
	$trail      = array( array( __( 'Home', 'islamicdilemma' ), home_url( '/' ) ) );
	$posts_page = (int) get_option( 'page_for_posts' );
	$enrichment = $posts_page ? array( get_the_title( $posts_page ), get_permalink( $posts_page ) ) : null;

	if ( is_singular( 'post' ) ) {
		if ( $enrichment ) {
			$trail[] = $enrichment;
		}
		$cats = get_the_category();
		if ( $cats ) {
			$trail[] = array( $cats[0]->name, get_category_link( $cats[0] ) );
		}
		$trail[] = array( get_the_title(), '' );
	} elseif ( is_page() ) {
		foreach ( array_reverse( get_post_ancestors( get_the_ID() ) ) as $ancestor ) {
			$trail[] = array( get_the_title( $ancestor ), get_permalink( $ancestor ) );
		}
		$trail[] = array( get_the_title(), '' );
	} elseif ( is_home() && $enrichment ) {
		$trail[] = array( $enrichment[0], '' );
	} elseif ( is_category() || is_tag() ) {
		if ( $enrichment ) {
			$trail[] = $enrichment;
		}
		$trail[] = array( single_term_title( '', false ), '' );
	} elseif ( is_search() ) {
		$trail[] = array( __( 'Search', 'islamicdilemma' ), '' );
	} else {
		return array();
	}
	return $trail;
}

/**
 * [islamicdilemma_breadcrumbs] Home / Enrichment / Category / Title.
 *
 * @return string
 */
function islamicdilemma_breadcrumbs() {
	$trail = islamicdilemma_breadcrumb_trail();
	if ( ! $trail ) {
		return '';
	}

	$items = array();
	foreach ( $trail as $crumb ) {
		$items[] = $crumb[1]
			? sprintf( '<a href="%s">%s</a>', esc_url( $crumb[1] ), esc_html( $crumb[0] ) )
			: sprintf( '<span aria-current="page">%s</span>', esc_html( $crumb[0] ) );
	}
	return sprintf(
		'<nav class="crumbs" aria-label="%s">%s</nav>',
		esc_attr__( 'Breadcrumb', 'islamicdilemma' ),
		implode( '<span class="crumbs-sep" aria-hidden="true">/</span>', $items )
	);
}
add_shortcode( 'islamicdilemma_breadcrumbs', 'islamicdilemma_breadcrumbs' );

/**
 * Run shortcodes when the Shortcode block renders, so ones used inside a
 * Query Loop (such as reading time) see that loop's post, not the page's.
 *
 * @param string $content Rendered block.
 * @return string
 */
function islamicdilemma_render_shortcode_block( $content ) {
	return do_shortcode( $content );
}
add_filter( 'render_block_core/shortcode', 'islamicdilemma_render_shortcode_block' );

/**
 * Whether a className attribute holds a class as a whole token, the way
 * CSS matches it, so "inside-title" does not count as "side-title".
 *
 * @param string $class_name The block's className attribute.
 * @param string $token      The class to look for.
 * @return bool
 */
function islamicdilemma_has_class( $class_name, $token ) {
	return in_array( $token, preg_split( '/\s+/', trim( (string) $class_name ) ), true );
}

/**
 * Collect level-two headings from parsed blocks, depth first.
 *
 * Leaves out the notes heading and every heading in a sidebar box (any
 * block with the is-style-side-box class, or a heading with the
 * side-title class), since
 * those sit outside the main column and carry no anchor of their own.
 *
 * @param array $blocks  Parsed blocks.
 * @param array $found   Headings found so far.
 * @param bool  $in_side Whether these blocks sit inside a sidebar box.
 * @return array List of array( id, text ).
 */
function islamicdilemma_collect_headings( $blocks, $found = array(), $in_side = false ) {
	foreach ( $blocks as $block ) {
		$class = isset( $block['attrs']['className'] ) ? (string) $block['attrs']['className'] : '';
		if ( 'core/heading' === $block['blockName'] && ! $in_side ) {
			$level = isset( $block['attrs']['level'] ) ? (int) $block['attrs']['level'] : 2;
			if ( 2 === $level && ! islamicdilemma_has_class( $class, 'notes-title' ) && ! islamicdilemma_has_class( $class, 'side-title' ) ) {
				$html = $block['innerHTML'];
				$text = trim( wp_strip_all_tags( $html ) );
				$id   = preg_match( '/\sid="([^"]+)"/', $html, $m ) ? $m[1] : sanitize_title( $text );
				if ( '' !== $text ) {
					// Leave out a trailing verse reference such as "Q 5:47" from the list label.
					$label   = trim( preg_replace( '/\s*Q\s[\d:–\-·\s]+$/u', '', $text ) );
					$found[] = array( $id, '' !== $label ? $label : $text );
				}
			}
		}
		if ( ! empty( $block['innerBlocks'] ) ) {
			$side  = $in_side || islamicdilemma_has_class( $class, 'is-style-side-box' );
			$found = islamicdilemma_collect_headings( $block['innerBlocks'], $found, $side );
		}
	}
	return $found;
}

/**
 * [islamicdilemma_toc] "On this page" links to the post's sections.
 *
 * @param array $atts Shortcode attributes: title.
 * @return string
 */
function islamicdilemma_toc( $atts ) {
	$atts = shortcode_atts( array( 'title' => __( 'On this page', 'islamicdilemma' ) ), $atts );
	$post = get_post();
	if ( ! $post ) {
		return '';
	}
	$headings = islamicdilemma_collect_headings( parse_blocks( $post->post_content ) );
	if ( count( $headings ) < 2 ) {
		return '';
	}
	$links = '';
	foreach ( $headings as $heading ) {
		$links .= sprintf( '<a href="#%s">%s</a>', esc_attr( $heading[0] ), esc_html( $heading[1] ) );
	}
	return sprintf(
		'<nav class="side-box toc" aria-label="%1$s"><h2 class="side-title">%1$s</h2>%2$s</nav>',
		esc_html( $atts['title'] ),
		$links
	);
}
add_shortcode( 'islamicdilemma_toc', 'islamicdilemma_toc' );

/**
 * [islamicdilemma_reading_time] "7 min read" for the current post.
 *
 * @return string
 */
function islamicdilemma_reading_time() {
	$post = get_post();
	if ( ! $post ) {
		return '';
	}
	return '<span class="reading-time">' . esc_html( islamicdilemma_reading_label( $post ) ) . '</span>';
}
add_shortcode( 'islamicdilemma_reading_time', 'islamicdilemma_reading_time' );

/**
 * [islamicdilemma_related] Up to three other posts from the same category.
 *
 * @return string
 */
function islamicdilemma_related() {
	$post = get_post();
	if ( ! $post ) {
		return '';
	}
	$cats  = wp_get_post_categories( $post->ID );
	$query = new WP_Query(
		array(
			'post_type'           => 'post',
			'posts_per_page'      => 3,
			'post__not_in'        => array( $post->ID ),
			'category__in'        => $cats,
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
		)
	);
	if ( ! $query->have_posts() ) {
		return '';
	}
	$links = '';
	foreach ( $query->posts as $related ) {
		$links .= sprintf( '<a href="%s">%s</a>', esc_url( get_permalink( $related ) ), esc_html( get_the_title( $related ) ) );
	}
	return sprintf(
		'<nav class="side-box" aria-label="%1$s"><h2 class="side-title">%1$s</h2>%2$s</nav>',
		esc_html__( 'Related reading', 'islamicdilemma' ),
		$links
	);
}
add_shortcode( 'islamicdilemma_related', 'islamicdilemma_related' );

/**
 * [islamicdilemma_result_type] Label for a search result: "Page", or the
 * post's first category.
 *
 * @return string
 */
function islamicdilemma_result_type() {
	$post = get_post();
	if ( ! $post ) {
		return '';
	}
	if ( 'page' === $post->post_type ) {
		$label = __( 'Page', 'islamicdilemma' );
	} else {
		$cats  = get_the_category( $post->ID );
		$label = $cats ? $cats[0]->name : __( 'Enrichment', 'islamicdilemma' );
	}
	return '<span class="result-type">' . esc_html( $label ) . '</span>';
}
add_shortcode( 'islamicdilemma_result_type', 'islamicdilemma_result_type' );

/**
 * [islamicdilemma_sitemap] An HTML sitemap: pages in reading order, then
 * Enrichment articles grouped by category.
 *
 * @return string
 */
function islamicdilemma_sitemap() {
	$skip  = array_filter( array( (int) get_option( 'page_on_front' ), (int) get_the_ID(), function_exists( 'islamicdilemma_hidden_book_id' ) ? islamicdilemma_hidden_book_id() : 0 ) );
	$html  = '<h2 id="pages">' . esc_html__( 'Pages', 'islamicdilemma' ) . '</h2><ul class="site-map">';
	$html .= sprintf( '<li><a href="%s">%s</a></li>', esc_url( home_url( '/' ) ), esc_html__( 'Home', 'islamicdilemma' ) );
	foreach ( get_pages( array( 'sort_column' => 'menu_order', 'exclude' => array_merge( (array) $skip, islamicdilemma_superseded_ids() ) ) ) as $page ) {
		$html .= sprintf(
			'<li><a href="%s">%s</a>%s</li>',
			esc_url( get_permalink( $page ) ),
			esc_html( get_the_title( $page ) ),
			$page->post_excerpt ? ' <span class="site-map-note">' . esc_html( $page->post_excerpt ) . '</span>' : ''
		);
	}
	$html .= '</ul>';
	foreach ( get_categories( array( 'hide_empty' => true ) ) as $cat ) {
		$posts = get_posts( array( 'category' => $cat->term_id, 'numberposts' => -1, 'orderby' => 'title', 'order' => 'ASC', 'post__not_in' => islamicdilemma_superseded_ids() ) );
		if ( ! $posts ) {
			continue;
		}
		$html .= sprintf( '<h2 id="%s">%s</h2><ul class="site-map">', esc_attr( $cat->slug ), esc_html( $cat->name ) );
		foreach ( $posts as $post ) {
			$html .= sprintf( '<li><a href="%s">%s</a></li>', esc_url( get_permalink( $post ) ), esc_html( get_the_title( $post ) ) );
		}
		$html .= '</ul>';
	}
	return $html;
}
add_shortcode( 'islamicdilemma_sitemap', 'islamicdilemma_sitemap' );


/**
 * Resolve a published article by its stable slug, without changing the main query.
 * @param string $slug Post slug.
 * @return WP_Post|null
 */
function islamicdilemma_editorial_post( $slug ) {
	$post = get_page_by_path( $slug, OBJECT, 'post' );
	return $post && 'publish' === $post->post_status && ! $post->post_password ? $post : null;
}

/** Links to the main questions of the site, in a compact second navigation row. */
function islamicdilemma_focus() {
	$topics = array(
		'Taḥrīf' => 'how-quran-describes-alteration',
		'Injīl' => 'injil-where-is-it',
		'Qur’an 5:48' => 'what-does-quran-5-48-confirm',
		'Biblical canon' => 'which-bible-one-gospel-many-canons',
		'Crucifixion' => 'quran-4-157-and-history-of-crucifixion',
		'Jesus and God' => 'did-jesus-claim-to-be-god',
	);
	$links = '';
	foreach ( $topics as $label => $slug ) {
		$post = islamicdilemma_editorial_post( $slug );
		if ( $post ) {
			$current = is_singular() && get_queried_object_id() === (int) $post->ID ? ' aria-current="page"' : '';
			$links  .= '<a href="' . esc_url( get_permalink( $post ) ) . '"' . $current . '>' . esc_html( $label ) . '</a>';
		}
	}
	return $links ? '<nav class="id-focus" aria-label="Research topics"><div class="id-focus-inner"><span class="id-editorial-label">In focus</span>' . $links . '</div></nav>' : '';
}
add_shortcode( 'islamicdilemma_focus', 'islamicdilemma_focus' );

/**
 * A card for a published article. The text comes from the post, not a second copy.
 * @param WP_Post $post Article.
 * @param bool    $image Show the article's featured image, if present.
 * @param bool    $excerpt Show the excerpt.
 * @return string
 */
function islamicdilemma_editorial_card( $post, $image = false, $excerpt = false ) {
	$url = get_permalink( $post );
	$html = '<article class="id-editorial-card">';
	if ( $image && has_post_thumbnail( $post ) ) {
		$html .= '<div class="id-editorial-image">' . get_the_post_thumbnail( $post, 'large', array( 'loading' => 'lazy', 'decoding' => 'async' ) ) . '</div>';
	}
	$html .= '<div class="id-editorial-copy"><h3><a href="' . esc_url( $url ) . '">' . esc_html( get_the_title( $post ) ) . '</a></h3>';
	if ( $excerpt ) {
		$html .= '<p>' . esc_html( wp_strip_all_tags( get_the_excerpt( $post ) ) ) . '</p>';
	}
	$html .= '<time class="id-editorial-date" datetime="' . esc_attr( get_the_date( 'c', $post ) ) . '">' . esc_html( get_the_date( '', $post ) ) . '</time></div></article>';
	return $html;
}

/** Selected external readings, linked to the author's own publication. */
function islamicdilemma_external_readings() {
	$items = array(
		array( 'The Origin of the “Islamic Dilemma”', '2025-10-24', 'Historical perspective', 'https://cledwards1.substack.com/p/the-origin-of-the-islamic-dilemma', 'A reading on the history of the polemic.', 'islamic-dilemma', 'What is the Islamic Dilemma?', 'page', 'C. L. Edwards' ),
		array( 'The Bible Cooks the Islamic Dilemma', '2025-08-22', 'Scripture and preservation', 'https://cledwards1.substack.com/p/the-bible-cooks-the-islamic-dilemma', 'A reading on textual corruption and divine safeguarding.', 'how-quran-describes-alteration', 'How the Qur’an describes alteration', 'post', 'C. L. Edwards' ),
		array( 'Solutions to the Islamic Dilemma', '2026-12-04', 'Qur’anic reasoning', 'https://callingchristians.com/2026/12/04/solutions-to-the-islamic-dilemma/', 'Ijaz Ahmad examines the argument as a false dilemma and considers two replies from the Qur’an.', 'muslim-response', 'The Muslim response', 'page', 'Ijaz Ahmad' ),
		array( 'Is the Bible in Our Hands the Same as During the Time of Muhammad?', '1998-10-18', 'Biblical textual history', 'https://www.islamic-awareness.org/quran/muhbible', 'A study of biblical canons, manuscripts and textual transmission in relation to the claim of scriptural continuity.', 'which-bible-one-gospel-many-canons', 'Which Bible? One Gospel, many canons', 'post', 'Islamic Awareness' ),
	);
	$html = '<section class="id-external"><span class="id-editorial-label">From the wider debate</span><h2>Perspectives from other writers</h2><p>Selected external readings. The views expressed belong to their author.</p><div class="id-external-grid">';
	foreach ( $items as $item ) {
		$html .= '<article><span class="id-editorial-label">' . esc_html( $item[2] ) . '</span><h3><a href="' . esc_url( $item[3] ) . '">' . esc_html( $item[0] ) . '</a></h3><p class="id-editorial-date">' . esc_html( $item[8] ) . ' · <time datetime="' . esc_attr( $item[1] ) . '">' . esc_html( date_i18n( 'j F Y', strtotime( $item[1] . ' UTC' ) ) ) . '</time></p><p>' . esc_html( $item[4] ) . '</p><a class="id-editorial-link" href="' . esc_url( $item[3] ) . '">Read original ↗</a>';
		$related = get_page_by_path( $item[5], OBJECT, $item[7] );
		if ( $related && 'publish' === $related->post_status && ! $related->post_password ) {
			$html .= '<p class="id-external-related">Related: <a href="' . esc_url( get_permalink( $related ) ) . '">' . esc_html( $item[6] ) . '</a></p>';
		}
		$html .= '</article>';
	}
	return $html . '</div></section>';
}

/** Curated reading routes using the existing archive and published articles. */
function islamicdilemma_editorial_collections() {
	$items = array(
		array( 'The Transmission of Scripture', 'Manuscripts, textual variants and canon formation.', 'biblical-texts', 'category' ),
		array( 'Classical Muslim Scholarship', 'Taḥrīf and the exegetical tradition.', 'what-classical-muslim-scholars-said-about-tahrif', 'post' ),
		array( 'Jesus in the Qur’an and the Bible', 'Christology and comparative theology.', 'jesus-in-gospels-and-quran', 'page' ),
		array( 'The Preservation of the Qur’an', 'Qirāʾāt and textual transmission.', 'qiraat-and-preservation-of-quran', 'post' ),
	);
	$html = '';
	foreach ( $items as $item ) {
		if ( 'category' === $item[3] ) {
			$term = get_category_by_slug( $item[2] );
			$url = $term ? get_term_link( $term ) : '';
		} else {
			$post = get_page_by_path( $item[2], OBJECT, $item[3] );
			$url = $post && 'publish' === $post->post_status && ! $post->post_password ? get_permalink( $post ) : '';
		}
		if ( $url && ! is_wp_error( $url ) ) {
			$html .= '<article><h3><a href="' . esc_url( $url ) . '">' . esc_html( $item[0] ) . '</a></h3><p>' . esc_html( $item[1] ) . '</p></article>';
		}
	}
	return $html ? '<section class="id-editorial-section"><h2>Research collections</h2><div class="id-collections">' . $html . '</div></section>' : '';
}

/** Editorial front of the Enrichment archive; subsequent pages keep the ordinary archive. */
function islamicdilemma_editorial() {
	if ( ! is_home() || is_paged() ) {
		return '';
	}
	$lead = islamicdilemma_editorial_post( 'what-does-quran-5-48-confirm' );
	$rail = get_posts( array( 'category_name' => 'replies-and-rejoinders', 'numberposts' => 3, 'post_status' => 'publish', 'has_password' => false, 'orderby' => 'date', 'order' => 'DESC' ) );
	$html = '<div class="id-editorial">';
	if ( $lead || $rail ) {
		$html .= '<section class="id-editorial-section"><h2>Featured research</h2><div class="id-lead-grid">';
		if ( $lead ) {
			$html .= '<div class="id-lead"><span class="id-editorial-label">Qur’anic Studies</span>' . islamicdilemma_editorial_card( $lead, true, true ) . '</div>';
		}
		if ( $rail ) {
			$html .= '<div class="id-editorial-rail"><span class="id-editorial-label">Latest replies and rejoinders</span>';
			foreach ( $rail as $post ) {
				$html .= islamicdilemma_editorial_card( $post );
			}
			$html .= '</div>';
		}
		$html .= '</div></section>';
	}
	foreach ( array( 'biblical-texts' => 'Biblical Texts', 'quranic-studies' => 'Qur’anic Studies' ) as $slug => $label ) {
		$args = array( 'category_name' => $slug, 'numberposts' => 3, 'post_status' => 'publish', 'has_password' => false, 'orderby' => 'date', 'order' => 'DESC' );
		if ( $lead ) {
			$args['exclude'] = array( $lead->ID );
		}
		$posts = get_posts( $args );
		if ( ! $posts ) {
			continue;
		}
		$term = get_category_by_slug( $slug );
		$url = $term ? get_term_link( $term ) : '';
		$html .= '<section class="id-editorial-section"><div class="id-editorial-heading"><h2>' . esc_html( $label ) . '</h2>';
		if ( $url && ! is_wp_error( $url ) ) {
			$html .= '<a class="id-editorial-link" href="' . esc_url( $url ) . '">View all</a>';
		}
		$html .= '</div><div class="id-editorial-grid">';
		foreach ( $posts as $post ) {
			$html .= islamicdilemma_editorial_card( $post, true );
		}
		$html .= '</div></section>';
	}
	return $html . islamicdilemma_external_readings() . islamicdilemma_editorial_collections() . '<div class="id-editorial-section"><h2>All articles</h2></div></div>';
}
add_shortcode( 'islamicdilemma_editorial', 'islamicdilemma_editorial' );

/**
 * Keep the homepage's five patterns; add reading routes to its last section.
 * The external readings appear on the Enrichment archive only, never here as well.
 */
function islamicdilemma_editorial_home() {
	if ( ! is_front_page() ) {
		return '';
	}
	$collections = islamicdilemma_editorial_collections();
	return '' === $collections ? '' : '<div class="id-editorial">' . $collections . '</div>';
}
add_shortcode( 'islamicdilemma_editorial_home', 'islamicdilemma_editorial_home' );
