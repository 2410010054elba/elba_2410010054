// Main JavaScript file for ELBASTORE
document.addEventListener('DOMContentLoaded', function() {
    console.log('ELBASTORE loaded successfully!');
    
    // Add smooth scrolling animation to page elements
    animateOnScroll();
    
    // Initialize mobile menu functionality
    initializeMobileMenu();
});

// Mobile menu toggle functionality
function toggleMobileMenu() {
    const navMenu = document.querySelector('.nav-menu');
    const mobileMenu = document.querySelector('.mobile-menu');
    
    navMenu.classList.toggle('active');
    mobileMenu.classList.toggle('active');
}

// Initialize mobile menu
function initializeMobileMenu() {
    // Close mobile menu when clicking on menu items
    const navLinks = document.querySelectorAll('.nav-menu a');
    navLinks.forEach(link => {
        link.addEventListener('click', () => {
            const navMenu = document.querySelector('.nav-menu');
            const mobileMenu = document.querySelector('.mobile-menu');
            navMenu.classList.remove('active');
            mobileMenu.classList.remove('active');
        });
    });
}

// Navigate to top-up page with selected game
function goToTopup(gameType) {
    // Store selected game in localStorage for topup page
    localStorage.setItem('selectedGame', gameType);
    
    // Navigate to topup page
    window.location.href = 'topup.php';
    
    // Show notification
    showNotification('Mengarahkan ke halaman top up...', 'info');
}

// Update nominal options based on selected game
function updateNominals() {
    const gameSelect = document.getElementById('game');
    const nominalSelect = document.getElementById('nominal');
    
    if (!gameSelect || !nominalSelect) return;
    
    const selectedGame = gameSelect.value;
    
    // Clear existing options
    nominalSelect.innerHTML = '<option value="">-- Pilih Nominal --</option>';
    
    // Define nominal options for each game
    const gameNominals = {
        'Mobile Legends': [
            { value: '86 Diamond - Rp 20.000', text: '86 Diamond - Rp 20.000' },
            { value: '172 Diamond - Rp 40.000', text: '172 Diamond - Rp 40.000' },
            { value: '257 Diamond - Rp 60.000', text: '257 Diamond - Rp 60.000' },
            { value: '429 Diamond - Rp 100.000', text: '429 Diamond - Rp 100.000' },
            { value: '878 Diamond - Rp 200.000', text: '878 Diamond - Rp 200.000' }
        ],
        'Free Fire': [
            { value: '70 Diamond - Rp 10.000', text: '70 Diamond - Rp 10.000' },
            { value: '140 Diamond - Rp 20.000', text: '140 Diamond - Rp 20.000' },
            { value: '355 Diamond - Rp 50.000', text: '355 Diamond - Rp 50.000' },
            { value: '720 Diamond - Rp 100.000', text: '720 Diamond - Rp 100.000' },
            { value: '1450 Diamond - Rp 200.000', text: '1450 Diamond - Rp 200.000' }
        ],
        'Valorant': [
            { value: '420 VP - Rp 45.000', text: '420 VP - Rp 45.000' },
            { value: '700 VP - Rp 75.000', text: '700 VP - Rp 75.000' },
            { value: '1375 VP - Rp 150.000', text: '1375 VP - Rp 150.000' },
            { value: '2400 VP - Rp 250.000', text: '2400 VP - Rp 250.000' },
            { value: '4000 VP - Rp 400.000', text: '4000 VP - Rp 400.000' }
        ],
        'Genshin Impact': [
            { value: '60 Genesis Crystal - Rp 15.000', text: '60 Genesis Crystal - Rp 15.000' },
            { value: '330 Genesis Crystal - Rp 75.000', text: '330 Genesis Crystal - Rp 75.000' },
            { value: '1090 Genesis Crystal - Rp 250.000', text: '1090 Genesis Crystal - Rp 250.000' },
            { value: '2240 Genesis Crystal - Rp 500.000', text: '2240 Genesis Crystal - Rp 500.000' },
            { value: '3880 Genesis Crystal - Rp 800.000', text: '3880 Genesis Crystal - Rp 800.000' }
        ],
        'PUBG Mobile': [
            { value: '60 UC - Rp 15.000', text: '60 UC - Rp 15.000' },
            { value: '325 UC - Rp 75.000', text: '325 UC - Rp 75.000' },
            { value: '660 UC - Rp 150.000', text: '660 UC - Rp 150.000' },
            { value: '1800 UC - Rp 400.000', text: '1800 UC - Rp 400.000' },
            { value: '3850 UC - Rp 800.000', text: '3850 UC - Rp 800.000' }
        ],
        'Call of Duty Mobile': [
            { value: '80 CP - Rp 20.000', text: '80 CP - Rp 20.000' },
            { value: '400 CP - Rp 95.000', text: '400 CP - Rp 95.000' },
            { value: '800 CP - Rp 190.000', text: '800 CP - Rp 190.000' },
            { value: '2000 CP - Rp 475.000', text: '2000 CP - Rp 475.000' },
            { value: '5600 CP - Rp 1.300.000', text: '5600 CP - Rp 1.300.000' }
        ],
        'Arena of Valor': [
            { value: '90 Voucher - Rp 20.000', text: '90 Voucher - Rp 20.000' },
            { value: '180 Voucher - Rp 40.000', text: '180 Voucher - Rp 40.000' },
            { value: '450 Voucher - Rp 100.000', text: '450 Voucher - Rp 100.000' },
            { value: '900 Voucher - Rp 200.000', text: '900 Voucher - Rp 200.000' },
            { value: '1800 Voucher - Rp 400.000', text: '1800 Voucher - Rp 400.000' }
        ],
        'Honor of Kings': [
            { value: '60 Token - Rp 15.000', text: '60 Token - Rp 15.000' },
            { value: '300 Token - Rp 75.000', text: '300 Token - Rp 75.000' },
            { value: '980 Token - Rp 250.000', text: '980 Token - Rp 250.000' },
            { value: '1980 Token - Rp 500.000', text: '1980 Token - Rp 500.000' },
            { value: '3280 Token - Rp 800.000', text: '3280 Token - Rp 800.000' }
        ]
    };
    
    // Add options for selected game
    if (selectedGame && gameNominals[selectedGame]) {
        gameNominals[selectedGame].forEach(nominal => {
            const option = document.createElement('option');
            option.value = nominal.value;
            option.textContent = nominal.text;
            nominalSelect.appendChild(option);
        });
    }
}

// Show notification
function showNotification(message, type = 'success') {
    // Remove existing notification
    const existingNotification = document.querySelector('.notification');
    if (existingNotification) {
        existingNotification.remove();
    }
    
    // Create new notification
    const notification = document.createElement('div');
    notification.className = 'notification';
    notification.textContent = message;
    
    // Set notification color based on type
    if (type === 'success') {
        notification.style.background = 'var(--success-green)';
    } else if (type === 'error') {
        notification.style.background = '#ef4444';
    } else if (type === 'info') {
        notification.style.background = 'var(--light-blue)';
    }
    
    // Add to page
    document.body.appendChild(notification);
    
    // Show notification
    setTimeout(() => {
        notification.classList.add('show');
    }, 100);
    
    // Hide notification after 3 seconds
    setTimeout(() => {
        notification.classList.remove('show');
        setTimeout(() => {
            if (notification.parentNode) {
                notification.remove();
            }
        }, 300);
    }, 3000);
}

// Handle contact form submission
function sendMessage(event) {
    event.preventDefault();
    
    const form = event.target;
    const formData = new FormData(form);
    
    // Get form values
    const name = formData.get('name');
    const email = formData.get('email');
    const subject = formData.get('subject');
    const message = formData.get('message');
    
    // Validate form
    if (!name || !email || !subject || !message) {
        showNotification('Mohon lengkapi semua field yang diperlukan!', 'error');
        return;
    }
    
    // Simulate sending message
    showNotification('Pesan Anda sedang dikirim...', 'info');
    
    setTimeout(() => {
        showNotification('Pesan berhasil dikirim! Tim kami akan segera merespons.', 'success');
        form.reset();
    }, 2000);
}

// Newsletter subscription
function subscribeNewsletter() {
    const emailInput = document.querySelector('input[type="email"]');
    const email = emailInput.value.trim();
    
    if (!email) {
        showNotification('Mohon masukkan alamat email yang valid!', 'error');
        return;
    }
    
    // Email validation
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(email)) {
        showNotification('Format email tidak valid!', 'error');
        return;
    }
    
    // Simulate subscription
    showNotification('Mendaftarkan email Anda...', 'info');
    
    setTimeout(() => {
        showNotification('Berhasil! Anda akan mendapat notifikasi promo terbaru.', 'success');
        emailInput.value = '';
    }, 2000);
}

// Animate elements on scroll
function animateOnScroll() {
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('fade-in');
            }
        });
    }, observerOptions);
    
    // Observe elements for animation
    const elementsToAnimate = document.querySelectorAll('.game-card, .feature-card, .promo-card, .form-container');
    elementsToAnimate.forEach(el => {
        observer.observe(el);
    });
}

// Initialize page based on localStorage (for topup page)
document.addEventListener('DOMContentLoaded', function() {
    // Check if we're on topup page and have selected game
    const selectedGame = localStorage.getItem('selectedGame');
    if (selectedGame && document.getElementById('game')) {
        // Map game types to select values
        const gameMapping = {
            'mlbb': 'Mobile Legends',
            'freefire': 'Free Fire',
            'valorant': 'Valorant',
            'genshin': 'Genshin Impact',
            'pubgm': 'PUBG Mobile',
            'codm': 'Call of Duty Mobile',
            'aov': 'Arena of Valor',
            'hok': 'Honor of Kings'
        };
        
        const gameSelect = document.getElementById('game');
        if (gameMapping[selectedGame]) {
            gameSelect.value = gameMapping[selectedGame];
            updateNominals();
        }
        
        // Clear localStorage
        localStorage.removeItem('selectedGame');
    }
});

// Smooth scrolling for anchor links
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

// Add loading animation for buttons
document.addEventListener('click', function(e) {
    if (e.target.matches('.btn, .cta-button')) {
        const button = e.target;
        const originalText = button.textContent;
        
        // Don't add loading to form submit buttons (they handle their own loading)
        if (button.type === 'submit') return;
        
        button.style.opacity = '0.8';
        button.style.transform = 'scale(0.98)';
        
        setTimeout(() => {
            button.style.opacity = '1';
            button.style.transform = 'scale(1)';
        }, 150);
    }
});

// Add hover effects for game cards
document.querySelectorAll('.game-card').forEach(card => {
    card.addEventListener('mouseenter', function() {
        this.style.transform = 'translateY(-10px) scale(1.02)';
    });
    
    card.addEventListener('mouseleave', function() {
        this.style.transform = 'translateY(0) scale(1)';
    });
});

// Console welcome message
console.log('%c🎮 Welcome to ELBASTORE! 🎮', 'color: #3b82f6; font-size: 20px; font-weight: bold;');
console.log('%cPlatform top up game terpercaya dengan harga terbaik!', 'color: #10b981; font-size: 14px;');