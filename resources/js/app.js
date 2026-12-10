import './bootstrap';

localStorage.removeItem('sikam-theme');
document.documentElement.removeAttribute('data-theme');
document.body?.classList.remove('theme-dark', 'theme-changing');

const sidebar = document.getElementById('appSidebar');
const closeButton = sidebar?.querySelector('.sidebar-close');

closeButton?.addEventListener('click', () => {
    sidebar?.classList.remove('is-open');
    document.body.classList.remove('sidebar-open');
});

window.addEventListener('resize', () => {
    if (window.innerWidth >= 1024) {
        sidebar?.classList.remove('is-open');
        document.body.classList.remove('sidebar-open');
    }
});

const addUserModal = document.getElementById('addUserModal');
const openAddUserModal = document.getElementById('openAddUserModal');
const closeAddUserModal = document.getElementById('closeAddUserModal');
const cancelAddUserModal = document.getElementById('cancelAddUserModal');

function setAddUserModal(open) {
    if (!addUserModal) return;
    addUserModal.classList.toggle('hidden', !open);
    addUserModal.classList.toggle('flex', open);
    document.body.classList.toggle('sidebar-open', open);
}

openAddUserModal?.addEventListener('click', () => setAddUserModal(true));
closeAddUserModal?.addEventListener('click', () => setAddUserModal(false));
cancelAddUserModal?.addEventListener('click', () => setAddUserModal(false));
addUserModal?.addEventListener('click', (event) => {
    if (event.target === addUserModal) setAddUserModal(false);
});
document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') setAddUserModal(false);
});

if (document.body.dataset.openAddUser === 'true') setAddUserModal(true);
