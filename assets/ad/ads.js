document.addEventListener('DOMContentLoaded', () => {
    const shape = document.querySelector('.shape');
    if (shape) {
        // 1. Configuration du "Path Drawing" (Effet Tracé au Scroll)
        const length = shape.getTotalLength();
        shape.style.strokeDasharray = length;
        shape.style.strokeDashoffset = length;

        // Écouteur de scroll pour synchroniser le dessin
        window.addEventListener('scroll', () => {
            const scrollTop = window.scrollY;
            const docHeight = document.documentElement.scrollHeight - window.innerHeight;
            const scrollProgress = Math.min(Math.max(scrollTop / (docHeight * 0.4), 0), 1);
            
            shape.style.strokeDashoffset = length - (scrollProgress * length);
        });

        // 2. Animation organique aléatoire combinée (Mouvement + Couleurs)
        const colors = ['#00e676', '#ff1744', '#ff9100', '#ffffff', '#83cbff'];
        let colorIndex = 0;
        const random = (min, max) => Math.floor(Math.random() * (max - min + 1)) + min;

        function animateRandomly() {
            const x = random(-12, 12);
            const y = random(-12, 12);
            const rotate = random(-25, 25);
            const scale = random(94, 110) / 100;
            const duration = random(1000, 1800);
            
            const nextColor = colors[colorIndex % colors.length];
            colorIndex++;

            const animation = shape.animate([
                { 
                    transform: `${shape.style.transform || 'translate(0px, 0px) rotate(0deg) scale(1)'}`,
                    stroke: shape.style.stroke || '#00e676'
                },
                { 
                    transform: `translate(${x}px, ${y}px) rotate(${rotate}deg) scale(${scale})`,
                    stroke: nextColor,
                    filter: `drop-shadow(0 0 12px ${nextColor})`
                }
            ], {
                duration: duration,
                easing: 'cubic-bezier(0.4, 0, 0.2, 1)',
                fill: 'forwards'
            });

            animation.onfinish = () => {
                shape.style.transform = `translate(${x}px, ${y}px) rotate(${rotate}deg) scale(${scale})`;
                shape.style.stroke = nextColor;
                animateRandomly();
            };
        }

        animateRandomly();
    }

    console.log('✨ [ads.js] Initialisation des animations...');

    // ==========================================
    // Animation du SVG (Globe) au Scroll & Survol
    // ==========================================
    const svgElement = document.querySelector('.animated-hero-svg');
    const svgWrapper = document.querySelector('.svg-rotate-wrapper');

    if (svgElement && svgWrapper) {
        let currentRotation = 0;
        let isHovered = false;
        let animId = null;

        svgElement.style.transformOrigin = 'center center';
        svgElement.style.transition = 'filter 0.3s ease';

        window.addEventListener('scroll', () => {
            if (!isHovered) {
                currentRotation = (window.scrollY * 0.4) % 360;
                svgElement.style.transform = `rotate(${currentRotation}deg) scale(1)`;
            }
        });

        svgWrapper.addEventListener('mouseenter', () => {
            isHovered = true;
            svgElement.style.filter = 'drop-shadow(0 0 20px rgba(131, 203, 255, 0.8))';
            
            const rotateOnHover = () => {
                if (isHovered) {
                    currentRotation = (currentRotation + 1.2) % 360;
                    svgElement.style.transform = `rotate(${currentRotation}deg) scale(1.05)`;
                    animId = requestAnimationFrame(rotateOnHover);
                }
            };
            rotateOnHover();
        });

        svgWrapper.addEventListener('mouseleave', () => {
            isHovered = false;
            if (animId) cancelAnimationFrame(animId);
            svgElement.style.filter = 'none';
            svgElement.style.transform = `rotate(${currentRotation}deg) scale(1)`;
        });
    }

    // ==========================================
    // Animation d'entrée du Hero Header
    // ==========================================
    const heroTitle = document.querySelector('.hero h2');
    const heroMainHeading = document.querySelector('.hero h1');
    const heroSubText = document.querySelector('.hero p');

    const heroElements = [heroTitle, heroMainHeading, heroSubText].filter(Boolean);

    heroElements.forEach((el, index) => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(30px)';
        el.style.transition = `all 0.8s cubic-bezier(0.16, 1, 0.3, 1) ${index * 0.2}s`;
        
        setTimeout(() => {
            el.style.opacity = '1';
            el.style.transform = 'translateY(0)';
        }, 100);
    });

    // ==========================================
    // Animation d'apparition au Scroll (Intersection Observer)
    // ==========================================
    const animatedItems = document.querySelectorAll(
        'section .text-center, #services .card, #projets .card, #veille-technologique .card'
    );

    animatedItems.forEach(el => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(40px)';
        el.style.transition = 'all 0.8s cubic-bezier(0.16, 1, 0.3, 1)';
    });

    const observer = new IntersectionObserver((entries, observerInstance) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
                observerInstance.unobserve(entry.target);
            }
        });
    }, { threshold: 0.1 });

    animatedItems.forEach(el => observer.observe(el));

    // ==========================================
    // Effet de survol dynamique sur les Cartes (.card)
    // ==========================================
    const cards = document.querySelectorAll('.card');

    cards.forEach(card => {
        card.style.transition = 'transform 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease';

        card.addEventListener('mouseenter', () => {
            card.style.transform = 'translateY(-10px) scale(1.02)';
            card.style.boxShadow = '0 20px 35px rgba(0, 43, 167, 0.2)';
            card.style.borderColor = 'rgba(0, 43, 167, 0.4)';

            const iconBox = card.querySelector('.icon-box');
            if (iconBox) {
                iconBox.style.transition = 'transform 0.3s ease';
                iconBox.style.transform = 'scale(1.15) rotate(6deg)';
            }
        });

        card.addEventListener('mouseleave', () => {
            card.style.transform = 'translateY(0) scale(1)';
            card.style.boxShadow = '';
            card.style.borderColor = '';

            const iconBox = card.querySelector('.icon-box');
            if (iconBox) {
                iconBox.style.transform = 'scale(1) rotate(0deg)';
            }
        });
    });

    // ==========================================
    // Effet sur les Boutons (CTA)
    // ==========================================
    const buttons = document.querySelectorAll('.btn-success, .btn-primary, .btn-outline-light, .btn-outline-primary');
    buttons.forEach(btn => {
        btn.style.transition = 'transform 0.2s ease';
        btn.addEventListener('mouseenter', () => {
            btn.style.transform = 'scale(1.05)';
        });
        btn.addEventListener('mouseleave', () => {
            btn.style.transform = 'scale(1)';
        });
    });

    // ==========================================
    // Timeline & Stagger Grid Animation
    // ==========================================
    const options = {
        grid: [13, 13],
        from: 'center',
    };

    if (typeof createTimeline !== 'undefined' && typeof stagger !== 'undefined') {
        createTimeline()
            .add('.dot', {
                scale: stagger([1.1, 0.75], options),
                ease: 'inOutQuad',
            }, stagger(200, options));
    }

    console.log('✨ [ads.js] Toutes les animations sont actives !');
});


