// Script principal d'initialisation
document.addEventListener('DOMContentLoaded', function() {
    console.log('Cynel Books - Bibliothèque en ligne chargée');
    
    // Vérifier l'authentification
    AuthManager.checkLogin();
    
    // Initialiser les fonctionnalités selon la page
    const currentPage = window.location.pathname.split('/').pop();
    
    switch(currentPage) {
        case 'index.html':
        case '':
            initHomePage();
            break;
        case 'results.html':
            initResultsPage();
            break;
        case 'details.html':
            initDetailsPage();
            break;
        case 'wishlist.html':
            initWishlistPage();
            break;
        case 'admin.html':
            // L'admin est géré par admin-manager.js
            break;
        case 'login.html':
        case 'register.html':
            initAuthPages();
            break;
    }
    
    // Initialiser les écouteurs d'événements globaux
    initGlobalEvents();
});

function initHomePage() {
    // Gérer la recherche
    const searchForm = document.getElementById('search-form');
    if (searchForm) {
        searchForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const query = this.querySelector('input[name="query"]').value;
            const searchType = this.querySelector('select[name="search-type"]').value;
            
            if (query.trim()) {
                window.location.href = `results.html?query=${encodeURIComponent(query)}&search-type=${searchType}`;
            }
        });
    }
}

function initResultsPage() {
    // Charger les résultats de recherche
    const params = new URLSearchParams(window.location.search);
    const query = params.get('query');
    const searchType = params.get('search-type') || 'all';
    
    if (query) {
        // Mettre à jour le titre
        const pageTitle = document.querySelector('.page-header h1');
        if (pageTitle) {
            pageTitle.innerHTML = `<i class="fas fa-search"></i> Résultats pour "${query}"`;
        }
        
        // Effectuer la recherche
        SearchManager.searchBooks(query, searchType).then(response => {
            if (response.success) {
                // Mettre à jour le compteur de résultats
                const resultCount = document.getElementById('result-count');
                if (resultCount) {
                    resultCount.textContent = response.count;
                }
                
                // Afficher les résultats
                SearchManager.displaySearchResults(response.books, 'books-grid');
            } else {
                // Afficher une erreur
                const booksGrid = document.getElementById('books-grid');
                if (booksGrid) {
                    booksGrid.innerHTML = `
                        <div class="error-message">
                            <i class="fas fa-exclamation-triangle"></i>
                            <h3>Erreur de recherche</h3>
                            <p>${response.error}</p>
                        </div>
                    `;
                }
            }
        });
    }
}

function initDetailsPage() {
    // Charger les détails du livre
    const params = new URLSearchParams(window.location.search);
    const bookId = params.get('id');
    
    if (bookId) {
        SearchManager.loadBookDetails(bookId).then(response => {
            if (response.success) {
                SearchManager.displayBookDetails(response.book);
                
                // Gérer l'ajout à la liste de lecture
                const addButton = document.getElementById('add-to-wishlist-btn');
                if (addButton) {
                    addButton.addEventListener('click', async function() {
                        if (!AuthManager.isLoggedIn()) {
                            alert('Veuillez vous connecter pour ajouter des livres à votre liste.');
                            window.location.href = 'login.html';
                            return;
                        }
                        
                        const result = await WishlistManager.addToWishlist(bookId);
                        if (result.success) {
                            this.innerHTML = '<i class="fas fa-check"></i> Ajouté à la liste';
                            this.classList.remove('btn-primary');
                            this.classList.add('btn-success');
                            this.disabled = true;
                        }
                    });
                }
            } else {
                // Afficher une erreur
                const container = document.querySelector('.book-details-container');
                if (container) {
                    container.innerHTML = `
                        <div class="error-message">
                            <i class="fas fa-exclamation-triangle"></i>
                            <h3>Livre non trouvé</h3>
                            <p>${response.error}</p>
                            <a href="index.html" class="btn-primary">Retour à l'accueil</a>
                        </div>
                    `;
                }
            }
        });
    }
}

function initWishlistPage() {
    // Charger la liste de lecture
    loadWishlist();
    
    // Gérer le bouton "Vider la liste"
    const clearButton = document.getElementById('clear-wishlist');
    if (clearButton) {
        clearButton.addEventListener('click', function() {
            if (confirm('Êtes-vous sûr de vouloir vider toute votre liste de lecture ?')) {
                WishlistManager.clearWishlist().then(result => {
                    if (result.success) {
                        loadWishlist();
                    }
                });
            }
        });
    }
    
    async function loadWishlist() {
        const response = await WishlistManager.getWishlist();
        if (response.success) {
            WishlistManager.displayWishlist(response.wishlist, 'wishlist-books');
        } else {
            // Afficher une erreur
            const container = document.getElementById('wishlist-books');
            if (container) {
                container.innerHTML = `
                    <div class="error-message">
                        <i class="fas fa-exclamation-triangle"></i>
                        <h3>Erreur de chargement</h3>
                        <p>${response.error}</p>
                    </div>
                `;
            }
        }
    }
}

function initAuthPages() {
    // La gestion de l'authentification est déjà faite par auth-manager.js
    // Ajouter des validations supplémentaires si nécessaire
    
    // Gérer l'affichage/masquage du mot de passe
    const showPasswordBtns = document.querySelectorAll('.show-password');
    showPasswordBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const passwordInput = this.closest('.input-with-icon').querySelector('input[type="password"], input[type="text"]');
            const icon = this.querySelector('i');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        });
    });
    
    // Vérification de la force du mot de passe sur la page d'inscription
    const passwordInput = document.getElementById('password');
    const confirmPasswordInput = document.getElementById('confirm-password');
    const strengthBar = document.getElementById('strength-bar');
    const strengthText = document.getElementById('strength-text');
    const passwordMatch = document.getElementById('password-match');
    
    if (passwordInput && strengthBar && strengthText) {
        passwordInput.addEventListener('input', function() {
            checkPasswordStrength(this.value, strengthBar, strengthText);
            
            if (confirmPasswordInput && passwordMatch) {
                checkPasswordMatch(this.value, confirmPasswordInput.value, passwordMatch);
            }
        });
    }
    
    if (confirmPasswordInput && passwordMatch) {
        confirmPasswordInput.addEventListener('input', function() {
            if (passwordInput) {
                checkPasswordMatch(passwordInput.value, this.value, passwordMatch);
            }
        });
    }
}

function initGlobalEvents() {
    // Gérer l'ajout à la liste de lecture depuis n'importe quelle page
    document.addEventListener('click', function(e) {
        if (e.target.closest('.add-to-wishlist')) {
            const button = e.target.closest('.add-to-wishlist');
            const bookId = button.getAttribute('data-book-id');
            
            WishlistManager.addToWishlist(bookId, button);
        }
    });
}

// Fonctions utilitaires
function checkPasswordStrength(password, strengthBar, strengthText) {
    let strength = 0;
    
    // Longueur minimale
    if (password.length >= 8) strength += 25;
    
    // Contient des minuscules et majuscules
    if (/[a-z]/.test(password) && /[A-Z]/.test(password)) strength += 25;
    
    // Contient des chiffres
    if (/\d/.test(password)) strength += 25;
    
    // Contient des caractères spéciaux
    if (/[^a-zA-Z0-9]/.test(password)) strength += 25;
    
    // Mettre à jour la barre de progression
    strengthBar.style.width = `${strength}%`;
    
    // Mettre à jour le texte
    if (strength === 0) {
        strengthBar.style.backgroundColor = '#e74c3c';
        strengthText.textContent = 'Très faible';
        strengthText.style.color = '#e74c3c';
    } else if (strength <= 50) {
        strengthBar.style.backgroundColor = '#f39c12';
        strengthText.textContent = 'Faible';
        strengthText.style.color = '#f39c12';
    } else if (strength <= 75) {
        strengthBar.style.backgroundColor = '#3498db';
        strengthText.textContent = 'Moyen';
        strengthText.style.color = '#3498db';
    } else {
        strengthBar.style.backgroundColor = '#2ecc71';
        strengthText.textContent = 'Fort';
        strengthText.style.color = '#2ecc71';
    }
}

function checkPasswordMatch(password, confirmPassword, matchElement) {
    if (password === confirmPassword && password.length > 0) {
        matchElement.textContent = 'Les mots de passe correspondent.';
        matchElement.style.color = '#2ecc71';
    } else if (confirmPassword.length > 0) {
        matchElement.textContent = 'Les mots de passe ne correspondent pas.';
        matchElement.style.color = '#e74c3c';
    } else {
        matchElement.textContent = '';
    }
}