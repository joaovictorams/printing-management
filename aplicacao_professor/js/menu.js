const modal = document.querySelector('.modal-container');
const toggleMenu = document.querySelector('.menu');
const searchInput = document.querySelector('#txtBusca');
const cards = document.querySelectorAll('.container_arquivoRece');

function menuDropDown() {
    if (!toggleMenu) {
        return;
    }

    toggleMenu.classList.toggle('active');
}

function openModal() {
    if (!modal) {
        return;
    }

    modal.classList.add('active');
}

function closseModal() {
    if (!modal) {
        return;
    }

    modal.classList.remove('active');
}

function applySearchFilter(event) {
    const value = event.target.value.toLowerCase().trim();

    cards.forEach((card) => {
        const text = card.dataset.search || '';
        const matches = text.includes(value);
        card.style.display = matches ? 'block' : 'none';
    });
}

if (searchInput) {
    searchInput.addEventListener('input', applySearchFilter);
}

document.addEventListener('click', (event) => {
    if (!toggleMenu || !toggleMenu.classList.contains('active')) {
        return;
    }

    const actionRoot = document.querySelector('.action');
    const profileButton = document.querySelector('.profile-trigger');

    const clickedInsideMenu = actionRoot?.contains(event.target);
    const clickedProfileButton = profileButton?.contains(event.target);

    if (!clickedInsideMenu && !clickedProfileButton) {
        toggleMenu.classList.remove('active');
    }
});
