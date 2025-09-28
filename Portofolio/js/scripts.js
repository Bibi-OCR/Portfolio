document.addEventListener('DOMContentLoaded', function () {
// =======================
// MODALE CONTACT
// =======================
const modal = document.getElementById('contact-modal');
const footer = document.querySelector('footer');
const closeBtn = modal ? modal.querySelector('.modal-close') : null;
const openBtns = document.querySelectorAll('[data-modal="contact"]');
const singleOpenBtn = document.querySelector('.contact-button');
// Ajouter le bouton CTA
const ctaButton = document.querySelector('.cta-button');

function openModal() {
    if (modal && !modal.classList.contains('active')) {
        modal.classList.add('active');
        document.body.style.overflow = 'hidden';
    }
}

function closeModal() {
    if (modal) {
        modal.classList.remove('active');
        document.body.style.overflow = '';
    }
}

// Ouverture via tous les boutons data-modal
openBtns.forEach(btn => {
    btn.addEventListener('click', function (e) {
        e.preventDefault();
        openModal();
    });
});

// Ouverture via le bouton contact du header (si il existe)
if (singleOpenBtn) {
    singleOpenBtn.addEventListener('click', function (e) {
        e.preventDefault();
        openModal();
    });
}

// Ouverture via le bouton CTA "Contactez Moi"
if (ctaButton) {
    ctaButton.addEventListener('click', function (e) {
        e.preventDefault();
        openModal();
    });
}

// Fermeture
if (closeBtn) closeBtn.addEventListener('click', closeModal);
if (modal) {
    modal.addEventListener('click', function (e) {
        if (e.target === modal) closeModal();
    });
}

document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && modal && modal.classList.contains('active')) {
        closeModal();
    }
});

// Ouverture automatique quand le footer est visible
/*function checkFooterVisible() {
    if (!footer) return;
    const rect = footer.getBoundingClientRect();
    const windowHeight = window.innerHeight || document.documentElement.clientHeight;
    if (rect.top <= windowHeight && rect.bottom >= 0) {
        openModal();
        window.removeEventListener('scroll', checkFooterVisible);
    }
}
window.addEventListener('scroll', checkFooterVisible);

console.log("✅ Modale JS chargée et connectée");*/

});
// ==============================
// MENU MOBILE (pour petits écrans <768px)
// ==============================

function initMobileMenu() {
    // Sélectionner les éléments à chaque initialisation (pour éviter les éléments cachés)
    const mobileMenuToggles = document.querySelectorAll('.mobile-menu-toggle');
    const mobileMenuOverlay = document.querySelector('.mobile-menu-overlay');
    const hamburgers = document.querySelectorAll('.hamburger');
    const menuTexts = document.querySelectorAll('.menu-text');

    // Debug - vérifier que les éléments existent
    console.log('Éléments trouvés:', {
        toggles: mobileMenuToggles.length,
        overlay: !!mobileMenuOverlay,
        hamburgers: hamburgers.length,
        menuTexts: menuTexts.length
    });

    // D'abord, on enlève tous les listeners existants pour éviter les doublons
    mobileMenuToggles.forEach(btn => {
        const newBtn = btn.cloneNode(true);
        btn.parentNode.replaceChild(newBtn, btn);
    });

    // Re-sélectionner après le clonage
    const toggles = document.querySelectorAll('.mobile-menu-toggle');
    const newHamburgers = document.querySelectorAll('.hamburger');
    // menuTexts peut être vide si pas de .menu-text dans le HTML

    if (window.innerWidth < 768 && toggles.length && mobileMenuOverlay) {
        toggles.forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                
                const isOpen = mobileMenuOverlay.classList.contains('active');
                
                if (isOpen) {
                    // Fermer le menu
                    mobileMenuOverlay.classList.remove('active');
                    newHamburgers.forEach(h => {
                        console.log('Fermeture - hamburger trouvé:', h);
                        h.classList.remove('active');
                    });
                    // Mise à jour du aria-label
                    btn.setAttribute('aria-label', 'Ouvrir le menu');
                    document.body.style.overflow = '';
                } else {
                    // Ouvrir le menu
                    mobileMenuOverlay.classList.add('active');
                    newHamburgers.forEach(h => {
                        console.log('Ouverture - hamburger trouvé:', h);
                        h.classList.add('active');
                    });
                    // Mise à jour du aria-label
                    btn.setAttribute('aria-label', 'Fermer le menu');
                    document.body.style.overflow = 'hidden';
                }
            });
        });

        // Fermer avec Escape (une seule fois)
        document.removeEventListener('keydown', handleEscape);
        document.addEventListener('keydown', handleEscape);
        
    } else {
        // Si écran >768px, on s'assure que tout est fermé
        if (mobileMenuOverlay) {
            mobileMenuOverlay.classList.remove('active');
        }
        newHamburgers.forEach(h => h.classList.remove('active'));
        // Réinitialiser l'aria-label
        toggles.forEach(btn => btn.setAttribute('aria-label', 'Ouvrir le menu'));
        document.body.style.overflow = '';
    }
}

// Fonction séparée pour l'événement Escape
function handleEscape(e) {
    const mobileMenuOverlay = document.querySelector('.mobile-menu-overlay');
    const hamburgers = document.querySelectorAll('.hamburger');
    const toggles = document.querySelectorAll('.mobile-menu-toggle');
    
    if (e.key === 'Escape' && mobileMenuOverlay && mobileMenuOverlay.classList.contains('active')) {
        mobileMenuOverlay.classList.remove('active');
        hamburgers.forEach(h => h.classList.remove('active'));
        toggles.forEach(btn => btn.setAttribute('aria-label', 'Ouvrir le menu'));
        document.body.style.overflow = '';
    }
}

// Attendre que le DOM soit complètement chargé
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initMobileMenu);
} else {
    // DOM déjà chargé
    initMobileMenu();
}

// Mise à jour au redimensionnement (avec debounce)
let resizeTimeout;
window.addEventListener('resize', () => {
    clearTimeout(resizeTimeout);
    resizeTimeout = setTimeout(initMobileMenu, 100);
});

//console.log("✅ Menu mobile chargé et connecté pour écrans <768px");
