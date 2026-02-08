import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;


Alpine.start();
document.addEventListener('DOMContentLoaded', () => {
    const body = document.body;

    const successMessage = body.dataset.success;
    const errorMessage   = body.dataset.error;

    if (successMessage) {
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: successMessage,
            timer: 3000,
            showConfirmButton: false
        });
    }

    if (errorMessage) {
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: errorMessage
        });
    }
});
