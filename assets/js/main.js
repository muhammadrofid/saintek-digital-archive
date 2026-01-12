/**
 * Main Application Initialization
 */

// Initialize when DOM is fully loaded
document.addEventListener('DOMContentLoaded', () => {
    // Set global variables
    window.isLoggedIn = document.body.querySelector('.nav-links a[href="logout.php"]') !== null;
    
    // Initialize components
    initializeComponents();
    
    // Add keyboard shortcuts
    setupKeyboardShortcuts();
    
    // Add smooth scrolling
    setupSmoothScrolling();
    
    console.log('SIDA SAINTEK initialized successfully');
});

function initializeComponents() {
    // Add loading animation to post cards
    const postCards = document.querySelectorAll('.post-card');
    postCards.forEach(card => {
        card.addEventListener('click', (e) => {
            if (!e.target.closest('.action-btn')) {
                // Add loading state
                card.classList.add('loading');
            }
        });
    });
    
    // Add hover effects to categories
    const categoryButtons = document.querySelectorAll('.category-btn');
    categoryButtons.forEach(btn => {
        btn.addEventListener('mouseenter', () => {
            btn.style.transform = 'translateY(-2px)';
        });
        
        btn.addEventListener('mouseleave', () => {
            btn.style.transform = 'translateY(0)';
        });
    });
    
    // Add intersection observer for lazy loading
    if ('IntersectionObserver' in window) {
        const lazyImages = document.querySelectorAll('.post-img[data-src]');
        
        const imageObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    img.src = img.dataset.src;
                    img.classList.remove('lazy');
                    imageObserver.unobserve(img);
                }
            });
        });
        
        lazyImages.forEach(img => imageObserver.observe(img));
    }
}

function setupKeyboardShortcuts() {
    // Close modal with Escape key
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && ModalManager.currentModal) {
            ModalManager.closeCurrentModal();
        }
        
        // Ctrl/Cmd + / to focus search (if search exists)
        if ((e.ctrlKey || e.metaKey) && e.key === '/') {
            e.preventDefault();
            const searchInput = document.querySelector('input[type="search"]');
            if (searchInput) {
                searchInput.focus();
            }
        }
    });
}

function setupSmoothScrolling() {
    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            
            const targetId = this.getAttribute('href');
            if (targetId === '#') return;
            
            const targetElement = document.querySelector(targetId);
            if (targetElement) {
                targetElement.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
}

// Utility function to debounce rapid clicks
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

// Add global error handler
window.addEventListener('error', (e) => {
    console.error('Application error:', e.error);
    
    // Show user-friendly error message for network errors
    if (e.message.includes('fetch') || e.message.includes('network')) {
        PostInteractions.showToast('Koneksi internet bermasalah. Silakan coba lagi.', 'error');
    }
});

// Add offline detection
window.addEventListener('offline', () => {
    PostInteractions.showToast('Anda sedang offline. Beberapa fitur mungkin tidak tersedia.', 'warning');
});

window.addEventListener('online', () => {
    PostInteractions.showToast('Koneksi internet kembali tersedia.', 'success');
});