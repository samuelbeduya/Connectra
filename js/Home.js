document.addEventListener('DOMContentLoaded', () => {
    if (typeof bootstrap === 'undefined') return;

    const modalElement = document.getElementById('welcomeModal');
    const toastElement = document.getElementById('welcomeToast');

    if (modalElement) new bootstrap.Modal(modalElement).show();
    if (toastElement) setTimeout(() => new bootstrap.Toast(toastElement).show(), 2000);
});
