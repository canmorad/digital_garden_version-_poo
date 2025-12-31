document.addEventListener('DOMContentLoaded', () => {
    const searchInput = document.querySelector('.search-box input');
    const filterSelect = document.querySelector('.filter');
    const userCards = document.querySelectorAll('.user-card');

    // Filtrer selon le status
    filterSelect.addEventListener('change', () => {
        const value = filterSelect.value;
        userCards.forEach(card => {
            if(value === 'all' || card.dataset.status === value) {
                card.style.display = 'block';
            } else {
                card.style.display = 'none';
            }
        });
    });

    // Rechercher par nom/email
    searchInput.addEventListener('input', () => {
        const query = searchInput.value.toLowerCase();
        userCards.forEach(card => {
            const name = card.querySelector('.user-name').textContent.toLowerCase();
            const email = card.querySelector('.user-email').textContent.toLowerCase();
            if(name.includes(query) || email.includes(query)) {
                card.style.display = 'block';
            } else {
                card.style.display = 'none';
            }
        });
    });

    // Accepter / Bloquer utilisateur
    userCards.forEach(card => {
        const accepterBtn = card.querySelector('.accepter');
        const bloquerBtn = card.querySelector('.bloquer');

        accepterBtn.addEventListener('click', () => {
            card.dataset.status = 'accepter';
            card.style.backgroundColor = '#e6ffed';
        });

        bloquerBtn.addEventListener('click', () => {
            card.dataset.status = 'bloque';
            card.style.backgroundColor = '#ffe6e6';
        });
    });
});
