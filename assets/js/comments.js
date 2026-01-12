/**
 * Comment Modal Functions
 */

class CommentModal {
    constructor() {
        this.container = document.getElementById('comment-modal-container');
        this.currentPostId = null;
    }
    
    async open(postId) {
        this.currentPostId = postId;
        
        try {
            // Fetch comments from server
            const response = await fetch(`get_comments.php?post_id=${postId}`);
            const data = await response.json();
            
            if (data.success) {
                this.render(postId, data.comments);
                ModalManager.openModal(document.getElementById(`comment-modal-${postId}`));
            } else {
                console.error('Failed to load comments:', data.message);
                this.renderError(postId, 'Gagal memuat komentar');
            }
        } catch (error) {
            console.error('Error loading comments:', error);
            this.renderError(postId, 'Terjadi kesalahan saat memuat komentar');
        }
    }
    
    render(postId, comments) {
        const modalId = `comment-modal-${postId}`;
        const commentsHTML = comments.length > 0 
            ? comments.map(comment => this.createCommentHTML(comment)).join('')
            : '<p class="no-comments">Belum ada komentar.</p>';
        
        const modalHTML = `
            <div id="${modalId}" class="comments-modal">
                <div class="comments-modal-content">
                    <button class="close-btn" onclick="ModalManager.closeModal('${modalId}')">&times;</button>
                    <h3>Komentar</h3>
                    
                    <div class="comments-section">
                        ${commentsHTML}
                    </div>
                    
                    ${window.isLoggedIn ? `
                    <form class="comment-form" id="comment-form-${postId}">
                        <input type="hidden" name="post_id" value="${postId}">
                        <div class="form-group">
                            <textarea name="comment" class="form-control" placeholder="Tulis komentar..." required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Kirim Komentar</button>
                    </form>
                    ` : `
                    <p class="login-to-comment">Silakan <a href="login.php">login</a> untuk menambahkan komentar.</p>
                    `}
                </div>
            </div>
        `;
        
        this.container.innerHTML = modalHTML;
        
        // Add form submit event listener if user is logged in
        if (window.isLoggedIn) {
            const form = document.getElementById(`comment-form-${postId}`);
            form.addEventListener('submit', (e) => this.handleCommentSubmit(e, postId));
        }
    }
    
    renderError(postId, errorMessage) {
        const modalId = `comment-modal-${postId}`;
        const modalHTML = `
            <div id="${modalId}" class="comments-modal">
                <div class="comments-modal-content">
                    <button class="close-btn" onclick="ModalManager.closeModal('${modalId}')">&times;</button>
                    <h3>Komentar</h3>
                    <div style="text-align: center; padding: 20px; color: #e74c3c;">
                        <i class="fas fa-exclamation-circle"></i>
                        <p>${errorMessage}</p>
                    </div>
                </div>
            </div>
        `;
        
        this.container.innerHTML = modalHTML;
    }
    
    createCommentHTML(comment) {
        const date = new Date(comment.created_at).toLocaleDateString('id-ID', {
            day: 'numeric',
            month: 'short',
            year: 'numeric',
            hour: '2-digit',
            minute: '2-digit'
        });
        
        return `
            <div class="comment">
                <div class="comment-header">
                    <strong>${comment.username}</strong>
                    <small>${date}</small>
                </div>
                <p>${comment.comment}</p>
            </div>
        `;
    }
    
    async handleCommentSubmit(e, postId) {
        e.preventDefault();
        
        const form = e.target;
        const formData = new FormData(form);
        
        try {
            const response = await fetch('add_comment.php', {
                method: 'POST',
                body: formData
            });
            
            const data = await response.json();
            
            if (data.success) {
                // Reload comments
                this.open(postId);
                
                // Update comment count on the post card
                const commentCountElement = document.querySelector(`.post-card[data-post-id="${postId}"] .comment-count`);
                if (commentCountElement) {
                    const currentCount = parseInt(commentCountElement.textContent) || 0;
                    commentCountElement.textContent = currentCount + 1;
                }
                
                // Show success message
                this.showMessage('Komentar berhasil ditambahkan!', 'success');
            } else {
                this.showMessage(data.message || 'Gagal menambahkan komentar', 'error');
            }
        } catch (error) {
            console.error('Error submitting comment:', error);
            this.showMessage('Terjadi kesalahan saat mengirim komentar', 'error');
        }
    }
    
    showMessage(message, type) {
        const messageElement = document.createElement('div');
        messageElement.className = `alert alert-${type}`;
        messageElement.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 12px 20px;
            background-color: ${type === 'success' ? '#2ecc71' : '#e74c3c'};
            color: white;
            border-radius: 4px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            z-index: 1200;
            animation: slideIn 0.3s ease;
        `;
        
        messageElement.innerHTML = `
            <i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'}"></i>
            ${message}
        `;
        
        document.body.appendChild(messageElement);
        
        setTimeout(() => {
            messageElement.style.animation = 'slideOut 0.3s ease';
            setTimeout(() => messageElement.remove(), 300);
        }, 3000);
        
        // Add CSS for animations
        if (!document.querySelector('#alert-animations')) {
            const style = document.createElement('style');
            style.id = 'alert-animations';
            style.textContent = `
                @keyframes slideIn {
                    from { transform: translateX(100%); opacity: 0; }
                    to { transform: translateX(0); opacity: 1; }
                }
                @keyframes slideOut {
                    from { transform: translateX(0); opacity: 1; }
                    to { transform: translateX(100%); opacity: 0; }
                }
            `;
            document.head.appendChild(style);
        }
    }
}

// Export CommentModal class
window.CommentModal = new CommentModal();