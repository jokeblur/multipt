import { Offcanvas } from 'bootstrap';
import './modal-form';

const sidebar = document.querySelector('#appSidebar');
const sidebarToggle = document.querySelector('[data-sidebar-toggle]');
const desktopLayout = window.matchMedia('(min-width: 992px)');

if (sidebar && sidebarToggle) {
    const updateSidebarToggle = () => {
        if (!desktopLayout.matches) {
            document.body.classList.remove('sidebar-collapsed');
        }

        const isCollapsed = document.body.classList.contains('sidebar-collapsed');
        sidebarToggle.setAttribute('aria-expanded', String(desktopLayout.matches && !isCollapsed));
        sidebarToggle.setAttribute('aria-label', desktopLayout.matches
            ? (isCollapsed ? 'Perbesar menu' : 'Perkecil menu')
            : 'Buka menu');
    };

    updateSidebarToggle();
    desktopLayout.addEventListener('change', updateSidebarToggle);
    sidebar.addEventListener('shown.bs.offcanvas', updateSidebarToggle);
    sidebar.addEventListener('hidden.bs.offcanvas', updateSidebarToggle);

    sidebarToggle.addEventListener('click', () => {
        if (desktopLayout.matches) {
            const isCollapsed = document.body.classList.toggle('sidebar-collapsed');

            sidebarToggle.setAttribute('aria-expanded', String(!isCollapsed));
            sidebarToggle.setAttribute('aria-label', isCollapsed ? 'Perbesar menu' : 'Perkecil menu');

            return;
        }

        Offcanvas.getOrCreateInstance(sidebar).toggle();
    });
}

const publicCarousel = document.querySelector('[data-public-carousel]');

if (publicCarousel) {
    if (publicCarousel.dataset.carouselInitialized === 'true') {
        // The fallback is already initialized from the welcome page.
    } else {
    publicCarousel.dataset.carouselInitialized = 'true';
    const slides = [...publicCarousel.querySelectorAll('.public-carousel-slide')];
    const dots = [...publicCarousel.querySelectorAll('[data-carousel-dot]')];
    const previousButton = publicCarousel.querySelector('[data-carousel-prev]');
    const nextButton = publicCarousel.querySelector('[data-carousel-next]');
    let activeSlide = 0;
    let carouselTimer;

    const showSlide = (index) => {
        activeSlide = (index + slides.length) % slides.length;

        slides.forEach((slide, slideIndex) => {
            slide.classList.toggle('is-active', slideIndex === activeSlide);
        });

        dots.forEach((dot, dotIndex) => {
            const isActive = dotIndex === activeSlide;
            dot.classList.toggle('is-active', isActive);
            dot.setAttribute('aria-selected', String(isActive));
        });
    };

    const restartTimer = () => {
        window.clearInterval(carouselTimer);
        carouselTimer = window.setInterval(() => showSlide(activeSlide + 1), 5500);
    };

    previousButton?.addEventListener('click', () => {
        showSlide(activeSlide - 1);
        restartTimer();
    });

    nextButton?.addEventListener('click', () => {
        showSlide(activeSlide + 1);
        restartTimer();
    });

    dots.forEach((dot) => {
        dot.addEventListener('click', () => {
            showSlide(Number(dot.dataset.carouselDot));
            restartTimer();
        });
    });

    publicCarousel.addEventListener('mouseenter', () => window.clearInterval(carouselTimer));
    publicCarousel.addEventListener('mouseleave', restartTimer);

    if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        restartTimer();
    }
    }
}
