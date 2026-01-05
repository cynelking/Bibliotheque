// Particles System for Cynel Books

class ParticlesSystem {
    constructor() {
        this.particles = [];
        this.container = null;
        this.canvas = null;
        this.ctx = null;
        this.animationId = null;
        this.mouse = { x: 0, y: 0, radius: 100 };
        
        this.init();
    }

    init() {
        this.createCanvas();
        this.createParticles();
        this.animate();
        this.setupEventListeners();
    }

    createCanvas() {
        this.container = document.getElementById('particles');
        if (!this.container) return;

        this.canvas = document.createElement('canvas');
        this.ctx = this.canvas.getContext('2d');
        
        this.container.appendChild(this.canvas);
        this.resizeCanvas();
        
        window.addEventListener('resize', () => this.resizeCanvas());
    }

    resizeCanvas() {
        if (!this.container || !this.canvas) return;
        
        const rect = this.container.getBoundingClientRect();
        this.canvas.width = rect.width;
        this.canvas.height = rect.height;
    }

    createParticles() {
        const particleCount = Math.min(100, Math.floor((this.canvas.width * this.canvas.height) / 10000));
        
        for (let i = 0; i < particleCount; i++) {
            this.particles.push({
                x: Math.random() * this.canvas.width,
                y: Math.random() * this.canvas.height,
                size: Math.random() * 3 + 1,
                speedX: Math.random() * 1 - 0.5,
                speedY: Math.random() * 1 - 0.5,
                color: this.getRandomColor(),
                opacity: Math.random() * 0.5 + 0.1
            });
        }
    }

    getRandomColor() {
        const colors = [
            'rgba(201, 169, 110, 0.8)',    // Primary gold
            'rgba(212, 175, 55, 0.6)',     // Accent gold
            'rgba(255, 255, 255, 0.4)',    // White
            'rgba(230, 216, 181, 0.5)'     // Light gold
        ];
        return colors[Math.floor(Math.random() * colors.length)];
    }

    animate() {
        if (!this.ctx || !this.canvas) return;

        this.ctx.clearRect(0, 0, this.canvas.width, this.canvas.height);
        
        // Update and draw particles
        this.particles.forEach(particle => {
            // Update position
            particle.x += particle.speedX;
            particle.y += particle.speedY;
            
            // Bounce off edges
            if (particle.x > this.canvas.width) particle.speedX = -Math.abs(particle.speedX);
            if (particle.x < 0) particle.speedX = Math.abs(particle.speedX);
            if (particle.y > this.canvas.height) particle.speedY = -Math.abs(particle.speedY);
            if (particle.y < 0) particle.speedY = Math.abs(particle.speedY);
            
            // Mouse interaction
            const dx = this.mouse.x - particle.x;
            const dy = this.mouse.y - particle.y;
            const distance = Math.sqrt(dx * dx + dy * dy);
            
            if (distance < this.mouse.radius) {
                const angle = Math.atan2(dy, dx);
                const force = (this.mouse.radius - distance) / this.mouse.radius;
                
                particle.x -= Math.cos(angle) * force * 2;
                particle.y -= Math.sin(angle) * force * 2;
            }
            
            // Draw particle
            this.ctx.beginPath();
            this.ctx.arc(particle.x, particle.y, particle.size, 0, Math.PI * 2);
            this.ctx.fillStyle = particle.color.replace(')', `, ${particle.opacity})`);
            this.ctx.fill();
        });
        
        // Draw connections
        this.drawConnections();
        
        this.animationId = requestAnimationFrame(() => this.animate());
    }

    drawConnections() {
        const maxDistance = 150;
        
        for (let i = 0; i < this.particles.length; i++) {
            for (let j = i + 1; j < this.particles.length; j++) {
                const dx = this.particles[i].x - this.particles[j].x;
                const dy = this.particles[i].y - this.particles[j].y;
                const distance = Math.sqrt(dx * dx + dy * dy);
                
                if (distance < maxDistance) {
                    const opacity = 1 - (distance / maxDistance);
                    
                    this.ctx.beginPath();
                    this.ctx.moveTo(this.particles[i].x, this.particles[i].y);
                    this.ctx.lineTo(this.particles[j].x, this.particles[j].y);
                    this.ctx.strokeStyle = `rgba(201, 169, 110, ${opacity * 0.2})`;
                    this.ctx.lineWidth = 1;
                    this.ctx.stroke();
                }
            }
        }
    }

    setupEventListeners() {
        if (!this.canvas) return;
        
        this.canvas.addEventListener('mousemove', (e) => {
            const rect = this.canvas.getBoundingClientRect();
            this.mouse.x = e.clientX - rect.left;
            this.mouse.y = e.clientY - rect.top;
        });
        
        this.canvas.addEventListener('mouseleave', () => {
            this.mouse.x = 0;
            this.mouse.y = 0;
        });
        
        this.canvas.addEventListener('click', (e) => {
            this.createExplosion(e);
        });
    }

    createExplosion(event) {
        const rect = this.canvas.getBoundingClientRect();
        const x = event.clientX - rect.left;
        const y = event.clientY - rect.top;
        
        for (let i = 0; i < 20; i++) {
            const angle = Math.random() * Math.PI * 2;
            const speed = Math.random() * 5 + 2;
            const distance = Math.random() * 100 + 50;
            const size = Math.random() * 4 + 1;
            
            const particle = {
                x,
                y,
                size,
                speedX: Math.cos(angle) * speed,
                speedY: Math.sin(angle) * speed,
                color: this.getRandomColor(),
                opacity: 1,
                life: 1
            };
            
            // Animate particle out
            const animateOut = () => {
                particle.life -= 0.02;
                particle.opacity = particle.life;
                
                if (particle.life <= 0) {
                    const index = this.particles.indexOf(particle);
                    if (index > -1) {
                        this.particles.splice(index, 1);
                    }
                    return;
                }
                
                requestAnimationFrame(animateOut);
            };
            
            this.particles.push(particle);
            animateOut();
        }
    }

    destroy() {
        if (this.animationId) {
            cancelAnimationFrame(this.animationId);
        }
        
        if (this.canvas && this.canvas.parentNode) {
            this.canvas.parentNode.removeChild(this.canvas);
        }
    }
}

// Initialize particles system
function initParticles() {
    const particlesSystem = new ParticlesSystem();
    return particlesSystem;
}

// Export for global use
window.initParticles = initParticles;
window.ParticlesSystem = ParticlesSystem;