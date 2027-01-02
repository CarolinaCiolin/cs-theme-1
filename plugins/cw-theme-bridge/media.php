<?php
/** Layout for standard embeds. All consent and source handling belongs to Complianz. */
defined( 'ABSPATH' ) || exit;

// Complianz 7.5.9 ships integrations for the other three services, but not Zoom Clips.
// Only describe the URL to Complianz. Leave existing rules and plugin settings alone.
add_filter( 'cmplz_known_script_tags', static function ( $tags ) {
    if ( ! cwbridge_supported_theme() ) { return $tags; }
    // Let Complianz apply the same consent category to the local player.
    $tags[] = [
        'name'        => 'cwtestimonial',
        'category'    => 'marketing',
        'placeholder' => 'default',
        'iframe'      => 1,
        'urls'        => [ '/cw-theme-bridge/assets/video/jana-1.html' ],
    ];
    foreach ( $tags as $tag ) {
        foreach ( (array) ( is_array( $tag ) ? ( $tag['urls'] ?? [] ) : $tag ) as $url ) {
            if ( is_string( $url ) && '' !== $url && str_contains( 'https://zoom.us/clips/embed/', $url ) ) {
                return $tags;
            }
        }
    }
    $tags[] = [
        'name'        => 'zoom',
        'category'    => 'marketing',
        'placeholder' => 'zoom',
        'iframe'      => 1,
        'urls'        => [ 'zoom.us/clips/embed/' ],
    ];
    return $tags;
}, 50 );

function cwbridge_frame_type( string $src ): string {
    $host = strtolower( (string) wp_parse_url( $src, PHP_URL_HOST ) );
    $path = (string) wp_parse_url( $src, PHP_URL_PATH );
    if ( str_ends_with( $path, '/cw-theme-bridge/assets/video/jana-1.html' ) ) { return 'video'; }
    if ( 'calendly.com' === $host ) { return 'calendar'; }
    if ( 'maps.google.com' === $host || ( in_array( $host, [ 'google.com', 'www.google.com' ], true )
        && str_starts_with( $path, '/maps' ) ) ) { return 'map'; }
    if ( ( 'zoom.us' === $host && str_starts_with( $path, '/clips/embed/' ) )
        || ( in_array( $host, [ 'youtube.com', 'www.youtube.com', 'youtube-nocookie.com', 'www.youtube-nocookie.com' ], true )
        && str_starts_with( $path, '/embed/' ) ) ) { return 'video'; }
    return '';
}

/** Reserve a dedicated parent so Complianz never uses an entire card as its placeholder. */
function cwbridge_frame_layout( string $html ): string {
    $calendar_count = 0;
    $titles = [
        'aXwj0AwBIW8' => 'Adrian – Stabilität im Rumpf',
        '27DhSxlBVoM' => 'Nicole – Rücken und Nacken',
        '3Q9x8V98kus' => 'Maria – mehrere Schmerzstellen',
    ];
    return preg_replace_callback(
        '~(?:<script\b[^>]*>.*?</script>|<!--.*?-->)(*SKIP)(*F)|<iframe\b[^>]*>.*?</iframe\s*>~is',
        static function ( $match ) use ( &$calendar_count, $titles ) {
            $tag = new WP_HTML_Tag_Processor( $match[0] );
            if ( ! $tag->next_tag( 'IFRAME' ) || $tag->has_class( 'cmplz-iframe' ) ) {
                return $match[0];
            }
            $type = cwbridge_frame_type( (string) $tag->get_attribute( 'src' ) );
            if ( ! $type ) { return $match[0]; }
            $wrapped = $tag->has_class( 'cw-embed-frame' );
            if ( ! $wrapped ) { $tag->add_class( 'cw-embed-frame' ); }
            // Leave source restoration to Complianz, not a second LiteSpeed lazy loader.
            $tag->set_attribute( 'data-no-lazy', '1' );
            if ( 'calendar' === $type ) {
                // Warm up the primary booking only. The footer keeps native lazy loading.
                $primary = 0 === $calendar_count++ && is_front_page();
                $tag->set_attribute( 'loading', $primary ? 'eager' : 'lazy' );
                $tag->set_attribute( 'title', $primary ? 'Kostenlose Erstanalyse buchen' : 'Terminauswahl im Kontaktbereich' );
            }
            if ( 'video' === $type && 'YouTube-Video' === $tag->get_attribute( 'title' ) ) {
                $id = basename( (string) wp_parse_url( $tag->get_attribute( 'src' ), PHP_URL_PATH ) );
                if ( isset( $titles[$id] ) ) { $tag->set_attribute( 'title', $titles[$id] ); }
            }
            if ( $wrapped ) { return $tag->get_updated_html(); }
            return '<div class="cw-embed cw-embed-' . $type . '">' . $tag->get_updated_html() . '</div>';
        },
        $html
    ) ?? $html;
}

function cwbridge_render_frontend( $html ) {
    if ( false === stripos( $html, '<main' ) ) { return $html; }
    if ( is_singular() ) {
        $slug = (string) get_post_field( 'post_name', get_queried_object_id() );
        $html = cwbridge_article_videos( $html, $slug );
    }
    $html = cwbridge_restore_training_map( cwbridge_normalize_embeds( $html ) );
    // Remove only the two obsolete, uniquely identified Bridge additions.
    $html = preg_replace( '~<section class="cwbridge-reach"[^>]*>.*?</section>|<div class="cwbridge-footer-extra">.*?</div>~is', '', $html ) ?? $html;
    $html = preg_replace( '~<p class="cw-booking-link">\s*(<div class="cw-consent-calendar">.*?</div>)\s*</p>~is', '$1', $html ) ?? $html;
    $html = cwbridge_page_layout( $html );
    $html = cwbridge_tables( $html );
    return cwbridge_frame_layout( cwbridge_accessible_tabs( $html ) );
}

