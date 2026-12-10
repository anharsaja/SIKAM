import './bootstrap';

localStorage.removeItem('sikam-theme');
document.documentElement.removeAttribute('data-theme');
document.body?.classList.remove('theme-dark', 'theme-changing');

const sidebar = document.getElementById('appSidebar');
const sidebarToggle = document.getElementById('mobileSidebarToggle');
const sidebarOverlay = document.getElementById('appSidebarOverlay');
const closeButton = sidebar?.querySelector('.sidebar-close');

function setSidebar(open) {
    if (!sidebar) return;

    sidebar.classList.toggle('is-open', open);
    document.body.classList.toggle('sidebar-open', open);
    sidebarToggle?.setAttribute('aria-expanded', open ? 'true' : 'false');
    sidebarOverlay?.setAttribute('aria-hidden', open ? 'false' : 'true');

    if (open) {
        sidebar.querySelector('a, button')?.focus({ preventScroll: true });
    } else {
        sidebarToggle?.focus({ preventScroll: true });
    }
}

sidebarToggle?.addEventListener('click', () => {
    setSidebar(!sidebar?.classList.contains('is-open'));
});
closeButton?.addEventListener('click', () => setSidebar(false));
sidebarOverlay?.addEventListener('click', () => setSidebar(false));

sidebar?.querySelectorAll('nav a').forEach((link) => {
    link.addEventListener('click', () => {
        if (window.innerWidth < 1024) setSidebar(false);
    });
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
    document.body.classList.toggle('modal-open', open);
}

openAddUserModal?.addEventListener('click', () => setAddUserModal(true));
closeAddUserModal?.addEventListener('click', () => setAddUserModal(false));
cancelAddUserModal?.addEventListener('click', () => setAddUserModal(false));
addUserModal?.addEventListener('click', (event) => {
    if (event.target === addUserModal) setAddUserModal(false);
});
document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') {
        setSidebar(false);
        setAddUserModal(false);
    }
});

if (document.body.dataset.openAddUser === 'true') setAddUserModal(true);
