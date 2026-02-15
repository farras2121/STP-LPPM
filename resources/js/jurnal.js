// resources/js/jurnal.js

document.addEventListener('DOMContentLoaded', function() {
    setTimeout(() => {
        // Main card
        const mainCard = document.querySelector('.animate-fade-in-smooth');
        if (mainCard) mainCard.classList.add('show');
        
        // Logo
        setTimeout(() => {
            const logo = document.querySelector('.logo-container');
            if (logo) logo.classList.add('show');
        }, 200);
        
        // Text content
        setTimeout(() => {
            const textContent = document.querySelector('.text-content');
            if (textContent) textContent.classList.add('show');
        }, 300);
        
        // Info cards
        const infoCards = document.querySelectorAll('.info-card');
        infoCards.forEach((card, index) => {
            setTimeout(() => {
                card.classList.add('show');
            }, 400 + (index * 100));
        });
        
        // Download section
        setTimeout(() => {
            const downloadSection = document.querySelector('.animate-fade-in-delayed');
            if (downloadSection) downloadSection.classList.add('show');
        }, 300);
        
        // Journal cards dengan stagger
        const journalCards = document.querySelectorAll('.journal-card');
        journalCards.forEach((card, index) => {
            setTimeout(() => {
                card.classList.add('show');
            }, 500 + (index * 80));
        });
    }, 100);
});