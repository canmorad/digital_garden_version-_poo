const addNoteBtn = document.querySelector('.add-note-btn');
const addNoteSection = document.querySelector('.add-note-section');
const closeNoteBtn = document.querySelector('.close-note');

const categoryBtn = document.querySelector('.category-btn');
const categorieAll = document.querySelector('.categorie-all');
const categorieItems = document.querySelectorAll('.categorie-item');
const categorySpan = categoryBtn.querySelector('span');
const categoryIcon = categoryBtn.querySelector('ion-icon, .fa-bookmark');

const themeModal = document.querySelector('.theme-modal');
const cancelTheme = document.querySelector('.cancel-theme');
const ajouterThemeBtn = document.querySelector('.ajouter-theme');

const importanceBtn = document.querySelector('.importance-btn');
const modaleEtoile = document.querySelector('.modale-etoile');
const importanceSpans = modaleEtoile.querySelectorAll('span');
const cardsNottes = document.querySelector('.notes-grid');
const deleteNote = document.querySelector('.delete-note');

cardsNottes.querySelectorAll('.note-card').forEach((card) => {
    card.addEventListener('click', () => {
        let id = card.getAttribute('id-note');
        let idTheme = card.getAttribute('idTheme');
        let nomTheme = card.getAttribute('nomTheme');
        let con = card.getAttribute('contenu');
        let imt = card.getAttribute('importance');
        addNoteSection.querySelector('.note-title-input').value = card.querySelector('.note-title').textContent;
        addNoteSection.querySelector('.idNote').value = id;
        addNoteSection.querySelector('.nom-categorie').textContent = nomTheme;
        addNoteSection.querySelector('.categorie-value').value = idTheme;
        addNoteSection.querySelector('.importance-value').value = imt;
        addNoteSection.querySelector('.nombre-etoile').textContent = imt;
        addNoteSection.querySelector('.note-content').value = con;
        addNoteSection.style.display = 'block';

        deleteNote.style.display = 'block';
        deleteNote.value = id;
    });
});

categoryBtn.addEventListener('click', () => {
    categorieAll.style.display = categorieAll.style.display === 'flex' ? 'none' : 'flex';
});

categorieItems.forEach(item => {
    item.addEventListener('click', () => {
        categorieItems.forEach(i => i.classList.remove('active'));
        item.classList.add('active');
        const name = item.querySelector('.name').textContent;
        categoryBtn.querySelector('span').textContent = name;
        const idTheme = item.getAttribute('data-theme');
        categoryBtn.querySelector('.categorie-value').value = idTheme;
        categorieAll.style.display = 'none';
    });
});

document.addEventListener('click', e => {
    if (!categoryBtn.contains(e.target) && !categorieAll.contains(e.target)) {
        categorieAll.style.display = 'none';
    }
});

// Show / Hide add-note section
addNoteBtn.addEventListener('click', () => {
    addNoteSection.style.display = 'block';
});

closeNoteBtn.addEventListener('click', () => {
    addNoteSection.style.display = 'none';
});

// Toggle category dropdown
categoryBtn.addEventListener('click', (e) => {
    e.stopPropagation();
    categorieAll.classList.toggle('show');
});

document.addEventListener('click', () => {
    categorieAll.classList.remove('show');
});

// Select a category
categorieItems.forEach(item => {
    item.addEventListener('click', () => {
        categorieItems.forEach(i => i.classList.remove('active'));
        item.classList.add('active');

        const name = item.querySelector('.name').textContent;
        const iconColor = item.querySelector('.icon').style.color || '#211A2C';

        categorySpan.textContent = name;
        categoryIcon.style.color = iconColor;

        categorieAll.classList.remove('show');
    });
});

// Open / Close Theme modal
ajouterThemeBtn.addEventListener('click', () => {
    themeModal.style.display = 'flex';
});

cancelTheme.addEventListener('click', () => {
    themeModal.style.display = 'none ';
});

themeModal.addEventListener('click', (e) => {
    if (e.target === themeModal) {
        themeModal.style.display = 'none';
    }
});

// Open / Close Importance modal
importanceBtn.addEventListener('click', (e) => {
    e.stopPropagation();
    modaleEtoile.style.display = modaleEtoile.style.display === 'flex' ? 'none' : 'flex';
});

importanceSpans.forEach(span => {
    span.addEventListener('click', () => {
        const value = span.dataset.importance;
        importanceBtn.querySelector('.importance-value').value = span.getAttribute('data-importance');
        importanceBtn.querySelector('span').textContent = `Importance: ${value}`;
        modaleEtoile.style.display = 'none';
    });
});

document.addEventListener('click', (e) => {
    if (!importanceBtn.contains(e.target)) {
        modaleEtoile.style.display = 'none';
    }
});

//

const dropdown = document.querySelector('.custom-dropdown');
const modal = document.querySelector('.dropdown-modal');
const options = modal.querySelectorAll('.dropdown-option');

dropdown.addEventListener('click', e => {
    e.stopPropagation();
    modal.style.display = 'flex';
});

options.forEach(opt => {
    opt.addEventListener('click', () => {
        dropdown.querySelector('.icon').innerHTML = opt.querySelector('.icon').innerHTML;
        dropdown.querySelector('.text').textContent = opt.querySelector('.text').textContent;
        modal.style.display = 'none';
    });
});

modal.addEventListener('click', e => { if (e.target === modal) modal.style.display = 'none'; });

document.addEventListener('click', e => { if (!dropdown.contains(e.target)) modal.style.display = 'none'; });


