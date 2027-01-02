<?php
/** One linked schema graph, without Rank Math PRO. */
defined( 'ABSPATH' ) || exit;
function cwbridge_schema_graph() {
    // Schema is independent of whether the current page is imported into Gutenberg.
    // The original theme can still render approved static HTML on unimported routes.
    if ( ! cwbridge_supported_theme() || is_admin() || is_feed() || is_404() ) { return array(); }
    if ( ! cwbridge_target() && ! is_front_page() && ! is_home() ) { return array(); }
    $base = trailingslashit( home_url( '/' ) );
    $org_id = $base . '#organization';
    $person_id = $base . '#person';
    $site_id = $base . '#website';
    $local_id = $base . '#training-location';
    $legal = array( '@type' => 'PostalAddress', 'streetAddress' => 'Gesslingen 34', 'postalCode' => '4890', 'addressLocality' => 'Weißenkirchen im Attergau', 'addressCountry' => 'AT' );
    $training = array( '@type' => 'PostalAddress', 'streetAddress' => 'Wiener Straße 4', 'postalCode' => '5202', 'addressLocality' => 'Neumarkt am Wallersee', 'addressCountry' => 'AT' );
    $dach = array(
        array( '@type' => 'Country', 'name' => 'Österreich' ),
        array( '@type' => 'Country', 'name' => 'Deutschland' ),
        array( '@type' => 'Country', 'name' => 'Schweiz' ),
    );
    $towns = array( 'Neumarkt am Wallersee', 'Straßwalchen', 'Köstendorf', 'Henndorf am Wallersee', 'Seekirchen am Wallersee', 'Oberhofen am Irrsee', 'Zell am Moos', 'Mondsee', 'Mattsee', 'Eugendorf' );
    $local_area = array_map( static function ( $name ) { return array( '@type' => 'Place', 'name' => $name ); }, $towns );
    $graph = array(
        array( '@type' => 'Organization', '@id' => $org_id, 'name' => 'Christoph Wimmersberger', 'legalName' => 'Christoph Wimmersberger', 'url' => $base, 'description' => 'Überregionales Online-Bewegungscoaching und biomechanisches Training für Österreich, Deutschland und die Schweiz; zusätzlich persönliches Training nach Vereinbarung in Neumarkt am Wallersee.', 'legalAddress' => $legal, 'telephone' => '+43 670 4077386', 'email' => 'biomechanik.wimmersberger@gmail.com', 'vatID' => 'ATU83504101', 'founder' => array( '@id' => $person_id ), 'areaServed' => $dach, 'sameAs' => array( 'https://www.instagram.com/christoph.wimmersberger?dmpr=Njl4b2t3ZTBpdGd0' ) ),
        array( '@type' => 'Person', '@id' => $person_id, 'name' => 'Christoph Wimmersberger', 'url' => home_url( '/ueber-mich/' ), 'worksFor' => array( '@id' => $org_id ), 'description' => 'Bewegungscoach mit Schwerpunkt Biomechanik und individuelles Bewegungstraining' ),
        array( '@type' => 'WebSite', '@id' => $site_id, 'url' => $base, 'name' => 'Christoph Wimmersberger – Bewegungscoaching', 'publisher' => array( '@id' => $org_id ), 'inLanguage' => 'de-AT' ),
        array( '@type' => 'Service', '@id' => $base . '#online-coaching', 'name' => 'Bewegungscoaching und biomechanisches Training online', 'serviceType' => 'Online-Bewegungscoaching', 'provider' => array( '@id' => $org_id ), 'areaServed' => $dach, 'availableChannel' => array( '@type' => 'ServiceChannel', 'serviceUrl' => 'https://calendly.com/biomechanik-wimmersberger/30min' ) ),
        array( '@type' => 'LocalBusiness', '@id' => $local_id, 'name' => 'Christoph Wimmersberger – Trainingsraum Neumarkt am Wallersee', 'description' => 'Lokaler Trainingsraum für persönliche Termine ausschließlich nach vorheriger Vereinbarung; keine allgemeinen Öffnungszeiten.', 'url' => $base, 'address' => $training, 'parentOrganization' => array( '@id' => $org_id ), 'telephone' => '+43 670 4077386', 'areaServed' => $local_area ),
    );
    $id = cwbridge_target();
    $current = is_front_page() ? $base : ( is_home() ? home_url( '/blog/' ) : get_permalink( $id ) );
    $current = trailingslashit( $current );
    $slug = $id ? get_post_field( 'post_name', $id ) : '';
    $type = 'ueber-mich' === $slug ? 'AboutPage' : ( 'blog' === $slug || is_home() ? 'CollectionPage' : 'WebPage' );
    $page = array( '@type' => $type, '@id' => $current . '#webpage', 'url' => $current, 'name' => is_front_page() ? get_bloginfo( 'name' ) : ( is_home() ? 'Blog' : get_the_title( $id ) ), 'isPartOf' => array( '@id' => $site_id ), 'inLanguage' => 'de-AT' );
    if ( 'ueber-mich' === $slug ) { $page['about'] = array( '@id' => $person_id ); }
    $graph[] = $page;
    $services = array(
        'bewegungsanalyse' => 'Biomechanische Bewegungsanalyse',
        'biomechanisches-training' => 'Biomechanisches Training',
        'schmerzcoaching' => 'Schmerzcoaching',
        'haltungscoaching' => 'Haltungscoaching',
    );
    if ( isset( $services[$slug] ) ) {
        $graph[] = array( '@type' => 'Service', '@id' => $current . '#service', 'name' => $services[$slug], 'url' => $current, 'provider' => array( '@id' => $org_id ), 'areaServed' => $dach, 'availableChannel' => array( array( '@type' => 'ServiceChannel', 'serviceUrl' => 'https://calendly.com/biomechanik-wimmersberger/30min' ), array( '@type' => 'ServiceChannel', 'serviceLocation' => array( '@id' => $local_id ) ) ), 'description' => 'Online-Bewegungscoaching im DACH-Raum; ergänzende persönliche Betreuung im Trainingsraum in Neumarkt am Wallersee nach Terminvereinbarung, soweit für die jeweilige Leistung verfügbar.' );
    }
    if ( is_singular( 'post' ) ) {
        $post = array( '@type' => 'BlogPosting', '@id' => $current . '#article', 'headline' => get_the_title( $id ), 'url' => $current, 'author' => array( '@id' => $person_id ), 'publisher' => array( '@id' => $org_id ), 'datePublished' => get_the_date( 'c', $id ), 'dateModified' => get_the_modified_date( 'c', $id ), 'mainEntityOfPage' => array( '@id' => $current . '#webpage' ) );
        if ( has_post_thumbnail( $id ) ) { $post['image'] = wp_get_attachment_image_url( get_post_thumbnail_id( $id ), 'full' ); }
        $graph[] = $post;
    }
    $crumbs = cwbridge_crumb_items();
    if ( count( $crumbs ) > 1 ) {
        $list = array();
        foreach ( $crumbs as $index => $item ) { $list[] = array( '@type' => 'ListItem', 'position' => $index + 1, 'name' => $item['name'], 'item' => $item['url'] ); }
        $graph[] = array( '@type' => 'BreadcrumbList', '@id' => $current . '#breadcrumb', 'itemListElement' => $list );
    }
    return $graph;
}
add_action( 'wp_head', function () {
    $graph = cwbridge_schema_graph();
    if ( ! $graph ) { return; }
    echo '<script type="application/ld+json">' . wp_json_encode( array( '@context' => 'https://schema.org', '@graph' => $graph ), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG ) . '</script>' . "\n";
}, 40 );
// Rank Math Free remains responsible for title/meta/canonical/sitemap.
// On pages managed by this bridge, its generated schema is suppressed to avoid duplicate entities.
add_filter( 'rank_math/json_ld', function ( $data ) {
    return cwbridge_schema_graph() ? array() : $data;
}, 99 );
