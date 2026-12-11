import createProductImagePreview from "./admin/formImagePreview";
import content from "./admin/content";
import confirmForms from "./admin/confirmForms";

document.addEventListener('DOMContentLoaded', function () {
    createProductImagePreview();
    content();
    confirmForms();
});
