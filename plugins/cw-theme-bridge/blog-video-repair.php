<?php
/**
 * Opt-in, idempotent restoration of six video embeds lost during the original Gutenberg import.
 * Only the legacy admin tool writes data (capability + nonce). The automatic
 * fallback below is display-only and does not depend on running that tool.
 */
defined( 'ABSPATH' ) || exit;

function cwbridge_video_repair_specs() {
    return array(
        'biomechanik-uebungen' => array(
            array('v0Z8qFdTTeu3mtEUh5EEAw','Warum diese Übungen? Schwerkraft und Stabilität','Die Reihenfolge bleibt deshalb gleich', 'paragraph', 'zoom'),
            array('9JDrs4nrSZ6EP7BNWv-L6g','1. Rumpfspannung mit Atmung in Rückenlage','Die Hände helfen dabei zu spüren, was sich verändert.', 'paragraph', 'zoom'),
            array('_ETkdbNqTd-v4FGVWr2BWw','2. Beine vorschieben mit stabilem Unterbauch','ohne den Bauch nach oben herauszudrücken.', 'paragraph', 'zoom'),
            array('HHj8BdpdTL-OuhUtPFjVuA','3. Brustwirbelsäule aufrichten in Bauchlage','während sich der Oberkörper leicht anhebt und nach vorne verlängert.', 'paragraph', 'zoom'),
        ),
        'ganzheitliche-bewegungsanalyse-sinnvoll' => array(
            array('aXwj0AwBIW8','Adrian: Eingeschränkte Hüftstreckung','Adrian: Eingeschränkte Hüftstreckung','heading','youtube'),
            array('3Q9x8V98kus','Maria: Zusammenhänge zwischen mehreren Schmerzstellen','Maria: Zusammenhänge zwischen mehreren Schmerzstellen','heading','youtube'),
        ),
    );
}
function cwbridge_video_repair_block( $id, $title, $provider ) {
    $url = 'zoom' === $provider ? 'https://zoom.us/clips/embed/' . $id : 'https://www.youtube.com/embed/' . $id;
    $html = '<div class="cw-blog-video"><iframe src="' . esc_url( $url ) . '" title="' . esc_attr( $title ) . '" loading="lazy" allow="picture-in-picture; fullscreen" allowfullscreen referrerpolicy="strict-origin-when-cross-origin"></iframe></div>';
    return "\n<!-- wp:html -->\n" . $html . "\n<!-- /wp:html -->\n";
}
/** Find exactly one existing native paragraph or heading and append after its Gutenberg closing comment. */
function cwbridge_video_repair_insert( $content, $needle, $block, $type ) {
    $position = strpos( $content, $needle );
    if ( false === $position ) { return false; }
    $tag = 'heading' === $type ? 'h3' : 'p';
    $open = strripos( substr( $content, 0, $position ), '<' . $tag );
    if ( false === $open || $position - $open > 1500 ) { return false; }
    $close_tag = strpos( $content, '</' . $tag . '>', $position );
    if ( false === $close_tag || $close_tag - $position > 2000 ) { return false; }
    $close = '<!-- /wp:' . $type . ' -->';
    $end = strpos( $content, $close, $close_tag );
    if ( false === $end || $end - $close_tag > 350 ) { return false; }
    $end += strlen( $close );
    return substr( $content, 0, $end ) . $block . substr( $content, $end );
}
function cwbridge_video_repair_plan( $post, $apply = false ) {
    $source = (string) $post->post_content;
    $content = $source;
    $added = array(); $present = array(); $missing_anchor = array();
    $specs = cwbridge_video_repair_specs()[ $post->post_name ] ?? array();
    foreach ( $specs as $spec ) {
        list( $id, $title, $needle, $type, $provider ) = $spec;
        if ( str_contains( $content, '/embed/' . $id ) ) { $present[] = $title; continue; }
        $next = cwbridge_video_repair_insert( $content, $needle, cwbridge_video_repair_block( $id, $title, $provider ), $type );
        if ( false === $next ) { $missing_anchor[] = $title; continue; }
        $content = $next; $added[] = $title;
    }
    $status = 'unverändert';
    if ( $apply && $content !== $source ) {
        $result = wp_update_post( array( 'ID' => $post->ID, 'post_content' => wp_slash( $content ) ), true );
        $status = is_wp_error( $result ) ? 'Fehler: ' . $result->get_error_message() : 'gespeichert';
    }
    return array( 'added' => $added, 'present' => $present, 'missing' => $missing_anchor, 'status' => $status );
}
add_action( 'admin_menu', static function() {
    add_management_page( 'CW Blogvideos', 'CW Blogvideos', 'manage_options', 'cw-blogvideos', 'cwbridge_video_repair_admin' );
} );
function cwbridge_video_repair_admin() {
    if ( ! current_user_can( 'manage_options' ) ) { wp_die( 'Keine Berechtigung.' ); }
    $apply = 'POST' === ( $_SERVER['REQUEST_METHOD'] ?? '' ) && isset( $_POST['cw_video_repair'] );
    if ( $apply ) { check_admin_referer( 'cw_video_repair', 'cw_video_repair_nonce' ); }
    echo '<div class="wrap"><h1>CW Blogvideos reparieren</h1><p>Ergänzt nur fehlende Video-Blöcke in den zwei vorhandenen Beiträgen. Keine Veröffentlichung, keine Änderung von Titeln, Permalinks oder anderen Seiten. Sicherung/Revision vor dem Speichern über WordPress.</p>';
    foreach ( cwbridge_video_repair_specs() as $slug => $specs ) {
        $post = get_page_by_path( $slug, OBJECT, 'post' );
        echo '<h2>' . esc_html( $slug ) . '</h2>';
        if ( ! $post ) { echo '<p>Beitrag nicht gefunden; übersprungen.</p>'; continue; }
        $plan = cwbridge_video_repair_plan( $post, $apply );
        echo '<p>Fehlende Videos ' . esc_html( implode( ', ', $plan['added'] ) ?: 'keine' ) . ' · Bereits vorhanden: ' . esc_html( (string) count( $plan['present'] ) ) . ' · Nicht eindeutig zuordenbar: ' . esc_html( implode( ', ', $plan['missing'] ) ?: 'keine' ) . ' · ' . esc_html( $plan['status'] ) . '</p>';
    }
    if ( ! $apply ) {
        echo '<form method="post">';
        wp_nonce_field( 'cw_video_repair', 'cw_video_repair_nonce' );
        echo '<p><button class="button button-primary" type="submit" name="cw_video_repair" value="1">Nur fehlende Videos ergänzen</button></p></form>';
    }
    echo '</div>';
}

/**
 * Automatic front-end fallback for the two published articles. No database writes.
 * Match the edited paragraph, not a Gutenberg closing comment or a table of contents.
 */
function cwbridge_article_videos( $html, $slug ) {
    $specs = cwbridge_video_repair_specs()[ $slug ] ?? [];
    if ( ! $specs ) { return $html; }
    return preg_replace_callback( '~<main\b[^>]*>.*?</main>~is', static function ( $main ) use ( $specs ) {
        $body = $main[0];
        foreach ( $specs as [ $id, $title, $needle, $type, $provider ] ) {
            if ( str_contains( $body, '/embed/' . $id ) ) { continue; }
            $tag = 'heading' === $type ? 'h[2-4]' : 'p';
            $added = false;
            $body = preg_replace_callback( '~<(' . $tag . ')\b[^>]*>.*?</\1>~is', static function ( $element ) use ( &$added, $id, $title, $needle, $provider ) {
                $text = html_entity_decode( wp_strip_all_tags( $element[0] ), ENT_QUOTES | ENT_HTML5, 'UTF-8' );
                $text = preg_replace( '/[\s\p{Z}]+/u', ' ', $text );
                if ( $added || ! str_contains( $text, $needle ) ) { return $element[0]; }
                $added = true;
                return $element[0] . cwbridge_video_repair_block( $id, $title, $provider );
            }, $body ) ?? $body;
        }
        return $body;
    }, $html, 1 ) ?? $html;
}
