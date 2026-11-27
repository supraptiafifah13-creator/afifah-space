import Swal from 'sweetalert2';

document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('form.form-delete').forEach((form) => {
        form.addEventListener('submit', async (event) => {
            event.preventDefault();
            if (form.dataset.confirming === 'true') return;

            form.dataset.confirming = 'true';
            try {
                const result = await Swal.fire({
                    title: 'Konfirmasi penghapusan',
                    text: form.dataset.confirmMessage || 'Yakin ingin menghapus data ini?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, hapus',
                    cancelButtonText: 'Batal',
                    confirmButtonColor: '#b4233c',
                    reverseButtons: true,
                });

                if (result.isConfirmed) form.submit();
            } finally {
                delete form.dataset.confirming;
            }
        });
    });

    document.querySelectorAll('form.js-confirm-logout').forEach((form) => {
        form.addEventListener('submit', async (event) => {
            event.preventDefault();
            if (form.dataset.confirming === 'true') return;

            form.dataset.confirming = 'true';
            try {
                const result = await Swal.fire({
                    title: 'Konfirmasi keluar',
                    text: form.dataset.confirmMessage || 'Yakin ingin keluar dari panel admin?',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, keluar',
                    cancelButtonText: 'Batal',
                    confirmButtonColor: '#8865b5',
                    reverseButtons: true,
                });

                if (result.isConfirmed) form.submit();
            } finally {
                delete form.dataset.confirming;
            }
        });
    });
});
