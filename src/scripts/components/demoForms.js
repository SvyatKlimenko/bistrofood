// The booking and newsletter forms have no back end in this demo.
// Validate them in the browser and say plainly that nothing is sent.
const demoForms = () => {
    document.querySelectorAll('.js-demo-form').forEach((form) => {
        form.addEventListener('submit', (event) => {
            event.preventDefault();
            const note = form.querySelector('.js-demo-note');
            form.classList.add('was-validated');
            if (!form.checkValidity()) {
                if (note) note.hidden = true;
                return;
            }
            if (note) note.hidden = false;
        });
    });
};

export default demoForms;
