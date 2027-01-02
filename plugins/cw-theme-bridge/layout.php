<?php
/** Respect the theme's grid, flex gaps and typography in imported block layouts. */
defined( 'ABSPATH' ) || exit;

function cwbridge_theme_groups( string $content ): string {
    if ( ! str_contains( $content, 'is-layout-flow' ) ) {
        return $content;
    }
    $tags = new WP_HTML_Tag_Processor( $content );
    while ( $tags->next_tag( [ 'class_name' => 'wp-block-group' ] ) ) {
        if ( ! $tags->has_class( 'is-layout-flow' ) ) {
            continue;
        }
        // Keep plain editor groups, author-set gaps & WP's own layout variants.
        $classes = preg_split( '/\s+/', trim( (string) $tags->get_attribute( 'class' ) ) );
        if ( preg_grep( '/^wp-container-/', $classes )
            || str_contains( (string) $tags->get_attribute( 'style' ), 'block-gap' ) ) {
            continue;
        }
        $custom = preg_grep( '/^(?:wp-|is-|has-|align|size-)/', $classes, PREG_GREP_INVERT );
        if ( ! $custom ) {
            continue;
        }
        // Do not reset margins globally. Only opt theme components out of the
        // automatic flow layout. Keep the actual block and theme classes intact.
        $tags->remove_class( 'is-layout-flow' );
        $tags->remove_class( 'wp-block-group-is-layout-flow' );
    }
    return $tags->get_updated_html();
}
