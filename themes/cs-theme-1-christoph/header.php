<?php
/**
 * Header baseado na prévia aprovada.
 *
 * @package CS_Theme_1_Christoph
 */
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<?php echo cs_theme_1_christoph_static_shell( 'header' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Approved local markup. ?>
