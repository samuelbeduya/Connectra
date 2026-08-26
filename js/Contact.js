document.addEventListener('DOMContentLoaded', () => {
    const dateInput = document.getElementById('reservation-date');
    if (dateInput) dateInput.min = new Date().toISOString().split('T')[0];

    document.querySelectorAll('form[data-success-message]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            event.preventDefault();
            if (!form.checkValidity()) {
                form.reportValidity();
                return;
            }

            const message = document.getElementById('formToastMessage');
            const toastElement = document.getElementById('formToast');
            if (message) message.textContent = form.dataset.successMessage;
            if (toastElement && typeof bootstrap !== 'undefined') new bootstrap.Toast(toastElement).show();
            form.reset();
        });
    });
});
