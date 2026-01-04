// Gestionnaire d'administration
class AdminManager {
    static async getStats() {
        try {
            const response = await AjaxHandler.get('php/admin_operations.php', {
                action: 'stats'
            });
            
            if (response.success) {
                return {
                    success: true,
                    stats: response.stats
                };
            } else {
                return {
                    success: false,
                    error: response.error
                };
            }
        } catch (error) {
            console.error('Erreur de récupération des statistiques:', error);
            return {
                success: false,
                error: 'Erreur de connexion au serveur'
            };
        }
    }
    
    static async getUsers() {
        try {
            const response = await AjaxHandler.get('php/admin_operations.php', {
                action: 'users'
            });
            
            if (response.success) {
                return {
                    success: true,
                    users: response.users
                };
            } else {
                return {
                    success: false,
                    error: response.error
                };
            }
        } catch (error) {
            console.error('Erreur de récupération des utilisateurs:', error);
            return {
                success: false,
                error: 'Erreur de connexion au serveur'
            };
        }
    }
    
    static async getLoans() {
        try {
            const response = await AjaxHandler.get('php/admin_operations.php', {
                action: 'loans'
            });
            
            if (response.success) {
                return {
                    success: true,
                    loans: response.loans
                };
            } else {
                return {
                    success: false,
                    error: response.error
                };
            }
        } catch (error) {
            console.error('Erreur de récupération des emprunts:', error);
            return {
                success: false,
                error: 'Erreur de connexion au serveur'
            };
        }
    }
    
    static async returnLoan(loanId) {
        try {
            const response = await AjaxHandler.post('php/admin_operations.php', {
                action: 'return_loan',
                loan_id: loanId
            });
            
            if (response.success) {
                WishlistManager.showNotification('Emprunt marqué comme retourné.', 'success');
                return { success: true };
            } else {
                WishlistManager.showNotification(response.error, 'error');
                return { success: false, error: response.error };
            }
        } catch (error) {
            console.error('Erreur de retour d\'emprunt:', error);
            WishlistManager.showNotification('Erreur de connexion au serveur', 'error');
            return {
                success: false,
                error: 'Erreur de connexion au serveur'
            };
        }
    }
    
    static async deleteUser(userId) {
        try {
            const response = await AjaxHandler.post('php/admin_operations.php', {
                action: 'delete_user',
                user_id: userId
            });
            
            if (response.success) {
                WishlistManager.showNotification('Utilisateur supprimé avec succès.', 'success');
                return { success: true };
            } else {
                WishlistManager.showNotification(response.error, 'error');
                return { success: false, error: response.error };
            }
        } catch (error) {
            console.error('Erreur de suppression d\'utilisateur:', error);
            WishlistManager.showNotification('Erreur de connexion au serveur', 'error');
            return {
                success: false,
                error: 'Erreur de connexion au serveur'
            };
        }
    }
    
    static async updateUser(userId, userData) {
        try {
            const response = await AjaxHandler.post('php/admin_operations.php', {
                action: 'update_user',
                id: userId,
                ...userData
            });
            
            if (response.success) {
                WishlistManager.showNotification('Utilisateur mis à jour avec succès.', 'success');
                return { success: true };
            } else {
                WishlistManager.showNotification(response.error, 'error');
                return { success: false, error: response.error };
            }
        } catch (error) {
            console.error('Erreur de mise à jour d\'utilisateur:', error);
            WishlistManager.showNotification('Erreur de connexion au serveur', 'error');
            return {
                success: false,
                error: 'Erreur de connexion au serveur'
            };
        }
    }
    
    static async addBook(bookData) {
        try {
            const response = await AjaxHandler.post('php/book_operations.php', {
                action: 'add',
                ...bookData
            });
            
            if (response.success) {
                WishlistManager.showNotification('Livre ajouté avec succès.', 'success');
                return { success: true, id: response.id };
            } else {
                WishlistManager.showNotification(response.error, 'error');
                return { success: false, error: response.error };
            }
        } catch (error) {
            console.error('Erreur d\'ajout de livre:', error);
            WishlistManager.showNotification('Erreur de connexion au serveur', 'error');
            return {
                success: false,
                error: 'Erreur de connexion au serveur'
            };
        }
    }
    
    static async updateBook(bookId, bookData) {
        try {
            const response = await AjaxHandler.post('php/book_operations.php', {
                action: 'update',
                id: bookId,
                ...bookData
            });
            
            if (response.success) {
                WishlistManager.showNotification('Livre mis à jour avec succès.', 'success');
                return { success: true };
            } else {
                WishlistManager.showNotification(response.error, 'error');
                return { success: false, error: response.error };
            }
        } catch (error) {
            console.error('Erreur de mise à jour de livre:', error);
            WishlistManager.showNotification('Erreur de connexion au serveur', 'error');
            return {
                success: false,
                error: 'Erreur de connexion au serveur'
            };
        }
    }
    
    static async deleteBook(bookId) {
        try {
            const response = await AjaxHandler.delete('php/book_operations.php', {
                id: bookId
            });
            
            if (response.success) {
                WishlistManager.showNotification('Livre supprimé avec succès.', 'success');
                return { success: true };
            } else {
                WishlistManager.showNotification(response.error, 'error');
                return { success: false, error: response.error };
            }
        } catch (error) {
            console.error('Erreur de suppression de livre:', error);
            WishlistManager.showNotification('Erreur de connexion au serveur', 'error');
            return {
                success: false,
                error: 'Erreur de connexion au serveur'
            };
        }
    }
    
    static async getAllBooks() {
        try {
            const response = await AjaxHandler.get('php/book_operations.php', {
                action: 'get_all'
            });
            
            if (response.success) {
                return {
                    success: true,
                    books: response.books
                };
            } else {
                return {
                    success: false,
                    error: response.error
                };
            }
        } catch (error) {
            console.error('Erreur de récupération des livres:', error);
            return {
                success: false,
                error: 'Erreur de connexion au serveur'
            };
        }
    }
    
    static displayStats(stats) {
        const elements = {
            'total-books-admin': stats.totalBooks,
            'total-users': stats.totalUsers,
            'total-wishlists': stats.totalWishlists,
            'total-loans': stats.totalLoans
        };
        
        Object.keys(elements).forEach(id => {
            const element = document.getElementById(id);
            if (element) {
                element.textContent = elements[id];
            }
        });
    }
    
    static displayUsers(users, containerId) {
        const container = document.getElementById(containerId);
        
        if (!container) return;
        
        let html = '';
        
        users.forEach(user => {
            const isAdmin = user.is_admin == 1;
            const registrationDate = new Date(user.created_at).toLocaleDateString('fr-FR');
            
            html += `
                <tr>
                    <td>${user.id}</td>
                    <td>${user.nom}</td>
                    <td>${user.prenom}</td>
                    <td>${user.email}</td>
                    <td>${registrationDate}</td>
                    <td>
                        <span class="badge ${isAdmin ? 'badge-admin' : 'badge-user'}">
                            ${isAdmin ? 'Admin' : 'Utilisateur'}
                        </span>
                    </td>
                    <td>
                        <button class="btn-action btn-warning edit-user" data-user-id="${user.id}">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="btn-action btn-danger delete-user" data-user-id="${user.id}" ${user.id == 1 ? 'disabled' : ''}>
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
            `;
        });
        
        container.innerHTML = html;
        
        // Ajouter les écouteurs d'événements
        container.querySelectorAll('.edit-user').forEach(button => {
            button.addEventListener('click', function() {
                const userId = this.getAttribute('data-user-id');
                this.editUserModal(userId);
            });
        });
        
        container.querySelectorAll('.delete-user').forEach(button => {
            button.addEventListener('click', function() {
                const userId = this.getAttribute('data-user-id');
                const userName = this.closest('tr').querySelector('td:nth-child(3)').textContent + ' ' + 
                               this.closest('tr').querySelector('td:nth-child(2)').textContent;
                
                if (confirm(`Êtes-vous sûr de vouloir supprimer l'utilisateur "${userName}" ?`)) {
                    this.deleteUser(userId, this.closest('tr'));
                }
            });
        });
    }
    
    static displayLoans(loans, containerId) {
        const container = document.getElementById(containerId);
        
        if (!container) return;
        
        let html = '';
        
        loans.forEach(loan => {
            const statusClass = loan.statut === 'En cours' ? 'status-active' : 'status-returned';
            const empruntDate = new Date(loan.date_emprun).toLocaleDateString('fr-FR');
            const retourDate = loan.date_retour ? new Date(loan.date_retour).toLocaleDateString('fr-FR') : '-';
            
            html += `
                <tr>
                    <td>${loan.id}</td>
                    <td>${loan.livre_titre}</td>
                    <td>${loan.utilisateur}</td>
                    <td>${empruntDate}</td>
                    <td>${retourDate}</td>
                    <td><span class="status-badge ${statusClass}">${loan.statut}</span></td>
                    <td>
                        ${loan.statut === 'En cours' ? 
                            `<button class="btn-action btn-success return-loan" data-loan-id="${loan.id}">
                                <i class="fas fa-check"></i>
                            </button>` : 
                            `<button class="btn-action btn-primary" disabled>
                                <i class="fas fa-check"></i>
                            </button>`
                        }
                    </td>
                </tr>
            `;
        });
        
        container.innerHTML = html;
        
        // Ajouter les écouteurs d'événements
        container.querySelectorAll('.return-loan').forEach(button => {
            button.addEventListener('click', async function() {
                const loanId = this.getAttribute('data-loan-id');
                const confirmed = confirm('Marquer cet emprunt comme retourné ?');
                
                if (confirmed) {
                    const result = await AdminManager.returnLoan(loanId);
                    if (result.success) {
                        // Mettre à jour la ligne
                        const row = this.closest('tr');
                        row.querySelector('.status-badge').textContent = 'Retourné';
                        row.querySelector('.status-badge').className = 'status-badge status-returned';
                        row.querySelector('td:nth-child(5)').textContent = new Date().toLocaleDateString('fr-FR');
                        this.disabled = true;
                        this.classList.remove('btn-success');
                        this.classList.add('btn-primary');
                    }
                }
            });
        });
    }
    
    static displayBooks(books, containerId) {
        const container = document.getElementById(containerId);
        
        if (!container) return;
        
        let html = '';
        
        books.forEach(book => {
            html += `
                <tr data-book-id="${book.id}">
                    <td>${book.id}</td>
                    <td>${book.titre}</td>
                    <td>${book.auteur}</td>
                    <td>${book.maison_edition}</td>
                    <td>${book.nombre_exemplaires}</td>
                    <td>
                        <button class="btn-action btn-warning edit-book" data-book-id="${book.id}">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="btn-action btn-danger delete-book" data-book-id="${book.id}">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
            `;
        });
        
        container.innerHTML = html;
        
        // Mettre à jour le compteur
        const booksCount = document.getElementById('books-count');
        if (booksCount) {
            booksCount.textContent = books.length;
        }
        
        // Ajouter les écouteurs d'événements
        container.querySelectorAll('.edit-book').forEach(button => {
            button.addEventListener('click', function() {
                const bookId = this.getAttribute('data-book-id');
                AdminManager.showEditBookModal(bookId);
            });
        });
        
        container.querySelectorAll('.delete-book').forEach(button => {
            button.addEventListener('click', function() {
                const bookId = this.getAttribute('data-book-id');
                const bookTitle = this.closest('tr').querySelector('td:nth-child(2)').textContent;
                
                if (confirm(`Êtes-vous sûr de vouloir supprimer le livre "${bookTitle}" ?`)) {
                    AdminManager.deleteBook(bookId).then(result => {
                        if (result.success) {
                            this.closest('tr').remove();
                            
                            // Mettre à jour le compteur
                            if (booksCount) {
                                booksCount.textContent = parseInt(booksCount.textContent) - 1;
                            }
                        }
                    });
                }
            });
        });
    }
    
    static showEditBookModal(bookId) {
        // Récupérer les informations du livre
        SearchManager.loadBookDetails(bookId).then(response => {
            if (response.success) {
                const book = response.book;
                
                // Créer le modal
                const modal = document.createElement('div');
                modal.className = 'modal';
                modal.id = 'edit-book-modal';
                modal.innerHTML = `
                    <div class="modal-content">
                        <div class="modal-header">
                            <h3><i class="fas fa-edit"></i> Modifier le livre</h3>
                            <button class="modal-close">&times;</button>
                        </div>
                        <div class="modal-body">
                            <form id="edit-book-form">
                                <input type="hidden" id="edit-book-id" value="${book.id}">
                                
                                <div class="form-group">
                                    <label for="edit-book-title">Titre du livre *</label>
                                    <input type="text" id="edit-book-title" value="${book.titre}" required>
                                </div>
                                
                                <div class="form-group">
                                    <label for="edit-book-author">Auteur *</label>
                                    <input type="text" id="edit-book-author" value="${book.auteur}" required>
                                </div>
                                
                                <div class="form-group">
                                    <label for="edit-book-description">Description</label>
                                    <textarea id="edit-book-description" rows="4">${book.description || ''}</textarea>
                                </div>
                                
                                <div class="form-row">
                                    <div class="form-group">
                                        <label for="edit-book-publisher">Maison d'édition *</label>
                                        <input type="text" id="edit-book-publisher" value="${book.maison_edition}" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="edit-book-copies">Nombre d'exemplaires *</label>
                                        <input type="number" id="edit-book-copies" value="${book.nombre_exemplaires}" min="1" required>
                                    </div>
                                </div>
                                
                                <div class="form-group">
                                    <label for="edit-book-image">URL de l'image du livre</label>
                                    <input type="url" id="edit-book-image" value="${book.image_url || ''}" placeholder="https://exemple.com/image.jpg">
                                </div>
                            </form>
                        </div>
                        <div class="modal-footer">
                            <button class="btn-secondary" id="cancel-edit-book">Annuler</button>
                            <button class="btn-primary" id="save-edit-book">Enregistrer</button>
                        </div>
                    </div>
                `;
                
                // Ajouter au body
                document.body.appendChild(modal);
                modal.style.display = 'flex';
                
                // Gérer la fermeture
                modal.querySelector('.modal-close').addEventListener('click', () => {
                    modal.remove();
                });
                
                modal.querySelector('#cancel-edit-book').addEventListener('click', () => {
                    modal.remove();
                });
                
                // Gérer l'enregistrement
                modal.querySelector('#save-edit-book').addEventListener('click', async () => {
                    const bookData = {
                        titre: modal.querySelector('#edit-book-title').value,
                        auteur: modal.querySelector('#edit-book-author').value,
                        description: modal.querySelector('#edit-book-description').value,
                        maison_edition: modal.querySelector('#edit-book-publisher').value,
                        nombre_exemplaires: modal.querySelector('#edit-book-copies').value,
                        image_url: modal.querySelector('#edit-book-image').value || null
                    };
                    
                    const result = await AdminManager.updateBook(bookId, bookData);
                    if (result.success) {
                        modal.remove();
                        // Recharger la liste des livres
                        AdminManager.loadBooksTable();
                    }
                });
                
                // Fermer en cliquant en dehors du modal
                modal.addEventListener('click', (e) => {
                    if (e.target === modal) {
                        modal.remove();
                    }
                });
            }
        });
    }
    
    static loadBooksTable() {
        AdminManager.getAllBooks().then(response => {
            if (response.success) {
                const tableBody = document.getElementById('books-table-body');
                if (tableBody) {
                    AdminManager.displayBooks(response.books, 'books-table-body');
                }
            }
        });
    }
}

// Initialisation de l'administration
document.addEventListener('DOMContentLoaded', function() {
    // Vérifier les droits d'administration
    if (!AuthManager.isAdmin()) {
        window.location.href = 'index.html';
        return;
    }
    
    // Charger les statistiques
    AdminManager.getStats().then(response => {
        if (response.success) {
            AdminManager.displayStats(response.stats);
        }
    });
    
    // Initialiser les onglets
    const tabBtns = document.querySelectorAll('.tab-btn');
    tabBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const tabId = this.getAttribute('data-tab');
            
            // Désactiver tous les onglets
            tabBtns.forEach(b => b.classList.remove('active'));
            document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
            
            // Activer l'onglet sélectionné
            this.classList.add('active');
            document.getElementById(tabId).classList.add('active');
            
            // Charger les données de l'onglet
            switch(tabId) {
                case 'books-tab':
                    AdminManager.loadBooksTable();
                    break;
                case 'users-tab':
                    AdminManager.getUsers().then(response => {
                        if (response.success) {
                            const tableBody = document.getElementById('users-table-body') || 
                                            document.querySelector('#users-tab tbody');
                            if (tableBody) {
                                AdminManager.displayUsers(response.users, 'users-table-body');
                            }
                        }
                    });
                    break;
                case 'loans-tab':
                    AdminManager.getLoans().then(response => {
                        if (response.success) {
                            const tableBody = document.getElementById('loans-table-body') || 
                                            document.querySelector('#loans-tab tbody');
                            if (tableBody) {
                                AdminManager.displayLoans(response.loans, 'loans-table-body');
                            }
                        }
                    });
                    break;
            }
        });
    });
    
    // Charger les livres par défaut
    AdminManager.loadBooksTable();
    
    // Gérer l'ajout de livre
    const addBookBtn = document.getElementById('add-book-btn');
    const addBookForm = document.getElementById('add-book-form');
    const cancelAddBook = document.getElementById('cancel-add-book');
    const newBookForm = document.getElementById('new-book-form');
    
    if (addBookBtn && addBookForm) {
        addBookBtn.addEventListener('click', function() {
            addBookForm.style.display = 'block';
            addBookBtn.style.display = 'none';
        });
    }
    
    if (cancelAddBook && addBookForm) {
        cancelAddBook.addEventListener('click', function() {
            addBookForm.style.display = 'none';
            addBookBtn.style.display = 'block';
            newBookForm.reset();
        });
    }
    
    if (newBookForm) {
        newBookForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const bookData = {
                titre: formData.get('titre'),
                auteur: formData.get('auteur'),
                description: formData.get('description'),
                maison_edition: formData.get('maison_edition'),
                nombre_exemplaires: formData.get('nombre_exemplaires'),
                image_url: formData.get('image') || null
            };
            
            const result = await AdminManager.addBook(bookData);
            if (result.success) {
                newBookForm.reset();
                addBookForm.style.display = 'none';
                addBookBtn.style.display = 'block';
                AdminManager.loadBooksTable();
            }
        });
    }
    
    // Recherche de livres
    const bookSearch = document.getElementById('book-search');
    if (bookSearch) {
        bookSearch.addEventListener('input', function() {
            const query = this.value.toLowerCase();
            const rows = document.querySelectorAll('#books-table-body tr');
            
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(query) ? '' : 'none';
            });
            
            // Mettre à jour le compteur
            const visibleRows = Array.from(rows).filter(row => row.style.display !== 'none');
            const booksCount = document.getElementById('books-count');
            if (booksCount) {
                booksCount.textContent = visibleRows.length;
            }
        });
    }
});

// Utilisation globale
window.AdminManager = AdminManager;