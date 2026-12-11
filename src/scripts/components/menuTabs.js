// Menu filter: the tabs are hidden without JavaScript, so the full menu always shows.
export default function menuTabs() {
    const tabs = document.querySelector('.js-menu-tabs');
    const grid = document.querySelector('.js-menu-grid');
    if (!tabs || !grid) {
        return;
    }
    tabs.hidden = false;
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    tabs.addEventListener('click', (event) => {
        const button = event.target.closest('[data-filter]');
        if (!button) {
            return;
        }
        const filter = button.dataset.filter;
        tabs.querySelectorAll('[data-filter]').forEach((tab) => {
            const active = tab === button;
            tab.classList.toggle('is-active', active);
            tab.setAttribute('aria-pressed', String(active));
        });
        grid.querySelectorAll('.dish').forEach((dish) => {
            const show = !filter || dish.dataset.category === filter;
            dish.hidden = !show;
            if (show && !reduceMotion) {
                dish.animate([{ opacity: 0, transform: 'translateY(8px)' }, { opacity: 1, transform: 'none' }], { duration: 250, easing: 'ease-out' });
            }
        });
    });
}
