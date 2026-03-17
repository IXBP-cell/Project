// Navbar Scroll
window.addEventListener('scroll', function() {
    const navbar = document.querySelector('.navbar');
    if(window.scrollY > 50){
        navbar.style.backgroundColor = 'rgba(11,13,23,0.95)';
        navbar.style.transition = '0.3s';
    } else {
        navbar.style.backgroundColor = 'var(--dark-blue)';
    }
});

// Admin Post Form
const rentalForm = document.getElementById('rentalForm');
const rentalsContainer = document.getElementById('rentals').querySelector('.row');

rentalForm.addEventListener('submit', function(e) {
    e.preventDefault();

    const name = document.getElementById('rentalName').value;
    const location = document.getElementById('rentalLocation').value;
    const price = document.getElementById('rentalPrice').value;
    const category = document.getElementById('rentalCategory').value;
    const image = document.getElementById('rentalImage').value;

    const rentalCard = document.createElement('div');
    rentalCard.classList.add('col-md-4');
    rentalCard.innerHTML = `
        <div class="rental-card card shadow-sm">
            <div class="card-img-container">
                <span class="price-tag">₱${price}</span>
                <img src="${image}" alt="${name}">
            </div>
            <div class="card-body p-4">
                <h5 class="fw-bold">${name}</h5>
                <p class="text-muted small">${location}</p>
                <div class="d-flex justify-content-between text-muted small border-top pt-3">
                    <span>Category: ${category}</span>
                </div>
            </div>
        </div>
    `;

    rentalsContainer.appendChild(rentalCard);
    rentalForm.reset();
});
