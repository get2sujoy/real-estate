<?php
/**
 * Plugin Name: Juniper Estates
 * Description: Property listings, Elementor widgets, inquiries, and search metadata for Juniper & Stone.
 * Version: 1.0.0
 */

defined( 'ABSPATH' ) || exit;

require __DIR__ . '/catalog.php';
require __DIR__ . '/inquiries.php';

add_action( 'init', 'juniper_register_content' );
function juniper_register_content() {
    register_post_type( 'js_property', array(
        'labels' => array(
            'name' => 'Properties',
            'singular_name' => 'Property',
            'add_new_item' => 'Add Property',
            'edit_item' => 'Edit Property',
        ),
        'public' => true,
        'show_in_rest' => true,
        'menu_icon' => 'dashicons-admin-home',
        'rewrite' => array( 'slug' => 'homes', 'with_front' => false ),
        'supports' => array( 'title', 'editor', 'thumbnail', 'excerpt', 'revisions', 'elementor' ),
    ) );

    register_taxonomy( 'js_neighborhood', 'js_property', array(
        'labels' => array( 'name' => 'Neighborhoods', 'singular_name' => 'Neighborhood' ),
        'public' => false,
        'hierarchical' => true,
        'show_ui' => true,
        'show_in_rest' => true,
        'show_admin_column' => true,
        'rewrite' => false,
    ) );

    register_post_type( 'js_inquiry', array(
        'labels' => array( 'name' => 'Inquiries', 'singular_name' => 'Inquiry', 'edit_item' => 'Read Inquiry' ),
        'public' => false,
        'show_ui' => true,
        'menu_icon' => 'dashicons-email-alt',
        'supports' => array( 'title', 'editor' ),
        'capability_type' => 'page',
        'capabilities' => array( 'create_posts' => 'do_not_allow' ),
        'map_meta_cap' => true,
    ) );
}

register_activation_hook( __FILE__, function () {
    juniper_register_content();
    flush_rewrite_rules( false );
} );

function juniper_page_url( $slug, $query = array() ) {
    $page = get_page_by_path( $slug );
    $url = $page ? get_permalink( $page ) : home_url( user_trailingslashit( '/' . $slug ) );
    return $query ? add_query_arg( $query, $url ) : $url;
}

function juniper_property_fields() {
    return array(
        'price' => array( 'Asking price (USD)', 'number', '1' ),
        'beds' => array( 'Bedrooms', 'number', '1' ),
        'baths' => array( 'Bathrooms', 'number', '0.5' ),
        'area' => array( 'Interior area (sq ft)', 'number', '1' ),
        'year_built' => array( 'Year built', 'number', '1' ),
        'lot_area' => array( 'Lot area (sq ft)', 'number', '1' ),
        'style' => array( 'Architectural style', 'text', '' ),
    );
}

add_action( 'add_meta_boxes', function () {
    add_meta_box( 'juniper-property', 'Property details', 'juniper_property_meta_box', 'js_property', 'normal', 'high' );
    add_meta_box( 'juniper-seo', 'Search description', 'juniper_seo_meta_box', array( 'page', 'js_property' ) );
} );

function juniper_property_meta_box( $post ) {
    wp_nonce_field( 'juniper_property_meta', 'juniper_property_nonce' );
    foreach ( juniper_property_fields() as $field => list( $label, $type, $step ) ) {
        printf(
            '<p><label for="juniper-%1$s">%2$s</label><br><input class="regular-text" id="juniper-%1$s" name="juniper_property[%1$s]" type="%3$s" value="%4$s" %5$s></p>',
            esc_attr( $field ),
            esc_html( $label ),
            esc_attr( $type ),
            esc_attr( get_post_meta( $post->ID, '_juniper_' . $field, true ) ),
            'number' === $type ? 'min="0" step="' . esc_attr( $step ) . '"' : ''
        );
    }
}

function juniper_seo_meta_box( $post ) {
    wp_nonce_field( 'juniper_seo_meta', 'juniper_seo_nonce' );
    printf(
        '<label for="juniper-description">Description shown in search and when sharing the page</label><br><textarea id="juniper-description" name="juniper_description" class="large-text" rows="3" maxlength="180">%s</textarea>',
        esc_textarea( get_post_meta( $post->ID, '_juniper_description', true ) )
    );
}

add_action( 'save_post', function ( $post_id ) {
    if ( wp_is_post_autosave( $post_id ) || wp_is_post_revision( $post_id ) || ! current_user_can( 'edit_post', $post_id ) ) {
        return;
    }

    if ( isset( $_POST['juniper_seo_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['juniper_seo_nonce'] ) ), 'juniper_seo_meta' ) ) {
        update_post_meta( $post_id, '_juniper_description', sanitize_text_field( wp_unslash( $_POST['juniper_description'] ?? '' ) ) );
    }

    if ( ! isset( $_POST['juniper_property_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['juniper_property_nonce'] ) ), 'juniper_property_meta' ) ) {
        return;
    }

    foreach ( juniper_property_fields() as $field => list( , $type, $step ) ) {
        $value = sanitize_text_field( wp_unslash( $_POST['juniper_property'][ $field ] ?? '' ) );
        if ( 'number' === $type && '' !== $value ) {
            $value = is_numeric( $value ) ? max( 0, '0.5' === $step ? round( (float) $value * 2 ) / 2 : (int) $value ) : '';
        }
        update_post_meta( $post_id, '_juniper_' . $field, $value );
    }
} );

add_action( 'elementor/widgets/register', function ( $manager ) {
    require __DIR__ . '/widgets.php';
    $manager->register( new Juniper_Hero_Widget() );
    $manager->register( new Juniper_Property_Grid_Widget() );
} );

add_filter( 'pre_get_document_title', function ( $title ) {
    return is_front_page() ? 'Juniper & Stone | Palm Springs Real Estate' : $title;
} );

add_filter( 'wp_sitemaps_enabled', function ( $enabled ) {
    return 'local' === wp_get_environment_type() ? true : $enabled;
} );

add_filter( 'wp_sitemaps_add_provider', function ( $provider, $name ) {
    return 'users' === $name ? false : $provider;
}, 10, 2 );

add_filter( 'wp_robots', function ( $rules ) {
    if ( is_page( 'properties' ) && array_filter( juniper_filters() ) ) {
        $rules['noindex'] = true;
        unset( $rules['nofollow'] );
    }
    return $rules;
} );

add_action( 'wp_head', function () {
    if ( ! is_singular() || is_preview() ) {
        return;
    }
    $post_id = get_queried_object_id();
    $description = get_post_meta( $post_id, '_juniper_description', true );
    $title = wp_get_document_title();
    $url = get_permalink( $post_id );
    $image = get_the_post_thumbnail_url( $post_id, 'large' );

    if ( $description ) {
        printf( '<meta name="description" content="%s">' . "\n", esc_attr( $description ) );
        printf( '<meta property="og:description" content="%s">' . "\n", esc_attr( $description ) );
    }
    printf( '<meta property="og:title" content="%s">' . "\n", esc_attr( $title ) );
    printf( '<meta property="og:url" content="%s">' . "\n", esc_url( $url ) );
    if ( $image ) {
        printf( '<meta property="og:image" content="%s">' . "\n", esc_url( $image ) );
    }

    $schema = array(
        '@context' => 'https://schema.org',
        '@type' => is_front_page() ? 'WebSite' : ( is_singular( 'js_property' ) ? 'RealEstateListing' : 'WebPage' ),
        'name' => is_front_page() ? get_bloginfo( 'name' ) : get_the_title( $post_id ),
        'url' => $url,
        'description' => $description,
        'inLanguage' => get_bloginfo( 'language' ),
    );
    if ( $image ) {
        $schema['image'] = $image;
    }
    echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_HEX_TAG | JSON_HEX_AMP ) . "</script>\n";
} );
