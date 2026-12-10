<?php get_header(); ?>
<main id="main-content" tabindex="-1">
    <?php while ( have_posts() ) :
        the_post();
        if ( 'builder' === get_post_meta( get_the_ID(), '_elementor_edit_mode', true ) && did_action( 'elementor/loaded' ) ) {
            the_content();
        } else {
            ?>
            <div class="site-shell prose-content">
                <h1><?php the_title(); ?></h1>
                <?php the_content(); ?>
            </div>
            <?php
        }
    endwhile; ?>
</main>
<?php get_footer(); ?>
