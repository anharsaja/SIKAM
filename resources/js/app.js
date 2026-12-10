import './bootstrap';

const sidebar = document.getElementById('appSidebar');
const toggle = document.getElementById('mobileSidebarToggle');
const overlay = document.getElementById('appSidebarOverlay');
const closeButton = sidebar?.querySelector('.sidebar-close');

function setSidebar(open) {
    sidebar?.classList.toggle('is-open', open);
    overlay?.classList.toggle('is-open', open);
    document.body.classList.toggle('sidebar-open', open);
}

toggle?.addEventListener('click', () => setSidebar(true));
overlay?.addEventListener('click', () => setSidebar(false));
closeButton?.addEventListener('click', () => setSidebar(false));

sidebar?.querySelectorAll('a').forEach((link) => {
    link.addEventListener('click', () => setSidebar(false));
});

window.addEventListener('resize', () => {
    if (window.innerWidth >= 1024) setSidebar(false);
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
