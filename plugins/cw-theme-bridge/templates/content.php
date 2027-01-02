<?php
/** Render the original site's header/footer while using native Gutenberg post_content. */
defined( 'ABSPATH' ) || exit;
cwbridge_header();
$id = cwbridge_target();
$record = get_post( $id );
$original_attrs = (array) get_post_meta( $id, '_cwdi_main_attrs', true );
// sanitize_html_class strips spaces; preserve each valid class separately.
$classes = isset( $original_attrs['class'] ) ? implode( ' ', array_map( 'sanitize_html_class', preg_split( '/\s+/', trim( $original_attrs['class'] ) ) ) ) : '';
$main_id = ! empty( $original_attrs['id'] ) ? sanitize_html_class( $original_attrs['id'] ) : 'top';
cwbridge_breadcrumbs();
echo '<main id="' . esc_attr( $main_id ) . '" class="' . esc_attr( $classes ) . ' cwbridge-native">';
if ( $record ) {
    if ( 'builder' === get_post_meta( $id, '_elementor_edit_mode', true ) && class_exists( '\Elementor\Plugin' ) ) {
        echo \Elementor\Plugin::instance()->frontend->get_builder_content_for_display( $id ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
    } else {
        // wp:group / wp:heading / wp:paragraph / wp:image are native editable Gutenberg blocks.
        echo cwbridge_theme_groups( apply_filters( 'the_content', $record->post_content ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
    }
}
echo '</main>';
cwbridge_footer();
