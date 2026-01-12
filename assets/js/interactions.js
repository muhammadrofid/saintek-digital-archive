/**
 * Post Interactions (Like, Save, Share)
 */

class PostInteractions {
    constructor() {
        this.initializeEventListeners();
    }
    
    initializeEventListeners() {
        // Like buttons
        document.addEventListener('click', (e) => {
            if (e.target.closest('.like-btn')) {
                e.preventDefault();
                e.stopPropagation();
                const button = e.target.closest('.like-btn');
                this.handleLike(button);
            }
            
            if (e.target.closest('.save-btn')) {
                e.preventDefault();
                e.stopPropagation();
                const button = e.target.closest('.save-btn');
                this.handleSave(button);
            }
            
            if (e.target.closest('.comment-btn')) {
                e.preventDefault();
                e.stopPropagation();
                const button = e.target.closest('.comment-btn');
                const postId = button.getAttribute('data-post-id') || 
                              button.closest('.post-card')?.getAttribute('data-post-id');
                if (postId) {
                    CommentModal.open(parseInt(postId));
                }
            }
            
            if (e.target.closest('.share-btn')) {
                e.preventDefault();
                e.stopPropagation();
                const button = e.target.closest('.share-btn');
                const postId = button.getAttribute('data-post-id');
                if (postId) {
                    this.handleShare(postId);
                }
            }
            
            // Post card click for detail view
            if (e.target.closest('.post-card') && !e.target.closest('.action-btn')) {
                const postCard = e.target.closest('.post-card');
                const postId = postCard.getAttribute('data-post-id');
                if (postId) {
                    DetailModal.open(parseInt(postId));
                }
            }
        });
    }
    
    async handleLike(button) {
        const postId = button.getAttribute('data-post-id');
        if (!postId || !window.isLoggedIn) {
            if (!window.isLoggedIn) {
                window.location.href = 'login.php';
            }
            return;
        }
        
        const icon = button.querySelector('i');
        const likeCount = button.querySelector('.like-count');
        const isLiked = button.classList.contains('liked');
        
        // Optimistic update
        button.classList.toggle('liked', !isLiked);
        icon.classList.toggle('far', isLiked);
        icon.classList.toggle('fas', !isLiked);
        
        if (likeCount) {
            const currentCount = parseInt(likeCount.textContent) || 0;
            likeCount.textContent = isLiked ? currentCount - 1 : currentCount + 1;
        }
        
        try {
            const response = await fetch('like_post.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `post_id=${postId}`
            });
            
            const data = await response.json();
            
            if (!data.success) {
                // Revert optimistic update on error
                button.classList.toggle('liked', isLiked);
                icon.classList.toggle('far', !isLiked);
                icon.classList.toggle('fas', isLiked);
                
                if (likeCount) {
                    const currentCount = parseInt(likeCount.textContent) || 0;
                    likeCount.textContent = isLiked ? currentCount + 1 : currentCount - 1;
                }
                
                console.error('Like failed:', data.message);
            }
        } catch (error) {
            console.error('Error liking post:', error);
            // Revert optimistic update on error
            button.classList.toggle('liked', isLiked);
            icon.classList.toggle('far', !isLiked);
            icon.classList.toggle('fas', isLiked);
            
            if (likeCount) {
                const currentCount = parseInt(likeCount.textContent) || 0;
                likeCount.textContent = isLiked ? currentCount + 1 : currentCount - 1;
            }
        }
    }
    
    async handleSave(button) {
        const postId = button.getAttribute('data-post-id');
        if (!postId || !window.isLoggedIn) {
            if (!window.isLoggedIn) {
                window.location.href = 'login.php';
            }
            return;
        }
        
        const icon = button.querySelector('i');
        const isSaved = button.classList.contains('saved');
        
        // Optimistic update
        button.classList.toggle('saved', !isSaved);
        icon.classList.toggle('far', isSaved);
        icon.classList.toggle('fas', !isSaved);
        
        try {
            const response = await fetch('save_post.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `post_id=${postId}`
            });
            
            const data = await response.json();
            
            if (!data.success) {
                // Revert optimistic update on error
                button.classList.toggle('saved', isSaved);
                icon.classList.toggle('far', !isSaved);
                icon.classList.toggle('fas', isSaved);
                
                console.error('Save failed:', data.message);
            }
        } catch (error) {
            console.error('Error saving post:', error);
            // Revert optimistic update on error
            button.classList.toggle('saved', isSaved);
            icon.classList.toggle('far', !isSaved);
            icon.classList.toggle('fas', isSaved);
        }
    }
    
    async handleShare(postId) {
        const url = `${window.location.origin}/post.php?id=${postId}`;
        const title = document.querySelector(`#detail-modal-${postId} .detail-title`)?.textContent || 
                     document.querySelector(`.post-card[data-post-id="${postId}"] .post-title`)?.textContent || 
                     'Lihat karya saintifik ini di SIDA SAINTEK';
        
        if (navigator.share) {
            try {
                await navigator.share({
                    title: title,
                    text: 'Lihat karya saintifik ini di SIDA SAINTEK',
                    url: url
                });
            } catch (error) {
                if (error.name !== 'AbortError') {
                    await this.copyToClipboard(url);
                }
            }
        } else {
            await this.copyToClipboard(url);
        }
    }
    
    async copyToClipboard(text) {
        try {
            await navigator.clipboard.writeText(text);
            
            // Show success message
            this.showToast('Link berhasil disalin ke clipboard!', 'success');
        } catch (error) {
            console.error('Failed to copy:', error);
            
            // Fallback for older browsers
            const textArea = document.createElement('textarea');
            textArea.value = text;
            textArea.style.position = 'fixed';
            textArea.style.left = '-999999px';
            textArea.style.top = '-999999px';
            document.body.appendChild(textArea);
            textArea.focus();
            textArea.select();
            
            try {
                document.execCommand('copy');
                this.showToast('Link berhasil disalin ke clipboard!', 'success');
            } catch (err) {
                this.showToast('Gagal menyalin link', 'error');
            }
            
            textArea.remove();
        }
    }
    
    showToast(message, type) {
        const toast = document.createElement('div');
        toast.className = `toast toast-${type}`;
        toast.style.cssText = `
            position: fixed;
            bottom: 20px;
            right: 20px;
            padding: 12px 20px;
            background-color: ${type === 'success' ? '#2ecc71' : '#e74c3c'};
            color: white;
            border-radius: 4px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            z-index: 1200;
            animation: slideInUp 0.3s ease;
        `;
        
        toast.innerHTML = `
            <i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'}"></i>
            ${message}
        `;
        
        document.body.appendChild(toast);
        
        setTimeout(() => {
            toast.style.animation = 'slideOutDown 0.3s ease';
            setTimeout(() => toast.remove(), 300);
        }, 3000);
        
        // Add CSS for animations
        if (!document.querySelector('#toast-animations')) {
            const style = document.createElement('style');
            style.id = 'toast-animations';
            style.textContent = `
                @keyframes slideInUp {
                    from { transform: translateY(100%); opacity: 0; }
                    to { transform: translateY(0); opacity: 1; }
                }
                @keyframes slideOutDown {
                    from { transform: translateY(0); opacity: 1; }
                    to { transform: translateY(100%); opacity: 0; }
                }
            `;
            document.head.appendChild(style);
        }
    }
}

// Initialize post interactions
window.PostInteractions = new PostInteractions();

// Share function for global access
window.sharePost = (postId) => {
    PostInteractions.handleShare(postId);
};