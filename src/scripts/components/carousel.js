import Swiper from 'swiper';
import {A11y, Autoplay, EffectFade, Keyboard, Navigation, Pagination} from 'swiper/modules';

Swiper.use([A11y, Autoplay, EffectFade, Keyboard, Navigation, Pagination]);

// Hero slider: slides cross-fade (no half-visible neighbours at the edges),
// autoplay every 6 s, paused while the pointer or keyboard focus is on it.
const DELAY = 6000;

class Carousel {
    constructor(container) {
        this.container = container;
    }

    init() {
        const root = document.querySelector(this.container);
        if (!root) {
            return;
        }
        const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const many = root.querySelectorAll('.swiper-slide').length > 1;
        root.style.setProperty('--hero-delay', `${DELAY}ms`);
        if (reduce || !many) {
            root.classList.add('is-static');
        }

        const swiper = new Swiper(root, {
            effect: 'fade',
            fadeEffect: {crossFade: true},
            rewind: many,
            pagination: {
                el: `${this.container} .swiper-pagination`,
                clickable: true,
            },
            navigation: {
                nextEl: `${this.container} .hero__arrow--next`,
                prevEl: `${this.container} .hero__arrow--prev`,
            },
            autoplay: reduce || !many ? false : {
                delay: DELAY,
                disableOnInteraction: false,
                pauseOnMouseEnter: true,
            },
            keyboard: {enabled: true, onlyInViewport: true},
            a11y: {enabled: true},
            speed: reduce ? 0 : 700,
        });

        if (!swiper.autoplay || reduce || !many) {
            return;
        }
        swiper.on('autoplayPause', () => root.classList.add('is-paused'));
        swiper.on('autoplayResume', () => root.classList.remove('is-paused'));
        // Keyboard users: stop while a link or bullet inside the slider has focus.
        root.addEventListener('focusin', () => {
            swiper.autoplay.stop();
            root.classList.add('is-paused');
        });
        root.addEventListener('focusout', (event) => {
            if (!root.contains(event.relatedTarget)) {
                root.classList.remove('is-paused');
                swiper.autoplay.start();
            }
        });
    }
}

export default Carousel;
