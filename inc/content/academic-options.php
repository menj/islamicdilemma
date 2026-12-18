<?php
/**
 * Settings for the abstract box, the citations and the end mark (1.6.0): one option, read through
 * islamicdilemma_get_option(), and the Academic tab of the Theme content screen
 * (Appearance > Theme content). Defaults suit the site; nothing needs saving first.
 *
 * @package islamicdilemma
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** The option that holds every setting below. */
const ISLAMICDILEMMA_OPTIONS = 'islamicdilemma_options';

/** The citation styles, by key; the order of the list in the box. */
function islamicdilemma_academic_cite_keys() {
	return array( 'apa', 'mla', 'chicago', 'harvard', 'vancouver', 'ieee', 'ama', 'asa', 'turabian', 'wikipedia', 'acs', 'aip', 'nlm', 'aaa', 'apsa', 'oscola', 'nature', 'acm', 'bluebook', 'iso690' );
}

/** The defaults. */
function islamicdilemma_option_defaults() {
	return array(
		'endmark'               => 1,
		'endmark_types'         => array( 'post', 'page' ),
		'endmark_symbol'        => 'star',
		'endmark_custom'        => '',
		'endmark_color'         => '',
		'endmark_placement'     => 'paragraph',
		'endmark_type'          => 'symbol',
		'endmark_image'         => '',
		'endmark_image_size'    => 16,
		'endmark_svg'           => 0,
		'endmark_min_words'     => 0,
		'endmark_exclude_posts' => '',
		'endmark_exclude_terms' => '',
		'endmark_mobile_hide'   => 0,
		'endmark_amp'           => 1,
		'endmark_margin'        => '',
		'endmark_schema'        => 0,
		'endmark_schema_type'   => 'WebPageElement',
		'abstract_style'        => 'modern',
		'abstract_radius'       => 8,
		'abstract_hover'        => 1,
		'abstract_schema'       => 1,
		'abstract_schema_type'  => 'CreativeWork',
		'abstract_bg'           => '',
		'abstract_bg_end'       => '',
		'abstract_text'         => '',
		'abstract_title'        => '',
		'abstract_accent'       => '',
		'cite_auto'             => 1,
		'cite_types'            => array( 'post', 'page' ),
		'cite_position'         => 'bottom',
		'cite_style'            => 'apa',
		'cite_formats'          => islamicdilemma_academic_cite_keys(),
		'cite_export'           => 1,
		'cite_author'           => '',
		'cite_et_al'            => 3,
		'cite_exclude'          => '',
		'cite_scholar'          => 1,
		'cite_orcid'            => '',
		'gate'                  => 1,
		'gate_types'            => array( 'post' ),
		'gate_devices'          => 'all',
		'gate_breakpoint'       => 782,
		'gate_height'           => 600,
		'gate_min_words'        => 350,
		'gate_label'            => 'Read Full Article',
		'gate_scheme'           => 'theme',
		'gate_fade_height'      => 160,
		'gate_radius'           => 4,
		'gate_fade'             => '#ffffff',
		'gate_button_bg'        => '#ffffff',
		'gate_button_text'      => '#111111',
		'gate_button_border'    => '#111111',
		'gate_hover_bg'         => '#111111',
		'gate_hover_text'       => '#ffffff',
		'gate_exclude_terms'    => '',
		'gate_exclude_posts'    => '',
		'gate_skip_logged_in'   => 0,
	);
}

/**
 * One setting, or all of them.
 *
 * @param string|null $key Setting key.
 * @return mixed
 */
function islamicdilemma_get_option( $key = null ) {
	$opts = wp_parse_args( (array) get_option( ISLAMICDILEMMA_OPTIONS, array() ), islamicdilemma_option_defaults() );
	return null === $key ? $opts : ( isset( $opts[ $key ] ) ? $opts[ $key ] : null );
}

/** The submitted value of a choice when it is one of the allowed values, else the default. */
function islamicdilemma_pick( $in, $key, $allowed, $default ) {
	$value = isset( $in[ $key ] ) ? $in[ $key ] : $default;
	return in_array( $value, $allowed, true ) ? $value : $default;
}

/** A list of whole numbers typed as "3, 5, 9", as the same text. */
function islamicdilemma_id_list( $text ) {
	$ids = array_filter( array_map( 'absint', preg_split( '/[\s,]+/', (string) $text ) ?: array() ) );
	return implode( ', ', array_unique( $ids ) );
}

/**
 * The submitted settings, cleaned.
 *
 * @param array $in Raw input.
 * @return array
 */
function islamicdilemma_sanitize_options( $in ) {
	$in  = is_array( $in ) ? $in : array();
	$out = islamicdilemma_option_defaults();
	$bool = static function ( $key ) use ( $in ) {
		return empty( $in[ $key ] ) ? 0 : 1;
	};
	$types = static function ( $key ) use ( $in ) {
		return array_values( array_intersect( array( 'post', 'page' ), array_map( 'sanitize_key', (array) ( isset( $in[ $key ] ) ? $in[ $key ] : array() ) ) ) );
	};
	$hex = static function ( $key ) use ( $in ) {
		return (string) sanitize_hex_color( isset( $in[ $key ] ) ? $in[ $key ] : '' );
	};

	$out['endmark']               = $bool( 'endmark' );
	$out['endmark_types']         = $types( 'endmark_types' );
	$out['endmark_symbol']        = islamicdilemma_pick( $in, 'endmark_symbol', array( 'star', 'diamond', 'square', 'fleuron', 'custom' ), 'star' );
	$out['endmark_custom']        = mb_substr( sanitize_text_field( isset( $in['endmark_custom'] ) ? $in['endmark_custom'] : '' ), 0, 4 );
	$out['endmark_color']         = $hex( 'endmark_color' );
	$out['endmark_placement']     = islamicdilemma_pick( $in, 'endmark_placement', array( 'paragraph', 'notes', 'append' ), 'paragraph' );
	$out['endmark_type']          = islamicdilemma_pick( $in, 'endmark_type', array( 'symbol', 'image' ), 'symbol' );
	$out['endmark_image']         = esc_url_raw( (string) ( isset( $in['endmark_image'] ) ? $in['endmark_image'] : '' ) );
	$out['endmark_image_size']    = max( 8, min( 64, absint( isset( $in['endmark_image_size'] ) ? $in['endmark_image_size'] : 16 ) ) );
	$out['endmark_svg']           = $bool( 'endmark_svg' );
	$out['endmark_min_words']     = min( 5000, absint( isset( $in['endmark_min_words'] ) ? $in['endmark_min_words'] : 0 ) );
	$out['endmark_exclude_posts'] = islamicdilemma_id_list( isset( $in['endmark_exclude_posts'] ) ? $in['endmark_exclude_posts'] : '' );
	$out['endmark_exclude_terms'] = islamicdilemma_id_list( isset( $in['endmark_exclude_terms'] ) ? $in['endmark_exclude_terms'] : '' );
	$out['endmark_mobile_hide']   = $bool( 'endmark_mobile_hide' );
	$out['endmark_amp']           = $bool( 'endmark_amp' );
	$margin                       = trim( (string) ( isset( $in['endmark_margin'] ) ? $in['endmark_margin'] : '' ) );
	$out['endmark_margin']        = preg_match( '/^-?\d+(\.\d+)?(em|rem|px)$/', $margin ) ? $margin : '';
	$out['endmark_schema']        = $bool( 'endmark_schema' );
	$out['endmark_schema_type']   = islamicdilemma_pick( $in, 'endmark_schema_type', array( 'WebPageElement', 'CreativeWork' ), 'WebPageElement' );

	$out['abstract_style']        = islamicdilemma_pick( $in, 'abstract_style', array_keys( islamicdilemma_abstract_styles() ), 'modern' );
	$out['abstract_radius']       = min( 32, absint( isset( $in['abstract_radius'] ) ? $in['abstract_radius'] : 8 ) );
	$out['abstract_hover']        = $bool( 'abstract_hover' );
	$out['abstract_schema']       = $bool( 'abstract_schema' );
	$out['abstract_schema_type']  = islamicdilemma_pick( $in, 'abstract_schema_type', array( 'CreativeWork', 'ScholarlyArticle', 'Article' ), 'CreativeWork' );
	foreach ( array( 'abstract_bg', 'abstract_bg_end', 'abstract_text', 'abstract_title', 'abstract_accent' ) as $key ) {
		$out[ $key ] = $hex( $key );
	}

	$out['cite_auto']     = $bool( 'cite_auto' );
	$out['cite_types']    = $types( 'cite_types' );
	$out['cite_position'] = islamicdilemma_pick( $in, 'cite_position', array( 'bottom', 'top' ), 'bottom' );
	$formats              = array_values( array_intersect( islamicdilemma_academic_cite_keys(), array_map( 'sanitize_key', (array) ( isset( $in['cite_formats'] ) ? $in['cite_formats'] : array() ) ) ) );
	$out['cite_formats']  = $formats ? $formats : array( 'apa' );
	$out['cite_style']    = islamicdilemma_pick( $in, 'cite_style', $out['cite_formats'], $out['cite_formats'][0] );
	$out['cite_export']   = $bool( 'cite_export' );
	$out['cite_author']   = mb_substr( sanitize_text_field( isset( $in['cite_author'] ) ? $in['cite_author'] : '' ), 0, 200 );
	$out['cite_et_al']    = max( 1, min( 20, absint( isset( $in['cite_et_al'] ) ? $in['cite_et_al'] : 3 ) ) );
	$out['cite_exclude']  = islamicdilemma_id_list( isset( $in['cite_exclude'] ) ? $in['cite_exclude'] : '' );
	$out['cite_scholar']  = $bool( 'cite_scholar' );
	$out['cite_orcid']    = mb_substr( sanitize_text_field( isset( $in['cite_orcid'] ) ? $in['cite_orcid'] : '' ), 0, 40 );
	$gate_def                  = islamicdilemma_option_defaults();
	$out['gate']               = $bool( 'gate' );
	$out['gate_types']         = $types( 'gate_types' );
	$out['gate_devices']       = islamicdilemma_pick( $in, 'gate_devices', array( 'all', 'mobile' ), 'all' );
	$out['gate_breakpoint']    = max( 320, min( 1600, (int) ( isset( $in['gate_breakpoint'] ) ? $in['gate_breakpoint'] : 782 ) ) );
	$out['gate_height']        = max( 200, min( 4000, (int) ( isset( $in['gate_height'] ) ? $in['gate_height'] : 600 ) ) );
	$out['gate_min_words']     = max( 0, min( 20000, (int) ( isset( $in['gate_min_words'] ) ? $in['gate_min_words'] : 350 ) ) );
	$gate_label                = mb_substr( sanitize_text_field( isset( $in['gate_label'] ) ? $in['gate_label'] : '' ), 0, 60 );
	$out['gate_label']         = '' !== $gate_label ? $gate_label : $gate_def['gate_label'];
	$out['gate_scheme']        = islamicdilemma_pick( $in, 'gate_scheme', array( 'theme', 'auto', 'light', 'dark', 'custom' ), 'theme' );
	$out['gate_fade_height']   = max( 40, min( 400, (int) ( isset( $in['gate_fade_height'] ) ? $in['gate_fade_height'] : 160 ) ) );
	$out['gate_radius']        = max( 0, min( 40, (int) ( isset( $in['gate_radius'] ) ? $in['gate_radius'] : 4 ) ) );
	foreach ( array( 'gate_fade', 'gate_button_bg', 'gate_button_text', 'gate_button_border', 'gate_hover_bg', 'gate_hover_text' ) as $gate_key ) {
		$gate_colour      = $hex( $gate_key );
		$out[ $gate_key ] = '' !== $gate_colour ? $gate_colour : $gate_def[ $gate_key ];
	}
	$out['gate_exclude_terms'] = islamicdilemma_id_list( isset( $in['gate_exclude_terms'] ) ? $in['gate_exclude_terms'] : '' );
	$out['gate_exclude_posts'] = islamicdilemma_id_list( isset( $in['gate_exclude_posts'] ) ? $in['gate_exclude_posts'] : '' );
	$out['gate_skip_logged_in'] = $bool( 'gate_skip_logged_in' );
	return $out;
}

/** Save the Academic tab: called from the Theme content screen's form handler. */
function islamicdilemma_save_academic_options() {
	// phpcs:ignore WordPress.Security.NonceVerification.Missing -- the caller checked the nonce.
	$raw = isset( $_POST['islamicdilemma_options'] ) ? wp_unslash( $_POST['islamicdilemma_options'] ) : array();
	$new = islamicdilemma_sanitize_options( $raw );
	// Each tab owns its own keys: the Reading tab the gate_* ones, the Academic tab the rest.
	$reading = isset( $_POST['islamicdilemma_group'] ) && 'reading' === $_POST['islamicdilemma_group']; // phpcs:ignore WordPress.Security.NonceVerification.Missing
	$cur     = islamicdilemma_get_option();
	foreach ( $new as $key => $value ) {
		if ( $reading === ( 0 === strpos( $key, 'gate' ) ) ) {
			$cur[ $key ] = $value;
		}
	}
	update_option( ISLAMICDILEMMA_OPTIONS, $cur, false );
}

/** A switch row in the screen's own markup. */
function islamicdilemma_academic_switch( $o, $key, $label, $help = '' ) {
	$id = 'idadm-' . str_replace( '_', '-', $key );
	?>
	<div class="idadm-field">
		<label class="idadm-field__label" for="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $label ); ?></label>
		<span class="idadm-switch"><input type="checkbox" role="switch" id="<?php echo esc_attr( $id ); ?>" name="islamicdilemma_options[<?php echo esc_attr( $key ); ?>]" value="1"<?php echo '' !== $help ? ' aria-describedby="' . esc_attr( $id ) . '-d"' : ''; ?> <?php checked( ! empty( $o[ $key ] ) ); ?>><span class="idadm-switch__track" aria-hidden="true"></span></span>
		<?php if ( '' !== $help ) : ?>
			<p class="description idadm-field__help" id="<?php echo esc_attr( $id ); ?>-d"><?php echo esc_html( $help ); ?></p>
		<?php endif; ?>
	</div>
	<?php
}

/** A text, number, URL or select row. $choices makes it a select (value => label). */
function islamicdilemma_academic_field( $o, $key, $label, $help = '', $choices = array(), $attrs = '' ) {
	$id   = 'idadm-' . str_replace( '_', '-', $key );
	$name = 'islamicdilemma_options[' . $key . ']';
	?>
	<div class="idadm-field">
		<label class="idadm-field__label" for="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $label ); ?></label>
		<?php if ( $choices ) : ?>
			<select id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $name ); ?>"<?php echo '' !== $help ? ' aria-describedby="' . esc_attr( $id ) . '-d"' : ''; ?>>
				<?php foreach ( $choices as $value => $text ) : ?>
					<option value="<?php echo esc_attr( $value ); ?>" <?php selected( (string) $o[ $key ], (string) $value ); ?>><?php echo esc_html( $text ); ?></option>
				<?php endforeach; ?>
			</select>
		<?php else : ?>
			<input type="text" class="regular-text" id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $name ); ?>" value="<?php echo esc_attr( (string) $o[ $key ] ); ?>"<?php echo '' !== $help ? ' aria-describedby="' . esc_attr( $id ) . '-d"' : ''; ?> <?php echo $attrs; // phpcs:ignore WordPress.Security.EscapeOutput -- built from literals below. ?>>
		<?php endif; ?>
		<?php if ( '' !== $help ) : ?>
			<p class="description idadm-field__help" id="<?php echo esc_attr( $id ); ?>-d"><?php echo esc_html( $help ); ?></p>
		<?php endif; ?>
	</div>
	<?php
}

/** The Academic tab: three cards, one form. */
function islamicdilemma_render_academic_tab() {
	$o = islamicdilemma_get_option();
	?>
	<form method="post" class="idadm-form">
		<?php wp_nonce_field( 'islamicdilemma_content' ); ?>
		<p><?php esc_html_e( 'The abstract box, the citation box and the end mark, built into the theme. Each is off its own plugin: while the Abstract Box, CitePress or Endmark plugin is active, the theme leaves that part to the plugin.', 'islamicdilemma' ); ?></p>

		<section class="idadm-card" aria-labelledby="idadm-h-abstract">
			<h2 id="idadm-h-abstract"><?php esc_html_e( 'Abstract box', 'islamicdilemma' ); ?></h2>
			<p class="description"><?php esc_html_e( 'A boxed, titled summary at the top of an article. Place it with the [abstract] shortcode or the Abstract box block. Empty colours follow the theme palette.', 'islamicdilemma' ); ?></p>
			<?php
			islamicdilemma_academic_field( $o, 'abstract_style', __( 'Look', 'islamicdilemma' ), '', islamicdilemma_abstract_styles() );
			islamicdilemma_academic_field( $o, 'abstract_radius', __( 'Corner radius in pixels', 'islamicdilemma' ), __( 'From 0 to 32.', 'islamicdilemma' ), array(), 'inputmode="numeric" maxlength="2" size="4"' );
			islamicdilemma_academic_switch( $o, 'abstract_hover', __( 'Lift on hover', 'islamicdilemma' ), __( 'A small rise on pointer devices; off for people who ask for less motion.', 'islamicdilemma' ) );
			islamicdilemma_academic_switch( $o, 'abstract_schema', __( 'Add schema.org JSON-LD', 'islamicdilemma' ), __( 'The abstract text goes into the page as its abstract property.', 'islamicdilemma' ) );
			islamicdilemma_academic_field( $o, 'abstract_schema_type', __( 'Schema type', 'islamicdilemma' ), '', array( 'CreativeWork' => 'CreativeWork', 'ScholarlyArticle' => 'ScholarlyArticle', 'Article' => 'Article' ) );
			foreach ( array( 'abstract_bg' => __( 'Background', 'islamicdilemma' ), 'abstract_bg_end' => __( 'Background, second colour', 'islamicdilemma' ), 'abstract_text' => __( 'Text', 'islamicdilemma' ), 'abstract_title' => __( 'Title', 'islamicdilemma' ), 'abstract_accent' => __( 'Accent', 'islamicdilemma' ) ) as $key => $label ) {
				islamicdilemma_academic_field( $o, $key, $label, '', array(), 'maxlength="7" size="9" placeholder="#18283c"' );
			}
			?>
		</section>

		<section class="idadm-card" aria-labelledby="idadm-h-cite">
			<h2 id="idadm-h-cite"><?php esc_html_e( 'Citations', 'islamicdilemma' ); ?></h2>
			<p class="description"><?php esc_html_e( 'A "Cite this page" box in twenty styles, with a copy button and downloads. Nothing is sent anywhere: the copy and the downloads are made in the reader’s browser.', 'islamicdilemma' ); ?></p>
			<?php
			islamicdilemma_academic_switch( $o, 'cite_auto', __( 'Show the box under each article', 'islamicdilemma' ), __( 'A page with a [cite] shortcode or a Citation box block gets that one only. The Sitemap, Glossary, Verse index, Reading list, Contact and Book pages get none.', 'islamicdilemma' ) );
			foreach ( array( 'post' => __( 'Posts', 'islamicdilemma' ), 'page' => __( 'Pages', 'islamicdilemma' ) ) as $type => $label ) {
				$id = 'idadm-cite-types-' . $type;
				?>
				<div class="idadm-field">
					<label class="idadm-field__label" for="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( sprintf( /* translators: %s: Posts or Pages */ __( 'Show it on: %s', 'islamicdilemma' ), $label ) ); ?></label>
					<span class="idadm-switch"><input type="checkbox" role="switch" id="<?php echo esc_attr( $id ); ?>" name="islamicdilemma_options[cite_types][]" value="<?php echo esc_attr( $type ); ?>" <?php checked( in_array( $type, (array) $o['cite_types'], true ) ); ?>><span class="idadm-switch__track" aria-hidden="true"></span></span>
				</div>
				<?php
			}
			islamicdilemma_academic_field( $o, 'cite_position', __( 'Place', 'islamicdilemma' ), '', array( 'bottom' => __( 'Under the article', 'islamicdilemma' ), 'top' => __( 'Above the article', 'islamicdilemma' ) ) );
			$styles = islamicdilemma_cite_styles();
			$names  = array();
			foreach ( $styles as $key => $def ) {
				$names[ $key ] = $def[0];
			}
			islamicdilemma_academic_field( $o, 'cite_style', __( 'Style shown first', 'islamicdilemma' ), __( 'It must be one of the styles ticked below.', 'islamicdilemma' ), $names );
			foreach ( $styles as $key => $def ) {
				$id = 'idadm-cite-formats-' . $key;
				?>
				<div class="idadm-field">
					<label class="idadm-field__label" for="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $def[0] ); ?></label>
					<span class="idadm-switch"><input type="checkbox" role="switch" id="<?php echo esc_attr( $id ); ?>" name="islamicdilemma_options[cite_formats][]" value="<?php echo esc_attr( $key ); ?>" <?php checked( in_array( $key, (array) $o['cite_formats'], true ) ); ?>><span class="idadm-switch__track" aria-hidden="true"></span></span>
				</div>
				<?php
			}
			islamicdilemma_academic_switch( $o, 'cite_export', __( 'Offer downloads', 'islamicdilemma' ), __( 'BibTeX, RIS, EndNote, CSL-JSON, CFF and Dublin Core.', 'islamicdilemma' ) );
			islamicdilemma_academic_field( $o, 'cite_author', __( 'Author name in citations', 'islamicdilemma' ), __( 'Empty uses the author in author.json. Several names are separated by semicolons.', 'islamicdilemma' ), array(), 'size="40"' );
			islamicdilemma_academic_field( $o, 'cite_et_al', __( 'Names before "et al."', 'islamicdilemma' ), '', array(), 'inputmode="numeric" maxlength="2" size="4"' );
			islamicdilemma_academic_field( $o, 'cite_exclude', __( 'No citation box on these pages', 'islamicdilemma' ), __( 'Page or post ID numbers, separated by commas.', 'islamicdilemma' ), array(), 'size="30"' );
			islamicdilemma_academic_switch( $o, 'cite_scholar', __( 'Add Google Scholar tags', 'islamicdilemma' ), __( 'citation_title, citation_author and the rest, in the page head.', 'islamicdilemma' ) );
			islamicdilemma_academic_field( $o, 'cite_orcid', __( 'ORCID iD', 'islamicdilemma' ), __( 'Optional, for example 0000-0002-1825-0097. Added to the Google Scholar tags.', 'islamicdilemma' ), array(), 'maxlength="40" size="24"' );
			?>
		</section>

		<section class="idadm-card" aria-labelledby="idadm-h-endmark">
			<h2 id="idadm-h-endmark"><?php esc_html_e( 'End mark', 'islamicdilemma' ); ?></h2>
			<p class="description"><?php esc_html_e( 'A small ornament closes the last paragraph of the text, before the Notes, so the reader sees where the article ends. A single page can switch it off in the End mark box beside the editor, or place it by hand with the [endmark] shortcode or the End mark block.', 'islamicdilemma' ); ?></p>
			<?php
			islamicdilemma_academic_switch( $o, 'endmark', __( 'Show the end mark', 'islamicdilemma' ), __( 'The mark is decoration; screen readers skip it.', 'islamicdilemma' ) );
			foreach ( array( 'post' => __( 'Posts', 'islamicdilemma' ), 'page' => __( 'Pages', 'islamicdilemma' ) ) as $type => $label ) {
				$id = 'idadm-endmark-types-' . $type;
				?>
				<div class="idadm-field">
					<label class="idadm-field__label" for="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( sprintf( /* translators: %s: Posts or Pages */ __( 'Show it on: %s', 'islamicdilemma' ), $label ) ); ?></label>
					<span class="idadm-switch"><input type="checkbox" role="switch" id="<?php echo esc_attr( $id ); ?>" name="islamicdilemma_options[endmark_types][]" value="<?php echo esc_attr( $type ); ?>" <?php checked( in_array( $type, (array) $o['endmark_types'], true ) ); ?>><span class="idadm-switch__track" aria-hidden="true"></span></span>
				</div>
				<?php
			}
			$symbols = array();
			foreach ( islamicdilemma_endmark_symbols() as $key => $def ) {
				$symbols[ $key ] = $def[1] . ( '' !== $def[0] ? ' ' . $def[0] : '' );
			}
			islamicdilemma_academic_field( $o, 'endmark_symbol', __( 'Symbol', 'islamicdilemma' ), '', $symbols );
			islamicdilemma_academic_field( $o, 'endmark_custom', __( 'Your own text', 'islamicdilemma' ), __( 'Used when the symbol is "Your own text". One to four characters, for example ∎ or ❖.', 'islamicdilemma' ), array(), 'maxlength="4" size="6" placeholder="∎"' );
			islamicdilemma_academic_field( $o, 'endmark_color', __( 'Colour', 'islamicdilemma' ), __( 'A hex colour such as #7d5c2a. Empty follows the palette.', 'islamicdilemma' ), array(), 'maxlength="7" size="9" placeholder="#7d5c2a"' );
			islamicdilemma_academic_field(
				$o,
				'endmark_placement',
				__( 'Place', 'islamicdilemma' ),
				'',
				array(
					'paragraph' => __( 'End of the last paragraph', 'islamicdilemma' ),
					'notes'     => __( 'On its own centred line, before the Notes', 'islamicdilemma' ),
					'append'    => __( 'On its own centred line, at the end', 'islamicdilemma' ),
				)
			);
			islamicdilemma_academic_field( $o, 'endmark_type', __( 'Made of', 'islamicdilemma' ), '', array( 'symbol' => __( 'A symbol or text', 'islamicdilemma' ), 'image' => __( 'A picture', 'islamicdilemma' ) ) );
			islamicdilemma_academic_field( $o, 'endmark_image', __( 'Picture address', 'islamicdilemma' ), __( 'The address of an image in the Media Library. PNG, WebP and AVIF work everywhere.', 'islamicdilemma' ), array(), 'size="50" placeholder="https://"' );
			islamicdilemma_academic_field( $o, 'endmark_image_size', __( 'Picture size in pixels', 'islamicdilemma' ), __( 'From 8 to 64.', 'islamicdilemma' ), array(), 'inputmode="numeric" maxlength="2" size="4"' );
			islamicdilemma_academic_switch( $o, 'endmark_svg', __( 'Allow an SVG picture', 'islamicdilemma' ), __( 'Off by default; switch it on only for an SVG you uploaded yourself.', 'islamicdilemma' ) );
			islamicdilemma_academic_field( $o, 'endmark_margin', __( 'Space before the mark', 'islamicdilemma' ), __( 'A length such as 0.45em, 0.5rem or 6px. Empty keeps the default.', 'islamicdilemma' ), array(), 'maxlength="10" size="8" placeholder="0.45em"' );
			islamicdilemma_academic_field( $o, 'endmark_min_words', __( 'Fewest words', 'islamicdilemma' ), __( 'Pages shorter than this get no mark. 0 means every page.', 'islamicdilemma' ), array(), 'inputmode="numeric" maxlength="4" size="6"' );
			islamicdilemma_academic_field( $o, 'endmark_exclude_terms', __( 'No mark in these categories or tags', 'islamicdilemma' ), __( 'Category or tag ID numbers, separated by commas.', 'islamicdilemma' ), array(), 'size="30"' );
			islamicdilemma_academic_field( $o, 'endmark_exclude_posts', __( 'No mark on these pages', 'islamicdilemma' ), __( 'Page or post ID numbers, separated by commas.', 'islamicdilemma' ), array(), 'size="30"' );
			islamicdilemma_academic_switch( $o, 'endmark_mobile_hide', __( 'Hide it on phones', 'islamicdilemma' ), __( 'Under 768 pixels wide.', 'islamicdilemma' ) );
			islamicdilemma_academic_switch( $o, 'endmark_amp', __( 'Leave it out of AMP pages', 'islamicdilemma' ), __( 'Applies only when an AMP plugin is active.', 'islamicdilemma' ) );
			islamicdilemma_academic_switch( $o, 'endmark_schema', __( 'Add schema.org JSON-LD for the mark', 'islamicdilemma' ), __( 'A small WebPageElement that is part of the page. Off by default.', 'islamicdilemma' ) );
			?>
		</section>
		<p><button type="submit" class="button button-primary" name="islamicdilemma_action" value="academic"><?php esc_html_e( 'Save settings', 'islamicdilemma' ); ?></button></p>
	</form>
	<?php
}

/** The Reading tab: the read more gate. */
function islamicdilemma_render_reading_tab() {
	$o = islamicdilemma_get_option();
	?>
	<form method="post" class="idadm-form">
		<?php wp_nonce_field( 'islamicdilemma_content' ); ?>
		<input type="hidden" name="islamicdilemma_group" value="reading">
		<p><?php esc_html_e( 'A long post shows its opening, fades the rest and offers a button that opens the full article. Every reader and every crawler receives the whole text in the HTML; only the screen changes. The full article shows without JavaScript and when printing.', 'islamicdilemma' ); ?></p>

		<section class="idadm-card" aria-labelledby="idadm-h-gate">
			<h2 id="idadm-h-gate"><?php esc_html_e( 'Read more gate', 'islamicdilemma' ); ?></h2>
			<?php
			islamicdilemma_academic_switch( $o, 'gate', __( 'Fold long posts', 'islamicdilemma' ), __( 'On by default for posts. A footnote link, an anchor link or tabbing below the fold opens the article.', 'islamicdilemma' ) );
			foreach ( array( 'post' => __( 'Posts', 'islamicdilemma' ), 'page' => __( 'Pages', 'islamicdilemma' ) ) as $type => $label ) {
				$id = 'idadm-gate-types-' . $type;
				?>
				<div class="idadm-field">
					<label class="idadm-field__label" for="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( sprintf( /* translators: %s: Posts or Pages */ __( 'Fold: %s', 'islamicdilemma' ), $label ) ); ?></label>
					<span class="idadm-switch"><input type="checkbox" role="switch" id="<?php echo esc_attr( $id ); ?>" name="islamicdilemma_options[gate_types][]" value="<?php echo esc_attr( $type ); ?>" <?php checked( in_array( $type, (array) $o['gate_types'], true ) ); ?>><span class="idadm-switch__track" aria-hidden="true"></span></span>
				</div>
				<?php
			}
			islamicdilemma_academic_field( $o, 'gate_devices', __( 'Where it folds', 'islamicdilemma' ), '', array( 'all' => __( 'Every screen', 'islamicdilemma' ), 'mobile' => __( 'Phones only', 'islamicdilemma' ) ) );
			islamicdilemma_academic_field( $o, 'gate_breakpoint', __( 'Phone width in pixels', 'islamicdilemma' ), __( 'From 320 to 1600. Used by Phones only.', 'islamicdilemma' ), array(), 'inputmode="numeric" maxlength="4" size="6"' );
			islamicdilemma_academic_field( $o, 'gate_height', __( 'Height shown before the fade, in pixels', 'islamicdilemma' ), __( 'From 200 to 4000.', 'islamicdilemma' ), array(), 'inputmode="numeric" maxlength="4" size="6"' );
			islamicdilemma_academic_field( $o, 'gate_min_words', __( 'Fewest words', 'islamicdilemma' ), __( 'Shorter posts are never folded. 0 means every post.', 'islamicdilemma' ), array(), 'inputmode="numeric" maxlength="5" size="6"' );
			islamicdilemma_academic_field( $o, 'gate_label', __( 'Button text', 'islamicdilemma' ), '', array(), 'maxlength="60" size="30"' );
			islamicdilemma_academic_field( $o, 'gate_fade_height', __( 'Fade height in pixels', 'islamicdilemma' ), __( 'From 40 to 400.', 'islamicdilemma' ), array(), 'inputmode="numeric" maxlength="3" size="6"' );
			islamicdilemma_academic_field( $o, 'gate_radius', __( 'Button corner radius in pixels', 'islamicdilemma' ), __( 'From 0 to 40.', 'islamicdilemma' ), array(), 'inputmode="numeric" maxlength="2" size="4"' );
			islamicdilemma_academic_field( $o, 'gate_scheme', __( 'Colours', 'islamicdilemma' ), __( 'Theme is the theme button: gold with navy text. Automatic matches the page behind the article. Custom uses the six colours below.', 'islamicdilemma' ), array( 'theme' => __( 'Theme', 'islamicdilemma' ), 'auto' => __( 'Automatic', 'islamicdilemma' ), 'light' => __( 'Light', 'islamicdilemma' ), 'dark' => __( 'Dark', 'islamicdilemma' ), 'custom' => __( 'Custom', 'islamicdilemma' ) ) );
			foreach ( array( 'gate_fade' => __( 'Fade', 'islamicdilemma' ), 'gate_button_bg' => __( 'Button', 'islamicdilemma' ), 'gate_button_text' => __( 'Button text', 'islamicdilemma' ), 'gate_button_border' => __( 'Button border', 'islamicdilemma' ), 'gate_hover_bg' => __( 'Button on hover', 'islamicdilemma' ), 'gate_hover_text' => __( 'Text on hover', 'islamicdilemma' ) ) as $key => $label ) {
				islamicdilemma_academic_field( $o, $key, $label, '', array(), 'maxlength="7" size="9" placeholder="#ffffff"' );
			}
			islamicdilemma_academic_field( $o, 'gate_exclude_terms', __( 'Never fold these categories or tags', 'islamicdilemma' ), __( 'Category or tag ID numbers, separated by commas.', 'islamicdilemma' ), array(), 'size="30"' );
			islamicdilemma_academic_field( $o, 'gate_exclude_posts', __( 'Never fold these posts', 'islamicdilemma' ), __( 'Post ID numbers, separated by commas.', 'islamicdilemma' ), array(), 'size="30"' );
			islamicdilemma_academic_switch( $o, 'gate_skip_logged_in', __( 'Show the full article to signed-in users', 'islamicdilemma' ) );
			?>
		</section>
		<p><button type="submit" class="button button-primary" name="islamicdilemma_action" value="reading"><?php esc_html_e( 'Save settings', 'islamicdilemma' ); ?></button></p>
	</form>
	<?php
}
