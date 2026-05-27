document.addEventListener('DOMContentLoaded', function () {
    var deleteForms = document.querySelectorAll('form[data-confirm-delete="true"]');

    if (!deleteForms.length || typeof Swal === 'undefined') {
        return;
    }

    deleteForms.forEach(function (form) {
        form.addEventListener('submit', function (event) {
            event.preventDefault();

            var message = form.getAttribute('data-confirm-message') || 'هل أنت متأكد من تنفيذ عملية الحذف؟';

            Swal.fire({
                title: 'تأكيد الحذف',
                text: message,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'نعم، احذف',
                cancelButtonText: 'إلغاء',
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                reverseButtons: true,
            }).then(function (result) {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });
});

