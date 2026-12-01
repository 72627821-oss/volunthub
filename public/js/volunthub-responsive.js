
/*
 * VOLUNTHUB - NAVEGACION RESPONSIVE GLOBAL
 * No modifica rutas, formularios ni autenticacion.
 */

document.addEventListener('DOMContentLoaded', () => {
    const mobileQuery = window.matchMedia('(max-width: 991.98px)');

    // 1. Menus laterales de los paneles
    const sidebar = document.querySelector(
        '.sidebar, .vh-sidebar'
    );

    if (sidebar) {
        const toggle = document.createElement('button');

        toggle.type = 'button';
        toggle.className = 'vh-sidebar-toggle';
        toggle.textContent = '☰';
        toggle.setAttribute('aria-label', 'Abrir menú');
        toggle.setAttribute('aria-expanded', 'false');

        const backdrop = document.createElement('div');
        backdrop.className = 'vh-sidebar-backdrop';

        document.body.appendChild(toggle);
        document.body.appendChild(backdrop);

        function closeSidebar() {
            sidebar.classList.remove('vh-sidebar-open');
            backdrop.classList.remove('vh-show');
            toggle.setAttribute('aria-expanded', 'false');
            toggle.setAttribute('aria-label', 'Abrir menú');
            toggle.textContent = '☰';
            document.body.style.overflow = '';
        }

        function openSidebar() {
            sidebar.classList.add('vh-sidebar-open');
            backdrop.classList.add('vh-show');
            toggle.setAttribute('aria-expanded', 'true');
            toggle.setAttribute('aria-label', 'Cerrar menú');
            toggle.textContent = '✕';
            document.body.style.overflow = 'hidden';
        }

        toggle.addEventListener('click', () => {
            if (sidebar.classList.contains('vh-sidebar-open')) {
                closeSidebar();
            } else {
                openSidebar();
            }
        });

        backdrop.addEventListener('click', closeSidebar);

        sidebar.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', closeSidebar);
        });

        mobileQuery.addEventListener('change', () => {
            closeSidebar();
        });

        document.addEventListener('keydown', event => {
            if (event.key === 'Escape') {
                closeSidebar();
            }
        });
    }

    // 2. Menus Bootstrap que no tienen hamburguesa
    document.querySelectorAll('.navbar').forEach(navbar => {
        if (navbar.querySelector('.navbar-toggler')) {
            return;
        }

        const menu = navbar.querySelector('.navbar-nav');

        if (!menu) {
            return;
        }

        const toggle = document.createElement('button');
        toggle.type = 'button';
        toggle.className = 'vh-responsive-toggle';
        toggle.textContent = '☰';
        toggle.setAttribute('aria-label', 'Abrir navegación');
        toggle.setAttribute('aria-expanded', 'false');

        menu.classList.add('vh-auto-mobile-nav');

        const parent = menu.parentElement;

        if (!parent) {
            return;
        }

        parent.style.position = 'relative';
        parent.insertBefore(toggle, menu);

        toggle.addEventListener('click', () => {
            const opened = menu.classList.toggle('vh-menu-open');

            toggle.textContent = opened ? '✕' : '☰';
            toggle.setAttribute('aria-expanded', String(opened));
            toggle.setAttribute(
                'aria-label',
                opened ? 'Cerrar navegación' : 'Abrir navegación'
            );
        });

        mobileQuery.addEventListener('change', () => {
            menu.classList.remove('vh-menu-open');
            toggle.textContent = '☰';
            toggle.setAttribute('aria-expanded', 'false');
        });
    });

    // 3. Tablas anchas
    document.querySelectorAll('table').forEach(table => {
        if (table.closest('.table-responsive, .vh-table-scroll')) {
            return;
        }

        const wrapper = document.createElement('div');
        wrapper.className = 'vh-table-scroll';
        wrapper.setAttribute('role', 'region');
        wrapper.setAttribute('aria-label', 'Tabla desplazable');
        wrapper.setAttribute('tabindex', '0');

        table.parentNode.insertBefore(wrapper, table);
        wrapper.appendChild(table);
    });

    // 4. Imagenes y videos
    document.querySelectorAll('img').forEach(img => {
        if (!img.hasAttribute('loading')) {
            img.setAttribute('loading', 'lazy');
        }
    });
});
