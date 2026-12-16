<?php
/**
 * Ajustes específicos do site piloto.
 *
 * @package CS_Theme_1_Christoph
 */

defined( 'ABSPATH' ) || exit;

/**
 * Carrega as personalizações após a folha final do tema base.
 */
function cs_theme_1_christoph_assets() {
	wp_enqueue_style(
		'cs-theme-1-christoph',
		get_stylesheet_uri(),
		array( 'cs-theme-1-site' ),
		wp_get_theme()->get( 'Version' )
	);
	wp_enqueue_style(
		'cs-theme-1-christoph-homepage',
		get_stylesheet_directory_uri() . '/assets/css/homepage.css',
		array( 'cs-theme-1-christoph' ),
		wp_get_theme()->get( 'Version' )
	);
}
add_action( 'wp_enqueue_scripts', 'cs_theme_1_christoph_assets', 20 );

/**
 * Carrega a skin da homepage no editor para refletir a largura pública.
 */
function cs_theme_1_christoph_editor_styles() {
	add_editor_style( 'assets/css/homepage.css' );
}
add_action( 'after_setup_theme', 'cs_theme_1_christoph_editor_styles', 20 );

/**
 * Adds the semantic body classes used by the approved static CSS.
 *
 * @param string[] $classes Existing WordPress body classes.
 * @return string[]
 */
function cs_theme_1_christoph_body_classes( $classes ) {
	$document = cs_theme_1_christoph_current_document();

	$classes[] = 'cs-theme-1-christoph';

	if ( 'bewegungsanalyse' === $document ) {
		$classes[] = 'analysis-page';
	}
	if ( 'biomechanisches-training' === $document ) {
		$classes[] = 'analysis-page';
		$classes[] = 'training-page';
	}
	if ( 'schmerzcoaching' === $document ) {
		$classes[] = 'analysis-page';
		$classes[] = 'pain-page';
	}
	if ( 'haltungscoaching' === $document ) {
		$classes[] = 'analysis-page';
		$classes[] = 'posture-page';
	}
	if ( 'ueber-mich' === $document ) {
		$classes[] = 'ueber-page';
	}
	if ( 'blog' === $document || is_singular( 'post' ) ) {
		$classes[] = 'blog-page';
	}

	return array_values( array_unique( $classes ) );
}
add_filter( 'body_class', 'cs_theme_1_christoph_body_classes' );

/**
 * Returns whether the current request uses the approved static preview.
 *
 * The preview is kept as local, installable theme content so that the child
 * theme can reproduce the approved layout without depending on docs/.
 *
 * @return bool
 */
function cs_theme_1_christoph_is_static_preview() {
	return is_front_page() || is_home() || is_page() || is_singular( 'post' );
}

/**
 * Maps WordPress routes to the bundled approved HTML documents.
 *
 * @return array<string, string>
 */
function cs_theme_1_christoph_static_documents() {
	return array(
		'homepage'                         => 'homepage.html',
		'bewegungsanalyse'                 => 'bewegungsanalyse.html',
		'biomechanisches-training'         => 'biomechanisches-training.html',
		'schmerzcoaching'                  => 'schmerzcoaching.html',
		'haltungscoaching'                 => 'haltungscoaching.html',
		'ueber-mich'                       => 'ueber-mich.html',
		'blog'                             => 'blog.html',
		'biomechanik-uebungen'             => 'biomechanik-uebungen.html',
		'ganzheitliche-bewegungsanalyse-sinnvoll' => 'ganzheitliche-bewegungsanalyse-sinnvoll.html',
	);
}

/**
 * Loads one bundled HTML document.
 *
 * @param string $document Document key.
 * @return string
 */
function cs_theme_1_christoph_static_document( $document ) {
	$documents = cs_theme_1_christoph_static_documents();
	if ( ! isset( $documents[ $document ] ) ) {
		return '';
	}

	$file = trailingslashit( get_stylesheet_directory() ) . 'static/' . $documents[ $document ];
	if ( ! is_readable( $file ) ) {
		return '';
	}

	$contents = file_get_contents( $file );
	return false === $contents ? '' : $contents;
}

/**
 * Converts preview-relative URLs into WordPress URLs and local theme assets.
 *
 * @param string $markup Approved HTML fragment.
 * @return string
 */
function cs_theme_1_christoph_rewrite_preview_markup( $markup ) {
	$asset_url = trailingslashit( get_stylesheet_directory_uri() ) . 'assets/static/';
	$markup    = preg_replace( '~(["\'])(?:\.\./)*assets/~', '$1' . $asset_url, $markup );

	$routes = array(
		'#top'                       => home_url( '/#top' ),
		'#kontakt'                   => home_url( '/#kontakt' ),
		'bewegungsanalyse/'          => home_url( '/bewegungsanalyse/' ),
		'biomechanisches-training/'  => home_url( '/biomechanisches-training/' ),
		'schmerzcoaching/'           => home_url( '/schmerzcoaching/' ),
		'haltungscoaching/'          => home_url( '/haltungscoaching/' ),
		'ueber-mich/'                => home_url( '/ueber-mich/' ),
		'blog/'                      => home_url( '/blog/' ),
		'../../index.html#top'       => home_url( '/#top' ),
		'../index.html#top'          => home_url( '/#top' ),
		'index.html#top'             => home_url( '/#top' ),
		'../../index.html#ueber-mich' => home_url( '/ueber-mich/' ),
		'../index.html#ueber-mich'   => home_url( '/ueber-mich/' ),
		'index.html#ueber-mich'      => home_url( '/ueber-mich/' ),
		'../../index.html#kontakt'   => home_url( '/#kontakt' ),
		'../index.html#kontakt'      => home_url( '/#kontakt' ),
		'index.html#kontakt'         => home_url( '/#kontakt' ),
		'../../bewegungsanalyse/'    => home_url( '/bewegungsanalyse/' ),
		'../bewegungsanalyse/'       => home_url( '/bewegungsanalyse/' ),
		'../../biomechanisches-training/' => home_url( '/biomechanisches-training/' ),
		'../biomechanisches-training/'    => home_url( '/biomechanisches-training/' ),
		'../../schmerzcoaching/'     => home_url( '/schmerzcoaching/' ),
		'../schmerzcoaching/'        => home_url( '/schmerzcoaching/' ),
		'../../haltungscoaching/'    => home_url( '/haltungscoaching/' ),
		'../haltungscoaching/'       => home_url( '/haltungscoaching/' ),
		'../../ueber-mich/'          => home_url( '/ueber-mich/' ),
		'../ueber-mich/'             => home_url( '/ueber-mich/' ),
		'../../blog/'                => home_url( '/blog/' ),
		'../blog/'                   => home_url( '/blog/' ),
		'../'                        => home_url( '/blog/' ),
		'../../'                     => home_url( '/' ),
	);

	return strtr( $markup, $routes );
}

/**
 * Extracts the main element from an approved document.
 *
 * @param string $document Document key.
 * @return string
 */
function cs_theme_1_christoph_static_main( $document ) {
	$markup = cs_theme_1_christoph_static_document( $document );
	if ( preg_match( '~<main\b[^>]*>.*?</main>~is', $markup, $matches ) ) {
		return cs_theme_1_christoph_rewrite_preview_markup( $matches[0] );
	}

	return '';
}

/**
 * Extracts a shared header or footer from the homepage document.
 *
 * @param string $element Element name.
 * @return string
 */
function cs_theme_1_christoph_static_shell( $element ) {
	$markup = cs_theme_1_christoph_static_document( 'homepage' );
	$pattern = 'footer' === $element
		? '~<footer\b[^>]*\bclass=["\']site-footer["\'][^>]*>.*?</footer>~is'
		: sprintf( '~<%1$s\b[^>]*>.*?</%1$s>~is', preg_quote( $element, '~' ) );
	if ( preg_match( $pattern, $markup, $matches ) ) {
		return cs_theme_1_christoph_rewrite_preview_markup( $matches[0] );
	}

	return '';
}

/**
 * Returns a cache-busting version for a bundled preview asset.
 *
 * @param string $relative_path Path relative to the child theme directory.
 * @return string
 */
function cs_theme_1_christoph_asset_version( $relative_path ) {
	$file = trailingslashit( get_stylesheet_directory() ) . ltrim( $relative_path, '/' );
	$mtime = file_exists( $file ) ? filemtime( $file ) : false;

	return false === $mtime ? wp_get_theme()->get( 'Version' ) : (string) $mtime;
}

/**
 * Enqueues the exact CSS and JavaScript used by the approved preview.
 */
function cs_theme_1_christoph_static_assets() {
	if ( ! cs_theme_1_christoph_is_static_preview() ) {
		return;
	}

	foreach ( array( 'cs-theme-1', 'cs-theme-1-fonts', 'cs-theme-1-base', 'cs-theme-1-content', 'cs-theme-1-site', 'cs-theme-1-christoph', 'cs-theme-1-christoph-homepage', 'cs-theme-1-navigation', 'global-styles' ) as $handle ) {
		wp_dequeue_style( $handle );
		wp_dequeue_script( $handle );
	}

	$base = trailingslashit( get_stylesheet_directory_uri() ) . 'assets/static/';
	$fonts_relative  = 'assets/static/css/fonts.css';
	$preview_relative = 'assets/static/css/preview.css';
	wp_enqueue_style( 'cs-approved-fonts', $base . 'css/fonts.css', array(), cs_theme_1_christoph_asset_version( $fonts_relative ) );
	wp_enqueue_style( 'cs-approved-preview', $base . 'css/preview.css', array( 'cs-approved-fonts' ), cs_theme_1_christoph_asset_version( $preview_relative ) );

	$document = cs_theme_1_christoph_current_document();

	if ( 'blog' === $document || is_singular( 'post' ) ) {
		wp_enqueue_style( 'cs-approved-blog', $base . 'css/blog.css', array( 'cs-approved-preview' ), cs_theme_1_christoph_asset_version( 'assets/static/css/blog.css' ) );
	}

	if ( 'ueber-mich' === $document ) {
		wp_enqueue_style( 'cs-approved-about', $base . 'css/ueber-mich.css', array( 'cs-approved-preview' ), cs_theme_1_christoph_asset_version( 'assets/static/css/ueber-mich.css' ) );
	}

	$shared_service_handle = 'cs-approved-bewegungsanalyse';
	$service_css = array(
		'bewegungsanalyse'         => array( 'assets/static/css/bewegungsanalyse.css', array( 'cs-approved-preview' ) ),
		'biomechanisches-training' => array( 'assets/static/css/biomechanisches-training.css', array( $shared_service_handle ) ),
		'schmerzcoaching'          => array( 'assets/static/css/schmerzcoaching.css', array( 'cs-approved-biomechanisches-training' ) ),
		'haltungscoaching'         => array( 'assets/static/css/haltungscoaching.css', array( 'cs-approved-biomechanisches-training' ) ),
	);

	if ( isset( $service_css[ $document ] ) ) {
		if ( 'bewegungsanalyse' !== $document ) {
			wp_enqueue_style( $shared_service_handle, $base . 'css/bewegungsanalyse.css', array( 'cs-approved-preview' ), cs_theme_1_christoph_asset_version( 'assets/static/css/bewegungsanalyse.css' ) );
		}
		if ( in_array( $document, array( 'schmerzcoaching', 'haltungscoaching' ), true ) ) {
			wp_enqueue_style( 'cs-approved-biomechanisches-training', $base . 'css/biomechanisches-training.css', array( $shared_service_handle ), cs_theme_1_christoph_asset_version( 'assets/static/css/biomechanisches-training.css' ) );
		}

		$asset = $service_css[ $document ];
		wp_enqueue_style( 'cs-approved-' . $document, $base . 'css/' . basename( $asset[0] ), $asset[1], cs_theme_1_christoph_asset_version( $asset[0] ) );
	}

	wp_enqueue_script( 'cs-approved-preview', $base . 'js/preview.js', array(), cs_theme_1_christoph_asset_version( 'assets/static/js/preview.js' ), true );
	wp_enqueue_script( 'cs-approved-calendly', 'https://assets.calendly.com/assets/external/widget.js', array(), null, true );
}
add_action( 'wp_enqueue_scripts', 'cs_theme_1_christoph_static_assets', 30 );

/**
 * Returns the static document for the current page or post.
 *
 * @return string
 */
function cs_theme_1_christoph_current_document() {
	if ( is_front_page() ) {
		return 'homepage';
	}
	if ( is_home() ) {
		return 'blog';
	}
	if ( is_singular( 'post' ) ) {
		return sanitize_title( get_post_field( 'post_name', get_the_ID() ) );
	}

	$slug = sanitize_title( get_post_field( 'post_name', get_the_ID() ) );
	return isset( cs_theme_1_christoph_static_documents()[ $slug ] ) ? $slug : '';
}

/**
 * Creates the required pages and posts once through WP-CLI.
 *
 * @param array $args Positional arguments supplied by WP-CLI.
 * @param array $assoc_args Associative arguments supplied by WP-CLI.
 */
function cs_theme_1_christoph_import_content( $args = array(), $assoc_args = array() ) {
	$pages = array(
		'home'                      => 'Startseite',
		'bewegungsanalyse'          => 'Bewegungsanalyse',
		'biomechanisches-training'  => 'Biomechanisches Training',
		'schmerzcoaching'           => 'Schmerzcoaching',
		'haltungscoaching'          => 'Haltungscoaching',
		'ueber-mich'                => 'Über mich',
		'blog'                      => 'Blog',
	);
	$created_pages = array();

	foreach ( $pages as $slug => $title ) {
		$page = get_page_by_path( $slug, OBJECT, 'page' );
		if ( ! $page ) {
			$page_id = wp_insert_post(
				array(
					'post_title'  => $title,
					'post_name'   => $slug,
					'post_status' => 'publish',
					'post_type'   => 'page',
					'post_content'=> '',
				),
				true
			);
			if ( is_wp_error( $page_id ) ) {
				WP_CLI::error( $page_id->get_error_message() );
			}
			$page = get_post( $page_id );
		}
		$created_pages[ $slug ] = (int) $page->ID;
	}

	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', $created_pages['home'] );
	update_option( 'page_for_posts', $created_pages['blog'] );

	$posts = array(
		'biomechanik-uebungen' => '3 Biomechanik-Übungen für zu Hause',
		'ganzheitliche-bewegungsanalyse-sinnvoll' => 'Wann ist eine ganzheitliche Bewegungsanalyse sinnvoll?',
	);
	$created_posts = array();
	foreach ( $posts as $slug => $title ) {
		$existing = get_page_by_path( $slug, OBJECT, 'post' );
		if ( ! $existing ) {
			$post_id = wp_insert_post(
				array(
					'post_title'  => $title,
					'post_name'   => $slug,
					'post_status' => 'publish',
					'post_type'   => 'post',
					'post_content'=> '',
				),
				true
			);
			if ( is_wp_error( $post_id ) ) {
				WP_CLI::error( $post_id->get_error_message() );
			}
			$created_posts[] = $slug;
		}
	}

	WP_CLI::success( sprintf( 'Import concluído. Páginas novas: %d. Posts novos: %d.', count( $created_pages ), count( $created_posts ) ) );
}

if ( defined( 'WP_CLI' ) && WP_CLI ) {
	WP_CLI::add_command( 'cs-theme-1 import', 'cs_theme_1_christoph_import_content' );
}
