document.addEventListener('DOMContentLoaded', () => {

    iniciarInteracciones();

    if (document.querySelector('.filters-container')) {
        iniciarFiltrosTutorias();
    }

    // Solo activar filtro de búsqueda en páginas de listado de sesiones/tutores
    // Nunca en login ni registro (tienen loginForm/registerForm)
    const esFormularioAuth = document.getElementById('loginForm') || document.getElementById('registerForm');
    if (!esFormularioAuth && document.querySelector('.search-input') && document.querySelector('.session-card')) {
        iniciarFiltroBusqueda();
    }
});

function iniciarInteracciones() {

    const userProfileTrigger = document.getElementById('userProfileTrigger');
    const userProfileMenu = document.getElementById('userProfileMenu');

    if (userProfileTrigger && userProfileMenu) {

        userProfileTrigger.addEventListener('click', (e) => {
            e.stopPropagation();
            userProfileMenu.classList.toggle('active');
        });

        document.addEventListener('click', (e) => {
            if (!userProfileMenu.contains(e.target) && !userProfileTrigger.contains(e.target)) {
                userProfileMenu.classList.remove('active');
            }
        });

        userProfileMenu.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', () => {
                userProfileMenu.classList.remove('active');
            });
        });
    }

    const notifBtn = document.querySelector('.notification-button');
    if (notifBtn) {
        notifBtn.addEventListener('click', () => {
            window.location.href = 'notificaciones.html';
        });
    }
}

function iniciarFiltrosTutorias() {
    const buttons = document.querySelectorAll('.filter-btn');
    const cards = document.querySelectorAll('.session-card');

    buttons.forEach(btn => {
        btn.addEventListener('click', () => {
            buttons.forEach(b => {
                b.style.background = '#2A2A2A';
                b.style.color = '#00FF88';
            });
            btn.style.background = '#00FF88';
            btn.style.color = '#1A1A1A';

            const filter = btn.dataset.filter;

            cards.forEach(card => {
                const status = card.dataset.status;
                if (filter === 'all' || status === filter) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    });
}

function iniciarFiltroBusqueda() {
    const searchInput = document.querySelector('.search-input');
    const cards = document.querySelectorAll('.session-card');

    if (!searchInput) return;

    searchInput.addEventListener('input', (e) => {
        const term = e.target.value.toLowerCase();

        cards.forEach(card => {
            const title = card.querySelector('.session-title')?.textContent.toLowerCase() || '';
            const tutor = card.querySelector('.session-tutor')?.textContent.toLowerCase() || '';
            const badges = Array.from(card.querySelectorAll('.status-badge')).map(b => b.textContent.toLowerCase()).join(' ');

            if (title.includes(term) || tutor.includes(term) || badges.includes(term)) {
                card.style.display = 'block';
            } else {
                card.style.display = 'none';
            }
        });
    });
}
