document.addEventListener('DOMContentLoaded', () => {
    // ==========================================
    // 0. Animation Stagger (Grille de points)
    // ==========================================
    const options = {
        grid: [13, 13],
        from: 'center',
    };

    if (typeof createTimeline === 'function' && typeof stagger === 'function') {
        createTimeline()
            .add('.dot', {
                scale: stagger([1.1, .75], options),
                ease: 'inOutQuad',
            }, stagger(200, options));
    }

    // ==========================================
    // 1. Animation du Globe SVG en Background
    // ==========================================
    const svgElement = document.querySelector('#interactive-globe') || document.querySelector('.animated-hero-svg');
    const heroSection = document.querySelector('.hero');

    if (svgElement && heroSection) {
        let baseRotation = 0;
        let isHovered = false;

        svgElement.style.transformOrigin = 'center center';
        svgElement.style.transition = 'filter 0.3s ease';

        function loop() {
            const speed = isHovered ? 1.2 : 0.4;
            baseRotation = (baseRotation + speed) % 360;

            const scrollOffset = window.scrollY * 0.3;
            const totalRotation = baseRotation + scrollOffset;
            const scale = isHovered ? 1.08 : 1;

            svgElement.style.transform = `rotate(${totalRotation}deg) scale(${scale})`;

            requestAnimationFrame(loop);
        }

        requestAnimationFrame(loop);

        heroSection.addEventListener('mouseenter', () => {
            isHovered = true;
            svgElement.style.filter = 'drop-shadow(0 0 35px rgba(0, 230, 118, 0.8))';
        });

        heroSection.addEventListener('mouseleave', () => {
            isHovered = false;
            svgElement.style.filter = 'none';
        });
    }

    // ==========================================
    // 2. Animation Organique Aléatoire de Couleur
    // ==========================================
    const shape = document.querySelector('.shape');
    if (shape) {
        const colors = ['#00e676', '#ff1744', '#ff9100', '#ffffff', '#83cbff'];
        let colorIndex = 0;
        const random = (min, max) => Math.floor(Math.random() * (max - min + 1)) + min;

        function animateRandomly() {
            const duration = random(1200, 2000);
            const nextColor = colors[colorIndex % colors.length];
            colorIndex++;

            const animation = shape.animate([
                { fill: shape.style.fill || '#00e676' },
                { fill: nextColor }
            ], {
                duration: duration,
                easing: 'ease-in-out',
                fill: 'forwards'
            });

            animation.onfinish = () => {
                shape.style.fill = nextColor;
                animateRandomly();
            };
        }

        animateRandomly();
    }

    // ==========================================
    // 3. Animations d'Entrée du Hero Header (Corrigé)
    // ==========================================
    const heroTitle = document.querySelector('.hero h2');
    const heroMainHeading = document.querySelector('.hero h1');
    const heroSubText = document.querySelector('.hero p');

    [heroTitle, heroMainHeading, heroSubText].filter(Boolean).forEach((el, index) => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(30px)';
        el.style.transition = `all 0.8s cubic-bezier(0.16, 1, 0.3, 1) ${index * 0.2}s`;
        
        setTimeout(() => {
            el.style.opacity = '1';
            el.style.transform = 'translateY(0)';
        }, 100);
    });

    // ==========================================
    // 4. Scroll Observer pour les cartes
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
    // 5. Survol des Cartes & Boutons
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
    // 6. Gestion dynamique de la Collection Galerie (Médias)
    // ==========================================
    const addMediaBtn = document.getElementById('add-media');
    const mediasContainer = document.getElementById('project_medias');
    const counterInput = document.getElementById('widgets-counter');

    if (addMediaBtn && mediasContainer && counterInput) {
        let index = parseInt(counterInput.value) || 0;

        addMediaBtn.addEventListener('click', () => {
            const prototype = mediasContainer.dataset.prototype;
            const newForm = prototype.replace(/__name__/g, index);
            
            mediasContainer.insertAdjacentHTML('beforeend', newForm);
            counterInput.value = index + 1;
            index++;
            
            attachDeleteButtons();
        });

        function attachDeleteButtons() {
            document.querySelectorAll('[data-action="delete"]').forEach(button => {
                button.removeEventListener('click', handleDelete);
                button.addEventListener('click', handleDelete);
            });
        }

        function handleDelete() {
            const targetId = this.dataset.target;
            const targetBlock = document.querySelector(targetId);
            if (targetBlock) {
                targetBlock.remove();
            }
        }

        attachDeleteButtons();
    }
});