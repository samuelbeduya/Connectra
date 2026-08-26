document.addEventListener("DOMContentLoaded", function() {

    if (typeof bootstrap !== 'undefined') {
        var welcomeModal = new bootstrap.Modal(document.getElementById('welcomeModal'));
        welcomeModal.show();
    }

});