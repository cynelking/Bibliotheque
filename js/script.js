// Gestion de l'authentification utilisateur
document.addEventListener('DOMContentLoaded', function() {
    // Vérifier si l'utilisateur est connecté
    checkAuthStatus();
    
    // Gérer la déconnexion
    const logoutBtn = document.getElementById('logout-btn');
    const logoutBtnAdmin = document.getElementById('logout-btn-admin');
    
    if (logoutBtn) {
        logoutBtn.addEventListener('click', function(e) {
            e.preventDefault();
            logout();
        });
    }
    
    if (logoutBtnAdmin) {
        logoutBtnAdmin.addEventListener('click', function(e) {
            e.preventDefault();
            logout();
        });
    }
    
    // Gérer le formulaire de connexion
    const loginForm = document.getElementById('login-form');
    if (loginForm) {
        loginForm.addEventListener('submit', function(e) {
            e.preventDefault();
            login();
        });
    }
    
    // Gérer le formulaire d'inscription
    const registerForm = document.getElementById('register-form');
    if (registerForm) {
        registerForm.addEventListener('submit', function(e) {
            e.preventDefault();
            register();
        });
        
        // Vérifier la force du mot de passe
        const passwordInput = document.getElementById('password');
        const confirmPasswordInput = document.getElementById('confirm-password');
        const strengthBar = document.getElementById('strength-bar');
        const strengthText = document.getElementById('strength-text');
        const passwordMatch = document.getElementById('password-match');
        
        if (passwordInput) {
            passwordInput.addEventListener('input', function() {
                checkPasswordStrength(this.value, strengthBar, strengthText);
                
                // Vérifier la correspondance des mots de passe
                if (confirmPasswordInput.value) {
                    checkPasswordMatch(passwordInput.value, confirmPasswordInput.value, passwordMatch);
                }
            });
        }
        
        if (confirmPasswordInput) {
            confirmPasswordInput.addEventListener('input', function() {
                if (passwordInput.value) {
                    checkPasswordMatch(passwordInput.value, this.value, passwordMatch);
                }
            });
        }
    }
    
    // Bouton pour afficher/masquer le mot de passe
    const showPasswordBtn = document.getElementById('show-password-btn');
    if (showPasswordBtn) {
        showPasswordBtn.addEventListener('click', function() {
            const passwordInput = this.closest('.input-with-icon').querySelector('input[type="password"]');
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
    }
    
    // Gérer l'ajout à la liste de lecture
    document.addEventListener('click', function(e) {
        if (e.target.closest('.add-to-wishlist')) {
            const button = e.target.closest('.add-to-wishlist');
            const bookId = button.getAttribute('data-book-id');
            
            if (isLoggedIn()) {
                addToWishlist(bookId, button);
            } else {
                alert('Veuillez vous connecter pour ajouter des livres à votre liste.');
                window.location.href = 'login.html';
            }
        }
    });
});

// Vérifier le statut d'authentification
function checkAuthStatus() {
    const user = JSON.parse(localStorage.getItem('user'));
    const authLink = document.getElementById('auth-link');
    const userInfo = document.getElementById('user-info');
    const usernameSpan = document.getElementById('username');
    const adminLink = document.getElementById('admin-link');
    
    if (user) {
        if (authLink) authLink.style.display = 'none';
        if (userInfo) userInfo.style.display = 'flex';
        if (usernameSpan) usernameSpan.textContent = `${user.prenom} ${user.nom}`;
        
        // Afficher le lien d'administration si l'utilisateur est admin
        if (user.isAdmin && adminLink) {
            adminLink.style.display = 'block';
        }
    } else {
        if (authLink) authLink.style.display = 'block';
        if (userInfo) userInfo.style.display = 'none';
        if (adminLink) adminLink.style.display = 'none';
    }
}

// Connexion
function login() {
    const email = document.getElementById('email').value;
    const password = document.getElementById('password').value;
    const remember = document.querySelector('input[name="remember"]').checked;
    
    // Simulation d'authentification (dans un projet réel, ce serait une requête AJAX vers PHP)
    // Pour l'exemple, on accepte n'importe quelle adresse email avec le mot de passe "password123"
    if (password === 'password123') {
        // Créer un objet utilisateur
        const user = {
            email: email,
            nom: 'Utilisateur',
            prenom: email.split('@')[0],
            isAdmin: email === 'admin@cynelbooks.com'
        };
        
        // Sauvegarder l'utilisateur dans le localStorage
        localStorage.setItem('user', JSON.stringify(user));
        
        // Si "Se souvenir de moi" est coché, sauvegarder pour une période plus longue
        if (remember) {
            // Dans un projet réel, on utiliserait des cookies sécurisés
            console.log('Session mémorisée');
        }
        
        // Rediriger vers la page d'accueil
        alert('Connexion réussie !');
        window.location.href = 'index.html';
    } else {
        alert('Identifiants incorrects. Pour cet exemple, utilisez n\'importe quel email avec le mot de passe "password123".');
    }
}

// Inscription
function register() {
    const nom = document.getElementById('nom').value;
    const prenom = document.getElementById('prenom').value;
    const email = document.getElementById('email').value;
    const password = document.getElementById('password').value;
    const confirmPassword = document.getElementById('confirm-password').value;
    
    // Vérifier que les mots de passe correspondent
    if (password !== confirmPassword) {
        alert('Les mots de passe ne correspondent pas.');
        return;
    }
    
    // Vérifier la force du mot de passe
    if (password.length < 8) {
        alert('Le mot de passe doit contenir au moins 8 caractères.');
        return;
    }
    
    // Créer un objet utilisateur
    const user = {
        email: email,
        nom: nom,
        prenom: prenom,
        isAdmin: false
    };
    
    // Sauvegarder l'utilisateur dans le localStorage
    localStorage.setItem('user', JSON.stringify(user));
    
    // Rediriger vers la page d'accueil
    alert('Inscription réussie ! Vous êtes maintenant connecté.');
    window.location.href = 'index.html';
}

// Déconnexion
function logout() {
    localStorage.removeItem('user');
    window.location.href = 'index.html';
}

// Vérifier si l'utilisateur est connecté
function isLoggedIn() {
    return localStorage.getItem('user') !== null;
}

// Vérifier la force du mot de passe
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

// Vérifier la correspondance des mots de passe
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

// Ajouter un livre à la liste de lecture
function addToWishlist(bookId, button) {
    // Récupérer la liste de lecture actuelle
    let wishlist = JSON.parse(localStorage.getItem('wishlist')) || [];
    
    // Vérifier si le livre est déjà dans la liste
    if (wishlist.some(book => book.id == bookId)) {
        alert('Ce livre est déjà dans votre liste de lecture.');
        return;
    }
    
    // Dans un projet réel, on récupérerait les détails du livre depuis la base de données
    // Pour l'exemple, on utilise des données factices
    const bookData = {
        id: bookId,
        titre: `Livre ${bookId}`,
        auteur: `Auteur ${bookId}`,
        description: 'Description du livre...',
        maison_edition: 'Éditeur',
        nombre_exemplaires: 1,
        image: 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?ixlib=rb-4.0.3&auto=format&fit=crop&w=300&q=80'
    };
    
    // Ajouter le livre à la liste
    wishlist.push(bookData);
    localStorage.setItem('wishlist', JSON.stringify(wishlist));
    
    // Mettre à jour le bouton
    if (button) {
        button.innerHTML = '<i class="fas fa-check"></i> Ajouté';
        button.classList.remove('btn-secondary');
        button.classList.add('btn-success');
        button.disabled = true;
    }
    
    alert('Livre ajouté à votre liste de lecture !');
}