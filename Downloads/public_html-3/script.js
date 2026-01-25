"use strict";
function toggleDetails(cardElement) {
    const details = cardElement.querySelector('.skill-details');
    const allDetails = document.querySelectorAll('.skill-details');
    
    // Fermer tous les autres détails
    allDetails.forEach(d => { 
        if (d !== details) {
            d.classList.add('hidden');
        }
    });
    
    // Toggle le détail actuel
    details.classList.toggle('hidden');
}

// ========================================
// BOUTON THÈME CLAIR/SOMBRE
// ========================================
const themeToggleBtn = document.getElementById('theme-toggle');

// Charger le thème sauvegardé (ou utiliser 'dark' par défaut)
const savedTheme = localStorage.getItem('theme') || 'dark';
document.body.setAttribute('data-theme', savedTheme);

// Écouter le clic sur le bouton de thème
themeToggleBtn.addEventListener('click', () => {
    const currentTheme = document.body.getAttribute('data-theme');
    const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
    
    document.body.setAttribute('data-theme', newTheme);
    localStorage.setItem('theme', newTheme);
});

// ========================================
// TOGGLE LANGUE FR/EN
// ========================================
const langToggleBtn = document.getElementById('lang-toggle');

langToggleBtn.addEventListener('click', () => {
    const currentLang = langToggleBtn.getAttribute('data-current-lang');
    const newLang = currentLang === 'fr' ? 'en' : 'fr';
    
    // Basculer tous les éléments avec traduction
    document.querySelectorAll('[data-lang-en]').forEach(el => {
        if (newLang === 'en') {
            // Sauvegarder le texte français avant de changer
            el.setAttribute('data-lang-fr', el.textContent);
            el.textContent = el.getAttribute('data-lang-en');
        } else {
            // Restaurer le texte français
            el.textContent = el.getAttribute('data-lang-fr');
        }
    });
    
    // Mettre à jour le bouton
    langToggleBtn.textContent = (newLang === 'en' ? 'FR' : 'EN');
    langToggleBtn.setAttribute('data-current-lang', newLang);
});

// ========================================
// SCROLL FLUIDE
// ========================================
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        
        if (target) {
            target.scrollIntoView({ 
                behavior: 'smooth', 
                block: 'start' 
            });
        }
    });
});

// ========================================
// ANIMATION AU SCROLL (Optionnel - Bonus)
// ========================================
// Observer pour animer les sections au scroll
const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -50px 0px'
};

const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.style.opacity = '1';
            entry.target.style.transform = 'translateY(0)';
        }
    });
}, observerOptions);

// Appliquer l'animation à toutes les sections
document.addEventListener('DOMContentLoaded', () => {
    const sections = document.querySelectorAll('section');
    sections.forEach(section => {
        section.style.opacity = '0';
        section.style.transform = 'translateY(30px)';
        section.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        observer.observe(section);
    });
});
