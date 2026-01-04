// Gestionnaire de recherche
class SearchManager {
    static async searchBooks(query, searchType = 'all') {
        try {
            const response = await AjaxHandler.get('php/search.php', {
                query: query,
                'search-type': searchType
            });
            
            if (response.success) {
                return {
                    success: true,
                    books: response.books,
                    count: response.count
                };
            } else {
                return {
                    success: false,
                    error: response.error
                };
            }
        } catch (error) {
            console.error('Erreur de recherche:', error);
            return {
                success: false,
                error: 'Erreur de connexion au serveur'
            };
        }
    }
    
    static displaySearchResults(books, containerId) {
        const container = document.getElementById(containerId);
        
        if (!container) return;
        
        if (books.length === 0) {
            container.innerHTML = `
                <div class="no-results">
                    <i class="fas fa-search"></i>
                    <h3>Aucun résultat trouvé</h3>
                    <p>Essayez avec d'autres termes de recherche ou explorez notre collection complète.</p>
                    <a href="index.html" class="btn-primary">Retour à l'accueil</a>
                </div>
            `;
            return;
        }
        
        let html = '';
        
        books.forEach(book => {
            const imageUrl = book.image_url || 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?ixlib=rb-4.0.3&auto=format&fit=crop&w=300&q=80';
            
            html += `
                <div class="book-card" data-book-id="${book.id}">
                    <div class="book-cover">
                        <img src="${imageUrl}" alt="${book.titre}">
                    </div>
                    <div class="book-info">
                        <h3>${book.titre}</h3>
                        <p class="book-author">${book.auteur}</p>
                        <p class="book-publisher">${book.maison_edition}</p>
                        <div class="book-availability">
                            <span class="availability-dot ${book.nombre_exemplaires > 0 ? 'available' : 'unavailable'}"></span>
                            <span>${book.nombre_exemplaires > 0 ? 'Disponible' : 'Indisponible'}</span>
                        </div>
                        <div class="book-actions">
                            <a href="details.html?id=${book.id}" class="btn-primary">
                                <i class="fas fa-info-circle"></i> Détails
                            </a>
                            <button class="btn-secondary add-to-wishlist" data-book-id="${book.id}">
                                <i class="fas fa-plus"></i> Liste
                            </button>
                        </div>
                    </div>
                </div>
            `;
        });
        
        container.innerHTML = html;
        
        // Ajouter les écouteurs d'événements pour les boutons "Ajouter à la liste"
        container.querySelectorAll('.add-to-wishlist').forEach(button => {
            button.addEventListener('click', function() {
                const bookId = this.getAttribute('data-book-id');
                WishlistManager.addToWishlist(bookId, this);
            });
        });
    }
    
    static async loadBookDetails(bookId) {
        try {
            const response = await AjaxHandler.get('php/book_operations.php', {
                id: bookId
            });
            
            if (response.success) {
                return {
                    success: true,
                    book: response.book
                };
            } else {
                return {
                    success: false,
                    error: response.error
                };
            }
        } catch (error) {
            console.error('Erreur de chargement des détails:', error);
            return {
                success: false,
                error: 'Erreur de connexion au serveur'
            };
        }
    }
    
    static displayBookDetails(book) {
        // Mettre à jour les éléments de la page avec les détails du livre
        const elements = {
            'book-title': book.titre,
            'book-author': book.auteur,
            'book-publisher': book.maison_edition,
            'book-description': book.description || 'Aucune description disponible.',
            'book-availability': `${book.nombre_exemplaires} exemplaire(s) disponible(s)`,
            'info-author': book.auteur,
            'info-publisher': book.maison_edition,
            'info-copies': book.nombre_exemplaires,
            'info-genre': book.genre || 'Non spécifié',
            'info-year': book.annee_publication || 'Non spécifié',
            'info-isbn': book.isbn || 'Non spécifié'
        };
        
        Object.keys(elements).forEach(id => {
            const element = document.getElementById(id);
            if (element) {
                element.textContent = elements[id];
            }
        });
        
        // Mettre à jour l'image si disponible
        const bookCover = document.getElementById('book-cover');
        if (bookCover && book.image_url) {
            bookCover.src = book.image_url;
            bookCover.alt = book.titre;
        }
        
        // Mettre à jour le bouton d'ajout à la liste
        const addButton = document.getElementById('add-to-wishlist-btn');
        if (addButton) {
            addButton.setAttribute('data-book-id', book.id);
            
            // Vérifier si le livre est déjà dans la liste de lecture
            WishlistManager.isInWishlist(book.id).then(isInWishlist => {
                if (isInWishlist) {
                    addButton.innerHTML = '<i class="fas fa-check"></i> Déjà dans la liste';
                    addButton.classList.remove('btn-primary');
                    addButton.classList.add('btn-success');
                    addButton.disabled = true;
                }
            });
        }
    }
}

// Utilisation globale
window.SearchManager = SearchManager;