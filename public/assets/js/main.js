
// ==========================================
// POLIGESTIÓN - JAVASCRIPT GENERAL
// ==========================================

document.addEventListener('DOMContentLoaded', function () {

    // ======================================
    // MENÚ LATERAL
    // ======================================

    const menuToggle = document.getElementById('menuToggle');
    const sidebar = document.getElementById('sidebar');

    if (!menuToggle || !sidebar) {
        return;
    }

    function cerrarMenu() {
        sidebar.classList.remove('show');
        menuToggle.setAttribute('aria-expanded', 'false');
    }

    // ABRIR Y CERRAR MENÚ

    menuToggle.addEventListener('click', function () {

        const abierto = sidebar.classList.toggle('show');

        menuToggle.setAttribute(
            'aria-expanded',
            String(abierto)
        );

    });

    // CERRAR AL HACER CLIC FUERA

    document.addEventListener('click', function (evento) {

        if (window.innerWidth < 992 &&
            !sidebar.contains(evento.target) &&
            !menuToggle.contains(evento.target)) {

            cerrarMenu();

        }

    });

    // CERRAR CON LA TECLA ESCAPE

    document.addEventListener('keydown', function (evento) {

        if (evento.key === 'Escape') {
            cerrarMenu();
        }

    });

    // RESTABLECER AL CAMBIAR DE RESOLUCIÓN

    window.addEventListener('resize', function () {

        if (window.innerWidth >= 992) {
            cerrarMenu();
        }

    });

});
