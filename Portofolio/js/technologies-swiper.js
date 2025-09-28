document.addEventListener('DOMContentLoaded', function() {
    // Initialisation du Swiper pour les technologies
    const technologiesSwiper = new Swiper('.technologies-swiper', {
        // Configuration de base
        slidesPerView: 1,
        spaceBetween: 20,
        centeredSlides: true,
        loop: true,
        autoplay: {
            delay: 4000,
            disableOnInteraction: false,
        },
        
        // Navigation
        navigation: {
            nextEl: '.swiper-button-next',
            prevEl: '.swiper-button-prev',
        },
        
        // Pagination
        pagination: {
            el: '.swiper-pagination',
            clickable: true,
            dynamicBullets: true,
        },
        
        // Responsive breakpoints
        breakpoints: {
            // Quand la largeur est >= 480px
            480: {
                slidesPerView: 2,
                spaceBetween: 30
            },
            // Quand la largeur est >= 768px
            768: {
                slidesPerView: 3,
                spaceBetween: 40
            },
            // Quand la largeur est >= 1024px
            1024: {
                slidesPerView: 4,
                spaceBetween: 50
            },
            // Quand la largeur est >= 1200px
            1200: {
                slidesPerView: 5,
                spaceBetween: 60
            }
        },
        
        // Effets
        effect: 'slide',
        speed: 600,
        
        // Événements
        on: {
            init: function() {
                console.log('✅ Swiper Technologies initialisé');
            }
        }
    });

    // Gestion des clics sur les logos
    const techLogos = document.querySelectorAll('.tech-logo');
    const techDetails = document.getElementById('tech-details');
    const techPlaceholder = document.querySelector('.tech-placeholder');
    const techContents = document.querySelectorAll('.tech-content');

    techLogos.forEach(logo => {
        logo.addEventListener('click', function() {
            const techId = this.getAttribute('data-tech-id');
            const targetContent = document.getElementById(`content-${techId}`);
            
            if (targetContent) {
                // Masquer le placeholder et tous les autres contenus
                techPlaceholder.classList.remove('active');
                techContents.forEach(content => {
                    content.style.display = 'none';
                    content.classList.remove('active');
                });
                
                // Afficher le contenu sélectionné avec animation
                targetContent.style.display = 'block';
                setTimeout(() => {
                    targetContent.classList.add('active');
                }, 10);
                
                // Effet visuel sur le logo cliqué
                techLogos.forEach(l => l.classList.remove('selected'));
                this.classList.add('selected');
                
                // Scroll vers la section de détails
                techDetails.scrollIntoView({ 
                    behavior: 'smooth', 
                    block: 'start' 
                });
                
                console.log(`✅ Technologie ${techId} sélectionnée`);
            }
        });
        
        // Effet hover
        logo.addEventListener('mouseenter', function() {
            this.classList.add('hover');
        });
        
        logo.addEventListener('mouseleave', function() {
            this.classList.remove('hover');
        });
    });

    // Bouton pour revenir au placeholder
    const resetButton = document.createElement('button');
    resetButton.className = 'reset-selection';
    resetButton.innerHTML = '← Retour à l\'aperçu';
    resetButton.style.display = 'none';
    
    if (techDetails) {
        techDetails.appendChild(resetButton);
        
        resetButton.addEventListener('click', function() {
            // Masquer tous les contenus
            techContents.forEach(content => {
                content.style.display = 'none';
                content.classList.remove('active');
            });
            
            // Réafficher le placeholder
            techPlaceholder.classList.add('active');
            
            // Retirer la sélection des logos
            techLogos.forEach(logo => logo.classList.remove('selected'));
            
            // Masquer le bouton reset
            this.style.display = 'none';
            
            console.log('✅ Retour à l\'aperçu des technologies');
        });
    }

    // Afficher/masquer le bouton reset selon le contenu affiché
    const observer = new MutationObserver(function(mutations) {
        const hasActiveContent = Array.from(techContents).some(content => 
            content.style.display === 'block'
        );
        
        if (resetButton) {
            resetButton.style.display = hasActiveContent ? 'block' : 'none';
        }
    });

    techContents.forEach(content => {
        observer.observe(content, { 
            attributes: true, 
            attributeFilter: ['style'] 
        });
    });

    console.log('✅ JavaScript Technologies Swiper chargé et connecté');
});

