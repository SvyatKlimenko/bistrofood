import Swiper, {A11y, Navigation, Pagination} from 'swiper';
Swiper.use([A11y, Navigation, Pagination]);
class Carousel {
    constructor(container, pagination) {
        this.container = container;
        this.pagination = pagination;
    }

    init() {
        const swiper = new Swiper(this.container, {
            pagination: {
                el: `${this.container} .swiper-pagination`,
                dynamicBullets: true,
                clickable: true
            },
            navigation: {
                nextEl: `${this.container} .swiper-button-next`,
                prevEl: `${this.container} .swiper-button-prev`,
            },
            grabCursor: true,
            slidesPerView: 1,
            spaceBetween: 24,
            breakpoints: {
                768: { slidesPerView: 2 },
            },
            speed: 600,
        });
    }
}

export default Carousel;