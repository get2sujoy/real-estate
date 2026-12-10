<?php

defined( 'ABSPATH' ) || exit;

use Elementor\Controls_Manager;
use Elementor\Repeater;
use Elementor\Widget_Base;

class Juniper_Hero_Widget extends Widget_Base {
    public function get_name() { return 'juniper_hero'; }
    public function get_title() { return 'Juniper Hero Slider'; }
    public function get_icon() { return 'eicon-slides'; }
    public function get_categories() { return array( 'general' ); }

    protected function register_controls() {
        $this->start_controls_section( 'hero_content', array( 'label' => 'Hero content' ) );
        $copy_fields = array(
            'eyebrow' => array( 'Location line', Controls_Manager::TEXT ),
            'headline' => array( 'Heading', Controls_Manager::TEXT ),
            'accent' => array( 'Italic heading line', Controls_Manager::TEXT ),
            'intro' => array( 'Introduction', Controls_Manager::TEXTAREA ),
            'button_label' => array( 'Button label', Controls_Manager::TEXT ),
            'caption' => array( 'First photo caption', Controls_Manager::TEXT ),
        );

        foreach ( $copy_fields as $key => list( $label, $type ) ) {
            $this->add_control( $key, array( 'label' => $label, 'type' => $type, 'label_block' => true, 'dynamic' => array( 'active' => true ) ) );
        }

        $this->add_control( 'button_url', array( 'label' => 'Button link', 'type' => Controls_Manager::URL, 'options' => array( 'url' ) ) );
        $this->add_control( 'photo', array( 'label' => 'First photograph', 'type' => Controls_Manager::MEDIA ) );
        $this->end_controls_section();

        $this->start_controls_section( 'hero_photographs', array( 'label' => 'Additional slides' ) );
        $slide = new Repeater();
        $slide->add_control( 'photo', array( 'label' => 'Photograph', 'type' => Controls_Manager::MEDIA ) );
        $slide->add_control( 'caption', array( 'label' => 'Photo caption', 'type' => Controls_Manager::TEXT, 'label_block' => true ) );
        $this->add_control( 'slides', array(
            'label' => 'Slides',
            'type' => Controls_Manager::REPEATER,
            'fields' => $slide->get_controls(),
            'title_field' => '{{{ caption }}}',
        ) );
        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $slides = array( array( 'photo' => $settings['photo'] ?? array(), 'caption' => $settings['caption'] ?? '' ) );
        $slides = array_merge( $slides, $settings['slides'] ?? array() );
        $slides = array_values( array_filter( $slides, function ( $slide ) {
            return ! empty( $slide['photo']['id'] ) || ! empty( $slide['photo']['url'] );
        } ) );
        $slide_count = count( $slides );
        $caption = $slides[0]['caption'] ?? '';
        $button_url = ( $settings['button_url']['url'] ?? '' ) ?: juniper_page_url( 'properties' );
        ?>
        <section class="juniper-hero"<?php if ( $slide_count > 1 ) : ?> data-hero-slider aria-label="Palm Springs photo slider"<?php endif; ?>>
            <?php foreach ( $slides as $index => $slide ) :
                $photo_id = absint( $slide['photo']['id'] ?? 0 );
                $photo_url = $slide['photo']['url'] ?? '';
                $attributes = array(
                    'class' => 'juniper-hero__photo',
                    'alt' => '',
                    'loading' => 0 === $index ? 'eager' : 'lazy',
                    'sizes' => '100vw',
                );
                if ( 0 === $index ) {
                    $attributes['fetchpriority'] = 'high';
                }
                ?>
                <div class="juniper-hero__slide" data-slide-caption="<?php echo esc_attr( $slide['caption'] ?? '' ); ?>" aria-hidden="true"<?php if ( $index ) : ?> hidden<?php endif; ?>>
                    <?php if ( $photo_id && wp_attachment_is_image( $photo_id ) ) :
                        echo wp_get_attachment_image( $photo_id, 'full', false, $attributes );
                    elseif ( $photo_url ) : ?>
                        <img class="juniper-hero__photo" src="<?php echo esc_url( $photo_url ); ?>" alt="" loading="<?php echo esc_attr( $attributes['loading'] ); ?>">
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
            <div class="site-shell juniper-hero__inner">
                <?php if ( $settings['eyebrow'] ) : ?>
                    <p class="eyebrow juniper-hero__eyebrow"><?php echo esc_html( $settings['eyebrow'] ); ?></p>
                <?php endif; ?>
                <h1><?php echo esc_html( $settings['headline'] ); ?>
                    <?php if ( $settings['accent'] ) : ?>
                        <em><?php echo esc_html( $settings['accent'] ); ?></em>
                    <?php endif; ?>
                </h1>
                <p class="juniper-hero__intro"><?php echo esc_html( $settings['intro'] ); ?></p>
                <?php if ( $settings['button_label'] ) : ?>
                    <a class="js-button js-button--cream" href="<?php echo esc_url( $button_url ); ?>"><?php echo esc_html( $settings['button_label'] ); ?> <span aria-hidden="true">↗</span></a>
                <?php endif; ?>
            </div>
            <?php if ( $slide_count ) : ?>
                <div class="juniper-hero__media-tools">
                    <p class="juniper-hero__caption"><?php echo esc_html( $caption ); ?></p>
                    <?php if ( $slide_count > 1 ) : ?>
                        <div class="juniper-hero__controls" role="group" aria-label="Slideshow controls">
                            <span class="juniper-hero__counter" data-slide-counter aria-hidden="true"><?php echo esc_html( '01 / ' . str_pad( (string) $slide_count, 2, '0', STR_PAD_LEFT ) ); ?></span>
                            <button type="button" data-slide-step="-1" aria-label="Previous slide"><span aria-hidden="true">←</span></button>
                            <button type="button" data-slide-step="1" aria-label="Next slide"><span aria-hidden="true">→</span></button>
                        </div>
                        <p class="screen-reader-text" data-slide-announcement role="status"></p>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </section>
        <?php
    }
}

class Juniper_Property_Grid_Widget extends Widget_Base {
    public function get_name() { return 'juniper_property_grid'; }
    public function get_title() { return 'Juniper Property Grid'; }
    public function get_icon() { return 'eicon-posts-grid'; }
    public function get_categories() { return array( 'general' ); }
    protected function is_dynamic_content(): bool { return true; }

    protected function register_controls() {
        $this->start_controls_section( 'catalog_content', array( 'label' => 'Properties' ) );
        $this->add_control( 'limit', array( 'label' => 'Properties per page', 'type' => Controls_Manager::NUMBER, 'min' => 1, 'max' => 24, 'default' => 3 ) );
        $this->add_control( 'show_filters', array( 'label' => 'Show filters and pagination', 'type' => Controls_Manager::SWITCHER ) );
        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $show_filters = 'yes' === ( $settings['show_filters'] ?? '' );
        $filters = $show_filters ? juniper_filters() : array( 'area' => '', 'min_beds' => 0, 'max_price' => 0 );
        $requested_page = $_GET['listing_page'] ?? '';
        $page = $show_filters && is_string( $requested_page ) ? max( 1, absint( $requested_page ) ) : 1;
        $limit = max( 1, min( 24, (int) $settings['limit'] ) );
        $results = juniper_property_query( $filters, $limit, $page );

        if ( $show_filters ) {
            juniper_search_form( $filters );
            echo '<div class="property-results">';
            printf( '<p>%s</p>', esc_html( sprintf( _n( '%s property', '%s properties', $results->found_posts ), number_format_i18n( $results->found_posts ) ) ) );
            if ( array_filter( $filters ) || $page > 1 ) {
                printf( '<a href="%s">Clear filters</a>', esc_url( juniper_page_url( 'properties' ) ) );
            }
            echo '</div>';
        }

        if ( ! $results->posts ) {
            echo '<p class="property-empty">No homes match this search. Try a different neighborhood, bedroom count, or price.</p>';
            return;
        }

        echo '<div class="property-grid">';
        foreach ( $results->posts as $property ) {
            juniper_property_card( $property );
        }
        echo '</div>';

        if ( $show_filters && $results->max_num_pages > 1 ) {
            $pagination = paginate_links( array(
                'base' => str_replace( '123456789', '%#%', juniper_page_url( 'properties', array( 'listing_page' => 123456789 ) ) ),
                'format' => '',
                'current' => $page,
                'total' => $results->max_num_pages,
                'add_args' => array_filter( $filters ),
                'type' => 'list',
                'prev_text' => 'Previous',
                'next_text' => 'Next',
            ) );
            echo '<nav class="property-pagination" aria-label="Property results pages">' . wp_kses_post( $pagination ) . '</nav>';
        }
    }
}
