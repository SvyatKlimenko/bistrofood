import Swiper, {A11y, Keyboard, Pagination} from 'swiper';

Swiper.use([A11y, Keyboard, Pagination]);

class Carousel {
    constructor(container) {
        this.container = container;
    }

    init() {
        if (!document.querySelector(this.container)) {
            return;
        }
        // eslint-disable-next-line no-new
        new Swiper(this.container, {
            pagination: {
                el: `${this.container} .swiper-pagination`,
                clickable: true,
            },
            keyboard: {enabled: true, onlyInViewport: true},
            a11y: {enabled: true},
            grabCursor: true,
            speed: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 0 : 600,
        });
    }
}

export default Carousel;
