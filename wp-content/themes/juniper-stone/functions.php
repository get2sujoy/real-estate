<?php

defined( 'ABSPATH' ) || exit;

add_filter( 'elementor/frontend/print_google_fonts', '__return_false' );
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_enqueue_scripts', 'wp_enqueue_emoji_styles' );
remove_action( 'wp_print_styles', 'print_emoji_styles' );

add_action( 'after_setup_theme', function () {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
    add_image_size( 'juniper-card', 720, 520, true );
    register_nav_menus( array( 'primary' => 'Primary navigation', 'footer' => 'Footer navigation' ) );
} );

add_action( 'wp_enqueue_scripts', function () {
    $theme = wp_get_theme();
    $assets = get_template_directory_uri() . '/assets/';
    wp_enqueue_style( 'juniper-site', $assets . 'site.css', array(), $theme->get( 'Version' ) );
    wp_enqueue_script( 'juniper-site', $assets . 'site.js', array(), $theme->get( 'Version' ), array( 'strategy' => 'defer', 'in_footer' => true ) );
    if ( is_singular() && ! is_preview() && ! isset( $_GET['elementor-preview'] ) ) {
        foreach ( array( 'jquery', 'jquery-core', 'jquery-migrate' ) as $handle ) {
            wp_script_add_data( $handle, 'group', 1 );
        }
    }
}, 30 );

function juniper_theme_url( $slug, $query = array() ) {
    if ( function_exists( 'juniper_page_url' ) ) {
        return juniper_page_url( $slug, $query );
    }
    return home_url( user_trailingslashit( '/' . $slug ) );
}

function juniper_theme_menu( $location ) {
    wp_nav_menu( array(
        'theme_location' => $location,
        'container' => false,
        'menu_class' => 'site-nav__list',
        'fallback_cb' => false,
        'depth' => 1,
    ) );
}

add_action( 'admin_init', function () {
    $fields = array(
        'juniper_contact_email' => array( 'Public contact email', 'email', 'sanitize_email' ),
        'juniper_contact_phone' => array( 'Public contact phone', 'tel', 'sanitize_text_field' ),
    );

    foreach ( $fields as $option => list( $label, $type, $sanitize ) ) {
        register_setting( 'general', $option, array( 'type' => 'string', 'sanitize_callback' => $sanitize ) );
        add_settings_field( $option, $label, function () use ( $option, $type ) {
            printf(
                '<input type="%1$s" id="%2$s" name="%2$s" value="%3$s" class="regular-text">',
                esc_attr( $type ),
                esc_attr( $option ),
                esc_attr( get_option( $option, '' ) )
            );
        }, 'general', 'default', array( 'label_for' => $option ) );
    }
} );

add_shortcode( 'juniper_contact_links', 'juniper_contact_links' );

function juniper_contact_links() {
    $email = sanitize_email( get_option( 'juniper_contact_email', '' ) );
    $phone = get_option( 'juniper_contact_phone', '' );
    $number = preg_replace( '/[^0-9]/', '', $phone );
    if ( '' === $email && '' === $number ) {
        return '';
    }

    ob_start();
    ?>
    <address class="site-contact-links">
        <?php if ( $email ) : ?>
            <a href="<?php echo esc_url( 'mailto:' . $email ); ?>">
                <span class="site-contact-icon site-contact-icon--email" aria-hidden="true"><i></i></span>
                <span><small>Email</small><?php echo esc_html( $email ); ?></span>
            </a>
        <?php endif; ?>
        <?php if ( $number ) :
            $prefix = str_starts_with( trim( $phone ), '+' ) ? '+' : '';
            ?>
            <a href="<?php echo esc_url( 'tel:' . $prefix . $number ); ?>">
                <span class="site-contact-icon site-contact-icon--phone" aria-hidden="true"><i></i></span>
                <span><small>Phone</small><?php echo esc_html( $phone ); ?></span>
            </a>
        <?php endif; ?>
    </address>
    <?php
    return ob_get_clean();
}

function juniper_brand() {
    ?>
    <a class="site-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
        <span class="site-brand__mark" aria-hidden="true"><i></i></span>
        <span class="site-brand__type">Juniper <span>&amp;</span> Stone<small>DESERT REAL ESTATE</small></span>
    </a>
    <?php
}
