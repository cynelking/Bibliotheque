// Advanced Animations for Cynel Books

class CynelAnimations {
    constructor() {
        this.animations = [];
        this.init();
    }

    init() {
        this.setupLazyLoading();
        this.setupScrollAnimations();
        this.setupHoverEffects();
        this.setupCounterAnimations();
        this.setupParallaxEffects();
    }

    setupLazyLoading() {
        // Lazy load images with intersection observer
        const lazyImages = document.querySelectorAll('img[data-src]');
        
        const imageObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    img.src = img.dataset.src;
                    img.classList.add('loaded');
                    observer.unobserve(img);
                }
            });
        });

        lazyImages.forEach(img => imageObserver.observe(img));
    }

    setupScrollAnimations() {
        // Create intersection observer for scroll animations
        const observerOptions = {
            threshold: 0.15,
            rootMargin: '0px 0px -100px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    this.animateElement(entry.target);
                    observer.unobserve(entry.target);
                }
            });
        }, observerOptions);

        // Observe elements with animation attributes
        const animatableElements = document.querySelectorAll('[data-animate]');
        animatableElements.forEach(el => observer.observe(el));
    }

    animateElement(element) {
        const animationType = element.dataset.animate;
        const delay = element.dataset.delay || 0;

        setTimeout(() => {
            switch(animationType) {
                case 'fade-up':
                    element.style.opacity = '1';
                    element.style.transform = 'translateY(0)';
                    break;
                    
                case 'fade-left':
                    element.style.opacity = '1';
                    element.style.transform = 'translateX(0)';
                    break;
                    
                case 'fade-right':
                    element.style.opacity = '1';
                    element.style.transform = 'translateX(0)';
                    break;
                    
                case 'scale':
                    element.style.opacity = '1';
                    element.style.transform = 'scale(1)';
                    break;
                    
                case 'flip':
                    element.style.opacity = '1';
                    element.style.transform = 'rotateY(0)';
                    break;
            }
        }, delay);
    }

    setupHoverEffects() {
        // Book card hover effects
        const bookCards = document.querySelectorAll('.book-card, .carousel-item');
        
        bookCards.forEach(card => {
            card.addEventListener('mouseenter', (e) => {
                const bounds = card.getBoundingClientRect();
                const x = e.clientX - bounds.left;
                const y = e.clientY - bounds.top;
                
                card.style.setProperty('--mouse-x', `${x}px`);
                card.style.setProperty('--mouse-y', `${y}px`);
                
                // Add shine effect
                const shine = document.createElement('div');
                shine.className = 'shine-effect';
                card.appendChild(shine);
                
                setTimeout(() => shine.remove(), 1000);
            });
        });

        // Button hover effects
        const buttons = document.querySelectorAll('.btn-hero, .btn-book, .btn-plan');
        
        buttons.forEach(button => {
            button.addEventListener('mousemove', (e) => {
                const bounds = button.getBoundingClientRect();
                const x = e.clientX - bounds.left;
                const y = e.clientY - bounds.top;
                
                button.style.setProperty('--x', `${x}px`);
                button.style.setProperty('--y', `${y}px`);
            });
        });
    }

    setupCounterAnimations() {
        // Animate numbers when they come into view
        const counters = document.querySelectorAll('[data-count]');
        
        const counterObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    this.animateCounter(entry.target);
                    counterObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.5 });

        counters.forEach(counter => counterObserver.observe(counter));
    }

    animateCounter(counterElement) {
        const target = parseInt(counterElement.dataset.count);
        const duration = 2000; // 2 seconds
        const frameDuration = 1000 / 60; // 60fps
        const totalFrames = Math.round(duration / frameDuration);
        const easeOutQuad = t => t * (2 - t);
        
        let frame = 0;
        
        const counter = setInterval(() => {
            frame++;
            const progress = easeOutQuad(frame / totalFrames);
            const current = Math.round(target * progress);
            
            counterElement.textContent = current.toLocaleString('fr-FR');
            
            if (frame === totalFrames) {
                clearInterval(counter);
                counterElement.textContent = target.toLocaleString('fr-FR');
            }
        }, frameDuration);
    }

    setupParallaxEffects() {
        // Parallax for multiple layers
        const parallaxElements = document.querySelectorAll('[data-parallax]');
        
        window.addEventListener('scroll', () => {
            const scrolled = window.pageYOffset;
            
            parallaxElements.forEach(element => {
                const speed = parseFloat(element.dataset.parallax);
                const yPos = -(scrolled * speed);
                element.style.transform = `translateY(${yPos}px)`;
            });
        });
    }

    createParticleEffect(x, y, color = '#c9a96e') {
        // Create particle explosion effect
        const particleCount = 20;
        
        for (let i = 0; i < particleCount; i++) {
            const particle = document.createElement('div');
            particle.className = 'particle';
            
            // Random properties
            const size = Math.random() * 10 + 5;
            const angle = Math.random() * Math.PI * 2;
            const speed = Math.random() * 3 + 2;
            const distance = Math.random() * 100 + 50;
            
            particle.style.cssText = `
                position: fixed;
                left: ${x}px;
                top: ${y}px;
                width: ${size}px;
                height: ${size}px;
                background: ${color};
                border-radius: 50%;
                pointer-events: none;
                z-index: 9999;
                transform: translate(-50%, -50%);
            `;
            
            document.body.appendChild(particle);
            
            // Animate particle
            const animation = particle.animate([
                {
                    transform: `translate(-50%, -50%) translate(0, 0)`,
                    opacity: 1
                },
                {
                    transform: `translate(-50%, -50%) translate(${Math.cos(angle) * distance}px, ${Math.sin(angle) * distance}px)`,
                    opacity: 0
                }
            ], {
                duration: 1000,
                easing: 'cubic-bezier(0.1, 0.8, 0.1, 1)'
            });
            
            animation.onfinish = () => particle.remove();
        }
    }

    createRippleEffect(element, event) {
        const ripple = document.createElement('span');
        const rect = element.getBoundingClientRect();
        
        const size = Math.max(rect.width, rect.height);
        const x = event.clientX - rect.left - size / 2;
        const y = event.clientY - rect.top - size / 2;
        
        ripple.style.cssText = `
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.3);
            transform: scale(0);
            animation: ripple-animation 0.6s linear;
            width: ${size}px;
            height: ${size}px;
            left: ${x}px;
            top: ${y}px;
            pointer-events: none;
        `;
        
        element.appendChild(ripple);
        
        setTimeout(() => ripple.remove(), 600);
    }
}

// Initialize animations
document.addEventListener('DOMContentLoaded', () => {
    const animations = new CynelAnimations();
    
    // Add CSS for animations
    const style = document.createElement('style');
    style.textContent = `
        [data-animate] {
            opacity: 0;
            transition: opacity 0.6s ease, transform 0.6s ease;
        }
        
        [data-animate="fade-up"] {
            transform: translateY(30px);
        }
        
        [data-animate="fade-left"] {
            transform: translateX(-30px);
        }
        
        [data-animate="fade-right"] {
            transform: translateX(30px);
        }
        
        [data-animate="scale"] {
            transform: scale(0.8);
        }
        
        [data-animate="flip"] {
            transform: perspective(1000px) rotateY(90deg);
        }
        
        .particle {
            position: absolute;
            pointer-events: none;
        }
        
        @keyframes ripple-animation {
            to {
                transform: scale(4);
                opacity: 0;
            }
        }
        
        .shine-effect {
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, 
                transparent, 
                rgba(255, 255, 255, 0.2), 
                transparent
            );
            animation: shine 1s ease;
        }
        
        @keyframes shine {
            to {
                left: 100%;
            }
        }
        
        .notification {
            position: fixed;
            top: 100px;
            right: 20px;
            padding: 1rem 1.5rem;
            background: white;
            border-radius: var(--radius);
            box-shadow: var(--shadow-lg);
            display: flex;
            align-items: center;
            gap: 1rem;
            transform: translateX(400px);
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            z-index: 10000;
        }
        
        .notification.show {
            transform: translateX(0);
        }
        
        .notification-success {
            border-left: 4px solid #27ae60;
        }
        
        .notification-error {
            border-left: 4px solid #e74c3c;
        }
        
        .notification-info {
            border-left: 4px solid #3498db;
        }
        
        .notification i {
            font-size: 1.2rem;
        }
        
        .notification-success i {
            color: #27ae60;
        }
        
        .notification-error i {
            color: #e74c3c;
        }
        
        .notification-info i {
            color: #3498db;
        }
    `;
    
    document.head.appendChild(style);
});

// Export for global use
window.CynelAnimations = CynelAnimations;