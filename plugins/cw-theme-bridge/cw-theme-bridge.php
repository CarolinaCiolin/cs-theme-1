<?php
/**
 * Plugin Name: CW Theme Bridge – Gutenberg, Navigation und DACH-Schema
 * Description: Ergänzt das unveränderte Christoph-Child-Theme um echte Gutenberg-Ausgabe, editierbare Menüs, Footer-Korrekturen und JSON-LD. Entfernt keine Originalassets.
 * Version: 1.9.3
 * Requires at least: 6.6
 * Requires PHP: 8.1
 */
defined( 'ABSPATH' ) || exit;

define( 'CWBRIDGE_PATH', plugin_dir_path( __FILE__ ) );

function cwbridge_opt( $key, $default ) { return (string) get_theme_mod( 'cwbridge_' . $key, $default ); }
add_action( 'customize_register', function ( $customizer ) {
    $customizer->add_section( 'cwbridge_contact', array( 'title' => 'CW – Kontakt, Standorte und Footer', 'priority' => 80 ) );
    $settings = array(
        'phone' => array( 'Telefon', '+43 670 4077386', 'text' ),
        'email' => array( 'E-Mail', 'biomechanik.wimmersberger@gmail.com', 'email' ),
        'calendly' => array( 'Calendly-Buchung', 'https://calendly.com/biomechanik-wimmersberger/30min', 'url' ),
        'instagram' => array( 'Instagram-Profil', 'https://www.instagram.com/christoph.wimmersberger?dmpr=Njl4b2t3ZTBpdGd0', 'url' ),
        'training' => array( 'Trainingsstandort', 'Wiener Straße 4, 5202 Neumarkt am Wallersee, Österreich', 'text' ),
        'office' => array( 'Geschäftsanschrift', 'Gesslingen 34, 4890 Weißenkirchen im Attergau, Österreich', 'text' ),
    );
    foreach ( $settings as $key => $value ) {
        $sanitize = 'url' === $value[2] ? 'esc_url_raw' : ( 'email' === $value[2] ? 'sanitize_email' : 'sanitize_text_field' );
        $customizer->add_setting( 'cwbridge_' . $key, array( 'default' => $value[1], 'sanitize_callback' => $sanitize, 'transport' => 'refresh' ) );
        $customizer->add_control( 'cwbridge_' . $key, array( 'section' => 'cwbridge_contact', 'label' => $value[0], 'type' => $value[2] ) );
    }
} );
add_action( 'admin_notices', function () {
    if ( ! current_user_can( 'manage_options' ) ) { return; }
    if ( ! cwbridge_supported_theme() ) {
        echo '<div class="notice notice-warning"><p>CW Theme Bridge ist nur für das bestehende Child-Theme <code>cs-theme-1-christoph</code> vorgesehen. Es verändert bei anderen Themes nichts.</p></div>';
    }
} );

function cwbridge_supported_theme() {
    return 'cs-theme-1-christoph' === get_stylesheet() && function_exists( 'cs_theme_1_christoph_static_shell' );
}
function cwbridge_target() {
    if ( ! cwbridge_supported_theme() || is_admin() || is_feed() || is_404() ) { return 0; }
    if ( is_home() ) { return (int) get_option( 'page_for_posts' ); }
    if ( is_front_page() ) { return (int) get_option( 'page_on_front' ); }
    if ( is_singular( array( 'page', 'post' ) ) ) { return get_queried_object_id(); }
    return 0;
}
function cwbridge_renders_native() {
    $id = cwbridge_target();
    if ( ! $id ) { return false; }
    if ( '' !== trim( (string) get_post_field( 'post_content', $id ) ) ) { return true; }
    return 'builder' === get_post_meta( $id, '_elementor_edit_mode', true )
        && '' !== trim( (string) get_post_meta( $id, '_elementor_data', true ) );
}
add_filter( 'template_include', function ( $template ) {
    return cwbridge_renders_native() ? CWBRIDGE_PATH . 'templates/content.php' : $template;
}, 90 );
add_action( 'after_setup_theme', function () {
    if ( ! cwbridge_supported_theme() ) { return; }
    register_nav_menus( array(
        'cw_primary' => 'CW – Hauptnavigation',
        'cw_footer' => 'CW – Footer-Navigation',
    ) );
} , 30 );
add_action( 'wp_enqueue_scripts', function () {
    if ( ! cwbridge_supported_theme() ) { return; }
    // Third-party Calendly JS was loaded globally by the static child theme.
    // Calendly booking is restored as an on-page, opt-in iframe.
    wp_dequeue_script( 'cs-approved-calendly' );
    wp_deregister_script( 'cs-approved-calendly' );
    wp_enqueue_style( 'cwbridge', plugins_url( 'assets/bridge.css', __FILE__ ), array(), '1.9.3' );
    wp_enqueue_script( 'cwbridge-booking', plugins_url( 'assets/bridge.js', __FILE__ ), array(), '1.9.3', true );
}, 999 );

function cwbridge_menu( $location, $class ) {
    if ( ! has_nav_menu( $location ) ) { return ''; }
    return wp_nav_menu( array( 'theme_location' => $location, 'menu_class' => $class, 'container' => false, 'fallback_cb' => false, 'echo' => false ) );
}
function cwbridge_header() {
    ob_start(); get_header(); $html = ob_get_clean();
    if ( cwbridge_supported_theme() && has_nav_menu( 'cw_primary' ) ) {
        $menu = cwbridge_menu( 'cw_primary', 'cw-menu-list' );
        // Keep the approved mobile menu container and CTA; replace only the list.
        $html = preg_replace( '~(<nav\b[^>]*\bid=["\']mobile-menu["\'][^>]*>\s*)<ul\b[^>]*>.*?</ul>~is', '$1' . $menu, $html, 1 );
    }
    echo $html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- WP header plus trusted WP menu.
}
/**
 * Static pages still use the original child-theme templates, which invoke
 * get_footer() directly instead of cwbridge_footer(). Patch only their legal
 * placeholder in the final HTML; never replace the whole footer or theme.
 * This output buffer is limited to the supported theme and HTML front end.
 */
/**
 * Correct Instagram in every rendered footer, including static fallback pages.
 * Do not rely on the native-template-only cwbridge_footer() function.
 */
function cwbridge_fix_instagram_footer( $html ) {
    if ( false === strpos( $html, 'site-footer-social' ) ) { return $html; }
    $url = 'https://www.instagram.com/christoph.wimmersberger?dmpr=Njl4b2t3ZTBpdGd0';
    return preg_replace_callback(
        '~<a\b(?=[^>]*\bclass=["\'][^"\']*\bsite-footer-social\b[^"\']*["\'])[^>]*>.*?</a>~is',
        static function ( $m ) use ( $url ) {
            $anchor = preg_replace( '~\bhref\s*=\s*(["\']).*?\1~is', 'href="' . esc_url( $url ) . '"', $m[0], 1 );
            // Preserve icon and structure; set all visible profile labels consistently.
            $anchor = preg_replace( '~(<span\b[^>]*>)(?:@c_wimmersberger_<wbr>biomechanics|@christoph\.wimmersberger)(</span>)~is', '$1@christoph.wimmersberger$2', $anchor );
            return $anchor;
        },
        $html,
        1
    );
}
/** Keep the theme's copyright and add exactly one design attribution beside it. */
function cwbridge_design_credit( $html ) {
    return preg_replace_callback(
        '~(<div\b[^>]*\bclass=["\x27]site-footer-bottom["\x27][^>]*>)(.*?)(</div>)~is',
        static function ( $row ) {
            if ( ! str_contains( $row[2], 'Christoph Wimmersberger' ) ) { return $row[0]; }
            $credit = '<span class="cw-design-credit">designed by <a href="https://christianscharbertseo.de/">christianscharbertseo.de</a></span>';
            if ( str_contains( $row[2], 'cw-design-credit' ) ) { return $row[0]; }
            $copyright = preg_replace( '~<a\b[^>]*class=["\x27]site-footer-credit["\x27][^>]*>.*?</a>~is', '', $row[2] );
            return $row[1] . rtrim( $copyright ) . ' ' . $credit . $row[3];
        },
        $html,
        1
    ) ?? $html;
}

function cwbridge_replace_legal_placeholder( $html ) {
    $html = cwbridge_design_credit( $html );
    $html = cwbridge_fix_instagram_footer( $html );
    if ( false === strpos( $html, 'site-footer-legal' ) ) { return $html; }
    $replacement = '<div class="site-footer-legal"><a href="' . esc_url( home_url( '/impressum/' ) ) . '">Impressum</a> <a href="' . esc_url( home_url( '/datenschutz/' ) ) . '">Datenschutz</a></div>';
    return preg_replace( '~<div\b[^>]*\bclass=["\'][^"\']*\bsite-footer-legal\b[^"\']*["\'][^>]*>.*?</div>~is', $replacement, $html, 1 );
}
add_action( 'template_redirect', function () {
    if ( ! cwbridge_supported_theme() || cwbridge_renders_native() || is_admin() || is_feed() || is_404() || wp_doing_ajax() ) { return; }
    ob_start( 'cwbridge_replace_legal_placeholder' );
}, 0 );

function cwbridge_footer() {
    ob_start(); get_footer(); $html = ob_get_clean();
    if ( ! cwbridge_supported_theme() ) { echo $html; return; }
    $html = cwbridge_fix_instagram_footer( $html );
    $email = cwbridge_opt( 'email', 'biomechanik.wimmersberger@gmail.com' );
    $phone = cwbridge_opt( 'phone', '+43 670 4077386' );
    $phone_href = preg_replace( '/[^+0-9]/', '', $phone );
    $html = str_replace( 'mailto:biomechanik.wimmersberger@gmail.com', 'mailto:' . esc_attr( $email ), $html );
    $html = str_replace( '>biomechanik.wimmersberger@gmail.com<', '>' . esc_html( $email ) . '<', $html );
    $html = str_replace( 'tel:+436704077386', 'tel:' . esc_attr( $phone_href ), $html );
    $html = str_replace( '>+43 670 40 77 386<', '>' . esc_html( $phone ) . '<', $html );
    $html = str_replace( 'Wiener Straße 4<br>5202 Neumarkt am Wallersee', esc_html( cwbridge_opt( 'training', 'Wiener Straße 4, 5202 Neumarkt am Wallersee, Österreich' ) ), $html );
    $html = cwbridge_replace_legal_placeholder( $html );
    if ( has_nav_menu( 'cw_footer' ) ) {
        $menu = cwbridge_menu( 'cw_footer', 'site-footer-links' );
        $html = preg_replace( '~<nav\b[^>]*aria-label="Footer-Navigation"[^>]*>.*?</nav>~is', '<nav aria-label="Footer-Navigation">' . $menu . '</nav>', $html, 1 );
    }
    // Preserve all original footer structure and classes.
    $html = preg_replace( '~©\s*2026\s*Christoph Wimmersberger~', '© ' . esc_html( wp_date( 'Y' ) ) . ' Christoph Wimmersberger. Alle Rechte vorbehalten.', $html, 1 );
    echo $html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- approved shell plus escaped link URLs.
}
function cwbridge_crumb_items() {
    $items = array( array( 'name' => 'Startseite', 'url' => home_url( '/' ) ) );
    if ( is_front_page() ) { return array(); }
    if ( is_singular( 'post' ) ) { $items[] = array( 'name' => 'Blog', 'url' => home_url( '/blog/' ) ); }
    $id = cwbridge_target();
    $items[] = array( 'name' => is_home() ? 'Blog' : get_the_title( $id ), 'url' => is_home() ? home_url( '/blog/' ) : get_permalink( $id ) );
    return $items;
}
function cwbridge_breadcrumbs() {
    $items = cwbridge_crumb_items(); if ( count( $items ) < 2 ) { return; }
    echo '<nav class="cwbridge-crumbs wrap" aria-label="Brotkrumennavigation">';
    foreach ( $items as $index => $item ) {
        if ( $index ) { echo '<span aria-hidden="true"> › </span>'; }
        if ( $index === count( $items ) - 1 ) { echo '<span aria-current="page">' . esc_html( $item['name'] ) . '</span>'; }
        else { echo '<a href="' . esc_url( $item['url'] ) . '">' . esc_html( $item['name'] ) . '</a>'; }
    }
    echo '</nav>';
}
require_once __DIR__ . '/schema.php';



/** The approved preview script moves carousel cards, but also re-enables iframes
 * without consulting Complianz. Serve the versioned local interface with independent
 * slider controls. No dynamic PHP endpoint is needed for the UI. */
add_action( 'wp_enqueue_scripts', static function() {
    if ( ! cwbridge_supported_theme() ) { return; }
    $handle = 'cs-approved-preview';
    if ( ! wp_script_is( $handle, 'enqueued' ) && ! cwbridge_renders_native() ) { return; }
    wp_dequeue_script( $handle );
    wp_deregister_script( $handle );
    wp_enqueue_script( $handle, plugins_url( 'assets/cw-interface.js', __FILE__ ), array(), '1.9.3', true );
}, 1000 );

/**
 * Convert legacy custom click gates to ordinary third-party iframes before the
 * native Complianz output filter. Only Complianz supplies consent state.
 */
function cwbridge_consented_src( $raw, $provider ) {
    $url = html_entity_decode( (string) $raw, ENT_QUOTES, 'UTF-8' );
    $parts = wp_parse_url( $url );
    if ( ! is_array( $parts ) || 'https' !== ( $parts['scheme'] ?? '' ) ) { return ''; }
    $host = strtolower( $parts['host'] ?? '' );
    if ( 'calendly' === $provider && 'calendly.com' === $host ) {
        $url = add_query_arg( 'hide_gdpr_banner', '1', $url );
        return $url; // escape exactly once when rendering the iframe
    }
    if ( 'youtube' === $provider && in_array( $host, array( 'youtube.com', 'www.youtube.com', 'youtube-nocookie.com', 'www.youtube-nocookie.com' ), true ) && preg_match( '~^/embed/[a-zA-Z0-9_-]{6,20}/?$~', $parts['path'] ?? '' ) ) {
        return 'https://www.youtube.com' . $parts['path'];
    }
    return '';
}
function cwbridge_iframe( $url, $title, $extra_class = '' ) {
    return '<iframe class="' . esc_attr( trim( 'cw-consent-embed ' . $extra_class ) ) . '" src="' . esc_url( $url ) . '" title="' . esc_attr( $title ) . '" loading="lazy" allow="encrypted-media; picture-in-picture; fullscreen" allowfullscreen referrerpolicy="strict-origin-when-cross-origin"></iframe>';
}
function cwbridge_normalize_embeds( $html ) {
    if ( false === stripos( $html, 'calendly' ) && false === stripos( $html, 'cw-click-embed' ) && false === stripos( $html, 'youtube.com/embed' ) ) { return $html; }
    // Legacy user-imported custom YouTube video-gate markup.
    $html = preg_replace_callback( '~<div\b[^>]*class=["\'][^"\']*cw-embed-gate-wrap[^"\']*["\'][^>]*>(?:(?!</div>).)*?</div>~is', static function ( $m ) {
        if ( ! preg_match( '~\bdata-src=["\']([^"\']+)["\']~i', $m[0], $attr ) ) { return $m[0]; }
        $url = cwbridge_consented_src( $attr[1], 'youtube' );
        if ( ! $url ) { return $m[0]; }
        $title = 'YouTube-Video';
        if ( preg_match( '~\bdata-title=["\']([^"\']+)["\']~i', $m[0], $t ) ) { $title = html_entity_decode( $t[1], ENT_QUOTES, 'UTF-8' ); }
        return '<div class="cw-consent-video">' . cwbridge_iframe( $url, $title ) . '</div>';
    }, $html );
    // Make static carousel data-src visible to Complianz as a real iframe src.
    $html = preg_replace_callback( '~<iframe\b[^>]*data-src="(https://(?:www\.)?youtube\.com/embed/[a-zA-Z0-9_-]+)"[^>]*>~is', static function ($m) {
        $url = cwbridge_consented_src( $m[1], 'youtube' );
        return $url ? str_replace( 'data-src="' . $m[1] . '"', 'src="' . esc_url( $url ) . '"', $m[0] ) : $m[0];
    }, $html );
    // WordPress core/group conversion drops data-url from the original widget.
    // Replace both the original widget and the now-empty Gutenberg group with
    // exactly the same embedded booking iframe as in the homepage hero.
    $html = preg_replace_callback(
        '~<div\b(?=[^>]*\bclass=["\'][^"\']*\bcalendly-inline-widget\b[^"\']*["\'])[^>]*>\s*</div>~is',
        static function ( $m ) {
            $url = '';
            if ( preg_match( '~\bdata-url=["\']([^"\']+)["\']~i', $m[0], $v ) ) {
                $url = cwbridge_consented_src( $v[1], 'calendly' );
            }
            if ( ! $url ) {
                $url = cwbridge_consented_src( 'https://calendly.com/biomechanik-wimmersberger/30min?hide_event_type_details=1&background_color=FFFAF5&primary_color=FF6A1A&text_color=17181A', 'calendly' );
            }
            return '<div class="cw-consent-calendar">' . cwbridge_iframe( $url, '30 Minuten Gratis-Coaching buchen', 'cw-consent-calendar-frame' ) . '</div>';
        },
        $html
    );
    // Previous Bridge versions supplied a second custom consent button.
    $html = preg_replace_callback( '~<div\b(?=[^>]*class=["\'][^"\']*cw-calendly-gate)(?=[^>]*\bdata-cw-url=)[^>]*>(?:(?!</div>).)*?</div>~is', static function ( $m ) {
        preg_match( '~\bdata-cw-url=["\']([^"\']+)["\']~i', $m[0], $v );
        $url = cwbridge_consented_src( $v[1] ?? '', 'calendly' );
        return $url ? '<div class="cw-consent-calendar">' . cwbridge_iframe( $url, '30 Minuten Gratis-Coaching buchen', 'cw-consent-calendar-frame' ) . '</div>' : $m[0];
    }, $html );
    // Imported Gutenberg homepage can contain a Calendly external booking link
    // instead of the original bottom calendar. Restore only inside #kontakt.
    $html = preg_replace_callback( '~(<section\b[^>]*\bid=["\']kontakt["\'][^>]*>)(.*?)(</section>)~is', static function ( $m ) {
        $inner = $m[2];
        if ( str_contains( $inner, 'cw-consent-calendar' ) || preg_match( '~<iframe[^>]+calendly\.com~i', $inner ) ) { return $m[0]; }
        $inner = preg_replace_callback( '~<a\b[^>]*href=["\'](https://calendly\.com/[^"\']+)["\'][^>]*>.*?</a>~is', static function ( $a ) {
            $url = cwbridge_consented_src( $a[1], 'calendly' );
            return $url ? '<div class="cw-consent-calendar">' . cwbridge_iframe( $url, '30 Minuten Gratis-Coaching buchen', 'cw-consent-calendar-frame' ) . '</div>' : $a[0];
        }, $inner, 1 );
        return $m[1] . $inner . $m[3];
    }, $html );
    // The top hero can similarly contain a booking link after the import.
    $html = preg_replace_callback( '~(<div\b[^>]*\bid=["\']formular["\'][^>]*>)(.*?)(</div>)~is', static function ( $m ) {
        if ( preg_match( '~<iframe[^>]+calendly\.com~i', $m[2] ) ) { return $m[0]; }
        $inner = preg_replace_callback( '~<a\b[^>]*href=["\'](https://calendly\.com/[^"\']+)["\'][^>]*>.*?</a>~is', static function ( $a ) {
            $url = cwbridge_consented_src( $a[1], 'calendly' );
            return $url ? '<div class="cw-consent-calendar">' . cwbridge_iframe( $url, '30 Minuten Gratis-Coaching buchen', 'cw-consent-calendar-frame' ) . '</div>' : $a[0];
        }, $m[2], 1 );
        return $m[1] . $inner . $m[3];
    }, $html );
    return $html;
}
/**
 * Restore the Google Maps iframe that the original child theme contained.
 * The old import turned it into a plain link. This only touches that single
 * known training-room card, never other editorial Google Maps links.
 * Complianz processes the ordinary frame in the final HTML.
 */
function cwbridge_restore_training_map( $html ) {
    if ( false === strpos( $html, 'location-map-card' ) || false === strpos( $html, 'Trainingsraum auf Google Maps öffnen' ) ) {
        return $html;
    }
    $map_url = 'https://www.google.com/maps?q=' . rawurlencode( 'Wiener Straße 4, 5202 Neumarkt am Wallersee, Österreich' ) . '&output=embed';
    $iframe = '<iframe class="cw-training-map-frame" src="' . esc_url( $map_url ) . '" title="Trainingsraum in Neumarkt am Wallersee – Google Maps" loading="lazy" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>';
    return preg_replace(
        '~<p\b[^>]*>\s*<a\b[^>]*>\s*Trainingsraum auf Google Maps öffnen\s*</a>\s*</p>~iu',
        $iframe,
        $html,
        1
    );
}
// Gutenberg content must be normalized before it reaches any consent processor.
add_filter( 'the_content', static function( $content ) {
    return cwbridge_supported_theme() ? cwbridge_normalize_embeds( $content ) : $content;
}, 5 );
add_filter( 'the_content', static function( $content ) {
    return cwbridge_supported_theme() ? cwbridge_restore_training_map( $content ) : $content;
}, 7 );
// The unimported fallback template does not run the_content; normalize its
// output too. Run before the native Complianz output filter.
add_action( 'template_redirect', static function () {
    if ( ! cwbridge_supported_theme() || is_admin() || is_feed() || is_404() || wp_doing_ajax() ) { return; }
    ob_start( 'cwbridge_render_frontend' );
}, 999 );

/** Update both booking labels in the theme header, including static fallback pages. */
function cwbridge_header_booking_label( string $html ): string {
    return preg_replace_callback(
        '~<header\b[^>]*>.*?</header>~is',
        static function ( $header ) {
            return preg_replace(
                '~(<a\b[^>]*\sclass=["\x27][^"\x27]*\b(?:desktop|menu)-cta\b[^"\x27]*["\x27][^>]*>\s*)(?:Jetzt\s+beraten\s+lassen|Zum\s+Gratis-Coaching)(\s*</a>)~iu',
                '$1Zur Gratis-Erstanalyse$2',
                cwbridge_navigation( $header[0] )
            ) ?? $header[0];
        },
        $html,
        1
    ) ?? $html;
}

/**
 * Direct every former #kontakt CTA to the working hero calendar (#formular).
 * Applies to the child theme's static shell AND imported Gutenberg HTML.
 * Does not change the id on the actual contact section.
 */
function cwbridge_contact_to_hero_links( $html ) {
    $html = cwbridge_header_booking_label( $html );
    if ( false === stripos( $html, '#kontakt' ) ) { return $html; }
    $destination = esc_url( home_url( '/#formular' ) );
    return preg_replace_callback(
        '~(<a\b[^>]*?\bhref\s*=\s*)(["\'])([^"\']*)(\2)~i',
        static function ( $matches ) use ( $destination ) {
            $url = html_entity_decode( $matches[3], ENT_QUOTES, 'UTF-8' );
            // Only contact-anchor links, including absolute/relative homepage URLs.
            if ( ! preg_match( '~#kontakt$~i', $url ) ) { return $matches[0]; }
            // An external URL with this hash must not be modified.
            $parsed = wp_parse_url( $url );
            $host = is_array( $parsed ) ? ( $parsed['host'] ?? '' ) : '';
            $ours = wp_parse_url( home_url( '/' ), PHP_URL_HOST );
            if ( $host && strtolower( $host ) !== strtolower( (string) $ours ) ) { return $matches[0]; }
            return $matches[1] . $matches[2] . $destination . $matches[4];
        },
        $html
    );
}
add_action( 'template_redirect', static function () {
    if ( ! cwbridge_supported_theme() || is_admin() || is_feed() || is_404() || wp_doing_ajax() ) { return; }
    ob_start( 'cwbridge_contact_to_hero_links' );
}, 30 );

require_once __DIR__ . '/layout.php';
require_once __DIR__ . '/presentation.php';
require_once __DIR__ . '/media.php';
require_once __DIR__ . '/blog-video-repair.php';
