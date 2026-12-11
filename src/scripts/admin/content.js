// Header menu editor: add and remove link rows. New rows are cloned from a
// <template> in the page, so markup lives in one place.
export default function content() {
    const list = document.querySelector('.js-links-wrapper');
    const add = document.querySelector('.js-add-link');
    const template = document.getElementById('link-row-template');
    if (!list || !add || !template) return;

    let lastKey = parseInt(list.dataset.lastKey || '0', 10);

    list.addEventListener('click', (event) => {
        const button = event.target.closest('.js-remove-link');
        if (!button) return;
        button.closest('.js-links-item').remove();
        add.focus();
    });

    add.addEventListener('click', () => {
        lastKey += 1;
        const html = template.innerHTML.replaceAll('__KEY__', String(lastKey));
        list.insertAdjacentHTML('beforeend', html);
        list.lastElementChild.querySelector('input').focus();
    });
}
