<footer class="site-footer">
    <div class="site-shell">
        <div class="site-footer__top">
            <div>
                <?php juniper_brand(); ?>
                <p>Palm Springs &amp; the Coachella Valley</p>
            </div>
            <nav aria-label="Footer navigation">
                <?php juniper_theme_menu( 'footer' ); ?>
            </nav>
            <div>
                <a class="site-footer__cta" href="<?php echo esc_url( juniper_theme_url( 'contact' ) ); ?>">Get in touch <span aria-hidden="true">↗</span></a>
                <?php echo juniper_contact_links(); ?>
            </div>
        </div>
        <div class="site-footer__bottom">
            <p>© <?php echo esc_html( wp_date( 'Y' ) ); ?> Juniper &amp; Stone. Real estate demo.</p>
            <div class="site-footer__links">
                <a href="<?php echo esc_url( juniper_theme_url( 'accessibility' ) ); ?>">Accessibility</a>
                <a href="<?php echo esc_url( juniper_theme_url( 'privacy' ) ); ?>">Privacy</a>
            </div>
        </div>
    </div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
