<?php
/**
 * Importação opcional, só para o ambiente de desenvolvimento do tema.
 * wp eval-file tools/wordpress-local.php /caminho/wordpress.xml [aplicar]
 */
if ( ! defined( 'WP_CLI' ) || ! WP_CLI ) {
    exit;
}
$host = (string) wp_parse_url( home_url(), PHP_URL_HOST );
if ( 'local' !== wp_get_environment_type() ||
    ( ! in_array( $host, [ 'localhost', '127.0.0.1', '::1', '[::1]', 'codespaces.local' ], true )
      && ! str_ends_with( $host, '.app.github.dev' ) ) ) {
    WP_CLI::error( 'Use somente no WordPress local ou Codespaces do projeto.' );
}
if ( 'cs-theme-1-christoph' !== get_stylesheet() || ! function_exists( 'cwbridge_supported_theme' ) || ! cwbridge_supported_theme() ) {
    WP_CLI::error( 'Ative o tema filho de Christoph e o plugin cw-theme-bridge.' );
}
if ( ! function_exists( 'simplexml_load_string' ) || empty( $args[0] ) || ! is_file( $args[0] ) || ! is_readable( $args[0] ) ) {
    WP_CLI::error( 'Informe o caminho do XML local e verifique a extensão SimpleXML.' );
}
$raw = file_get_contents( $args[0] );
if ( false === $raw || preg_match( '/<!DOCTYPE|<!ENTITY|\x00/i', $raw ) ) {
    WP_CLI::error( 'O arquivo precisa ser uma exportação WXR em UTF-8 sem DTD.' );
}
$xml = @simplexml_load_string( $raw, 'SimpleXMLElement', LIBXML_NONET | LIBXML_NOCDATA );
$origin = 'https://gesundheitscoaching-wimmersberger.com';
if ( ! $xml || ! isset( $xml->channel ) || $origin !== rtrim( (string) $xml->channel->children( 'wp', true )->base_site_url, '/' ) ) {
    WP_CLI::error( 'Exportação inválida ou de outro site.' );
}
$plan = [];
$skip = 0;
foreach ( $xml->channel->item as $item ) {
    $data = $item->children( 'wp', true );
    $type = (string) $data->post_type;
    if ( ! in_array( $type, [ 'page', 'post' ], true ) || 'publish' !== (string) $data->status || '' !== (string) $data->post_password ) {
        continue;
    }
    $slug = (string) $data->post_name;
    if ( ! preg_match( '/^[a-z0-9-]+$/D', $slug ) || isset( $plan[$slug] ) || (int) $data->post_parent ) {
        WP_CLI::error( 'Slug inválido, repetido ou página hierárquica. Revise a exportação.' );
    }
    $existing = get_page_by_path( $slug, OBJECT, [ 'page', 'post', 'attachment' ] );
    if ( $existing ) {
        if ( $existing->post_type !== $type || 'publish' !== $existing->post_status ||
            '1' !== get_post_meta( $existing->ID, '_cs_local_wxr', true ) ) {
            WP_CLI::error( "Já existe um conteúdo local com o slug $slug. Use uma instalação de teste limpa." );
        }
        $plan[$slug] = [ 'ID' => $existing->ID ];
        ++$skip;
        continue;
    }
    $content = (string) $item->children( 'content', true )->encoded;
    // Os links internos passam a usar a raiz local. Imagens mantêm a URL pública.
    $content = str_replace( 'href="' . $origin . '/', 'href="/', $content );
    if ( 'blog' === $slug ) {
        $content = str_replace( 'href="./', 'href="/', $content );
    }
    $post = [
        'post_title'   => (string) $item->title,
        'post_name'    => $slug,
        'post_type'    => $type,
        'post_status'  => 'publish',
        'post_content' => $content,
        'post_excerpt' => (string) $item->children( 'excerpt', true )->encoded,
        'post_author'  => get_current_user_id(),
        'comment_status' => 'closed',
        'ping_status' => 'closed',
    ];
    // Campos específicos da Bridge. Nunca desserializar metadados do arquivo.
    $meta = [ '_cs_local_wxr' => '1' ];
    foreach ( $data->postmeta as $pair ) {
        $key = (string) $pair->meta_key;
        if ( in_array( $key, [ '_cwdi_import_slug', 'rank_math_title', 'rank_math_description' ], true ) ) {
            $meta[$key] = sanitize_text_field( (string) $pair->meta_value );
        }
        if ( '_cwdi_main_attrs' === $key ) {
            $meta[$key] = [ 'class' => 'home' === $slug ? 'home-preview' : '', 'id' => 'top' ];
        }
    }
    $plan[$slug] = [ 'post' => $post, 'meta' => $meta ];
}
foreach ( [ 'home', 'blog' ] as $key ) {
    if ( ! isset( $plan[$key] ) || ( isset( $plan[$key]['post'] ) && 'page' !== $plan[$key]['post']['post_type'] ) ) {
        WP_CLI::error( "Falta a página $key." );
    }
}
WP_CLI::log( sprintf( '%d conteúdos publicados. Novos: %d. Preservados: %d.', count( $plan ), count( $plan ) - $skip, $skip ) );
if ( 'aplicar' !== ( $args[1] ?? '' ) ) {
    WP_CLI::success( 'Simulação concluída, sem alterações.' );
    return;
}
if ( ! current_user_can( 'manage_options' ) || ! current_user_can( 'unfiltered_html' ) ) {
    WP_CLI::error( 'Indique o administrador do ambiente local com --user.' );
}
foreach ( $plan as $slug => $entry ) {
    if ( isset( $entry['ID'] ) ) {
        continue;
    }
    $id = wp_insert_post( wp_slash( $entry['post'] ), true );
    if ( is_wp_error( $id ) ) {
        WP_CLI::error( $id->get_error_message() );
    }
    foreach ( $entry['meta'] as $name => $value ) {
        update_post_meta( $id, $name, wp_slash( $value ) );
    }
    $plan[$slug]['ID'] = $id;
}
update_option( 'blog_public', '0' );
update_option( 'page_on_front', $plan['home']['ID'] );
update_option( 'page_for_posts', $plan['blog']['ID'] );
update_option( 'show_on_front', 'page' );
WP_CLI::success( 'Páginas e posts preparados no WordPress local.' );
