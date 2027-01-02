<?php
/** Frontend-only layout. Use normal embeds for the Complianz output filter. */
defined( 'ABSPATH' ) || exit;

function cwbridge_youtube_id( $input ): string {
    $value = trim( (string) $input );
    if ( preg_match( '~^[a-zA-Z0-9_-]{11}$~D', $value ) ) { return $value; }
    $parts = wp_parse_url( $value );
    if ( ! is_array( $parts ) || ! in_array( $parts['scheme'] ?? '', [ 'http','https' ], true ) ) { return ''; }
    $host = strtolower( $parts['host'] ?? '' );
    $path = trim( $parts['path'] ?? '', '/' );
    $id = '';
    if ( 'youtu.be' === $host ) {
        $id = $path;
    } elseif ( in_array( $host, [ 'youtube.com', 'www.youtube.com', 'm.youtube.com', 'www.youtube-nocookie.com' ], true ) ) {
        if ( 'watch' === $path ) {
            parse_str( $parts['query'] ?? '', $params );
            $id = $params['v'] ?? '';
        } elseif ( preg_match( '~^(?:shorts|embed|live)/([^/]+)$~', $path, $parts ) ) {
            $id = $parts[1];
        }
    }
    return is_string( $id ) && preg_match( '~^[a-zA-Z0-9_-]{11}$~D', $id ) ? $id : '';
}

add_action( 'customize_register', static function ( $customizer ) {
    $customizer->add_section( 'cwbridge_videos', [ 'title' => 'CW – Videos', 'priority' => 81 ] );
    foreach ( [ 'intro' => 'Vorstellungsvideo', 'jana' => 'Jana – erstes Testimonial' ] as $key => $label ) {
        $setting = 'cwbridge_' . $key;
        $customizer->add_setting( $setting, [
            'default' => 'intro' === $key ? 'https://youtu.be/3sDSaSWV8Ic' : '', 'sanitize_callback' => 'sanitize_text_field',
            'validate_callback' => static function ( $valid, $value ) {
                if ( trim( (string) $value ) !== '' && ! cwbridge_youtube_id( $value ) ) {
                    $valid->add( 'invalid_video', 'Bitte einen gültigen YouTube-Link oder eine Video-ID eintragen.' );
                }
                return $valid;
            },
        ] );
        $customizer->add_control( $setting, [ 'section' => 'cwbridge_videos', 'label' => $label, 'description' => 'jana' === $key ? 'Leer lassen für das mitgelieferte Video. Optional durch einen YouTube-Link ersetzen.' : 'YouTube-Link, Shorts-Link oder Video-ID', 'type' => 'text' ] );
    }
} );

add_action( 'wp_head', static function () {
    if ( ! cwbridge_supported_theme() || has_site_icon() ) { return; }
    foreach ( [32,512] as $size ) {
        echo '<link rel="icon" type="image/png" sizes="' . $size . 'x' . $size . '" href="' . esc_url( plugins_url( "assets/cw-a-$size.png", __FILE__ ) ) . '">';
    }
} );

function cwbridge_navigation( string $header ): string {
    $brand = '<a class="logo cw-brand" href="' . esc_url( home_url( '/' ) ) . '" aria-label="Christoph Wimmersberger – Startseite">'
        . '<img width="228" height="48" data-no-lazy="1" alt="" src="' . esc_url( plugins_url( 'assets/cw-a-header.svg', __FILE__ ) ) . '"></a>';
    $header = preg_replace( '~<a\b[^>]*class="logo"[^>]*>\s*<i></i>\s*Christoph Wimmersberger\s*</a>~iu', $brand, $header, 1 ) ?? $header;
    // Keep an existing WordPress home link. Only supply Start when the list lacks it.
    $header = preg_replace_callback(
        '~(<nav\b[^>]*\bid=["\x27]mobile-menu["\x27][^>]*>\s*<ul\b[^>]*>)(.*?)(</ul>\s*(?:<a\b[^>]*>[^<]*</a>\s*)?</nav>)~is',
        static function ( $menu ) {
            $home = home_url( '/' );
            $links = new WP_HTML_Tag_Processor( $menu[2] );
            while ( $links->next_tag( 'A' ) ) {
                $url = (string) $links->get_attribute( 'href' );
                if ( '' !== $url && ( rtrim( $url, '/' ) === rtrim( $home, '/' ) || $url === wp_parse_url( $home, PHP_URL_PATH ) ) ) {
                    // Also rename a manually configured Home link without duplicating it.
                    $pattern = '~(<a\b[^>]*\bhref=["\x27]' . preg_quote( $url, '~' ) . '["\x27][^>]*>\s*)Home(\s*</a>)~iu';
                    $items = preg_replace( $pattern, '$1Start$2', $menu[2], 1 ) ?? $menu[2];
                    return $menu[1] . $items . $menu[3];
                }
            }
            $current = is_front_page() ? ' aria-current="page"' : '';
            return $menu[1] . '<li><a href="' . esc_url( $home ) . '"' . $current . '>Start</a></li>' . $menu[2] . $menu[3];
        },
        $header,
        1
    ) ?? $header;
    if ( ! str_contains( $header, '#transformationen' ) ) {
        $link = '<li><a href="' . esc_url( home_url( '/#transformationen' ) ) . '">Transformationen</a></li>';
        $header = preg_replace( '~(<nav\b[^>]*id="mobile-menu"[^>]*>.*)(</ul>\s*(?:<a\b[^>]*>[^<]*</a>\s*)?</nav>)~is', '$1' . $link . '$2', $header, 1 ) ?? $header;
    }
    return $header;
}

function cwbridge_portrait( string $id, string $title ): string {
    return '<div class="cw-portrait">' . cwbridge_iframe( 'https://www.youtube.com/embed/' . $id, $title ) . '</div>';
}

function cwbridge_intro_layout( string $html, string $id ): string {
    if ( '' === $id || str_contains( $html, 'cw-first-session' ) ) { return $html; }
    return preg_replace_callback( '~<section\b[^>]*class="[^"]*\bhero\b[^"]*"[^>]*>.*?</section>~is', static function ( $section ) use ( $id ) {
        // Only move the existing calendar if it is the last child of the hero grid.
        if ( ! preg_match( '~(<div\b[^>]*\bid="formular"[^>]*>.*?</div>)(\s*</div>\s*</section>)$~is', $section[0], $m )
             || ! str_contains( $m[1], 'calendly.com/' ) ) { return $section[0]; }
        $intro = cwbridge_portrait( $id, 'Christoph Wimmersberger stellt sein Bewegungscoaching vor' );
        $hero = substr( $section[0], 0, -strlen( $m[0] ) ) . $intro . $m[2];
        $booking = '<section class="cw-first-session" aria-labelledby="cw-first-title"><div class="wrap">'
            . '<div><h2 id="cw-first-title">Deine kostenlose Erstanalyse</h2>'
            . '<p>Was fällt dir im Alltag gerade schwer? In deinem ersten Gratis-Coaching nehmen wir uns 30 Minuten Zeit für deine Fragen. Wir besprechen erste Übungen und schauen gemeinsam, ob und wie ich dir helfen kann.</p>'
            . '<p>Du bekommst eine ehrliche Einschätzung und eine erste Idee, was du selbst ausprobieren kannst. Kein Verkaufsgespräch.</p>'
            . '<a class="btn" href="#formular">Zur Gratis-Erstanalyse</a></div>' . $m[1] . '</div></section>';
        return $hero . $booking;
    }, $html, 1 ) ?? $html;
}

function cwbridge_references( string $html, bool $home ): string {
    if ( str_contains( $html, 'id="transformationen"' ) ) { return $html; }
    $jana = cwbridge_youtube_id( cwbridge_opt( 'jana', '' ) );
    $first = $jana && 'jALDZ5a3l7Y' !== $jana
        ? cwbridge_portrait( $jana, 'Jana über ihr Coaching mit Christoph' )
        : '<div class="cw-portrait">' . cwbridge_iframe( plugins_url( 'assets/video/jana-1.html', __FILE__ ), 'Jana über ihr Coaching mit Christoph' ) . '</div>';
    $videos = $first . cwbridge_portrait( 'jALDZ5a3l7Y', 'Daniela über ihr Coaching mit Christoph' );
    $insert = '<div id="transformationen" class="cw-references">' . $videos . '</div>';
    $html = preg_replace_callback( '~<section\b[^>]*\bid="erfahrungen"[^>]*>.*?</section>~is', static function ( $m ) use ( $insert ) {
        return preg_replace( '~(<div\b[^>]*class="[^"]*\bslider\b[^"]*")~i', $insert . '$1', $m[0], 1 ) ?? $m[0];
    }, $html, 1 ) ?? $html;
    if ( ! str_contains( $html, 'id="transformationen"' ) ) { return $html; }
    if ( ! $home ) {
        // Remove the previous standalone Daniela section only when it has no other content.
        return preg_replace_callback( '~<section\b[^>]*class="[^"]*daniela-video[^"]*"[^>]*>.*?</section>~is', static function ( $m ) {
            return str_contains( $m[0], '/embed/jALDZ5a3l7Y' ) && 1 === substr_count( $m[0], '<iframe' )
                && '' === trim( wp_strip_all_tags( $m[0] ) ) && ! str_contains( $m[0], '<img' ) ? '' : $m[0];
        }, $html, 1 ) ?? $html;
    }
    return preg_replace( '~(<section\b[^>]*id="erfahrungen"[^>]*>.*?</section>)(\s*<section\b[^>]*id="biomechanik"[^>]*>.*?</section>)(\s*<section\b[^>]*id="praxis"[^>]*>.*?</section>)~is', '$1$3$2', $html, 1 ) ?? $html;
}

function cwbridge_page_layout( string $html ): string {
    $home = is_front_page();
    if ( $home ) {
        $html = str_replace( '<strong>Verstehe deinen Körper und bewege dich wieder frei</strong>',
            '<strong>Training bei Rücken-, Hüft- und Knieschmerzen</strong>', $html );
        $html = cwbridge_intro_layout( $html, cwbridge_youtube_id( cwbridge_opt( 'intro', 'https://youtu.be/3sDSaSWV8Ic' ) ) );
    }
    if ( $home || is_page( 'ueber-mich' ) ) { $html = cwbridge_references( $html, $home ); }
    return $html;
}

/** Label basic editorial tables from their actual column headings, without duplicating text for screen readers. */
function cwbridge_tables( string $html ): string {
    if ( ! str_contains( $html, '<table' ) ) { return $html; }
    return preg_replace_callback( '~<table\b[^>]*>.*?</table>~is', static function ( $table ) {
        $raw = $table[0];
        if ( str_contains( $raw, 'cw-responsive' ) || preg_match( '~\b(?:rowspan|colspan)\s*=~i', $raw )
            || ! preg_match( '~<thead\b[^>]*>(.*?)</thead>~is', $raw, $head )
            || ! preg_match_all( '~<th\b[^>]*>(.*?)</th>~is', $head[1], $titles ) ) { return $raw; }
        $labels = array_map( static fn( $v ) => trim( html_entity_decode( wp_strip_all_tags( $v ), ENT_QUOTES | ENT_HTML5, 'UTF-8' ) ), $titles[1] );
        $tags = new WP_HTML_Tag_Processor( $raw );
        $header = true;
        $col = 0;
        while ( $tags->next_tag() ) {
            $tag = $tags->get_tag();
            if ( 'TABLE' === $tag ) { $tags->add_class( 'cw-responsive' ); }
            if ( 'TBODY' === $tag ) { $header = false; }
            if ( 'TR' === $tag ) { $col = 0; }
            if ( 'TH' !== $tag && 'TD' !== $tag ) { continue; }
            if ( ! isset( $labels[$col] ) ) { return $raw; }
            if ( 'TH' === $tag ) {
                $tags->set_attribute( 'scope', $header ? 'col' : 'row' );
            } elseif ( ! $header && $labels[$col] ) {
                $tags->set_attribute( 'data-cw-heading', $labels[$col] );
            }
            $col++;
        }
        return $tags->get_updated_html();
    }, $html ) ?? $html;
}

function cwbridge_accessible_tabs( string $html ): string {
    if ( ! str_contains( $html, 'role="tab"' ) ) { return $html; }
    $tags = new WP_HTML_Tag_Processor( $html );
    while ( $tags->next_tag() ) {
        if ( $tags->has_class( 'tl' ) ) {
            $tags->set_attribute( 'role', 'tablist' );
            $tags->set_attribute( 'aria-label', 'Coaching-Angebote' );
            $tags->set_attribute( 'aria-orientation', 'vertical' );
        } elseif ( $tags->has_class( 'tb' ) && 'tab' === $tags->get_attribute( 'role' ) ) {
            $tags->set_attribute( 'id', 'cw-tab-' . $tags->get_attribute( 'aria-controls' ) );
            $tags->set_attribute( 'tabindex', 'true' === $tags->get_attribute( 'aria-selected' ) ? '0' : '-1' );
        } elseif ( $tags->has_class( 'tp' ) && $tags->get_attribute( 'id' ) ) {
            $tags->set_attribute( 'role', 'tabpanel' );
            $tags->set_attribute( 'aria-labelledby', 'cw-tab-' . $tags->get_attribute( 'id' ) );
        }
    }
    return $tags->get_updated_html();
}
