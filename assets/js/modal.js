/**
 * Modal Management Functions
 */

// Modal state management
const ModalManager = {
    currentModal: null,
    
    openModal(modalElement) {
        if (this.currentModal) {
            this.closeCurrentModal();
        }
        
        modalElement.style.display = 'flex';
        document.body.style.overflow = 'hidden';
        this.currentModal = modalElement;
        
        // Focus trap for accessibility
        this.setupFocusTrap(modalElement);
    },
    
    closeCurrentModal() {
        if (this.currentModal) {
            this.currentModal.style.display = 'none';
            document.body.style.overflow = 'auto';
            this.currentModal = null;
        }
    },
    
    closeModal(modalId) {
        const modal = document.getElementById(modalId);
        if (modal) {
            modal.style.display = 'none';
            document.body.style.overflow = 'auto';
            if (this.currentModal === modal) {
                this.currentModal = null;
            }
        }
    },
    
    setupFocusTrap(modalElement) {
        const focusableElements = modalElement.querySelectorAll(
            'button, [href], input, select, textarea, [tabindex]:not([tabindex="-1"])'
        );
        
        if (focusableElements.length > 0) {
            const firstElement = focusableElements[0];
            const lastElement = focusableElements[focusableElements.length - 1];
            
            modalElement.addEventListener('keydown', (e) => {
                if (e.key === 'Tab') {
                    if (e.shiftKey) {
                        if (document.activeElement === firstElement) {
                            e.preventDefault();
                            lastElement.focus();
                        }
                    } else {
                        if (document.activeElement === lastElement) {
                            e.preventDefault();
                            firstElement.focus();
                        }
                    }
                } else if (e.key === 'Escape') {
                    this.closeCurrentModal();
                }
            });
            
            // Focus first element
            setTimeout(() => firstElement.focus(), 100);
        }
    }
};

// Event listener to close modal when clicking outside
document.addEventListener('click', (e) => {
    if (e.target.classList.contains('modal') || e.target.classList.contains('close-btn')) {
        ModalManager.closeCurrentModal();
    }
});

// Keyboard event listener for Escape key
document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && ModalManager.currentModal) {
        ModalManager.closeCurrentModal();
    }
});

// Export functions for use in other files
window.ModalManager = ModalManager;