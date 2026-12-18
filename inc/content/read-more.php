<?php
/**
 * Read more gate (1.7.0): a long single post shows its opening, fades the rest and offers a
 * "Read Full Article" button. The complete text stays in the HTML the server sends, so search engines and AI crawlers read all of it.
 * Without JavaScript, without CSS :has() support and when printing, the article shows in full. The
 * fold opens on a footnote or anchor link and when keyboard focus moves below it. Settings are in
 * Appearance > Theme content > Reading.
 *
 * @package islamicdilemma
 */

defined( 'ABSPATH' ) || exit;

/** The ID numbers in a comma-separated list. */
function islamicdilemma_gate_ids( $value ): array {
	$parts = preg_split( '/[\s,]+/', (string) $value, -1, PREG_SPLIT_NO_EMPTY ) ?: array();
	return array_values( array_unique( array_filter( array_map( 'absint', $parts ) ) ) );
}

/** Words in the post text, counted on whitespace so Arabic and Malay count correctly. */
function islamicdilemma_gate_words( string $content ): int {
	$text  = wp_strip_all_tags( strip_shortcodes( $content ) );
	$words = preg_split( '/\s+/u', $text, -1, PREG_SPLIT_NO_EMPTY );
	return is_array( $words ) ? count( $words ) : 0;
}

/** The colour keys of one scheme, as CSS values. */
function islamicdilemma_gate_scheme( string $scheme, array $o ): array {
	$base     = 'var(--wp--preset--color--paper, #ffffff)';
	$contrast = 'var(--wp--preset--color--ink, #111111)';
	$set      = static function ( $bg, $text ) {
		return array(
			'fade'         => $bg,
			'button-bg'    => $bg,
			'button-text'  => $text,
			'button-border' => $text,
			'button-hover-bg' => $text,
			'button-hover-text' => $bg,
		);
	};
	if ( 'theme' === $scheme ) {
		// The theme's own button: antique gold with midnight navy text, a lighter gold on hover, a pill.
		return array(
			'fade'              => 'var(--wp--preset--color--paper, #ffffff)',
			'button-bg'         => 'var(--wp--preset--color--gold, #b18b54)',
			'button-text'       => 'var(--wp--preset--color--navy, #18283c)',
			'button-border'     => 'var(--wp--preset--color--gold, #b18b54)',
			'button-hover-bg'   => '#d3ad72',
			'button-hover-text' => 'var(--wp--preset--color--navy, #18283c)',
			'radius'            => '999px',
		);
	}
	if ( 'light' === $scheme ) {
		return $set( '#ffffff', '#111111' );
	}
	if ( 'dark' === $scheme ) {
		return $set( '#121212', '#f2f2f2' );
	}
	if ( 'custom' === $scheme ) {
		$d = islamicdilemma_option_defaults();
		return array(
			'fade'              => $o['gate_fade'] ?: $d['gate_fade'],
			'button-bg'         => $o['gate_button_bg'] ?: $d['gate_button_bg'],
			'button-text'       => $o['gate_button_text'] ?: $d['gate_button_text'],
			'button-border'     => $o['gate_button_border'] ?: $d['gate_button_border'],
			'button-hover-bg'   => $o['gate_hover_bg'] ?: $d['gate_hover_bg'],
			'button-hover-text' => $o['gate_hover_text'] ?: $d['gate_hover_text'],
		);
	}
	return $set( $base, $contrast );
}

/** The decision for the page being shown, worked out from the settings. */
function islamicdilemma_gate_decide(): bool {
	if ( is_admin() || ! did_action( 'wp' ) ) {
		return false;
	}
	$o = islamicdilemma_get_option();
	if ( empty( $o['gate'] ) || empty( $o['gate_types'] ) || is_feed() || ! is_singular( (array) $o['gate_types'] ) ) {
		return false;
	}
	if ( ! empty( $o['gate_skip_logged_in'] ) && is_user_logged_in() ) {
		return false;
	}
	$post = get_queried_object();
	if ( ! $post instanceof WP_Post || post_password_required( $post ) ) {
		return false;
	}
	if ( in_array( (int) $post->ID, islamicdilemma_gate_ids( $o['gate_exclude_posts'] ), true ) ) {
		return false;
	}
	$terms = islamicdilemma_gate_ids( $o['gate_exclude_terms'] );
	if ( $terms && ( has_term( $terms, 'category', $post ) || has_term( $terms, 'post_tag', $post ) ) ) {
		return false;
	}
	if ( islamicdilemma_gate_words( (string) $post->post_content ) < (int) $o['gate_min_words'] ) {
		return false;
	}
	/** Filter islamicdilemma_gate_applies( bool, WP_Post ) lets code switch the gate off for a post. */
	return (bool) apply_filters( 'islamicdilemma_gate_applies', true, $post );
}

/** Whether the gate applies to the page being shown (decided once per request). */
function islamicdilemma_gate_applies(): bool {
	static $applies = null;
	if ( ! did_action( 'wp' ) ) {
		return false;
	}
	if ( null === $applies ) {
		$applies = islamicdilemma_gate_decide();
	}
	return $applies;
}

/** The button, appended after the article blocks. The style sheet finds the container with :has(). */
function islamicdilemma_gate_append( $content ) {
	if ( ! islamicdilemma_gate_applies()
		|| doing_action( 'wp_head' )
		|| doing_filter( 'get_the_excerpt' )
		|| doing_filter( 'wp_trim_excerpt' )
		|| (int) get_the_ID() !== (int) get_queried_object_id()
		|| false !== strpos( (string) $content, 'class="isd-gate"' ) ) {
		return $content;
	}
	$label = (string) islamicdilemma_get_option( 'gate_label' );
	return $content . '<div class="isd-gate" data-nosnippet><button type="button" class="isd-gate__button" aria-expanded="false">' . esc_html( $label ) . '</button></div>';
}

add_action(
	'wp',
	static function (): void {
		if ( islamicdilemma_gate_applies() ) {
			// Late, so footnotes and the other appended boxes sit inside the folded area.
			add_filter( 'the_content', 'islamicdilemma_gate_append', (int) apply_filters( 'islamicdilemma_gate_priority', 9999 ) );
		}
	}
);

/** Marks <html> before the first paint so the fold appears without a layout shift. */
add_action(
	'wp_head',
	static function (): void {
		if ( ! islamicdilemma_gate_applies() ) {
			return;
		}
		$o  = islamicdilemma_get_option();
		$c  = array(
			'devices'    => 'mobile' === $o['gate_devices'] ? 'mobile' : 'all',
			'breakpoint' => (int) $o['gate_breakpoint'],
			'height'     => (int) $o['gate_height'],
			'fadeHeight' => (int) $o['gate_fade_height'],
			'auto'       => 'auto' === $o['gate_scheme'],
		);
		$js = '(function(d,w){var c=w.isdGate=' . wp_json_encode( $c ) . ';if(c.devices==="all"||(w.matchMedia&&w.matchMedia("(max-width: "+c.breakpoint+"px)").matches)){d.documentElement.classList.add("isd-on");}})(document,window);';
		wp_print_inline_script_tag( $js, array( 'id' => 'islamicdilemma-gate-flag' ) );
	},
	1
);

add_action(
	'wp_enqueue_scripts',
	static function (): void {
		if ( ! islamicdilemma_gate_applies() ) {
			return;
		}
		$o   = islamicdilemma_get_option();
		$dir = get_stylesheet_directory_uri() . '/assets/';
		wp_enqueue_style( 'islamicdilemma-gate', $dir . 'css/read-more.css', array( 'islamicdilemma-theme' ), ISLAMICDILEMMA_VERSION );
		$vars = array(
			'height'      => (int) $o['gate_height'] . 'px',
			'fade-height' => (int) $o['gate_fade_height'] . 'px',
			'radius'      => (int) $o['gate_radius'] . 'px',
		);
		$vars = islamicdilemma_gate_scheme( (string) $o['gate_scheme'], $o ) + $vars; // A scheme may set its own radius.
		$css  = '';
		foreach ( $vars as $name => $value ) {
			$css .= '--isd-' . $name . ':' . $value . ';';
		}
		wp_add_inline_style( 'islamicdilemma-gate', ':root{' . $css . '}' );
		wp_enqueue_script( 'islamicdilemma-gate', $dir . 'js/read-more.js', array(), ISLAMICDILEMMA_VERSION, array( 'in_footer' => true, 'strategy' => 'defer' ) );
	}
);

// The last line: functions.php checks for it, so a file an upload cut short is caught.
$GLOBALS['islamicdilemma_loaded'][ basename( __FILE__, '.php' ) ] = true;
