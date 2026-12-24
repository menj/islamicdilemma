<?php
/** Run with wp eval-file on a disposable WordPress installation only. */

if ( 'cli' !== PHP_SAPI ) {
	exit;
}
function id_check( $condition, $message ) {
	if ( ! $condition ) { WP_CLI::error( $message ); }
	WP_CLI::log( 'PASS: ' . $message );
}
$state = get_option( ISLAMICDILEMMA_STATE );
id_check( ! empty( $state['initial'] ) && empty( $state['report']['errors'] ), 'Activation completes without import errors' );
$items = islamicdilemma_theme_items();
$registry = get_option( ISLAMICDILEMMA_REGISTRY );
id_check( count( $items ) === count( $registry ), 'All shipped items imported' );
foreach ( $registry as $key => $id ) {
	$post = get_post( $id );
	id_check( $post && ! islamicdilemma_is_edited( $post ), 'Imported checksum matches: ' . $key );
}
id_check( 'publish' === get_post_status( 1 ), 'First activation preserves the existing post' );
// Another database session must be unable to enter the importer or release our lock.
global $wpdb;
$peer = new wpdb( DB_USER, DB_PASSWORD, DB_NAME, DB_HOST );
$lock = 'islamicdilemma:' . md5( DB_NAME . '/' . $wpdb->posts );
$taken = $peer->get_var( $peer->prepare( 'SELECT GET_LOCK(%s, 0)', $lock ) );
try {
	id_check( '1' === (string) $taken && null === islamicdilemma_run_sync(), 'A second connection cannot run a concurrent import' );
	id_check( '0' === (string) $wpdb->get_var( $wpdb->prepare( 'SELECT RELEASE_LOCK(%s)', $lock ) ), 'A session that does not hold the lock cannot release it' );
} finally {
	$released = $peer->get_var( $peer->prepare( 'SELECT RELEASE_LOCK(%s)', $lock ) );
	$peer->close();
}
id_check( '1' === (string) $released, 'The session that holds the lock released it' );
$r = islamicdilemma_run_sync();
id_check( empty( $r['created'] ) && empty( $r['updated'] ) && empty( $r['errors'] ), 'Second sync is idempotent' );
// The "Updated" date means a change to the text. Imports, image batches and syncs that change nothing keep it.
global $wpdb;
$dated = $registry['post:affirm-and-reinterpret'];
id_check( '2026-11-01 01:05:00' === get_post( $dated )->post_modified, 'An imported article starts with its published date as its modified date' );
$text_ok = true;
foreach ( $registry as $key => $rid ) {
	$text_ok = $text_ok && islamicdilemma_post_has_item_text( get_post( $rid ), $items[ $key ] ) && '' !== get_post_meta( $rid, ISLAMICDILEMMA_HASH_META, true );
}
id_check( $text_ok, 'Every imported item matches its shipped text and carries the text hash' );
$before = array();
foreach ( $registry as $key => $rid ) {
	$before[ $key ] = get_post( $rid )->post_modified_gmt;
}
islamicdilemma_attach_batch();
$r = islamicdilemma_run_sync( array( 'restore' => array_keys( $registry ) ) );
$kept = empty( $r['errors'] );
foreach ( $registry as $key => $rid ) {
	clean_post_cache( $rid );
	$kept = $kept && get_post( $rid )->post_modified_gmt === $before[ $key ];
}
id_check( $kept, 'An image batch and a restore of unchanged items keep every modified date' );
id_go_to( 'p=' . $dated );
$article = array_values( array_filter( islamicdilemma_schema_graph(), function ( $node ) { return 'BlogPosting' === ( $node['@type'] ?? '' ); } ) );
id_check( $article && $article[0]['dateModified'] === $article[0]['datePublished'] && get_the_modified_date( 'c', $dated ) === $article[0]['dateModified'], 'Article dateModified reads the same corrected date' );
id_check( '' === islamicdilemma_updated_date( 'Updated', array( 'attrs' => array( 'displayType' => 'modified' ) ) ), 'No "Updated" line on an unchanged article' );
// The one-time repair puts back a date that only a theme write set.
$wpdb->update( $wpdb->posts, array( 'post_modified' => current_time( 'mysql' ), 'post_modified_gmt' => current_time( 'mysql', true ) ), array( 'ID' => $dated ) );
clean_post_cache( $dated );
delete_option( ISLAMICDILEMMA_DATES_OPTION );
$legacy_state = get_option( ISLAMICDILEMMA_STATE );
unset( $legacy_state['dates_kept'], $legacy_state['legacy_sync'] ); // As an earlier version left it.
$legacy_state['last_sync'] = time();
update_option( ISLAMICDILEMMA_STATE, $legacy_state, false );
islamicdilemma_repair_modified_dates();
id_check( '2026-11-01 01:05:00' === get_post( $dated )->post_modified && ISLAMICDILEMMA_VERSION === get_option( ISLAMICDILEMMA_DATES_OPTION ), 'The repair runs once and puts back the published date' );
$id = $registry['page:about'];
$wpdb->update( $wpdb->posts, array( 'post_modified' => '2026-01-01 00:00:00', 'post_modified_gmt' => '2026-01-01 00:00:00' ), array( 'ID' => $id ) );
clean_post_cache( $id );
wp_update_post( array( 'ID' => $id, 'post_content' => 'Owner revision' ) );
id_check( '2026-01-01 00:00:00' !== get_post( $id )->post_modified_gmt, 'An editor save moves the modified date as usual' );
$owner = wp_insert_post( array( 'post_title' => 'Owner post', 'post_status' => 'publish' ) );
$r = islamicdilemma_run_sync();
id_check( 'Owner revision' === get_post( $id )->post_content, 'Owner edits survive sync' );
id_check( 'publish' === get_post_status( $owner ), 'Owner-created posts survive later sync' );
wp_trash_post( $id );
islamicdilemma_run_sync();
id_check( 'trash' === get_post_status( $id ), 'Deleted theme content stays deleted' );
$r = islamicdilemma_run_sync( array( 'restore' => array( 'page:about' ) ) );
id_check( empty( $r['errors'] ) && 'publish' === get_post_status( $id ) && ! islamicdilemma_is_edited( get_post( $id ) ), 'Explicit restore reinstates theme content' );
id_check( (int) get_option( 'page_on_front' ) === (int) $registry['page:home'], 'Front page configured' );
id_check( (int) get_option( 'page_for_posts' ) === (int) $registry['page:enrichment'], 'Posts page configured' );
$taharif = get_term_by( 'slug', 'tahrif', 'post_tag' );
$entry   = $taharif ? islamicdilemma_term_entry( $taharif ) : array();
id_check( ! empty( $entry['definition'] ) && 'term' === $entry['entry_type'], 'Tags carry glossary entry data' );
$empty = get_term_by( 'slug', 'al-zabur', 'post_tag' );
id_check( $empty && 0 === (int) $empty->count && '' !== get_term_meta( $empty->term_id, 'id_definition', true ), 'Glossary-only tags exist without articles' );
id_check( false !== strpos( do_shortcode( '[islamicdilemma_glossary]' ), 'al-Zabūr' ), 'Glossary lists tags that no article uses yet' );
$glossary = do_shortcode( '[islamicdilemma_glossary]' );
preg_match_all( '/data-text="([^"]*)"/u', $glossary, $indexes );
foreach ( islamicdilemma_read_json( 'terms.json' )['tags'] as $term ) {
	if ( ! empty( $term['arabic'] ) && ! empty( $term['definition'] ) ) {
		$searchable = mb_strtolower( remove_accents( $term['name'] . ' ' . $term['arabic'] . ' ' . $term['definition'] ) );
		id_check( in_array( esc_attr( $searchable ), $indexes[1], true ), 'Glossary index includes Arabic for ' . $term['slug'] );
	}
}
wp_insert_term( 'Owner tag', 'post_tag', array( 'slug' => 'owner-tag' ) );
$r = islamicdilemma_run_sync();
id_check( get_term_by( 'slug', 'owner-tag', 'post_tag' ) && ! $r['removed_tags'], 'The default sync keeps owner tags' );
update_option( ISLAMICDILEMMA_REMOVE_TAGS_OPTION, '1' );
id_check( in_array( 'cleanup-tag', array_column( islamicdilemma_sync_preview(), 'action' ), true ), 'Dry run shows tag removal before cleanup' );
$r = islamicdilemma_run_sync();
id_check( ! get_term_by( 'slug', 'owner-tag', 'post_tag' ) && in_array( 'Owner tag', $r['removed_tags'], true ), 'Tags outside the theme are removed on sync' );
id_check( (bool) get_term_by( 'slug', 'tahrif', 'post_tag' ), 'Theme tags survive the tag cleanup' );
update_option( ISLAMICDILEMMA_REMOVE_TAGS_OPTION, '0' );
wp_insert_term( 'Kept tag', 'post_tag', array( 'slug' => 'kept-tag' ) );
islamicdilemma_run_sync();
id_check( (bool) get_term_by( 'slug', 'kept-tag', 'post_tag' ), 'Tag cleanup can be switched off' );
delete_option( ISLAMICDILEMMA_REMOVE_TAGS_OPTION );
wp_delete_term( get_term_by( 'slug', 'kept-tag', 'post_tag' )->term_id, 'post_tag' );
$pages = array( 'glossary', 'reading-list', 'sitemap' );
foreach ( $pages as $slug ) {
	id_check( (bool) get_page_by_path( $slug ), 'Page exists: ' . $slug );
}
$site = get_bloginfo( 'name' );
/** Point the main query at a URL, as the front end would. Plain query strings work with any permalink setting. */
function id_go_to( $query ) {
	$_GET = array();
	parse_str( $query, $_GET );
	$_SERVER['REQUEST_URI'] = '/?' . $query;
	foreach ( array( 'query_string', 'id', 'postdata', 'authordata', 'page', 'pages', 'multipage', 'more', 'numpages' ) as $var ) {
		unset( $GLOBALS[ $var ] );
	}
	$GLOBALS['wp']->init();
	$GLOBALS['wp']->parse_request();
	$GLOBALS['wp']->query_posts();
	$GLOBALS['wp']->register_globals();
}
if ( ! islamicdilemma_has_book() ) {
	$book_id = (int) $registry['page:book'];
	id_go_to( 's=The+book' );
	id_check( in_array( $book_id, get_query_var( 'post__not_in' ), true ), 'Public search excludes the hidden book' );
	$limited = new WP_Query( array( 's' => 'book', 'post__in' => array( $book_id ) ) );
	id_check( ! $limited->posts, 'An explicit search include list cannot reveal the book' );
	$excluded = apply_filters( 'rank_math/sitemap/posts_to_exclude', array( 999999 ) );
	id_check( in_array( $book_id, $excluded, true ) && in_array( 999999, $excluded, true ), 'Rank Math retains prior exclusions and skips the hidden book' );
}
id_go_to( 'pagename=muslim-response' );
$slug = 'which-bible-one-gospel-many-canons';
$dated_link = home_url( '/2026/10/' . $slug . '/' );
$replace_link = static function ( $url, $post ) use ( $slug, $dated_link ) {
	return $post->post_name === $slug ? $dated_link : $url;
};
add_filter( 'post_link', $replace_link, 10, 2 );
$external = 'https://example.org/' . $slug . '/';
$links = islamicdilemma_article_links( '<a href="' . home_url( '/' . $slug . '/?a=1#notes' ) . '">Article</a><a href="' . $external . '">External</a>' );
id_check( false !== strpos( $links, $dated_link . '?a=1#notes' ) && false !== strpos( $links, $external ), 'Dated article links keep their query and fragment, and external URLs stay intact' );
id_check( $dated_link === islamicdilemma_ctx_url( '/' . $slug . '/' ), 'Contextual links resolve to the current post permalink' );
remove_filter( 'post_link', $replace_link, 10 );

id_go_to( 's=Islamic&paged=2' );
$_SERVER['REQUEST_URI'] = '/search/Islamic/page/2/?utm_source=test';
$page_url = islamicdilemma_results_url( get_search_link() );
$nodes = apply_filters( 'islamicdilemma_schema_graph', islamicdilemma_schema_graph() );
id_check( false !== strpos( $page_url, 'Islamic' ) && false !== strpos( $page_url, '/page/2' ) && false === strpos( $page_url, 'utm_source' ), 'Paginated search keeps the search term without tracking parameters' );
id_check( in_array( $page_url . '#webpage', array_column( $nodes, '@id' ), true ), 'Page two has a distinct search results node' );

id_go_to( 'pagename=enrichment&paged=2' );
$_SERVER['REQUEST_URI'] = '/enrichment/page/2/?utm_source=test';
$nodes = apply_filters( 'islamicdilemma_schema_graph', islamicdilemma_schema_graph() );
$archive_url = home_url( '/enrichment/page/2/' );
id_check( in_array( $archive_url . '#webpage', array_column( $nodes, '@id' ), true ), 'Page two of Enrichment has its own WebPage URL' );
ob_start();
islamicdilemma_seo_head();
$head_html = ob_get_clean();
id_check( false !== strpos( $head_html, 'property="og:url" content="' . $archive_url . '"' ) && false !== strpos( $head_html, 'rel="canonical" href="' . $archive_url . '"' ), 'Enrichment sharing and canonical URLs agree' );
foreach ( array( 'pagename=glossary', '', 'tag=tahrif', 's=tahrif', 'p=99999999', 'pagename=muslim-response', 'tag=reconsidering-islamic-dilemma' ) as $query ) {
	id_go_to( $query );
	$title = html_entity_decode( wp_get_document_title(), ENT_QUOTES, 'UTF-8' );
	id_check( 1 === preg_match( '/^.+ \\| ' . preg_quote( $site, '/' ) . '$/u', $title ), 'Title follows "<page> | <site>" for ?' . $query . ': ' . $title );
	id_check( mb_strlen( $title ) < 60, 'Title stays under 60 characters for ?' . $query . ': ' . $title );
}
// A site tag that has the theme's name but another slug (as WordPress makes for "Q 10:94") must survive the cleanup and take the theme slug.
// On a real site the theme's own tag did not exist yet, so remove it first: WordPress allows a second tag of the
// same name only when its slug differs, and the sync should then adopt that tag rather than the missing one.
$original = get_term_by( 'slug', 'q-10-94', 'post_tag' );
if ( $original ) {
	wp_delete_term( $original->term_id, 'post_tag' );
}
$legacy = wp_insert_term( 'Q 10:94', 'post_tag', array( 'slug' => 'q-1094' ) );
id_check( ! is_wp_error( $legacy ), 'A site tag with the theme\'s name and another slug can exist' );
$r = islamicdilemma_run_sync();
$fixed = get_term( $legacy['term_id'], 'post_tag' );
id_check( $fixed && ! is_wp_error( $fixed ) && 'q-10-94' === $fixed->slug, 'Tag with a different slug keeps its place and takes the theme slug' );
id_check( ! in_array( 'Q 10:94', $r['removed_tags'], true ), 'Theme tags matched by name are not removed' );
// A deleted theme tag comes back and is re-attached to the posts that use it.
wp_delete_term( $legacy['term_id'], 'post_tag' );
islamicdilemma_run_sync();
$back = get_term_by( 'slug', 'q-10-94', 'post_tag' );
id_check( $back && $back->count > 0, 'A deleted theme tag is recreated and re-attached to its posts' );
// Schema: no Organization (.claude/SEO.md), the author publishes the WebSite, and the footer is marked up as a WPFooter.
id_go_to( '' );
$graph = islamicdilemma_schema_graph();
$types = array_column( $graph, '@type' );
id_check( ! in_array( 'Organization', $types, true ), 'JSON-LD graph has no Organization' );
$site = $graph[ array_search( 'WebSite', $types, true ) ];
$who  = islamicdilemma_person_node();
id_check( $who && isset( $site['publisher']['@id'] ) && $who['@id'] === $site['publisher']['@id'], 'The author Person is the WebSite publisher' );
id_check( false !== strpos( do_blocks( '<!-- wp:template-part {"slug":"footer","tagName":"footer","area":"footer"} /-->' ), 'schema.org/WPFooter' ), 'Footer carries WPFooter microdata' );
// A tag renamed in the theme is renamed on the site and keeps its slug and its posts (no duplicate tag).
$faruqi = get_term_by( 'slug', 'al-faruqi', 'post_tag' );
wp_update_term( $faruqi->term_id, 'post_tag', array( 'name' => 'al-Fārūqī' ) );
islamicdilemma_run_sync();
$faruqi = get_term_by( 'slug', 'al-faruqi', 'post_tag' );
id_check( 'Ismāʿīl Rājī al-Fārūqī' === $faruqi->name, 'Tag takes the theme\'s full name and keeps its slug' );
id_check( false === get_term_by( 'slug', 'ismail-raji-al-faruqi', 'post_tag' ), 'Renaming a tag does not create a duplicate' );
add_filter( 'islamicdilemma_schema_graph', function ( $graph ) {
	$graph[] = array( '@type' => 'Thing', 'name' => '</script><script>alert(1)</script>' );
	return $graph;
} );
ob_start();
islamicdilemma_print_schema();
$json_ld = ob_get_clean();
id_check( 1 === substr_count( $json_ld, '</script>' ) && false === strpos( $json_ld, '<script>alert' ), 'Page text cannot close the JSON-LD script tag' );
$id_person = islamicdilemma_person_node();
id_check( is_array( $id_person ) && 'https://menj.bio' === $id_person['url'] && in_array( 'https://menj.bio', (array) $id_person['sameAs'], true ), 'The author Person has url and sameAs https://menj.bio' );


id_go_to( '' );
$home_readings = islamicdilemma_editorial_home();
id_check( false === strpos( $home_readings, 'Perspectives from other writers' ) && false !== strpos( $home_readings, 'Research collections' ), 'Homepage shows the collections and leaves the external readings to the Enrichment archive' );
id_check( false !== strpos( islamicdilemma_focus(), 'what-does-quran-5-48-confirm' ), 'Focus navigation resolves published posts' );
$external = islamicdilemma_external_readings();
id_check( 4 === substr_count( $external, 'Read original' ) && 2 === substr_count( $external, 'C. L. Edwards' ) && false !== strpos( $external, 'Ijaz Ahmad' ) && false !== strpos( $external, 'Islamic Awareness' ), 'Four external readings retain their authorship and source links' );
foreach ( array( 'https://cledwards1.substack.com/p/the-origin-of-the-islamic-dilemma', 'https://cledwards1.substack.com/p/the-bible-cooks-the-islamic-dilemma', 'https://callingchristians.com/2026/12/04/solutions-to-the-islamic-dilemma/', 'https://www.islamic-awareness.org/quran/muhbible' ) as $source_url ) {
	id_check( 2 === substr_count( $external, 'href="' . $source_url . '"' ), 'Title and reading link both lead to the original: ' . $source_url );
}
id_check( false !== strpos( islamicdilemma_editorial_collections(), 'The Preservation of the Qur’an' ), 'Collections resolve existing research' );
