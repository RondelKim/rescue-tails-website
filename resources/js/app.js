// Example: If you pass pets data from PHP, use window.pets or fetch via AJAX
const pets = window.pets || []; // fallback if not set

// Modal functionality
const modal = document.getElementById('pet-modal');
const closeBtn = document.querySelector('.close');

document.addEventListener('click', (e) => {
    if (e.target.classList.contains('view-more')) {
        const index = e.target.dataset.index;
        const pet = pets[index];
        if (pet) {
            document.getElementById('modal-image').src = pet.image;
            document.getElementById('modal-name').textContent = pet.name;
            document.getElementById('modal-breed').textContent = pet.breed;
            document.getElementById('modal-age').textContent = pet.age;
            document.getElementById('modal-description').textContent = pet.description;
            modal.style.display = 'flex';
        }
    }
});

if (closeBtn) {
    closeBtn.addEventListener('click', () => {
        modal.style.display = 'none';
    });
}

window.addEventListener('click', (e) => {
    if (e.target === modal) {
        modal.style.display = 'none';
    }
});

// Button actions
const donateBtn = document.querySelector('.donate-btn');
if (donateBtn) {
    donateBtn.addEventListener('click', () => alert('Thank you for donating!'));
}

const bannerButtons = document.querySelectorAll('.banner-buttons button');
if (bannerButtons[0]) {
    bannerButtons[0].addEventListener('click', () => alert('Joined successfully!'));
}
if (bannerButtons[1]) {
    bannerButtons[1].addEventListener('click', () => alert('Discovering more...'));
}

const newsletterBtn = document.querySelector('.newsletter button');
if (newsletterBtn) {
    newsletterBtn.addEventListener('click', (e) => {
        e.preventDefault();
        alert('Subscribed successfully!');
    });
}

// Search input
const searchInput = document.getElementById('search-input');
if (searchInput) {
    searchInput.addEventListener('keypress', (e) => {
        if (e.key === 'Enter') {
            e.target.form.submit();
        }
    });
}