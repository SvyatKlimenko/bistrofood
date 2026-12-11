// Ask before destructive admin actions. The text comes from data-confirm,
// because the Content-Security-Policy does not allow inline handlers.
const confirmForms = () => {
    document.querySelectorAll('form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            if (!window.confirm(form.dataset.confirm)) {
                event.preventDefault();
            }
        });
    });
};

export default confirmForms;
