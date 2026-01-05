// script.js - Script principal pour la bibliothèque

// ===== GESTION DU PRELOADER =====
window.addEventListener('load', function() {
    const preloader = document.getElementById('preloader');
    const progressBar = document.getElementById('progressBar');
    
    // Simulation de progression
    let progress = 0;
    const interval = setInterval(() => {
        progress += 5;
        progressBar.style.width = progress + '%';
        
        if (progress >= 100) {
            clearInterval(interval);
            setTimeout(() => {
                preloader.style.opacity = '0';
                preloader.style.visibility = 'hidden';
                document.body.style.overflow = 'visible';
            }, 500);
        }
    }, 100);
});

// ===== GESTION DE LA NAVIGATION =====
const navbar = document.getElementById('navbar');
const navToggle = document.getElementById('navToggle');
const navMenu = document.getElementById('navMenu');

// Navbar scroll effect
window.addEventListener('scroll', function() {
    if (window.scrollY > 100) {
        navbar.classList.add('scrolled');
    } else {
        navbar.classList.remove('scrolled');
    }
});

// Toggle mobile menu
if (navToggle && navMenu) {
    navToggle.addEventListener('click', function() {
        navMenu.classList.toggle('active');
        this.innerHTML = navMenu.classList.contains('active') 
            ? '<i class="fas fa-times"></i>' 
            : '<i class="fas fa-bars"></i>';
    });
}

// Close mobile menu on link click
document.querySelectorAll('.nav-link').forEach(link => {
    link.addEventListener('click', function() {
        navMenu.classList.remove('active');
        navToggle.innerHTML = '<i class="fas fa-bars"></i>';
    });
});

// ===== GESTION DE LA RECHERCHE =====
const searchToggle = document.getElementById('searchToggle');
const searchOverlay = document.getElementById('searchOverlay');
const searchClose = document.getElementById('searchClose');

if (searchToggle && searchOverlay && searchClose) {
    searchToggle.addEventListener('click', function() {
        searchOverlay.classList.add('active');
        document.body.style.overflow = 'hidden';
    });

    searchClose.addEventListener('click', function() {
        searchOverlay.classList.remove('active');
        document.body.style.overflow = 'visible';
    });

    // Close on escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && searchOverlay.classList.contains('active')) {
            searchOverlay.classList.remove('active');
            document.body.style.overflow = 'visible';
        }
    });

    // Handle search form submission
    document.getElementById('searchForm')?.addEventListener('submit', function(e) {
        e.preventDefault();
        const query = document.getElementById('searchInput').value;
        const category = document.getElementById('categoryFilter').value;
        const sort = document.getElementById('sortFilter').value;
        
        if (query.trim()) {
            // Redirection vers la page de résultats
            window.location.href = `books.html?search=${encodeURIComponent(query)}&category=${category}&sort=${sort}`;
        }
    });
}

// ===== GESTION DU CARROUSEL =====
let currentSlide = 0;
let autoSlideInterval;

function initCarousel() {
    const container = document.getElementById('carouselContainer');
    const prevBtn = document.getElementById('carouselPrev');
    const nextBtn = document.getElementById('carouselNext');
    const indicators = document.getElementById('carouselIndicators');
    
    if (!container) return;
    
    // Données de démonstration pour les livres
    const books = [
        {
            title: "L'Étranger",
            author: "Albert Camus",
            category: "Fiction",
            rating: 4.5,
            description: "Un classique de la littérature française qui explore l'absurdité de la vie à travers le personnage de Meursault.",
            featured: true
        },
        {
            title: "1984",
            author: "George Orwell",
            category: "Dystopie",
            rating: 4.8,
            description: "Une vision prophétique d'un futur totalitaire où la liberté individuelle est constamment menacée.",
            featured: false
        },
        {
            title: "Le Petit Prince",
            author: "Antoine de Saint-Exupéry",
            category: "Conte",
            rating: 4.9,
            description: "Un conte poétique et philosophique qui a touché des générations de lecteurs à travers le monde.",
            featured: true
        },
        {
            title: "Cosmos",
            author: "Carl Sagan",
            category: "Science",
            rating: 4.7,
            description: "Un voyage à travers l'univers qui explore les mystères de l'espace et notre place dans le cosmos.",
            featured: false
        },
        {
            title: "Sapiens",
            author: "Yuval Noah Harari",
            category: "Histoire",
            rating: 4.6,
            description: "Une brève histoire de l'humanité, de l'âge de pierre aux défis du XXIe siècle.",
            featured: true
        }
    ];
    
    // Créer les éléments du carrousel
    container.innerHTML = '';
    books.forEach((book, index) => {
        const bookElement = document.createElement('div');
        bookElement.className = `carousel-item ${book.featured ? 'featured' : ''}`;
        bookElement.innerHTML = `
            <div class="book-image">
                <img src="https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?w=800&fit=crop&q=80" alt="${book.title}">
            </div>
            <div class="book-info">
                <span class="book-category">${book.category}</span>
                <h3 class="book-title">${book.title}</h3>
                <p class="book-author">Par ${book.author}</p>
                <div class="book-rating">
                    <div class="stars">
                        ${'★'.repeat(Math.floor(book.rating))}${'☆'.repeat(5 - Math.floor(book.rating))}
                    </div>
                    <span class="rating-value">${book.rating}/5</span>
                </div>
                <p class="book-description">${book.description}</p>
                <div class="book-actions">
                    <button class="btn-book btn-details" onclick="viewBookDetails('${book.title}')">
                        <i class="fas fa-info-circle"></i>
                        Détails
                    </button>
                    <button class="btn-book btn-wishlist" onclick="addToWishlist('${book.title}')">
                        <i class="fas fa-heart"></i>
                        Ajouter
                    </button>
                </div>
            </div>
        `;
        container.appendChild(bookElement);
    });
    
    // Créer les indicateurs
    indicators.innerHTML = '';
    books.forEach((_, index) => {
        const indicator = document.createElement('button');
        indicator.className = `carousel-indicator ${index === 0 ? 'active' : ''}`;
        indicator.addEventListener('click', () => goToSlide(index));
        indicators.appendChild(indicator);
    });
    
    // Configuration des boutons
    if (prevBtn) {
        prevBtn.addEventListener('click', () => navigateCarousel(-1));
    }
    
    if (nextBtn) {
        nextBtn.addEventListener('click', () => navigateCarousel(1));
    }
    
    // Démarrer le défilement automatique
    startAutoSlide();
    
    // Pause au survol
    container.addEventListener('mouseenter', pauseAutoSlide);
    container.addEventListener('mouseleave', startAutoSlide);
}

function navigateCarousel(direction) {
    const items = document.querySelectorAll('.carousel-item');
    const indicators = document.querySelectorAll('.carousel-indicator');
    
    if (!items.length) return;
    
    currentSlide = (currentSlide + direction + items.length) % items.length;
    
    const container = document.getElementById('carouselContainer');
    container.style.transform = `translateX(-${currentSlide * (100 / 3)}%)`;
    
    // Mettre à jour les indicateurs
    indicators.forEach((indicator, index) => {
        indicator.classList.toggle('active', index === currentSlide);
    });
}

function goToSlide(index) {
    const items = document.querySelectorAll('.carousel-item');
    const indicators = document.querySelectorAll('.carousel-indicator');
    
    if (index >= 0 && index < items.length) {
        currentSlide = index;
        
        const container = document.getElementById('carouselContainer');
        container.style.transform = `translateX(-${currentSlide * (100 / 3)}%)`;
        
        // Mettre à jour les indicateurs
        indicators.forEach((indicator, i) => {
            indicator.classList.toggle('active', i === currentSlide);
        });
    }
}

function startAutoSlide() {
    if (autoSlideInterval) clearInterval(autoSlideInterval);
    autoSlideInterval = setInterval(() => navigateCarousel(1), 5000);
}

function pauseAutoSlide() {
    if (autoSlideInterval) {
        clearInterval(autoSlideInterval);
        autoSlideInterval = null;
    }
}

// ===== FONCTIONS DE GESTION DES LIVRES =====
function viewBookDetails(bookTitle) {
    alert(`Voir les détails du livre: ${bookTitle}`);
    // En production, rediriger vers la page de détails
    // window.location.href = `book-details.html?title=${encodeURIComponent(bookTitle)}`;
}

function addToWishlist(bookTitle) {
    // Récupérer la liste de lecture actuelle
    let wishlist = JSON.parse(localStorage.getItem('wishlist') || '[]');
    
    // Ajouter le livre s'il n'est pas déjà dans la liste
    if (!wishlist.includes(bookTitle)) {
        wishlist.push(bookTitle);
        localStorage.setItem('wishlist', JSON.stringify(wishlist));
        
        // Mettre à jour le compteur dans le badge utilisateur
        updateWishlistBadge();
        
        // Afficher une notification
        showNotification(`${bookTitle} a été ajouté à votre liste de lecture !`, 'success');
    } else {
        showNotification(`${bookTitle} est déjà dans votre liste de lecture.`, 'warning');
    }
}

function updateWishlistBadge() {
    const wishlist = JSON.parse(localStorage.getItem('wishlist') || '[]');
    const badge = document.querySelector('.user-badge');
    
    if (badge && wishlist.length > 0) {
        badge.setAttribute('data-count', wishlist.length);
        badge.style.display = 'flex';
    }
}

// ===== NOTIFICATIONS =====
function showNotification(message, type = 'info') {
    // Créer l'élément de notification
    const notification = document.createElement('div');
    notification.className = `notification notification-${type}`;
    notification.innerHTML = `
        <div class="notification-content">
            <i class="fas fa-${type === 'success' ? 'check-circle' : type === 'warning' ? 'exclamation-triangle' : 'info-circle'}"></i>
            <span>${message}</span>
        </div>
        <button class="notification-close" onclick="this.parentElement.remove()">
            <i class="fas fa-times"></i>
        </button>
    `;
    
    // Ajouter des styles pour la notification
    if (!document.querySelector('.notification-styles')) {
        const style = document.createElement('style');
        style.className = 'notification-styles';
        style.textContent = `
            .notification {
                position: fixed;
                top: 100px;
                right: 20px;
                background: white;
                border-radius: var(--radius);
                padding: 1rem 1.5rem;
                box-shadow: var(--shadow-xl);
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 1rem;
                z-index: 9999;
                animation: slideIn 0.3s ease;
                max-width: 400px;
                border-left: 4px solid var(--primary);
            }
            
            .notification-success {
                border-left-color: #27ae60;
            }
            
            .notification-warning {
                border-left-color: #f1c40f;
            }
            
            .notification-error {
                border-left-color: #e74c3c;
            }
            
            .notification-content {
                display: flex;
                align-items: center;
                gap: 0.75rem;
            }
            
            .notification-content i {
                font-size: 1.2rem;
            }
            
            .notification-close {
                background: none;
                border: none;
                color: var(--gray);
                cursor: pointer;
                padding: 0.25rem;
                border-radius: 4px;
                transition: var(--transition);
            }
            
            .notification-close:hover {
                color: var(--dark);
                background: rgba(0, 0, 0, 0.1);
            }
            
            @keyframes slideIn {
                from {
                    transform: translateX(100%);
                    opacity: 0;
                }
                to {
                    transform: translateX(0);
                    opacity: 1;
                }
            }
        `;
        document.head.appendChild(style);
    }
    
    // Ajouter la notification au document
    document.body.appendChild(notification);
    
    // Supprimer automatiquement après 5 secondes
    setTimeout(() => {
        if (notification.parentElement) {
            notification.remove();
        }
    }, 5000);
}

// ===== GESTION DE L'AUTHENTIFICATION =====
function checkAuthStatus() {
    const isLoggedIn = localStorage.getItem('isLoggedIn') === 'true';
    
    if (isLoggedIn) {
        // Mettre à jour l'avatar avec les données utilisateur
        const userData = JSON.parse(localStorage.getItem('userData') || '{}');
        const avatar = document.querySelector('.user-avatar img');
        
        if (avatar && userData.firstName) {
            const name = `${userData.firstName} ${userData.lastName}`;
            avatar.src = `https://ui-avatars.com/api/?name=${encodeURIComponent(name)}&background=c9a96e&color=2c1810&bold=true`;
        }
    }
}

// ===== INITIALISATION =====
document.addEventListener('DOMContentLoaded', function() {
    initCarousel();
    checkAuthStatus();
    updateWishlistBadge();
    
    // Mettre à jour les compteurs sur la page d'accueil
    if (document.getElementById('booksCount')) {
        // Ces valeurs pourraient venir d'une API en production
        document.getElementById('booksCount').textContent = '50,000+';
        document.getElementById('authorsCount').textContent = '2,500+';
        document.getElementById('usersCount').textContent = '15,000+';
    }
});

// ===== GESTION DU MODE RESPONSIVE =====
window.addEventListener('resize', function() {
    // Réinitialiser le carrousel pour le responsive
    const container = document.getElementById('carouselContainer');
    if (container) {
        container.style.transform = `translateX(-${currentSlide * (100 / 3)}%)`;
    }
});