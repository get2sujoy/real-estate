<?php

defined( 'ABSPATH' ) || exit;

function juniper_bed_options() {
    return array( 2 => '2+ bedrooms', 3 => '3+ bedrooms', 4 => '4+ bedrooms' );
}

function juniper_price_options() {
    return array( 1000000 => '$1 million', 1500000 => '$1.5 million', 2000000 => '$2 million', 2500000 => '$2.5 million', 3000000 => '$3 million' );
}

function juniper_filters() {
    $filters = array( 'area' => '', 'min_beds' => 0, 'max_price' => 0 );
    foreach ( $filters as $field => $default ) {
        if ( ! isset( $_GET[ $field ] ) || ! is_string( $_GET[ $field ] ) ) {
            continue;
        }
        $value = sanitize_text_field( wp_unslash( $_GET[ $field ] ) );
        $filters[ $field ] = 'area' === $field ? sanitize_title( $value ) : absint( $value );
    }

    if ( $filters['area'] && ! get_term_by( 'slug', $filters['area'], 'js_neighborhood' ) ) {
        $filters['area'] = '';
    }
    if ( ! isset( juniper_bed_options()[ $filters['min_beds'] ] ) ) {
        $filters['min_beds'] = 0;
    }
    if ( ! isset( juniper_price_options()[ $filters['max_price'] ] ) ) {
        $filters['max_price'] = 0;
    }
    return $filters;
}

add_shortcode( 'juniper_property_search', function () {
    ob_start();
    juniper_search_form();
    return ob_get_clean();
} );

function juniper_search_form( $filters = array() ) {
    $filters = wp_parse_args( $filters, array( 'area' => '', 'min_beds' => 0, 'max_price' => 0 ) );
    $areas = get_terms( array( 'taxonomy' => 'js_neighborhood', 'hide_empty' => true ) );
    $area_choices = array( '' => 'All neighborhoods' );
    if ( ! is_wp_error( $areas ) ) {
        foreach ( $areas as $area ) {
            $area_choices[ $area->slug ] = $area->name;
        }
    }

    $fields = array(
        'area' => array( 'Neighborhood', $area_choices ),
        'min_beds' => array( 'Bedrooms', array( 0 => 'Any bedrooms' ) + juniper_bed_options() ),
        'max_price' => array( 'Max price', array( 0 => 'Any price' ) + juniper_price_options() ),
    );
    ?>
    <form class="property-search" aria-label="Find properties" action="<?php echo esc_url( juniper_page_url( 'properties' ) ); ?>" method="get" role="search">
        <?php foreach ( $fields as $field => list( $label, $choices ) ) :
            $id = wp_unique_id( 'search-' . $field . '-' );
            ?>
            <div class="property-search__field">
                <label for="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $label ); ?></label>
                <select name="<?php echo esc_attr( $field ); ?>" id="<?php echo esc_attr( $id ); ?>">
                    <?php foreach ( $choices as $value => $choice ) : ?>
                        <option value="<?php echo esc_attr( $value ?: '' ); ?>" <?php selected( $filters[ $field ], $value ); ?>><?php echo esc_html( $choice ); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        <?php endforeach; ?>
        <button class="js-button js-button--green" type="submit">Search homes <span aria-hidden="true">→</span></button>
    </form>
    <?php
}

function juniper_property_query( $filters, $limit, $page ) {
    $args = array(
        'post_type' => 'js_property',
        'post_status' => 'publish',
        'posts_per_page' => $limit,
        'paged' => $page,
        'orderby' => array( 'menu_order' => 'ASC', 'date' => 'DESC', 'ID' => 'ASC' ),
    );
    if ( $filters['area'] ) {
        $args['tax_query'] = array( array(
            'taxonomy' => 'js_neighborhood',
            'field' => 'slug',
            'terms' => $filters['area'],
        ) );
    }
    if ( $filters['min_beds'] ) {
        $args['meta_query'][] = array( 'key' => '_juniper_beds', 'value' => $filters['min_beds'], 'compare' => '>=', 'type' => 'NUMERIC' );
    }
    if ( $filters['max_price'] ) {
        $args['meta_query'][] = array( 'key' => '_juniper_price', 'value' => $filters['max_price'], 'compare' => '<=', 'type' => 'NUMERIC' );
    }
    return new WP_Query( $args );
}

function juniper_property_area( $id ) {
    $terms = get_the_terms( $id, 'js_neighborhood' );
    return $terms && ! is_wp_error( $terms ) ? $terms[0]->name : '';
}

function juniper_property_price( $id ) {
    $price = (int) get_post_meta( $id, '_juniper_price', true );
    return $price ? '$' . number_format_i18n( $price ) : 'Price on request';
}

function juniper_property_facts( $id, $full_labels = false ) {
    $labels = $full_labels ? array( 'beds' => 'Bedrooms', 'baths' => 'Bathrooms', 'area' => 'Square feet' ) : array( 'beds' => 'beds', 'baths' => 'baths', 'area' => 'sq ft' );
    $facts = array();
    foreach ( $labels as $key => $label ) {
        $value = get_post_meta( $id, '_juniper_' . $key, true );
        if ( '' !== $value ) {
            $facts[ $label ] = number_format_i18n( (float) $value, floor( (float) $value ) === (float) $value ? 0 : 1 );
        }
    }
    return $facts;
}

function juniper_property_card( $property ) {
    $id = $property->ID;
    $area = juniper_property_area( $id );
    $image_attributes = array( 'sizes' => '(max-width: 540px) calc(100vw - 38px), (max-width: 950px) 44vw, 400px' );
    if ( is_front_page() ) {
        $image_attributes['loading'] = 'lazy';
    }
    ?>
    <article class="property-card">
        <div class="property-card__frame">
            <div class="property-card__media">
                <?php echo get_the_post_thumbnail( $id, 'juniper-card', $image_attributes ); ?>
                <span class="property-card__tag">Sample listing</span>
            </div>
            <div class="property-card__body">
                <p class="property-card__area"><?php echo esc_html( $area ); ?></p>
                <h3><a class="property-card__link" href="<?php echo esc_url( get_permalink( $id ) ); ?>"><?php echo esc_html( get_the_title( $id ) ); ?></a></h3>
                <p class="property-card__price"><?php echo esc_html( juniper_property_price( $id ) ); ?></p>
                <ul class="property-card__facts">
                    <?php foreach ( juniper_property_facts( $id ) as $label => $value ) : ?>
                        <li><?php echo esc_html( "$value $label" ); ?></li>
                    <?php endforeach; ?>
                </ul>
                <span class="property-card__arrow" aria-hidden="true">↗</span>
            </div>
        </div>
    </article>
    <?php
}
