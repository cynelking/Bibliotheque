// Script JavaScript pour les fonctionnalités interactives

document.addEventListener('DOMContentLoaded', function() {
    // Animation des cartes de livre
    const bookCards = document.querySelectorAll('.book-card');
    bookCards.forEach((card, index) => {
        card.style.animationDelay = `${index * 0.1}s`;
    });

    // Scroll reveal pour tout élément marqué .reveal
    const reveals = document.querySelectorAll('.reveal');
    if ('IntersectionObserver' in window && reveals.length) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12 });

        reveals.forEach((el, i) => {
            el.style.transitionDelay = `${i * 80}ms`;
            observer.observe(el);
        });
    }
    
    // Validation des formulaires
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            const requiredInputs = this.querySelectorAll('input[required], textarea[required]');
            let isValid = true;
            
            requiredInputs.forEach(input => {
                if (!input.value.trim()) {
                    isValid = false;
                    input.style.borderColor = '#e74c3c';
                } else {
                    input.style.borderColor = '#ddd';
                }
            });
            
            if (!isValid) {
                e.preventDefault();
                alert('Veuillez remplir tous les champs obligatoires.');
            }
        });
    });
    
    // Recherche en temps réel (exemple)
    const searchInput = document.querySelector('.search-form input');
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            // Ici, on pourrait implémenter une recherche AJAX
            console.log('Recherche:', this.value);
        });
    }
    
    // Gestion des messages flash
    const messages = document.querySelectorAll('.error-message, .success-message');
    messages.forEach(message => {
        setTimeout(() => {
            message.style.opacity = '0';
            message.style.transition = 'opacity 0.5s ease';
            setTimeout(() => message.remove(), 500);
        }, 5000);
    });
    
    // Confirmation avant suppression
    const deleteButtons = document.querySelectorAll('.btn-action.delete, .btn-remove');
    deleteButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            if (!confirm('Êtes-vous sûr de vouloir effectuer cette action ?')) {
                e.preventDefault();
            }
        });
    });
    
    // Prévisualisation des URLs d'image
    const imageUrlInput = document.getElementById('image_url');
    if (imageUrlInput) {
        imageUrlInput.addEventListener('change', function() {
            const preview = document.getElementById('image-preview');
            if (!preview) {
                const previewDiv = document.createElement('div');
                previewDiv.id = 'image-preview';
                previewDiv.style.marginTop = '10px';
                imageUrlInput.parentNode.appendChild(previewDiv);
            }
            
            if (this.value) {
                document.getElementById('image-preview').innerHTML = `
                    <img src="${this.value}" alt="Aperçu" style="max-width: 100px; border-radius: 5px;">
                    <p style="font-size: 0.8rem; color: #7f8c8d;">Aperçu de l'image</p>
                `;
            }
        });
    }
    
    // Gestion des favoris
    const wishlistButtons = document.querySelectorAll('.btn-wishlist');
    wishlistButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            if (this.classList.contains('added')) {
                e.preventDefault();
                this.innerHTML = '<i class="fas fa-plus"></i> À Lire';
                this.classList.remove('added');
                this.style.background = '#e74c3c';
            }
        });
    });
});

// Fonction pour mettre à jour le compteur d'exemplaires
function updateCopiesCount(bookId, change) {
    const counter = document.querySelector(`.copies-count[data-book="${bookId}"]`);
    if (counter) {
        let current = parseInt(counter.textContent);
        current += change;
        counter.textContent = current;
        
        // Mettre à jour la couleur selon la disponibilité
        if (current === 0) {
            counter.style.color = '#e74c3c';
            counter.style.fontWeight = 'bold';
        } else {
            counter.style.color = '#2ecc71';
        }
    }
}

// Fonction pour filtrer les livres
function filterBooks(criteria) {
    const books = document.querySelectorAll('.book-card');
    books.forEach(book => {
        const title = book.querySelector('h3').textContent.toLowerCase();
        const author = book.querySelector('.author').textContent.toLowerCase();
        
        if (title.includes(criteria.toLowerCase()) || author.includes(criteria.toLowerCase())) {
            book.style.display = 'block';
        } else {
            book.style.display = 'none';
        }
    });
}