import { Offcanvas } from 'bootstrap';
import './modal-form';

const sidebar = document.querySelector('#appSidebar');
const sidebarToggle = document.querySelector('[data-sidebar-toggle]');
const desktopLayout = window.matchMedia('(min-width: 992px)');

if (sidebar && sidebarToggle) {
    const updateSidebarToggle = () => {
        if (!desktopLayout.matches) {
            document.body.classList.remove('sidebar-collapsed');
        }

        const isCollapsed = document.body.classList.contains('sidebar-collapsed');
        sidebarToggle.setAttribute('aria-expanded', String(desktopLayout.matches && !isCollapsed));
        sidebarToggle.setAttribute('aria-label', desktopLayout.matches
            ? (isCollapsed ? 'Perbesar menu' : 'Perkecil menu')
            : 'Buka menu');
    };

    updateSidebarToggle();
    desktopLayout.addEventListener('change', updateSidebarToggle);
    sidebar.addEventListener('shown.bs.offcanvas', updateSidebarToggle);
    sidebar.addEventListener('hidden.bs.offcanvas', updateSidebarToggle);

    sidebarToggle.addEventListener('click', () => {
        if (desktopLayout.matches) {
            const isCollapsed = document.body.classList.toggle('sidebar-collapsed');

            sidebarToggle.setAttribute('aria-expanded', String(!isCollapsed));
            sidebarToggle.setAttribute('aria-label', isCollapsed ? 'Perbesar menu' : 'Perkecil menu');

            return;
        }

        Offcanvas.getOrCreateInstance(sidebar).toggle();
    });
}
