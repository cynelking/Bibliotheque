// Gestionnaire d'authentification
class AuthManager {
    static async checkLogin() {
        try {
            const response = await AjaxHandler.get('php/session_check.php');
            
            if (response.success && response.user) {
                localStorage.setItem('user', JSON.stringify(response.user));
                this.updateUI(response.user);
                return response.user;
            } else {
                localStorage.removeItem('user');
                this.updateUI(null);
                return null;
            }
        } catch (error) {
            console.error('Erreur de vérification de session:', error);
            return null;
        }
    }
    
    static async login(email, password, remember = false) {
        try {
            const response = await AjaxHandler.post('php/login.php', {
                email: email,
                password: password,
                remember: remember
            });
            
            if (response.success) {
                localStorage.setItem('user', JSON.stringify(response.user));
                this.updateUI(response.user);
                return { success: true, user: response.user };
            } else {
                return { success: false, errors: response.errors };
            }
        } catch (error) {
            console.error('Erreur de connexion:', error);
            return { success: false, errors: ['Erreur de connexion au serveur'] };
        }
    }
    
    static async register(nom, prenom, email, password) {
        try {
            const response = await AjaxHandler.post('php/register.php', {
                nom: nom,
                prenom: prenom,
                email: email,
                password: password
            });
            
            if (response.success) {
                localStorage.setItem('user', JSON.stringify(response.user));
                this.updateUI(response.user);
                return { success: true, user: response.user };
            } else {
                return { success: false, errors: response.errors };
            }
        } catch (error) {
            console.error('Erreur d\'inscription:', error);
            return { success: false, errors: ['Erreur de connexion au serveur'] };
        }
    }
    
    static async logout() {
        try {
            await AjaxHandler.get('php/logout.php');
        } catch (error) {
            console.error('Erreur de déconnexion:', error);
        } finally {
            localStorage.removeItem('user');
            localStorage.removeItem('wishlist');
            this.updateUI(null);
            window.location.href = 'index.html';
        }
    }
    
    static updateUI(user) {
        const authLink = document.getElementById('auth-link');
        const userInfo = document.getElementById('user-info');
        const usernameSpan = document.getElementById('username');
        const adminLink = document.getElementById('admin-link');
        
        if (user) {
            if (authLink) authLink.style.display = 'none';
            if (userInfo) userInfo.style.display = 'flex';
            if (usernameSpan) usernameSpan.textContent = `${user.prenom} ${user.nom}`;
            
            // Afficher le lien d'administration si l'utilisateur est admin
            if (user.is_admin && adminLink) {
                adminLink.style.display = 'block';
            }
        } else {
            if (authLink) authLink.style.display = 'block';
            if (userInfo) userInfo.style.display = 'none';
            if (adminLink) adminLink.style.display = 'none';
        }
    }
    
    static getCurrentUser() {
        const userStr = localStorage.getItem('user');
        return userStr ? JSON.parse(userStr) : null;
    }
    
    static isLoggedIn() {
        return this.getCurrentUser() !== null;
    }
    
    static isAdmin() {
        const user = this.getCurrentUser();
        return user && user.is_admin === true;
    }
}

// Initialisation au chargement de la page
document.addEventListener('DOMContentLoaded', function() {
    // Vérifier l'authentification
    AuthManager.checkLogin();
    
    // Gérer la déconnexion
    const logoutBtns = document.querySelectorAll('#logout-btn, #logout-btn-admin');
    logoutBtns.forEach(btn => {
        if (btn) {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                AuthManager.logout();
            });
        }
    });
    
    // Gérer le formulaire de connexion
    const loginForm = document.getElementById('login-form');
    if (loginForm) {
        loginForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;
            const remember = document.querySelector('input[name="remember"]').checked;
            
            const result = await AuthManager.login(email, password, remember);
            
            if (result.success) {
                alert('Connexion réussie !');
                window.location.href = 'index.html';
            } else {
                alert('Erreur de connexion: ' + result.errors.join(', '));
            }
        });
    }
    
    // Gérer le formulaire d'inscription
    const registerForm = document.getElementById('register-form');
    if (registerForm) {
        registerForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const nom = document.getElementById('nom').value;
            const prenom = document.getElementById('prenom').value;
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirm-password').value;
            
            // Validation côté client
            if (password !== confirmPassword) {
                alert('Les mots de passe ne correspondent pas.');
                return;
            }
            
            if (password.length < 8) {
                alert('Le mot de passe doit contenir au moins 8 caractères.');
                return;
            }
            
            const result = await AuthManager.register(nom, prenom, email, password);
            
            if (result.success) {
                alert('Inscription réussie ! Vous êtes maintenant connecté.');
                window.location.href = 'index.html';
            } else {
                alert('Erreur d\'inscription: ' + result.errors.join(', '));
            }
        });
    }
});

// Utilisation globale
window.AuthManager = AuthManager;