document.querySelectorAll('[data-modal-open]').forEach((button) => {
    button.addEventListener('click', () => {
        const modal = document.getElementById(button.dataset.modalOpen);
        if (!modal) return;

        if (button.dataset.fillModal) {
            const row = JSON.parse(button.dataset.fillModal);
            modal.querySelectorAll('[data-field]').forEach((field) => {
                field.value = row[field.dataset.field] ?? '';
            });
        }

        modal.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
        modal.querySelector('input, select, textarea, button')?.focus();
    });
});

document.querySelectorAll('[data-modal-close]').forEach((button) => {
    button.addEventListener('click', () => closeModal(button.closest('.modal')));
});

document.querySelectorAll('.modal').forEach((modal) => {
    modal.addEventListener('click', (event) => {
        if (event.target === modal) closeModal(modal);
    });
});

document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') {
        document.querySelectorAll('.modal:not(.hidden)').forEach(closeModal);
    }
});

function closeModal(modal) {
    if (!modal) return;
    modal.classList.add('hidden');
    document.body.classList.remove('overflow-hidden');
}

const sidebarButton = document.getElementById('sidebarButton');
const sidebar = document.getElementById('sidebar');

sidebarButton?.addEventListener('click', () => {
    sidebar?.classList.toggle('hidden');
    sidebar?.classList.toggle('block');
});
