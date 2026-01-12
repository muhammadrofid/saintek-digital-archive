/**
 * Detail Modal Functions
 */

class DetailModal {
    constructor() {
        this.container = document.getElementById('detail-modal-container');
        this.currentPostId = null;
    }
    
    async open(postId) {
        this.currentPostId = postId;
        
        try {
            // Fetch post details from server
            const response = await fetch(`get_post_detail.php?id=${postId}`);
            const post = await response.json();
            
            if (post.success) {
                this.render(post.data);
                ModalManager.openModal(document.getElementById(`detail-modal-${postId}`));
            } else {
                console.error('Failed to load post details:', post.message);
            }
        } catch (error) {
            console.error('Error loading post details:', error);
            // Fallback: Show simple modal with available data
            this.renderSimpleModal(postId);
        }
    }
    
    render(post) {
        const modalId = `detail-modal-${post.id}`;
        const modalHTML = `
            <div id="${modalId}" class="detail-modal">
                <div class="detail-modal-content">
                    <button class="close-btn" onclick="ModalManager.closeModal('${modalId}')">&times;</button>
                    
                    <div class="detail-header">
                        <div class="detail-user-info">
                            <div class="detail-avatar">
                                <i class="fas fa-user-circle"></i>
                            </div>
                            <div>
                                <h4>${post.username}</h4>
                                <small>${new Date(post.created_at).toLocaleDateString('id-ID', {
                                    day: 'numeric',
                                    month: 'short',
                                    year: 'numeric',
                                    hour: '2-digit',
                                    minute: '2-digit'
                                })}</small>
                            </div>
                        </div>
                        <div class="detail-category">
                            <span class="category-badge">${this.capitalizeFirstLetter(post.category)}</span>
                        </div>
                    </div>
                    
                    <div class="detail-body">
                        <h2 class="detail-title">${post.title}</h2>
                        
                        <div class="detail-image">
                            <img src="uploads/${post.image_path}" alt="${post.title}" onerror="this.src='./assets/images/default-post.jpg'">
                        </div>
                        
                        <div class="detail-description">
                            <h4>Deskripsi</h4>
                            <p>${post.description.replace(/\n/g, '<br>')}</p>
                        </div>
                        
                        ${post.file_path ? `
                        <div class="detail-download">
                            <h4>File Terlampir</h4>
                            <a href="uploads/${post.file_path}" class="btn btn-primary" download>
                                <i class="fas fa-download"></i> Unduh File
                            </a>
                        </div>
                        ` : ''}
                        
                        <div class="detail-stats">
                            <div class="stat-item">
                                <i class="far fa-eye"></i>
                                <span>${post.views || 0} dilihat</span>
                            </div>
                            <div class="stat-item">
                                <i class="far fa-heart"></i>
                                <span>${post.like_count} suka</span>
                            </div>
                            <div class="stat-item">
                                <i class="far fa-comment"></i>
                                <span>${post.comment_count} komentar</span>
                            </div>
                            <div class="stat-item">
                                <i class="fas fa-download"></i>
                                <span>${post.downloads || 0} unduhan</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="detail-actions">
                        <button class="action-btn like-btn detail-like-btn ${post.is_liked ? 'liked' : ''}" data-post-id="${post.id}">
                            <i class="${post.is_liked ? 'fas' : 'far'} fa-heart"></i>
                            <span>Suka</span>
                        </button>
                        <button class="action-btn save-btn detail-save-btn ${post.is_saved ? 'saved' : ''}" data-post-id="${post.id}">
                            <i class="${post.is_saved ? 'fas' : 'far'} fa-bookmark"></i>
                            <span>Simpan</span>
                        </button>
                        <button class="action-btn comment-btn" onclick="CommentModal.open(${post.id})">
                            <i class="far fa-comment"></i>
                            <span>Komentar</span>
                        </button>
                        <button class="action-btn share-btn" onclick="sharePost(${post.id})">
                            <i class="fas fa-share-alt"></i>
                            <span>Bagikan</span>
                        </button>
                    </div>
                </div>
            </div>
        `;
        
        this.container.innerHTML = modalHTML;
    }
    
    renderSimpleModal(postId) {
        const modalId = `detail-modal-${postId}`;
        const modalHTML = `
            <div id="${modalId}" class="detail-modal">
                <div class="detail-modal-content">
                    <button class="close-btn" onclick="ModalManager.closeModal('${modalId}')">&times;</button>
                    <div style="text-align: center; padding: 40px;">
                        <i class="fas fa-spinner fa-spin" style="font-size: 48px; color: var(--accent); margin-bottom: 20px;"></i>
                        <p>Memuat detail konten...</p>
                    </div>
                </div>
            </div>
        `;
        
        this.container.innerHTML = modalHTML;
    }
    
    capitalizeFirstLetter(string) {
        return string.charAt(0).toUpperCase() + string.slice(1);
    }
}

// Export DetailModal class
window.DetailModal = new DetailModal();