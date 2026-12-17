<?php
/**
 * Citations (1.6.0): the behaviour of the CitePress plugin, built in.
 *
 * A "Cite this page" box under an article gives the page as a reference in twenty styles, with a copy
 * button and exports to BibTeX, RIS, EndNote, CSL-JSON, CFF and Dublin Core. The [cite] shortcode (and
 * its old name [citepress_cite]) and the Citation block place a box by hand, and [cite mode="inline"]
 * prints a short in-text reference such as (Author, 2026). Google Scholar tags (citation_title and the
 * rest) go into the head. Left out on purpose: the plugin's
 * analytics tables and its numbered bibliography, which need a database and tracking this theme does
 * not use. While the CitePress plugin is active the theme adds none of this.
 *
 * @package islamicdilemma
 */

defined( 'ABSPATH' ) || exit;

/** Whether the plugin of the same name is doing the work. */
function islamicdilemma_cite_plugin_active(): bool {
	return defined( 'CITEPRESS_VERSION' );
}

/** The styles: key => array( short name, template ). */
function islamicdilemma_cite_styles(): array {
	$styles = array(
		'apa'       => array( 'APA', '{author}. ({publication_date}). {title}. <em>{sitename}</em>. {permalink}' ),
		'mla'       => array( 'MLA', '{author}. "{title}." <em>{sitename}</em>, {publication_date}, {permalink}' ),
		'chicago'   => array( 'Chicago', '{author}. "{title}." <em>{sitename}</em>. Last modified {modified_date}. {permalink}' ),
		'harvard'   => array( 'Harvard', '{author}. ({publication_date}). {title}. <em>{sitename}</em>. Available at: {permalink} (Accessed: {date})' ),
		'vancouver' => array( 'Vancouver', '{author}. {title}. <em>{sitename}</em>. {publication_date}; [cited {date}]. Available from: {permalink}' ),
		'ieee'      => array( 'IEEE', '{author}, "{title}," <em>{sitename}</em>, {publication_date}. [Online]. Available: {permalink}. [Accessed: {date}]' ),
		'ama'       => array( 'AMA', '{author}. {title}. <em>{sitename}</em>. Published {publication_date}. Accessed {date}. {permalink}' ),
		'asa'       => array( 'ASA', '{author}. {publication_date}. "{title}." <em>{sitename}</em>. Retrieved {date} ({permalink})' ),
		'turabian'  => array( 'Turabian', '{author}. "{title}." <em>{sitename}</em>. {publication_date}. {permalink}' ),
		'wikipedia' => array( 'Wikipedia', '{{cite web |url={permalink_url} |title={title} |website={sitename} |author={author} |date={publication_date_dmy} |access-date={date_dmy} |language={language}}}' ),
		'acs'       => array( 'ACS', '{author}. {title}. <em>{sitename}</em> [Online] {publication_date}. {permalink} (accessed {date}).' ),
		'aip'       => array( 'AIP', '{author}, "{title}," <em>{sitename}</em> {publication_year}. [Online]. Available: {permalink}' ),
		'nlm'       => array( 'NLM', '{author}. {title}. <em>{sitename}</em> [Internet]. {publication_date} [cited {date}]. Available from: {permalink}' ),
		'aaa'       => array( 'AAA', '{author} {publication_date} {title}. <em>{sitename}</em>, electronic document, {permalink}, accessed {date}.' ),
		'apsa'      => array( 'APSA', '{author}. {publication_date}. "{title}." <em>{sitename}</em>. {permalink} (accessed {date}).' ),
		'oscola'    => array( 'OSCOLA', "{author}, '{title}' (<em>{sitename}</em>, {publication_date}) &lt;{permalink}&gt; accessed {date}" ),
		'nature'    => array( 'Nature', '{author}. {title}. <em>{sitename}</em> {permalink} ({publication_date}).' ),
		'acm'       => array( 'ACM', '{author}. {publication_date}. {title}. <em>{sitename}</em>. Retrieved {date} from {permalink}' ),
		'bluebook'  => array( 'Bluebook', '{author}, <em>{title}</em>, {sitename} ({publication_date}), {permalink}.' ),
		'iso690'    => array( 'ISO 690', '{author}. {title}. <em>{sitename}</em> [online]. {publication_date} [viewed {date}]. Available from: {permalink}' ),
	);
	return (array) apply_filters( 'islamicdilemma_cite_styles', $styles );
}

/** The in-text forms for [cite mode="inline"]. */
function islamicdilemma_cite_inline_templates(): array {
	return (array) apply_filters(
		'islamicdilemma_cite_inline_templates',
		array(
			'apa' => '({author}, {publication_year})', 'mla' => '({author}{page})', 'chicago' => '({author} {publication_year}{page})',
			'harvard' => '({author} {publication_year})', 'asa' => '({author} {publication_year})', 'turabian' => '({author} {publication_year}{page})',
			'wikipedia' => '({author} {publication_year})', 'aaa' => '({author} {publication_year})', 'apsa' => '({author} {publication_year})',
			'bluebook' => '({author} {publication_year})', 'iso690' => '({author}, {publication_year})',
			'vancouver' => '({author} {publication_year})', 'ieee' => '({author} {publication_year})', 'ama' => '({author} {publication_year})',
			'acs' => '({author} {publication_year})', 'aip' => '({author} {publication_year})', 'nlm' => '({author} {publication_year})',
			'oscola' => '({author} {publication_year})', 'nature' => '({author} {publication_year})', 'acm' => '({author} {publication_year})',
		)
	);
}

/** The styles the box offers: the ones ticked in Theme content > Academic, in the order above; at least one. */
function islamicdilemma_cite_enabled_styles( string $only = '' ): array {
	$all   = array_keys( islamicdilemma_cite_styles() );
	$saved = (array) islamicdilemma_get_option( 'cite_formats' );
	$list  = array_values( array_intersect( $all, $saved ) );
	if ( '' !== $only ) {
		$want = array_values( array_intersect( $all, array_map( 'sanitize_key', explode( ',', $only ) ) ) );
		$list = $want ?: $list;
	}
	return $list ?: array( 'apa' );
}

/** The author names of a post: a guest author, co-authors, the author, or the name set in Theme content > Academic. */
function islamicdilemma_cite_authors( $post ): array {
	$set = trim( (string) islamicdilemma_get_option( 'cite_author' ) );
	if ( '' !== $set ) {
		return array_values( array_filter( array_map( 'trim', explode( ';', $set ) ) ) );
	}
	$names = array();
	// The site's author (author.json) signs the pages; a guest author or a co-author comes first when a post has one.
	$site = function_exists( 'islamicdilemma_has_author' ) && islamicdilemma_has_author() ? trim( (string) islamicdilemma_author()['name'] ) : '';
	$guest = get_post_meta( $post->ID, 'guest-author', true );
	if ( $guest ) {
		$names[] = sanitize_text_field( (string) $guest );
	} elseif ( function_exists( 'get_coauthors' ) ) {
		foreach ( (array) get_coauthors( $post->ID ) as $co ) {
			$names[] = sanitize_text_field( (string) $co->display_name );
		}
	} elseif ( '' !== $site ) {
		$names[] = $site;
	} else {
		$names[] = sanitize_text_field( (string) get_the_author_meta( 'display_name', (int) $post->post_author ) );
	}
	$names = array_values( array_filter( $names ) );
	return (array) apply_filters( 'islamicdilemma_cite_authors', $names ?: array( html_entity_decode( get_bloginfo( 'name' ), ENT_QUOTES | ENT_HTML5, 'UTF-8' ) ), $post );
}

/** The authors as one string: "A", "A & B", "A, B & C", or "A et al." past the threshold. */
function islamicdilemma_cite_author_string( array $names, bool $surnames = false ): string {
	if ( $surnames ) {
		$names = array_map( static fn( $n ) => (string) preg_replace( '/^.*\s/u', '', trim( $n ) ), $names );
	}
	$max = max( 1, (int) islamicdilemma_get_option( 'cite_et_al' ) );
	if ( count( $names ) > $max ) {
		return $names[0] . ' et al.';
	}
	if ( count( $names ) > 1 ) {
		$last = array_pop( $names );
		return implode( ', ', $names ) . ' & ' . $last;
	}
	return $names[0] ?? '';
}

/** Everything a citation needs from a post, as plain text. */
function islamicdilemma_cite_data( $post ): array {
	$ts      = (int) get_post_time( 'U', true, $post );
	$mod     = (int) get_post_modified_time( 'U', true, $post );
	$names   = islamicdilemma_cite_authors( $post );
	$lang    = substr( (string) get_locale(), 0, 2 );
	return array(
		'authors'         => $names,
		'author'          => islamicdilemma_cite_author_string( $names ),
		'title'           => html_entity_decode( wp_strip_all_tags( get_the_title( $post ) ), ENT_QUOTES | ENT_HTML5, 'UTF-8' ),
		'sitename'        => html_entity_decode( get_bloginfo( 'name' ), ENT_QUOTES | ENT_HTML5, 'UTF-8' ),
		'permalink'       => (string) get_permalink( $post ),
		'date'            => wp_date( 'F j, Y' ),
		'date_dmy'        => wp_date( 'j F Y' ),
		'publication'     => wp_date( 'F j, Y', $ts ),
		'publication_dmy' => wp_date( 'j F Y', $ts ),
		'publication_iso' => wp_date( 'Y-m-d', $ts ),
		'modified'        => wp_date( 'F j, Y', $mod ),
		'year'            => wp_date( 'Y', $ts ),
		'language'        => $lang ?: 'en',
	);
}

/** One citation in one style, as HTML (the templates carry <em>; every value is escaped). */
function islamicdilemma_cite_format( string $style, array $d ): string {
	$styles = islamicdilemma_cite_styles();
	if ( ! isset( $styles[ $style ] ) ) {
		return '';
	}
	$map = array(
		'{author}'              => esc_html( $d['author'] ),
		'{title}'               => esc_html( $d['title'] ),
		'{sitename}'            => esc_html( $d['sitename'] ),
		'{permalink_url}'       => esc_html( $d['permalink'] ),
		'{permalink}'           => esc_html( $d['permalink'] ),
		'{publication_date_dmy}' => esc_html( $d['publication_dmy'] ),
		'{publication_date}'    => esc_html( $d['publication'] ),
		'{publication_year}'    => esc_html( $d['year'] ),
		'{modified_date}'       => esc_html( $d['modified'] ),
		'{date_dmy}'            => esc_html( $d['date_dmy'] ),
		'{date}'                => esc_html( $d['date'] ),
		'{language}'            => esc_html( $d['language'] ),
	);
	return strtr( $styles[ $style ][1], $map );
}

/** Whether a post may carry a citation box. */
function islamicdilemma_cite_allowed( $post ): bool {
	if ( islamicdilemma_cite_plugin_active() || ! $post ) {
		return false;
	}
	if ( in_array( (int) $post->ID, array_map( 'absint', preg_split( '/[\s,]+/', (string) islamicdilemma_get_option( 'cite_exclude' ) ) ?: array() ), true ) ) {
		return false;
	}
	// The lists and forms (Sitemap, Glossary, Verse index, Reading list, Contact, Book) are not citable articles.
	$lists = array( 'sitemap', 'glossary', 'verse-index', 'reading-list', 'contact', 'book' );
	$ok    = in_array( $post->post_type, (array) islamicdilemma_get_option( 'cite_types' ), true ) && ! ( 'page' === $post->post_type && in_array( $post->post_name, $lists, true ) );
	return (bool) apply_filters( 'islamicdilemma_cite_enabled', $ok, $post );
}

function islamicdilemma_cite_enqueue(): void {
	if ( wp_script_is( 'islamicdilemma-cite', 'enqueued' ) ) {
		return;
	}
	wp_enqueue_style( 'islamicdilemma-cite', get_stylesheet_directory_uri() . '/assets/css/citepress.css', array( 'islamicdilemma-theme' ), ISLAMICDILEMMA_VERSION );
	wp_enqueue_script( 'islamicdilemma-cite', get_stylesheet_directory_uri() . '/assets/js/citepress.js', array(), ISLAMICDILEMMA_VERSION, array( 'in_footer' => true, 'strategy' => 'defer' ) );
}

/**
 * The citation box.
 *
 * @param array $args style, copy (bool), export (bool), formats (comma list), author (override).
 */
function islamicdilemma_cite_box( $post, array $args = array() ): string {
	static $n = 0;
	if ( ! islamicdilemma_cite_allowed( $post ) ) {
		return '';
	}
	$args    = array_merge( array( 'style' => (string) islamicdilemma_get_option( 'cite_style' ), 'copy' => true, 'export' => (bool) islamicdilemma_get_option( 'cite_export' ), 'formats' => '', 'author' => '' ), $args );
	$styles  = islamicdilemma_cite_styles();
	$enabled = islamicdilemma_cite_enabled_styles( (string) $args['formats'] );
	$style   = in_array( $args['style'], $enabled, true ) ? $args['style'] : $enabled[0];
	$d       = islamicdilemma_cite_data( $post );
	if ( '' !== trim( (string) $args['author'] ) ) {
		$d['authors'] = array( sanitize_text_field( (string) $args['author'] ) );
		$d['author']  = $d['authors'][0];
	}
	$all = array();
	foreach ( $enabled as $key ) {
		$all[ $key ] = islamicdilemma_cite_format( $key, $d );
	}
	$id   = 'isd-cite-' . ( ++$n );
	$data = array(
		'authors' => $d['authors'], 'title' => $d['title'], 'site' => $d['sitename'], 'url' => $d['permalink'],
		'year' => $d['year'], 'date' => $d['publication_iso'], 'lang' => $d['language'],
		'copied' => __( 'Copied', 'islamicdilemma' ), 'copy' => __( 'Copy citation', 'islamicdilemma' ),
	);
	islamicdilemma_cite_enqueue();
	ob_start();
	?>
	<section class="isd-cite" aria-labelledby="<?php echo esc_attr( $id ); ?>-t" data-isd-cite="<?php echo esc_attr( (string) wp_json_encode( $data, JSON_UNESCAPED_UNICODE ) ); ?>">
		<div class="isd-cite__head">
			<h2 class="isd-cite__title" id="<?php echo esc_attr( $id ); ?>-t"><?php esc_html_e( 'Cite this page', 'islamicdilemma' ); ?></h2>
			<?php if ( count( $enabled ) > 1 ) : ?>
				<label class="isd-cite__style" for="<?php echo esc_attr( $id ); ?>-s">
					<span class="screen-reader-text"><?php esc_html_e( 'Citation style', 'islamicdilemma' ); ?></span>
					<select id="<?php echo esc_attr( $id ); ?>-s" class="isd-cite__select" hidden>
						<?php foreach ( $enabled as $key ) : ?>
							<option value="<?php echo esc_attr( $key ); ?>" <?php selected( $style, $key ); ?>><?php echo esc_html( $styles[ $key ][0] ); ?></option>
						<?php endforeach; ?>
					</select>
				</label>
			<?php endif; ?>
		</div>
		<?php foreach ( $all as $key => $html ) : ?>
			<p class="isd-cite__text" id="<?php echo esc_attr( $id . '-' . $key ); ?>" data-style="<?php echo esc_attr( $key ); ?>"<?php echo $key === $style ? '' : ' hidden'; ?>><?php echo wp_kses( $html, array( 'em' => array() ) ); ?></p>
		<?php endforeach; ?>
		<div class="isd-cite__actions">
			<?php if ( $args['copy'] ) : ?>
				<button type="button" class="isd-cite__btn" data-act="copy" hidden><?php esc_html_e( 'Copy citation', 'islamicdilemma' ); ?></button>
			<?php endif; ?>
			<?php if ( $args['export'] ) : ?>
				<?php foreach ( array( 'bibtex' => 'BibTeX', 'ris' => 'RIS', 'endnote' => 'EndNote', 'csl-json' => 'CSL-JSON', 'cff' => 'CFF', 'dublin-core' => 'Dublin Core' ) as $fmt => $label ) : ?>
					<button type="button" class="isd-cite__btn isd-cite__btn--export" data-act="export" data-format="<?php echo esc_attr( $fmt ); ?>" hidden><?php echo esc_html( $label ); ?></button>
				<?php endforeach; ?>
			<?php endif; ?>
			<span class="isd-cite__status screen-reader-text" role="status" aria-live="polite"></span>
		</div>
	</section>
	<?php
	return (string) ob_get_clean();
}

/** [cite] and the older [citepress_cite]. */
function islamicdilemma_cite_shortcode( $atts = array() ): string {
	if ( islamicdilemma_cite_plugin_active() ) {
		return '';
	}
	$a    = shortcode_atts( array( 'style' => '', 'show_copy' => 'true', 'show_export' => '', 'custom_author' => '', 'mode' => 'box', 'formats' => '', 'page' => '' ), (array) $atts );
	$post = get_post();
	if ( ! $post || ! islamicdilemma_cite_allowed( $post ) ) {
		return '';
	}
	$style = '' !== $a['style'] ? sanitize_key( $a['style'] ) : (string) islamicdilemma_get_option( 'cite_style' );
	if ( 'inline' === $a['mode'] ) {
		$tpl = islamicdilemma_cite_inline_templates();
		$d   = islamicdilemma_cite_data( $post );
		$who = '' !== trim( (string) $a['custom_author'] ) ? (string) preg_replace( '/^.*\s/u', '', trim( $a['custom_author'] ) ) : islamicdilemma_cite_author_string( $d['authors'], true );
		$pg  = '' !== trim( (string) $a['page'] ) ? ', p. ' . sanitize_text_field( $a['page'] ) : '';
		return esc_html( strtr( $tpl[ $style ] ?? '({author}, {publication_year})', array( '{author}' => $who, '{publication_year}' => $d['year'], '{page}' => $pg ) ) );
	}
	return islamicdilemma_cite_box(
		$post,
		array(
			'style'   => $style,
			'copy'    => 'false' !== strtolower( (string) $a['show_copy'] ),
			'export'  => '' === $a['show_export'] ? (bool) islamicdilemma_get_option( 'cite_export' ) : 'false' !== strtolower( (string) $a['show_export'] ),
			'formats' => (string) $a['formats'],
			'author'  => (string) $a['custom_author'],
		)
	);
}
add_shortcode( 'cite', 'islamicdilemma_cite_shortcode' );
add_shortcode( 'citepress_cite', 'islamicdilemma_cite_shortcode' );

/** The Citation block: a dynamic block that prints the same box. */
add_action(
	'init',
	static function (): void {
		register_block_type(
			'islamicdilemma/cite',
			array(
				'api_version'     => 3,
				'title'           => __( 'Citation box', 'islamicdilemma' ),
				'category'        => 'text',
				'icon'            => 'format-quote',
				'description'     => __( 'A "Cite this page" box with copy and export buttons.', 'islamicdilemma' ),
				'editor_script'   => 'islamicdilemma-blocks',
				'attributes'      => array( 'style' => array( 'type' => 'string', 'default' => '' ) ),
				'render_callback' => static function ( array $attrs ): string {
					return islamicdilemma_cite_box( get_post(), '' !== (string) ( $attrs['style'] ?? '' ) ? array( 'style' => sanitize_key( $attrs['style'] ) ) : array() );
				},
			)
		);
	},
	11
);

/** The box under the article (or above it), before the share row when there is one. */
add_filter(
	'the_content',
	static function ( string $content ): string {
		if ( ! islamicdilemma_get_option( 'cite_auto' ) || ! is_singular() || is_front_page() || ! in_the_loop() || ! is_main_query() || is_feed() ) {
			return $content;
		}
		$post = get_post();
		if ( ! $post || ! in_array( $post->post_type, (array) islamicdilemma_get_option( 'cite_types' ), true ) ) {
			return $content;
		}
		// A box placed by hand is the only one; hub pages made of section grids get none.
		if ( has_shortcode( $content, 'cite' ) || has_shortcode( $content, 'citepress_cite' ) || has_block( 'islamicdilemma/cite' ) || str_contains( $content, 'isd-section' ) || str_contains( $content, 'isd-entries' ) ) {
			return $content;
		}
		$box = islamicdilemma_cite_box( $post );
		if ( '' === $box ) {
			return $content;
		}
		if ( 'top' === islamicdilemma_get_option( 'cite_position' ) ) {
			return $box . $content;
		}
		$at = strpos( $content, 'class="isd-share' );
		if ( false !== $at ) {
			$tag = strrpos( substr( $content, 0, $at ), '<' );
			$at  = false === $tag ? $at : $tag;
			return substr( $content, 0, $at ) . $box . substr( $content, $at );
		}
		return $content . $box;
	},
	30
);

/** Google Scholar tags, unless the owner turned them off. No SEO plugin prints citation_ tags, so Rank Math does not conflict. */
add_action(
	'wp_head',
	static function (): void {
		if ( ! islamicdilemma_get_option( 'cite_scholar' ) || ! is_singular() || islamicdilemma_cite_plugin_active() ) {
			return;
		}
		$post = get_post();
		if ( ! $post || ! in_array( $post->post_type, (array) islamicdilemma_get_option( 'cite_types' ), true ) || ! islamicdilemma_cite_allowed( $post ) ) {
			return;
		}
		$d    = islamicdilemma_cite_data( $post );
		$meta = array(
			'citation_title'            => $d['title'],
			'citation_publication_date' => str_replace( '-', '/', $d['publication_iso'] ),
			'citation_journal_title'    => $d['sitename'],
			'citation_public_url'       => $d['permalink'],
			'citation_language'         => $d['language'],
			'citation_fulltext_html_url' => $d['permalink'],
		);
		$meta = (array) apply_filters( 'islamicdilemma_cite_scholar_meta', $meta, $post );
		echo "\n<!-- Citations: Google Scholar tags -->\n";
		echo '<meta name="citation_title" content="' . esc_attr( (string) $meta['citation_title'] ) . '">' . "\n";
		foreach ( $d['authors'] as $name ) {
			echo '<meta name="citation_author" content="' . esc_attr( $name ) . '">' . "\n";
		}
		foreach ( array_diff_key( $meta, array( 'citation_title' => 1 ) ) as $name => $value ) {
			if ( '' !== (string) $value && 0 === strpos( (string) $name, 'citation_' ) ) {
				echo '<meta name="' . esc_attr( (string) $name ) . '" content="' . esc_attr( (string) $value ) . '">' . "\n";
			}
		}
		$orcid = trim( (string) islamicdilemma_get_option( 'cite_orcid' ) );
		if ( '' !== $orcid ) {
			echo '<meta name="citation_author_orcid" content="' . esc_attr( $orcid ) . '">' . "\n";
		}
	},
	5
);

// The last line: functions.php checks for it, so a file an upload cut short is caught.
$GLOBALS['islamicdilemma_loaded'][ basename( __FILE__, '.php' ) ] = true;
