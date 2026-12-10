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
