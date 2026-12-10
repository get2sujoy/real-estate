<?php get_header(); ?>
<main id="main-content" class="property-detail" tabindex="-1">
<?php while ( have_posts() ) :
    the_post();
    $id = get_the_ID();
    $facts = juniper_property_facts( $id, true );
    $year_built = absint( get_post_meta( $id, '_juniper_year_built', true ) );
    $lot_area = absint( get_post_meta( $id, '_juniper_lot_area', true ) );
    if ( $year_built ) {
        $facts['Year built'] = $year_built;
    }
    if ( $lot_area ) {
        $facts['Lot area'] = number_format_i18n( $lot_area ) . ' sq ft';
    }
    $area = juniper_property_area( $id );
    $style = get_post_meta( $id, '_juniper_style', true );
    $inquiry_url = juniper_theme_url( 'contact', array( 'property' => get_post_field( 'post_name', $id ) ) );
    ?>
    <article class="site-shell">
        <nav class="property-detail__breadcrumbs" aria-label="Breadcrumb">
            <ol>
                <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a></li>
                <li><a href="<?php echo esc_url( juniper_theme_url( 'properties' ) ); ?>">Properties</a></li>
                <li aria-current="page"><?php the_title(); ?></li>
            </ol>
        </nav>
        <div class="property-detail__heading">
            <div>
                <p class="eyebrow"><?php echo esc_html( $area ); ?> · Sample listing</p>
                <h1><?php the_title(); ?></h1>
            </div>
            <p class="property-detail__price"><?php echo esc_html( juniper_property_price( $id ) ); ?></p>
        </div>
        <?php the_post_thumbnail( 'full', array( 'class' => 'property-detail__photo', 'loading' => 'eager', 'fetchpriority' => 'high', 'sizes' => '(max-width: 1300px) 92vw, 1240px' ) ); ?>
        <div class="property-detail__body">
            <div class="property-detail__story">
                <h2>About this home</h2>
                <?php the_content(); ?>
                <p class="sample-note">This is a fictional listing with illustrative photography.</p>
            </div>
            <aside class="property-detail__summary" aria-labelledby="property-summary-title">
                <h2 id="property-summary-title">Property details</h2>
                <dl>
                    <?php foreach ( $facts as $label => $value ) : ?>
                        <div><dt><?php echo esc_html( $label ); ?></dt><dd><?php echo esc_html( $value ); ?></dd></div>
                    <?php endforeach; ?>
                    <?php if ( $style ) : ?>
                        <div><dt>Style</dt><dd><?php echo esc_html( $style ); ?></dd></div>
                    <?php endif; ?>
                </dl>
                <a class="js-button js-button--green" href="<?php echo esc_url( $inquiry_url ); ?>">Ask about this home <span aria-hidden="true">↗</span></a>
            </aside>
        </div>
    </article>
<?php endwhile; ?>
</main>
<?php get_footer(); ?>
