// Main JavaScript file for Cynel Books

class CynelBooks {
    constructor() {
        this.init();
    }

    init() {
        this.setupNavigation();
        this.setupSearch();
        this.setupCarousel();
        this.setupAnimations();
        this.setupNewsletter();
        this.setupScrollEffects();
    }

    setupNavigation() {
        const nav = document.getElementById('mainNav');
        const navToggle = document.getElementById('navToggle');
        const navMenu = document.getElementById('navMenu');
        const searchToggle = document.getElementById('searchToggle');
        const searchOverlay = document.getElementById('searchOverlay');
        const searchClose = document.getElementById('searchClose');

        // Scroll effect on navbar
        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) {
                nav.classList.add('scrolled');
            } else {
                nav.classList.remove('scrolled');
            }
        });

        // Mobile menu toggle
        if (navToggle && navMenu) {
            navToggle.addEventListener('click', () => {
                navMenu.classList.toggle('active');
                navToggle.classList.toggle('active');
            });
        }

        // Search overlay
        if (searchToggle && searchOverlay) {
            searchToggle.addEventListener('click', () => {
                searchOverlay.classList.add('active');
                document.body.style.overflow = 'hidden';
            });
        }

        if (searchClose && searchOverlay) {
            searchClose.addEventListener('click', () => {
                searchOverlay.classList.remove('active');
                document.body.style.overflow = '';
            });
        }

        // Close search on escape
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && searchOverlay.classList.contains('active')) {
                searchOverlay.classList.remove('active');
                document.body.style.overflow = '';
            }
        });
    }

    setupSearch() {
        const searchForm = document.getElementById('searchForm');
        const searchInput = searchForm?.querySelector('input[name="query"]');

        if (searchForm) {
            searchForm.addEventListener('submit', (e) => {
                e.preventDefault();
                const query = searchInput.value.trim();
                if (query) {
                    window.location.href = `results.html?query=${encodeURIComponent(query)}`;
                }
            });
        }

        // Search suggestions
        if (searchInput) {
            let debounceTimer;
            searchInput.addEventListener('input', (e) => {
                clearTimeout(debounceTimer);
                debounceTimer = setTimeout(() => {
                    this.fetchSearchSuggestions(e.target.value);
                }, 300);
            });
        }
    }

    async fetchSearchSuggestions(query) {
        if (query.length < 2) return;

        try {
            const response = await fetch(`api/search-suggestions.php?q=${encodeURIComponent(query)}`);
            const suggestions = await response.json();
            this.displaySearchSuggestions(suggestions);
        } catch (error) {
            console.error('Error fetching suggestions:', error);
        }
    }

    displaySearchSuggestions(suggestions) {
        // Implementation for displaying search suggestions
        console.log('Suggestions:', suggestions);
    }

    setupCarousel() {
        const carousel = document.getElementById('featuredCarousel');
        if (!carousel) return;

        const container = carousel.querySelector('.carousel-container');
        const items = container.querySelectorAll('.carousel-item');
        const prevBtn = carousel.querySelector('.carousel-prev');
        const nextBtn = carousel.querySelector('.carousel-next');
        const indicators = carousel.querySelector('.carousel-indicators');

        let currentIndex = 0;
        const itemWidth = items[0]?.offsetWidth + 32; // width + gap
        const totalItems = items.length;
        const visibleItems = Math.min(3, totalItems);

        // Create indicators
        if (indicators && totalItems > visibleItems) {
            for (let i = 0; i <= totalItems - visibleItems; i++) {
                const indicator = document.createElement('button');
                indicator.className = 'carousel-indicator';
                if (i === 0) indicator.classList.add('active');
                indicator.addEventListener('click', () => this.goToSlide(i));
                indicators.appendChild(indicator);
            }
        }

        // Previous button
        if (prevBtn) {
            prevBtn.addEventListener('click', () => {
                if (currentIndex > 0) {
                    currentIndex--;
                    this.updateCarousel();
                }
            });
        }

        // Next button
        if (nextBtn) {
            nextBtn.addEventListener('click', () => {
                if (currentIndex < totalItems - visibleItems) {
                    currentIndex++;
                    this.updateCarousel();
                }
            });
        }

        // Auto-rotate carousel
        let autoSlide = setInterval(() => {
            if (currentIndex >= totalItems - visibleItems) {
                currentIndex = 0;
            } else {
                currentIndex++;
            }
            this.updateCarousel();
        }, 5000);

        // Pause auto-slide on hover
        carousel.addEventListener('mouseenter', () => {
            clearInterval(autoSlide);
        });

        carousel.addEventListener('mouseleave', () => {
            autoSlide = setInterval(() => {
                if (currentIndex >= totalItems - visibleItems) {
                    currentIndex = 0;
                } else {
                    currentIndex++;
                }
                this.updateCarousel();
            }, 5000);
        });

        // Update function
        this.updateCarousel = () => {
            const translateX = -currentIndex * itemWidth;
            container.style.transform = `translateX(${translateX}px)`;

            // Update indicators
            const indicatorElements = indicators?.querySelectorAll('.carousel-indicator');
            indicatorElements?.forEach((indicator, index) => {
                indicator.classList.toggle('active', index === currentIndex);
            });
        };

        // Load carousel items dynamically
        this.loadCarouselItems();
    }

    async loadCarouselItems() {
        try {
            const response = await fetch('api/featured-books.php');
            const books = await response.json();
            const container = document.querySelector('.carousel-container');

            books.forEach(book => {
                const item = document.createElement('div');
                item.className = 'carousel-item';
                if (book.featured) item.classList.add('featured');

                item.innerHTML = `
                    <div class="book-image">
                        <img src="${book.image_url}" alt="${book.titre}" loading="lazy">
                    </div>
                    <div class="book-info">
                        <span class="book-category">${book.genre}</span>
                        <h3 class="book-title">${book.titre}</h3>
                        <p class="book-author">${book.auteur}</p>
                        <div class="book-rating">
                            <div class="stars">
                                ${this.generateStars(book.notation)}
                            </div>
                            <span class="rating-value">${book.notation}/5.0</span>
                        </div>
                        <p class="book-description">${book.description.substring(0, 150)}...</p>
                        <div class="book-actions">
                            <button class="btn-book btn-details" onclick="window.location.href='details.html?id=${book.id}'">
                                <i class="fas fa-info-circle"></i> Détails
                            </button>
                            <button class="btn-book btn-wishlist" data-book-id="${book.id}">
                                <i class="fas fa-heart"></i> Ajouter
                            </button>
                        </div>
                    </div>
                `;

                container.appendChild(item);
            });
        } catch (error) {
            console.error('Error loading carousel items:', error);
        }
    }

    generateStars(rating) {
        const fullStars = Math.floor(rating);
        const halfStar = rating % 1 >= 0.5;
        const emptyStars = 5 - fullStars - (halfStar ? 1 : 0);

        let stars = '';
        
        for (let i = 0; i < fullStars; i++) {
            stars += '<i class="fas fa-star"></i>';
        }
        
        if (halfStar) {
            stars += '<i class="fas fa-star-half-alt"></i>';
        }
        
        for (let i = 0; i < emptyStars; i++) {
            stars += '<i class="far fa-star"></i>';
        }
        
        return stars;
    }

    setupAnimations() {
        // Intersection Observer for scroll animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animate');
                }
            });
        }, observerOptions);

        // Observe elements with animation classes
        document.querySelectorAll('.featured-section, .subscription-section, .authors-section').forEach(section => {
            observer.observe(section);
        });
    }

    setupNewsletter() {
        const newsletterForm = document.getElementById('newsletterForm');
        if (newsletterForm) {
            newsletterForm.addEventListener('submit', async (e) => {
                e.preventDefault();
                
                const email = newsletterForm.querySelector('input[type="email"]').value;
                const consent = newsletterForm.querySelector('input[type="checkbox"]').checked;

                if (!consent) {
                    this.showNotification('Veuillez accepter les conditions', 'error');
                    return;
                }

                try {
                    const response = await fetch('api/newsletter-subscribe.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify({ email, consent })
                    });

                    const result = await response.json();
                    
                    if (result.success) {
                        this.showNotification('Merci pour votre inscription !', 'success');
                        newsletterForm.reset();
                    } else {
                        this.showNotification(result.message || 'Une erreur est survenue', 'error');
                    }
                } catch (error) {
                    console.error('Error subscribing to newsletter:', error);
                    this.showNotification('Une erreur est survenue', 'error');
                }
            });
        }
    }

    showNotification(message, type = 'info') {
        const notification = document.createElement('div');
        notification.className = `notification notification-${type}`;
        notification.innerHTML = `
            <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'}"></i>
            <span>${message}</span>
        `;

        document.body.appendChild(notification);

        // Show notification
        setTimeout(() => notification.classList.add('show'), 100);

        // Remove after 5 seconds
        setTimeout(() => {
            notification.classList.remove('show');
            setTimeout(() => notification.remove(), 300);
        }, 5000);
    }

    setupScrollEffects() {
        // Parallax effect for hero
        const heroBackground = document.querySelector('.hero-background');
        if (heroBackground && heroBackground.dataset.parallax) {
            const parallaxSpeed = parseFloat(heroBackground.dataset.parallax);
            
            window.addEventListener('scroll', () => {
                const scrolled = window.pageYOffset;
                heroBackground.style.transform = `translateY(${scrolled * parallaxSpeed}px)`;
            });
        }

        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                if (this.getAttribute('href') === '#') return;

                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    const headerHeight = document.getElementById('mainNav')?.offsetHeight || 80;
                    const targetPosition = target.getBoundingClientRect().top + window.pageYOffset - headerHeight;

                    window.scrollTo({
                        top: targetPosition,
                        behavior: 'smooth'
                    });
                }
            });
        });
    }
}

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    const cynelBooks = new CynelBooks();
    
    // Add loaded class to body
    document.body.classList.add('loaded');
});

// Utility functions
class CynelUtils {
    static formatNumber(num) {
        return new Intl.NumberFormat('fr-FR').format(num);
    }

    static formatDate(dateString) {
        return new Date(dateString).toLocaleDateString('fr-FR', {
            year: 'numeric',
            month: 'long',
            day: 'numeric'
        });
    }

    static debounce(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    }

    static throttle(func, limit) {
        let inThrottle;
        return function() {
            const args = arguments;
            const context = this;
            if (!inThrottle) {
                func.apply(context, args);
                inThrottle = true;
                setTimeout(() => inThrottle = false, limit);
            }
        };
    }
}