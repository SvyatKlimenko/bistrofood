// Order modal: fills in the chosen dish and keeps the totals in sync.
const money = (value) => (Number.isFinite(value) ? value : 0).toFixed(2);
const priceHtml = (value) => `$<span class="price">${money(value)}</span>`;

const buyProduct = () => {
    const form = document.querySelector('#buyForm');
    if (!form) {
        return;
    }

    const id = form.querySelector('#productIdField'),
        quantity = form.querySelector('.js-product-quantity'),
        name = form.querySelector('.js-product-name'),
        price = form.querySelector('.js-product-price'),
        total = form.querySelector('.js-product-total'),
        finalPrice = form.querySelector('.final-price'),
        extras = form.querySelectorAll('.additional-item');

    let unitPrice = 0;

    const extraTotal = (item) => {
        const toggle = item.querySelector('.additional-toggle'),
            qty = parseInt(item.querySelector('.additional-qty').value, 10) || 0,
            single = parseFloat(item.querySelector('.additional-price').textContent) || 0;
        return toggle.checked ? qty * single : 0;
    };

    const recalc = () => {
        const mainQty = parseInt(quantity.value, 10) || 0;
        const mainTotal = mainQty * unitPrice;
        total.innerHTML = priceHtml(mainTotal);

        let sum = mainTotal;
        extras.forEach((item) => {
            const value = extraTotal(item);
            item.querySelector('.additional-total').innerHTML = value ? priceHtml(value) : '';
            sum += value;
        });
        finalPrice.textContent = money(sum);
    };

    document.querySelectorAll('.product').forEach((button) => {
        button.addEventListener('click', () => {
            const data = button.dataset;
            unitPrice = parseFloat(data.price) || 0;
            id.value = data.id;
            name.textContent = data.name;
            price.innerHTML = priceHtml(unitPrice);
            quantity.max = String(Math.min(99, parseInt(data.qty, 10) || 1));
            quantity.value = '1';
            extras.forEach((item) => {
                item.querySelector('.additional-toggle').checked = false;
                const qty = item.querySelector('.additional-qty');
                qty.disabled = true;
                qty.value = '';
            });
            recalc();
        });
    });

    quantity.addEventListener('input', recalc);

    extras.forEach((item) => {
        const toggle = item.querySelector('.additional-toggle'),
            qty = item.querySelector('.additional-qty');
        toggle.addEventListener('change', () => {
            qty.disabled = !toggle.checked;
            qty.value = toggle.checked ? '1' : '';
            recalc();
        });
        qty.addEventListener('input', recalc);
    });
};

export default buyProduct;
