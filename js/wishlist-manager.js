// Gestionnaire de liste de lecture
class WishlistManager {
    static async getWishlist() {
        try {
            const response = await AjaxHandler.get('php/wishlist_operations.php');
            
            if (response.success) {
                return {
                    success: true,
                    wishlist: response.wishlist,
                    count: response.count
                };
            } else {
                return {
                    success: false,
                    error: response.error
                };
            }
        } catch (error) {
            console.error('Erreur de récupération de la liste:', error);
            return {
                success: false,
                error: 'Erreur de connexion au serveur'
            };
        }
    }
    
    static async addToWishlist(bookId, button = null) {
        if (!AuthManager.isLoggedIn()) {
            alert('Veuillez vous connecter pour ajouter des livres à votre liste.');
            window.location.href = 'login.html';
            return;
        }
        
        try {
            const response = await AjaxHandler.post('php/wishlist_operations.php', {
                action: 'add',
                book_id: bookId
            });
            
            if (response.success) {
                // Mettre à jour le bouton si fourni
                if (button) {
                    button.innerHTML = '<i class="fas fa-check"></i> Ajouté';
                    button.classList.remove('btn-secondary');
                    button.classList.add('btn-success');
                    button.disabled = true;
                }
                
                // Afficher une notification
                this.showNotification('Livre ajouté à votre liste de lecture !', 'success');
                
                return { success: true };
            } else {
                this.showNotification(response.error, 'error');
                return { success: false, error: response.error };
            }
        } catch (error) {
            console.error('Erreur d\'ajout à la liste:', error);
            this.showNotification('Erreur de connexion au serveur', 'error');
            return {
                success: false,
                error: 'Erreur de connexion au serveur'
            };
        }
    }
    
    static async removeFromWishlist(bookId) {
        try {
            const response = await AjaxHandler.post('php/wishlist_operations.php', {
                action: 'remove',
                book_id: bookId
            });
            
            if (response.success) {
                this.showNotification('Livre retiré de votre liste de lecture.', 'success');
                return { success: true };
            } else {
                this.showNotification(response.error, 'error');
                return { success: false, error: response.error };
            }
        } catch (error) {
            console.error('Erreur de retrait de la liste:', error);
            this.showNotification('Erreur de connexion au serveur', 'error');
            return {
                success: false,
                error: 'Erreur de connexion au serveur'
            };
        }
    }
    
    static async clearWishlist() {
        try {
            const response = await AjaxHandler.delete('php/wishlist_operations.php', {
                action: 'clear'
            });
            
            if (response.success) {
                this.showNotification('Liste de lecture vidée avec succès.', 'success');
                return { success: true };
            } else {
                this.showNotification(response.error, 'error');
                return { success: false, error: response.error };
            }
        } catch (error) {
            console.error('Erreur de vidage de la liste:', error);
            this.showNotification('Erreur de connexion au serveur', 'error');
            return {
                success: false,
                error: 'Erreur de connexion au serveur'
            };
        }
    }
    
    static async isInWishlist(bookId) {
        try {
            const response = await this.getWishlist();
            
            if (response.success) {
                return response.wishlist.some(book => book.id == bookId);
            }
            return false;
        } catch (error) {
            console.error('Erreur de vérification:', error);
            return false;
        }
    }
    
    static displayWishlist(books, containerId) {
        const container = document.getElementById(containerId);
        
        if (!container) return;
        
        if (!books || books.length === 0) {
            container.innerHTML = `
                <div class="empty-state" id="empty-wishlist">
                    <i class="fas fa-list"></i>
                    <h3>Votre liste de lecture est vide</h3>
                    <p>Ajoutez des livres à votre liste pour les retrouver facilement plus tard.</p>
                    <a href="index.html" class="btn-primary">Explorer les livres</a>
                </div>
            `;
            return;
        }
        
        let html = '';
        let totalReadingHours = 0;
        
        books.forEach((book, index) => {
            const imageUrl = book.image_url || 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?ixlib=rb-4.0.3&auto=format&fit=crop&w-300&q=80';
            const description = book.description ? 
                (book.description.length > 150 ? book.description.substring(0, 150) + '...' : book.description) : 
                'Aucune description disponible.';
            
            // Estimation: 8 heures de lecture par livre
            totalReadingHours += 8;
            
            html += `
                <div class="wishlist-book" data-book-id="${book.id}">
                    <div class="wishlist-book-cover">
                        <img src="${imageUrl}" alt="${book.titre}">
                    </div>
                    <div class="wishlist-book-info">
                        <h3>${book.titre}</h3>
                        <p class="wishlist-book-author">${book.auteur}</p>
                        <p class="wishlist-book-description">${description}</p>
                        <div class="wishlist-book-meta">
                            <span><i class="fas fa-building"></i> ${book.maison_edition}</span>
                            <span><i class="fas fa-copy"></i> ${book.nombre_exemplaires} exemplaire(s)</span>
                        </div>
                    </div>
                    <div class="wishlist-book-actions">
                        <a href="details.html?id=${book.id}" class="btn-primary">
                            <i class="fas fa-eye"></i> Voir
                        </a>
                        <button class="btn-danger remove-from-wishlist" data-book-id="${book.id}" data-index="${index}">
                            <i class="fas fa-trash"></i> Retirer
                        </button>
                    </div>
                </div>
            `;
        });
        
        container.innerHTML = html;
        
        // Mettre à jour les statistiques
        const totalBooksElement = document.getElementById('total-books');
        const readingTimeElement = document.getElementById('reading-time');
        
        if (totalBooksElement) {
            totalBooksElement.textContent = books.length;
        }
        
        if (readingTimeElement) {
            readingTimeElement.textContent = totalReadingHours;
        }
        
        // Ajouter les écouteurs d'événements pour les boutons de suppression
        container.querySelectorAll('.remove-from-wishlist').forEach(button => {
            button.addEventListener('click', async function() {
                const bookId = this.getAttribute('data-book-id');
                const confirmed = confirm('Voulez-vous vraiment retirer ce livre de votre liste ?');
                
                if (confirmed) {
                    const result = await WishlistManager.removeFromWishlist(bookId);
                    if (result.success) {
                        // Recharger la liste
                        const wishlistResponse = await WishlistManager.getWishlist();
                        if (wishlistResponse.success) {
                            WishlistManager.displayWishlist(wishlistResponse.wishlist, containerId);
                        }
                    }
                }
            });
        });
    }
    
    static showNotification(message, type = 'info') {
        // Créer l'élément de notification
        const notification = document.createElement('div');
        notification.className = `notification notification-${type}`;
        notification.innerHTML = `
            <div class="notification-content">
                <i class="fas fa-${type === 'success' ? 'check-circle' : type === 'error' ? 'exclamation-circle' : 'info-circle'}"></i>
                <span>${message}</span>
            </div>
            <button class="notification-close">&times;</button>
        `;
        
        // Style de la notification
        notification.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 15px 20px;
            background: ${type === 'success' ? '#2ecc71' : type === 'error' ? '#e74c3c' : '#3498db'};
            color: white;
            border-radius: 4px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            z-index: 10000;
            display: flex;
            align-items: center;
            justify-content: space-between;
            min-width: 300px;
            max-width: 400px;
            animation: slideIn 0.3s ease;
        `;
        
        // Style du contenu
        const contentStyle = `
            display: flex;
            align-items: center;
            gap: 10px;
            flex: 1;
        `;
        notification.querySelector('.notification-content').style.cssText = contentStyle;
        
        // Style du bouton de fermeture
        const closeButton = notification.querySelector('.notification-close');
        closeButton.style.cssText = `
            background: none;
            border: none;
            color: white;
            font-size: 1.2rem;
            cursor: pointer;
            margin-left: 15px;
        `;
        
        // Ajouter au body
        document.body.appendChild(notification);
        
        // Gérer la fermeture
        closeButton.addEventListener('click', () => {
            notification.style.animation = 'slideOut 0.3s ease';
            setTimeout(() => {
                if (notification.parentNode) {
                    notification.parentNode.removeChild(notification);
                }
            }, 300);
        });
        
        // Fermer automatiquement après 5 secondes
        setTimeout(() => {
            if (notification.parentNode) {
                notification.style.animation = 'slideOut 0.3s ease';
                setTimeout(() => {
                    if (notification.parentNode) {
                        notification.parentNode.removeChild(notification);
                    }
                }, 300);
            }
        }, 5000);
        
        // Ajouter l'animation CSS si elle n'existe pas déjà
        if (!document.getElementById('notification-styles')) {
            const style = document.createElement('style');
            style.id = 'notification-styles';
            style.textContent = `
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
                
                @keyframes slideOut {
                    from {
                        transform: translateX(0);
                        opacity: 1;
                    }
                    to {
                        transform: translateX(100%);
                        opacity: 0;
                    }
                }
            `;
            document.head.appendChild(style);
        }
    }
}

// Utilisation globale
window.WishlistManager = WishlistManager;