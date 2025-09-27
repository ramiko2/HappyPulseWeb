// HappyPulse - Enhanced UI Interactions
// Modern JavaScript for smooth animations and better UX

document.addEventListener('DOMContentLoaded', function() {
    
    // Initialize all UI components
    initializeHeader();
    initializeMenu();
    initializeCharacterCounter();
    initializeAnimations();
    initializeFormEnhancements();
    
});

// Clean header scroll effect
function initializeHeader() {
    const header = document.querySelector('.clean-header');
    if (!header) return;
    
    let lastScrollY = window.scrollY;
    let ticking = false;
    
    function updateHeader() {
        const scrollY = window.scrollY;
        
        if (scrollY > 50) {
            header.classList.add('scrolled');
        } else {
            header.classList.remove('scrolled');
        }
        
        lastScrollY = scrollY;
        ticking = false;
    }
    
    function requestHeaderUpdate() {
        if (!ticking) {
            requestAnimationFrame(updateHeader);
            ticking = true;
        }
    }
    
    window.addEventListener('scroll', requestHeaderUpdate, { passive: true });
}

// Enhanced menu functionality
function initializeMenu() {
    const menuIcon = document.querySelector('.menu-icon');
    const menu = document.querySelector('.menu');
    
    if (!menuIcon || !menu) return;
    
    let isMenuOpen = false;
    
    // Toggle menu with smooth animation (Legacy support)
    window.toggleMenu = function() {
        console.warn('toggleMenu is deprecated. Use toggleMobileMenu instead.');
        if (window.toggleMobileMenu) {
            window.toggleMobileMenu();
        }
    };
    
    function closeMenu() {
        menu.classList.remove('show');
        menuIcon.setAttribute('aria-expanded', 'false');
        
        setTimeout(() => {
            if (!menu.classList.contains('show')) {
                menu.style.display = 'none';
            }
        }, 300);
        
        document.removeEventListener('click', closeMenuOnClickOutside);
        isMenuOpen = false;
    }
    
    function closeMenuOnClickOutside(event) {
        if (!menu.contains(event.target) && !menuIcon.contains(event.target)) {
            closeMenu();
        }
    }
    
    // Close menu when clicking on menu links
    const menuLinks = menu.querySelectorAll('a');
    menuLinks.forEach(link => {
        link.addEventListener('click', () => {
            setTimeout(closeMenu, 150);
        });
    });
    
    // Keyboard accessibility
    menuIcon.addEventListener('keydown', (e) => {
        if (e.key === 'Enter' || e.key === ' ') {
            e.preventDefault();
            window.toggleMenu();
        }
    });
    
    // ESC key to close menu
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && isMenuOpen) {
            closeMenu();
        }
    });
}

// Enhanced character counter
function initializeCharacterCounter() {
    const textareas = document.querySelectorAll('textarea[maxlength]');
    
    textareas.forEach(textarea => {
        const maxLength = parseInt(textarea.getAttribute('maxlength'));
        let charCounter = textarea.parentNode.querySelector('.char-counter span');
        
        if (!charCounter) return;
        
        function updateCounter() {
            const currentLength = textarea.value.length;
            const remaining = maxLength - currentLength;
            
            charCounter.textContent = currentLength;
            
            // Update counter styling based on character count
            const counterContainer = charCounter.parentNode;
            counterContainer.className = 'char-counter';
            
            if (remaining <= 100) {
                counterContainer.classList.add('danger');
            } else if (remaining <= 300) {
                counterContainer.classList.add('warning');
            }
            
            // Smooth color transition
            const percentage = (currentLength / maxLength) * 100;
            
            if (percentage > 90) {
                charCounter.style.color = '#dc3545';
            } else if (percentage > 70) {
                charCounter.style.color = '#ffc107';
            } else {
                charCounter.style.color = '#666';
            }
        }
        
        // Update on input with debouncing for performance
        let timeoutId;
        textarea.addEventListener('input', () => {
            clearTimeout(timeoutId);
            timeoutId = setTimeout(updateCounter, 100);
        });
        
        // Initial update
        updateCounter();
    });
}

// Smooth scroll animations
function initializeAnimations() {
    // Intersection Observer for fade-in animations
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
    
    // Observe elements for animation
    const animateElements = document.querySelectorAll('.section, .diary-entry, .form-container');
    animateElements.forEach(el => {
        // Initial state for animation
        el.style.opacity = '0';
        el.style.transform = 'translateY(20px)';
        el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        
        observer.observe(el);
    });
}

// Form enhancements
function initializeFormEnhancements() {
    // Enhanced form validation
    const forms = document.querySelectorAll('form');
    
    forms.forEach(form => {
        // Real-time validation feedback
        const inputs = form.querySelectorAll('input, textarea, select');
        
        inputs.forEach(input => {
            // Enhanced focus states
            input.addEventListener('focus', () => {
                input.parentNode.classList.add('focused');
            });
            
            input.addEventListener('blur', () => {
                input.parentNode.classList.remove('focused');
                validateField(input);
            });
            
            // Real-time validation for certain fields
            if (input.type === 'email') {
                input.addEventListener('input', debounce(() => validateEmail(input), 500));
            }
        });
        
        // Enhanced form submission
        form.addEventListener('submit', (e) => {
            const submitButton = form.querySelector('button[type="submit"]');
            if (submitButton) {
                // Add loading state
                submitButton.style.opacity = '0.7';
                submitButton.style.pointerEvents = 'none';
                
                // Add loading text or spinner (optional)
                const originalText = submitButton.textContent;
                submitButton.textContent = 'Gönderiliyor...';
                
                // Reset button state after form submission (in case of errors)
                setTimeout(() => {
                    submitButton.style.opacity = '';
                    submitButton.style.pointerEvents = '';
                    submitButton.textContent = originalText;
                }, 3000);
            }
        });
    });
}

// Utility functions
function validateField(field) {
    const value = field.value.trim();
    let isValid = true;
    
    // Remove previous validation classes
    field.classList.remove('invalid', 'valid');
    
    // Basic validation
    if (field.hasAttribute('required') && !value) {
        isValid = false;
    }
    
    if (field.type === 'email' && value && !isValidEmail(value)) {
        isValid = false;
    }
    
    // Add validation class
    field.classList.add(isValid ? 'valid' : 'invalid');
    
    return isValid;
}

function validateEmail(emailField) {
    const email = emailField.value.trim();
    if (email && !isValidEmail(email)) {
        emailField.classList.add('invalid');
        showFieldError(emailField, 'Geçerli bir email adresi girin');
    } else {
        emailField.classList.remove('invalid');
        hideFieldError(emailField);
    }
}

function isValidEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}

function showFieldError(field, message) {
    let errorElement = field.parentNode.querySelector('.field-error');
    if (!errorElement) {
        errorElement = document.createElement('div');
        errorElement.className = 'field-error';
        field.parentNode.appendChild(errorElement);
    }
    errorElement.textContent = message;
    errorElement.style.display = 'block';
}

function hideFieldError(field) {
    const errorElement = field.parentNode.querySelector('.field-error');
    if (errorElement) {
        errorElement.style.display = 'none';
    }
}

function debounce(func, wait) {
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

// Enhanced mood select with better UX
const moodSelect = document.querySelector('#mood');
if (moodSelect) {
    // Add custom styling classes based on selection
    moodSelect.addEventListener('change', function() {
        const selectedValue = this.value;
        
        // Remove previous mood classes
        this.className = this.className.replace(/mood-\w+/g, '');
        
        // Add mood-specific class for custom styling
        if (selectedValue) {
            this.classList.add(`mood-${selectedValue}`);
        }
    });
}

// Add loading states for better perceived performance
window.addEventListener('beforeunload', () => {
    document.body.classList.add('loading');
});

// Performance optimization: Preload critical images
function preloadImages() {
    const imageUrls = [
        'images/logo.png',
        'images/regl1.jpg',
        'images/regl2.jpg',
        'images/regl3.jpg',
        'images/regl4.jpg'
    ];
    
    imageUrls.forEach(url => {
        const img = new Image();
        img.src = url;
    });
}

// Initialize image preloading
preloadImages();

// Enhanced Diary Page Functions
const DiaryPage = {
    shareEntry: function(button) {
        const entry = button.closest('.diary-entry');
        const date = entry.querySelector('.entry-date').textContent.trim();
        const mood = entry.querySelector('.entry-mood span').textContent.trim();
        
        if (navigator.share) {
            navigator.share({
                title: 'HappyPulse Günlük Kaydım',
                text: `${date} tarihinde ${mood} hissettim - HappyPulse ile duygusal yolculuğumu takip ediyorum`,
                url: window.location.href
            }).catch(console.error);
        } else {
            // Fallback for browsers that don't support Web Share API
            const shareText = `${date} tarihinde ${mood} hissettim - HappyPulse ile duygusal yolculuğumu takip ediyorum`;
            navigator.clipboard.writeText(shareText).then(() => {
                this.showNotification('Paylaşım linki kopyalandı!', 'success');
            }).catch(() => {
                this.showNotification('Paylaşım başarısız', 'error');
            });
        }
    },
    
    toggleFavorite: function(button) {
        const icon = button.querySelector('i');
        const isFavorite = icon.classList.contains('fas');
        
        if (isFavorite) {
            icon.classList.remove('fas');
            icon.classList.add('far');
            button.style.color = '';
            this.showNotification('Favorilerden çıkarıldı', 'info');
        } else {
            icon.classList.remove('far');
            icon.classList.add('fas');
            button.style.color = '#e74c3c';
            this.showNotification('Favorilere eklendi', 'success');
        }
    },
    
    showNotification: function(message, type = 'info') {
        // Create notification element
        const notification = document.createElement('div');
        notification.className = `notification notification-${type}`;
        notification.textContent = message;
        
        // Style the notification
        Object.assign(notification.style, {
            position: 'fixed',
            top: '20px',
            right: '20px',
            padding: '1rem 1.5rem',
            borderRadius: '8px',
            color: 'white',
            fontWeight: '600',
            zIndex: '9999',
            transform: 'translateX(100%)',
            transition: 'transform 0.3s ease',
            backgroundColor: type === 'success' ? '#27ae60' : 
                           type === 'error' ? '#e74c3c' : '#3498db'
        });
        
        document.body.appendChild(notification);
        
        // Animate in
        setTimeout(() => {
            notification.style.transform = 'translateX(0)';
        }, 10);
        
        // Remove after 3 seconds
        setTimeout(() => {
            notification.style.transform = 'translateX(100%)';
            setTimeout(() => {
                if (notification.parentNode) {
                    notification.parentNode.removeChild(notification);
                }
            }, 300);
        }, 3000);
    }
};

// Global functions for diary page
window.shareEntry = DiaryPage.shareEntry.bind(DiaryPage);
window.toggleFavorite = DiaryPage.toggleFavorite.bind(DiaryPage); 