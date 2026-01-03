<footer class="footer">
    <div class="footer-waves">
        <svg viewBox="0 0 1200 120" preserveAspectRatio="none">
            <path d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V0H0V27.35A600.21,600.21,0,0,0,321.39,56.44Z"></path>
        </svg>
    </div>

    <div class="container">
        <div class="footer-grid">
            <div class="footer-col">
                <div class="footer-logo">
                    <svg width="40" height="40" viewBox="0 0 40 40" fill="none">
                        <path d="M20 0C8.96 0 0 8.96 0 20s8.96 20 20 20 20-8.96 20-20S31.04 0 20 0z" fill="#c9a96e"/>
                        <path d="M27.5 10L20 20 12.5 30M12.5 10l7.5 10 7.5 10" stroke="#2c1810" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                    <div class="logo-text">Cynel <span class="accent">Books</span></div>
                </div>
                <p class="footer-description">
                    Bibliothèque d'excellence littéraire dédiée aux esprits curieux et exigeants.
                </p>
                <div class="social-links">
                    <a href="#" class="social-link" aria-label="Instagram">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a href="#" class="social-link" aria-label="Twitter">
                        <i class="fab fa-twitter"></i>
                    </a>
                    <a href="#" class="social-link" aria-label="LinkedIn">
                        <i class="fab fa-linkedin"></i>
                    </a>
                    <a href="#" class="social-link" aria-label="Goodreads">
                        <i class="fab fa-goodreads"></i>
                    </a>
                </div>
            </div>

            <div class="footer-col">
                <h4>Explorer</h4>
                <ul class="footer-links">
                    <li><a href="recherche.php">Collection Complète</a></li>
                    <li><a href="nouveautes.php">Nouveautés</a></li>
                    <li><a href="auteurs.php">Auteurs Célèbres</a></li>
                    <li><a href="genres.php">Genres Littéraires</a></li>
                    <li><a href="best-sellers.php">Best-Sellers</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h4>Services</h4>
                <ul class="footer-links">
                    <li><a href="abonnements.html">Abonnements</a></li>
                    <li><a href="emprunts.php">Mes Emprunts</a></li>
                    <li><a href="wishlist.html">Liste de Souhaits</a></li>
                    <li><a href="recommandations.php">Recommandations</a></li>
                    <li><a href="club-lecture.php">Club de Lecture</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h4>Contact</h4>
                <ul class="footer-contact">
                    <li>
                        <i class="fas fa-map-marker-alt"></i>
                        <span>24 Rue de la Littérature, 75000 Paris</span>
                    </li>
                    <li>
                        <i class="fas fa-phone"></i>
                        <span>+33 1 23 45 67 89</span>
                    </li>
                    <li>
                        <i class="fas fa-envelope"></i>
                        <span>contact@cynelbooks.com</span>
                    </li>
                    <li>
                        <i class="fas fa-clock"></i>
                        <span>Lun-Ven: 9h-18h</span>
                    </li>
                </ul>
            </div>
        </div>

        <div class="footer-bottom">
            <div class="copyright">
                &copy; <?php echo date('Y'); ?> Cynel Books. Tous droits réservés.
            </div>
                <div class="footer-legal">
                <a href="privacy.html">Confidentialité</a>
                <a href="terms.html">Conditions d'utilisation</a>
                <a href="cookies.html">Cookies</a>
                <a href="sitemap.html">Plan du site</a>
            </div>
        </div>
    </div>
</footer>

<style>
    /* Footer styles supplémentaires */
    .footer {
        background: var(--dark);
        color: var(--light);
        position: relative;
        padding-top: 100px;
        margin-top: auto;
    }
    
    .footer-waves {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        overflow: hidden;
        line-height: 0;
        transform: rotate(180deg);
    }
    
    .footer-waves svg {
        position: relative;
        display: block;
        width: calc(100% + 1.3px);
        height: 100px;
        fill: var(--light);
    }
    
    .footer-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 3rem;
        margin-bottom: 3rem;
    }
    
    .footer-col h4 {
        font-family: var(--font-heading);
        font-size: 1.2rem;
        margin-bottom: 1.5rem;
        color: var(--light);
    }
    
    .footer-logo {
        display: flex;
        align-items: center;
        gap: 1rem;
        margin-bottom: 1.5rem;
    }
    
    .footer-description {
        color: rgba(255, 255, 255, 0.7);
        margin-bottom: 1.5rem;
        line-height: 1.6;
        font-size: 0.9rem;
    }
    
    .social-links {
        display: flex;
        gap: 1rem;
    }
    
    .social-link {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.1);
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--light);
        text-decoration: none;
        transition: var(--transition);
    }
    
    .social-link:hover {
        background: var(--primary);
        color: var(--dark);
        transform: translateY(-3px);
    }
    
    .footer-links {
        list-style: none;
    }
    
    .footer-links li {
        margin-bottom: 0.75rem;
    }
    
    .footer-links a {
        color: rgba(255, 255, 255, 0.7);
        text-decoration: none;
        transition: var(--transition);
        display: block;
        font-size: 0.9rem;
    }
    
    .footer-links a:hover {
        color: var(--primary);
        transform: translateX(5px);
    }
    
    .footer-contact {
        list-style: none;
    }
    
    .footer-contact li {
        display: flex;
        align-items: flex-start;
        gap: 1rem;
        margin-bottom: 1rem;
        color: rgba(255, 255, 255, 0.7);
        font-size: 0.9rem;
    }
    
    .footer-contact i {
        color: var(--primary);
        margin-top: 0.25rem;
        flex-shrink: 0;
    }
    
    .footer-bottom {
        border-top: 1px solid rgba(255, 255, 255, 0.1);
        padding: 2rem 0;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 1rem;
    }
    
    .copyright {
        color: rgba(255, 255, 255, 0.5);
        font-size: 0.9rem;
    }
    
    .footer-legal {
        display: flex;
        gap: 2rem;
    }
    
    .footer-legal a {
        color: rgba(255, 255, 255, 0.5);
        text-decoration: none;
        font-size: 0.9rem;
        transition: var(--transition);
    }
    
    .footer-legal a:hover {
        color: var(--primary);
    }
    
    @media (max-width: 992px) {
        .footer-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }
    
    @media (max-width: 576px) {
        .footer-grid {
            grid-template-columns: 1fr;
        }
        
        .footer-bottom {
            flex-direction: column;
            text-align: center;
        }
        
        .footer-legal {
            flex-wrap: wrap;
            justify-content: center;
        }
    }
</style>