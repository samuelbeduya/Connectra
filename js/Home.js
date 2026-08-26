  document.addEventListener('DOMContentLoaded', function() {
            var myModal = new bootstrap.Modal(document.getElementById('welcomeModal'));
            myModal.show();
            
            setTimeout(function() {
                var toast = new bootstrap.Toast(document.getElementById('welcomeToast'));
                toast.show();
            }, 2000);
        });