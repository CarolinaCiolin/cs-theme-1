<?php
/**
 * Artigos aprovados renderizados a partir do conteúdo local empacotado.
 *
 * @package CS_Theme_1_Christoph
 */
$document = cs_theme_1_christoph_current_document();
get_header();
if ( $document ) {
	echo cs_theme_1_christoph_static_main( $document ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Approved local markup.
} else {
	get_template_part( 'single', 'fallback' );
}
get_footer();
