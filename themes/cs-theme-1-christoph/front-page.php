<?php
/**
 * Homepage aprovada em HTML, renderizada como página inicial WordPress.
 *
 * @package CS_Theme_1_Christoph
 */
get_header();
echo cs_theme_1_christoph_static_main( 'homepage' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Approved local markup.
get_footer();
