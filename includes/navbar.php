<?php
// Vérifier si l'utilisateur est connecté
$isLoggedIn = est_connecte();
$isAdmin = est_admin();
$userAbonnement = niveau_abonnement();
?>

<nav class="navbar" id="mainNav">
    <div class="container">
        <div class="nav-brand">
            <a href="index.html" class="logo">
                <div class="logo-icon">
                    <svg width="32" height="32" viewBox="0 0 32 32" fill="none">
                        <path d="M16 0C7.163 0 0 7.163 0 16s7.163 16 16 16 16-7.163 16-16S24.837 0 16 0z" fill="#c9a96e"/>
                        <path d="M22 8L16 16 10 24M10 8l6 8 6 8" stroke="#2c1810" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                </div>
                <span class="logo-text">Cynel <span class="logo-accent">Books</span></span>
            </a>
        </div>

        <div class="nav-menu" id="navMenu">
            <ul class="nav-links">
                <li><a href="index.html" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'index.html' ? 'active' : ''; ?>" data-text="Accueil">
                    <i class="fas fa-home"></i> <span>Accueil</span>
                </a></li>
                
                <li><a href="recherche.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'recherche.php' ? 'active' : ''; ?>" data-text="Collection">
                    <i class="fas fa-book-open"></i> <span>Collection</span>
                </a></li>
                
                <li><a href="nouveautes.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'nouveautes.php' ? 'active' : ''; ?>" data-text="Nouveautés">
                    <i class="fas fa-star"></i> <span>Nouveautés</span>
                </a></li>
                
                <li><a href="auteurs.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'auteurs.php' ? 'active' : ''; ?>" data-text="Auteurs">
                    <i class="fas fa-user-edit"></i> <span>Auteurs</span>
                </a></li>
                
                <?php if ($isLoggedIn): ?>
                    <li><a href="dashboard.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>" data-text="Dashboard">
                        <i class="fas fa-tachometer-alt"></i> <span>Dashboard</span>
                    </a></li>
                    
                    <li><a href="wishlist.html" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'wishlist.html' ? 'active' : ''; ?>" data-text="Ma liste">
                        <i class="fas fa-heart"></i> <span>Ma liste</span>
                    </a></li>
                <?php endif; ?>
                
                <li><a href="abonnements.html" class="nav-link premium <?php echo basename($_SERVER['PHP_SELF']) == 'abonnements.html' ? 'active' : ''; ?>" data-text="Premium">
                    <i class="fas fa-crown"></i> <span>Premium</span>
                </a></li>
            </ul>
        </div>

        <div class="nav-actions">
            <div class="search-toggle" id="searchToggle">
                <i class="fas fa-search"></i>
            </div>
            
            <div class="user-menu" id="userMenu">
                <?php if ($isLoggedIn): ?>
                    <div class="user-avatar">
                        <img src="<?php echo obtenir_avatar($_SESSION['user_email']); ?>" alt="Avatar">
                        <span class="user-badge <?php echo $userAbonnement; ?>">
                            <i class="fas fa-<?php echo $userAbonnement == 'diamant' ? 'gem' : 'crown'; ?>"></i>
                        </span>
                    </div>
                    <div class="user-dropdown">
                        <div class="dropdown-header">
                            <div class="dropdown-user">
                                <strong><?php echo $_SESSION['user_prenom'] . ' ' . $_SESSION['user_nom']; ?></strong>
                                <small><?php echo $_SESSION['user_email']; ?></small>
                            </div>
                        </div>
                        
                        <div class="dropdown-divider"></div>
                        
                        <a href="dashboard.php" class="dropdown-item">
                            <i class="fas fa-tachometer-alt"></i>
                            <span>Dashboard</span>
                        </a>
                        
                        <a href="profile.php" class="dropdown-item">
                            <i class="fas fa-user"></i>
                            <span>Mon profil</span>
                        </a>
                        
                        <a href="wishlist.html" class="dropdown-item">
                            <i class="fas fa-heart"></i>
                            <span>Ma liste</span>
                        </a>
                        
                        <a href="emprunts.php" class="dropdown-item">
                            <i class="fas fa-book"></i>
                            <span>Mes emprunts</span>
                        </a>
                        
                        <div class="dropdown-divider"></div>
                        
                        <?php if ($isAdmin): ?>
                            <a href="admin.php" class="dropdown-item admin">
                                <i class="fas fa-cogs"></i>
                                <span>Administration</span>
                            </a>
                            <div class="dropdown-divider"></div>
                        <?php endif; ?>
                        
                        <a href="logout.php" class="dropdown-item logout">
                            <i class="fas fa-sign-out-alt"></i>
                            <span>Déconnexion</span>
                        </a>
                    </div>
                <?php else: ?>
                    <div class="auth-buttons">
                        <a href="login.html" class="btn-auth">
                            <i class="fas fa-sign-in-alt"></i>
                            <span>Connexion</span>
                        </a>
                        <a href="register.html" class="btn-auth btn-register">
                            <i class="fas fa-user-plus"></i>
                            <span>Inscription</span>
                        </a>
                    </div>
                <?php endif; ?>
            </div>
            
            <button class="nav-toggle" id="navToggle">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>

        <!-- Barre de recherche flottante -->
        <div class="search-overlay" id="searchOverlay">
            <div class="search-container">
                <div class="search-header">
                    <h3>Recherche Avancée</h3>
                    <button class="search-close" id="searchClose"><i class="fas fa-times"></i></button>
                </div>
                <form action="results.html" method="GET" class="search-form" id="searchForm">
                    <div class="search-input-group">
                        <i class="fas fa-search search-icon"></i>
                        <input type="text" name="query" placeholder="Rechercher un livre, un auteur, un genre..." autocomplete="off">
                        <button type="submit" class="search-submit"><i class="fas fa-arrow-right"></i></button>
                    </div>
                    <div class="search-filters">
                        <div class="filter-group">
                            <label><i class="fas fa-bookmark"></i> Genre</label>
                            <select name="genre">
                                <option value="">Tous les genres</option>
                                <option value="Roman">Roman</option>
                                <option value="Science-Fiction">Science-Fiction</option>
                                <option value="Poésie">Poésie</option>
                                <option value="Histoire">Histoire</option>
                                <option value="Philosophie">Philosophie</option>
                                <option value="Biographie">Biographie</option>
                                <option value="Théâtre">Théâtre</option>
                                <option value="Essai">Essai</option>
                            </select>
                        </div>
                        <div class="filter-group">
                            <label><i class="fas fa-star"></i> Notation</label>
                            <select name="rating">
                                <option value="">Toutes notes</option>
                                <option value="4.5">4.5+ étoiles</option>
                                <option value="4.0">4.0+ étoiles</option>
                                <option value="3.5">3.5+ étoiles</option>
                                <option value="3.0">3.0+ étoiles</option>
                            </select>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</nav>

<script>
    // Navigation JavaScript
    document.addEventListener('DOMContentLoaded', function() {
        // Mobile menu toggle
        const navToggle = document.getElementById('navToggle');
        const navMenu = document.getElementById('navMenu');
        
        if (navToggle && navMenu) {
            navToggle.addEventListener('click', function() {
                navMenu.classList.toggle('active');
                this.classList.toggle('active');
            });
        }
        
        // Search overlay
        const searchToggle = document.getElementById('searchToggle');
        const searchOverlay = document.getElementById('searchOverlay');
        const searchClose = document.getElementById('searchClose');
        
        if (searchToggle && searchOverlay) {
            searchToggle.addEventListener('click', function() {
                searchOverlay.classList.add('active');
                document.body.style.overflow = 'hidden';
            });
        }
        
        if (searchClose && searchOverlay) {
            searchClose.addEventListener('click', function() {
                searchOverlay.classList.remove('active');
                document.body.style.overflow = '';
            });
        }
        
        // Close search on escape
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && searchOverlay.classList.contains('active')) {
                searchOverlay.classList.remove('active');
                document.body.style.overflow = '';
            }
        });
        
        // User dropdown
        const userMenu = document.getElementById('userMenu');
        if (userMenu) {
            const userAvatar = userMenu.querySelector('.user-avatar');
            const userDropdown = userMenu.querySelector('.user-dropdown');
            
            if (userAvatar && userDropdown) {
                userAvatar.addEventListener('click', function(e) {
                    e.stopPropagation();
                    userDropdown.classList.toggle('active');
                });
                
                // Close dropdown when clicking outside
                document.addEventListener('click', function(event) {
                    if (!userMenu.contains(event.target)) {
                        userDropdown.classList.remove('active');
                    }
                });
            }
        }
        
        // Navbar scroll effect
        const navbar = document.getElementById('mainNav');
        if (navbar) {
            window.addEventListener('scroll', function() {
                if (window.scrollY > 50) {
                    navbar.classList.add('scrolled');
                } else {
                    navbar.classList.remove('scrolled');
                }
            });
        }
        
        // Active link highlighting
        const currentPage = window.location.pathname.split('/').pop();
        document.querySelectorAll('.nav-link').forEach(link => {
            const linkPage = link.getAttribute('href');
            if (linkPage === currentPage || 
                (currentPage === '' && linkPage === 'index.html') ||
                (linkPage !== 'index.html' && currentPage.includes(linkPage.replace('.html', '').replace('.php', '')))) {
                link.classList.add('active');
            }
        });
    });
</script>