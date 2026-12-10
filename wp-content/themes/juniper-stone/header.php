<!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main-content">Skip to content</a>
<header class="site-header">
    <div class="site-shell site-header__inner">
        <?php juniper_brand(); ?>
        <button class="site-nav__toggle" type="button" aria-expanded="false" aria-controls="mobile-menu" aria-haspopup="dialog" hidden>
            <span class="site-nav__toggle-icon" aria-hidden="true"></span> Menu
        </button>
        <nav class="site-nav" id="primary-navigation" aria-label="Primary navigation">
            <?php juniper_theme_menu( 'primary' ); ?>
            <a class="js-button js-button--outline site-header__mobile-contact" href="<?php echo esc_url( juniper_theme_url( 'contact' ) ); ?>">Get in touch <span aria-hidden="true">↗</span></a>
        </nav>
        <a class="js-button js-button--outline site-header__contact" href="<?php echo esc_url( juniper_theme_url( 'contact' ) ); ?>">Get in touch <span aria-hidden="true">↗</span></a>
    </div>
    <dialog class="mobile-menu" id="mobile-menu" aria-label="Site menu">
        <div class="mobile-menu__panel">
            <div class="mobile-menu__header">
                <?php juniper_brand(); ?>
                <form method="dialog">
                    <button class="mobile-menu__close" type="submit" autofocus>
                        <span class="mobile-menu__close-icon" aria-hidden="true"></span>
                        <span class="screen-reader-text">Close menu</span>
                    </button>
                </form>
            </div>
            <div class="mobile-menu__body">
                <div class="mobile-menu__links">
                    <a class="mobile-menu__home" href="<?php echo esc_url( home_url( '/' ) ); ?>"<?php if ( is_front_page() ) : ?> aria-current="page"<?php endif; ?>>Home</a>
                    <div data-mobile-navigation></div>
                </div>
                <div class="mobile-menu__contact">
                    <a class="js-button js-button--green" href="<?php echo esc_url( juniper_theme_url( 'contact' ) ); ?>">Get in touch <span aria-hidden="true">↗</span></a>
                    <?php echo juniper_contact_links(); ?>
                </div>
            </div>
        </div>
    </dialog>
</header>
