document.addEventListener('DOMContentLoaded', () => {
    const filterSelect = document.querySelector('.filter');
    const searchInput = document.querySelector('.search-box input');
    const userCards = document.querySelectorAll('.user-card');

    function updateButtons(card) {
        const status = card.dataset.status;
        const accepterBtn = card.querySelector('.accepter');
        const bloquerBtn = card.querySelector('.bloquer');

        accepterBtn.disabled = false;
        bloquerBtn.disabled = false;
        accepterBtn.classList.remove('disabled');
        bloquerBtn.classList.remove('disabled');

        if (status === 'actif') {
            accepterBtn.disabled = true;
            accepterBtn.classList.add('disabled');
        }

        if (status === 'bloque') {
            bloquerBtn.disabled = true;
            bloquerBtn.classList.add('disabled');
        }
    }

    userCards.forEach(card => updateButtons(card));

    filterSelect.addEventListener('change', () => {
        const value = filterSelect.value;
        userCards.forEach(card => {
            card.style.display =
                value === 'all' || card.dataset.status === value
                    ? 'block'
                    : 'none';
        });
    });

    searchInput.addEventListener('input', () => {
        const q = searchInput.value.toLowerCase();
        userCards.forEach(card => {
            const name = card.querySelector('.user-name').textContent.toLowerCase();
            const email = card.querySelector('.user-email').textContent.toLowerCase();
            card.style.display =
                name.includes(q) || email.includes(q)
                    ? 'block'
                    : 'none';
        });
    });
});
