// Show the chosen photo before the dish is saved, with a way to clear it.
const createProductImagePreview = () => {
    const input = document.getElementById('formFile');
    const output = document.querySelector('.js-image-preview');
    if (!input || !output) return;

    let objectUrl = null;
    const render = () => {
        if (objectUrl) URL.revokeObjectURL(objectUrl);
        objectUrl = null;
        output.replaceChildren();
        const file = input.files[0];
        if (!file) return;

        objectUrl = URL.createObjectURL(file);
        const img = document.createElement('img');
        img.src = objectUrl;
        img.alt = 'Preview of the new photo';
        const clear = document.createElement('button');
        clear.type = 'button';
        clear.className = 'chip-button';
        clear.textContent = 'Remove';
        clear.addEventListener('click', () => {
            input.value = '';
            render();
            input.focus();
        });
        output.append(img, clear);
    };

    input.addEventListener('change', render);
};

export default createProductImagePreview;
