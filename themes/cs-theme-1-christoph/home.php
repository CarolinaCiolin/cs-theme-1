<?php
/**
 * Listagem do blog baseada na prévia aprovada.
 *
 * @package CS_Theme_1_Christoph
 */
get_header();
echo cs_theme_1_christoph_static_main( 'blog' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Approved local markup.
get_footer();
