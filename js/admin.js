// Gestion du panneau d'administration
document.addEventListener('DOMContentLoaded', function() {
    // Vérifier les droits d'administration
    checkAdminAccess();
    
    // Initialiser les onglets
    initTabs();
    
    // Initialiser la gestion des livres
    initBookManagement();
    
    // Charger les statistiques
    loadAdminStats();
    
    // Gérer le formulaire d'ajout de livre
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
        newBookForm.addEventListener('submit', function(e) {
            e.preventDefault();
            addNewBook();
        });
    }
    
    // Recherche de livres
    const bookSearch = document.getElementById('book-search');
    if (bookSearch) {
        bookSearch.addEventListener('input', function() {
            searchBooks(this.value);
        });
    }
});

// Vérifier l'accès administrateur
function checkAdminAccess() {
    const user = JSON.parse(localStorage.getItem('user'));
    
    if (!user || !user.isAdmin) {
        alert('Accès réservé aux administrateurs.');
        window.location.href = 'index.html';
    }
}

// Initialiser les onglets
function initTabs() {
    const tabBtns = document.querySelectorAll('.tab-btn');
    const tabContents = document.querySelectorAll('.tab-content');
    
    tabBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const tabId = this.getAttribute('data-tab');
            
            // Désactiver tous les onglets
            tabBtns.forEach(b => b.classList.remove('active'));
            tabContents.forEach(c => c.classList.remove('active'));
            
            // Activer l'onglet sélectionné
            this.classList.add('active');
            document.getElementById(tabId).classList.add('active');
        });
    });
}

// Initialiser la gestion des livres
function initBookManagement() {
    // Charger les livres
    loadBooks();
}

// Charger les statistiques d'administration
function loadAdminStats() {
    // Simulation de statistiques (dans un projet réel, ce serait une requête AJAX)
    document.getElementById('total-books-admin').textContent = '15';
    document.getElementById('total-users').textContent = '42';
    document.getElementById('total-wishlists').textContent = '28';
    document.getElementById('total-loans').textContent = '7';
}

// Charger les livres
function loadBooks() {
    // Simulation de données de livres (dans un projet réel, ce serait une requête AJAX)
    const sampleBooks = [
        { id: 1, titre: "L'Étranger", auteur: "Albert Camus", maison_edition: "Gallimard", nombre_exemplaires: 5 },
        { id: 2, titre: "1984", auteur: "George Orwell", maison_edition: "Harcourt Brace", nombre_exemplaires: 3 },
        { id: 3, titre: "Le Petit Prince", auteur: "Antoine de Saint-Exupéry", maison_edition: "Gallimard", nombre_exemplaires: 8 },
        { id: 4, titre: "Madame Bovary", auteur: "Gustave Flaubert", maison_edition: "Michel Lévy", nombre_exemplaires: 2 },
        { id: 5, titre: "Les Misérables", auteur: "Victor Hugo", maison_edition: "A. Lacroix", nombre_exemplaires: 6 },
        { id: 6, titre: "À la recherche du temps perdu", auteur: "Marcel Proust", maison_edition: "Grasset", nombre_exemplaires: 4 }
    ];
    
    const tableBody = document.getElementById('books-table-body');
    const booksCount = document.getElementById('books-count');
    
    // Vider le tableau
    tableBody.innerHTML = '';
    
    // Remplir le tableau
    sampleBooks.forEach(book => {
        const row = document.createElement('tr');
        row.innerHTML = `
            <td>${book.id}</td>
            <td>${book.titre}</td>
            <td>${book.auteur}</td>
            <td>${book.maison_edition}</td>
            <td>${book.nombre_exemplaires}</td>
            <td>
                <button class="btn-action btn-warning" onclick="editBook(${book.id})">
                    <i class="fas fa-edit"></i>
                </button>
                <button class="btn-action btn-danger" onclick="deleteBook(${book.id})">
                    <i class="fas fa-trash"></i>
                </button>
            </td>
        `;
        tableBody.appendChild(row);
    });
    
    // Mettre à jour le compteur
    booksCount.textContent = sampleBooks.length;
}

// Rechercher des livres
function searchBooks(query) {
    const rows = document.querySelectorAll('#books-table-body tr');
    
    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        if (text.includes(query.toLowerCase())) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
    
    // Mettre à jour le compteur
    const visibleRows = Array.from(rows).filter(row => row.style.display !== 'none');
    document.getElementById('books-count').textContent = visibleRows.length;
}

// Ajouter un nouveau livre
function addNewBook() {
    const form = document.getElementById('new-book-form');
    const formData = new FormData(form);
    
    // Récupérer les valeurs
    const titre = formData.get('titre');
    const auteur = formData.get('auteur');
    const description = formData.get('description');
    const maison_edition = formData.get('maison_edition');
    const nombre_exemplaires = formData.get('nombre_exemplaires');
    const image = formData.get('image');
    
    // Valider les données (simplifié pour l'exemple)
    if (!titre || !auteur || !maison_edition || !nombre_exemplaires) {
        alert('Veuillez remplir tous les champs obligatoires (*).');
        return;
    }
    
    // Dans un projet réel, on enverrait les données au serveur via AJAX
    console.log('Nouveau livre à ajouter:', {
        titre, auteur, description, maison_edition, nombre_exemplaires, image
    });
    
    // Réinitialiser le formulaire
    form.reset();
    document.getElementById('add-book-form').style.display = 'none';
    document.getElementById('add-book-btn').style.display = 'block';
    
    // Recharger la liste des livres
    loadBooks();
    
    alert('Livre ajouté avec succès !');
}

// Modifier un livre
function editBook(bookId) {
    alert(`Édition du livre avec ID: ${bookId} (fonctionnalité à implémenter)`);
    // Dans un projet réel, on ouvrirait un modal avec un formulaire pré-rempli
}

// Supprimer un livre
function deleteBook(bookId) {
    if (confirm(`Êtes-vous sûr de vouloir supprimer le livre avec ID: ${bookId} ?`)) {
        // Dans un projet réel, on enverrait une requête de suppression au serveur
        console.log(`Suppression du livre avec ID: ${bookId}`);
        alert('Livre supprimé avec succès !');
        
        // Recharger la liste des livres
        loadBooks();
    }
}