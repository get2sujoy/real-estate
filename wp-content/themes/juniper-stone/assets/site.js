const siteHeader = document.querySelector('.site-header');
const menuToggle = siteHeader?.querySelector('.site-nav__toggle');
const mobileMenu = siteHeader?.querySelector('.mobile-menu');

if (siteHeader) {
    const updateHeader = () => siteHeader.classList.toggle('is-scrolled', window.scrollY > 24);
    window.addEventListener('scroll', updateHeader, { passive: true });
    updateHeader();
}

if (menuToggle && typeof mobileMenu?.showModal === 'function') {
    siteHeader.dataset.mobileMenuReady = 'true';
    const primaryNav = siteHeader.querySelector('#primary-navigation');
    const desktopContact = siteHeader.querySelector('.site-header__contact');
    const mobileNav = mobileMenu.querySelector('[data-mobile-navigation]');
    const mobileWidth = window.matchMedia('(max-width: 800px)');

    const placeNavigation = () => {
        if (mobileWidth.matches) {
            mobileNav.append(primaryNav);
            menuToggle.hidden = false;
        } else {
            if (mobileMenu.open) {
                mobileMenu.close();
            }
            desktopContact.before(primaryNav);
            menuToggle.hidden = true;
        }
    };

    menuToggle.addEventListener('click', () => {
        mobileMenu.showModal();
        menuToggle.setAttribute('aria-expanded', 'true');
        document.documentElement.classList.add('mobile-menu-open');
    });

    mobileMenu.addEventListener('close', () => {
        menuToggle.setAttribute('aria-expanded', 'false');
        document.documentElement.classList.remove('mobile-menu-open');
        if (mobileWidth.matches) {
            menuToggle.focus({ preventScroll: true });
        }
    });
    mobileMenu.addEventListener('click', (event) => {
        if (event.target === mobileMenu && event.clientX < mobileMenu.getBoundingClientRect().left) {
            mobileMenu.close();
        }
    });
    mobileWidth.addEventListener('change', placeNavigation);
    placeNavigation();
}

const requestedSlides = new WeakMap();
document.documentElement.classList.add('hero-slider-ready');

document.addEventListener('click', async (event) => {
    const control = event.target.closest('[data-slide-step]');
    if (!control) return;

    const slider = control.closest('[data-hero-slider]');
    const slides = [...slider.querySelectorAll('[data-slide-caption]')];
    const active = slides.findIndex((slide) => !slide.hidden);
    const requested = requestedSlides.get(slider) ?? active;
    const next = (requested + Number(control.dataset.slideStep) + slides.length) % slides.length;
    requestedSlides.set(slider, next);

    const photo = slides[next].querySelector('img');
    if (photo) {
        photo.loading = 'eager';
        try {
            await photo.decode();
        } catch {
            // Keep the controls available if one of the images cannot load.
        }
    }
    if (requestedSlides.get(slider) !== next) return;

    for (const [index, slide] of slides.entries()) {
        slide.hidden = index !== next;
        slide.classList.toggle('juniper-hero__slide--entering', index === next && next !== active);
    }
    const caption = slides[next].dataset.slideCaption;
    const displayNumber = (number) => String(number).padStart(2, '0');
    slider.querySelector('.juniper-hero__caption').textContent = caption;
    slider.querySelector('[data-slide-counter]').textContent = `${displayNumber(next + 1)} / ${displayNumber(slides.length)}`;
    slider.querySelector('[data-slide-announcement]').textContent = `Photo ${next + 1} of ${slides.length}${caption ? `. ${caption}` : ''}`;
});

const formFeedback = document.querySelector('[data-form-feedback]');
if (formFeedback) {
    window.addEventListener('load', () => formFeedback.focus(), { once: true });
}
