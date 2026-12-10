document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('form[data-confirm-delete]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            if (!window.confirm('Yakin ingin menghapus data ini?')) {
                event.preventDefault();
            }
        });
    });
});
