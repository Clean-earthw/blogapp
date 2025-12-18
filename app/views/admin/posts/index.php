<div class="posts-management">
    <div class="page-header">
        <div>
            <h2>Manage Posts</h2>
            <p>Create, edit, and manage your blog posts</p>
        </div>
        <a href="/denisblog/public/admin/posts/create" class="btn-primary">
            <i class='bx bx-plus'></i> New Post
        </a>
    </div>
    
    <div class="posts-table-container">
        <table class="posts-table">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Category</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($posts as $post): ?>
                <tr>
                    <td>
                        <div class="post-title">
                            <strong><?= $this->e($post['title']) ?></strong>
                            <span class="post-slug">/<?= $this->e($post['slug']) ?></span>
                        </div>
                    </td>
                    <td>
                        <span class="category-badge" style="background: <?= $this->getCategoryColor($post['category']) ?>20; 
                              color: <?= $this->getCategoryColor($post['category']) ?>;">
                            <?= $this->e(ucfirst($post['category'])) ?>
                        </span>
                    </td>
                    <td><?= $this->formatDate($post['created_at'], 'M d, Y') ?></td>
                    <td>
                        <span class="status-badge published">Published</span>
                    </td>
                    <td>
                        <div class="action-buttons">
                            <a href="/denisblog/public/post/<?= $this->e($post['slug']) ?>" target="_blank" class="action-btn view" title="View">
                                <i class='bx bx-show'></i>
                            </a>
                            <a href="/denisblog/public/admin/posts/edit/<?= $post['id'] ?>" class="action-btn edit" title="Edit">
                                <i class='bx bx-edit'></i>
                            </a>
                            <button class="action-btn delete" title="Delete" onclick="confirmDelete(<?= $post['id'] ?>)">
                                <i class='bx bx-trash'></i>
                            </button>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<style>
.posts-management {
    animation: fadeIn 0.6s ease-out;
}

.page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 2rem;
}

.page-header h2 {
    font-size: 1.75rem;
    font-weight: 600;
    margin-bottom: 0.5rem;
}

.page-header p {
    color: var(--text-secondary);
}

.btn-primary {
    background: linear-gradient(135deg, var(--primary), var(--primary-dark));
    color: white;
    padding: 0.75rem 1.5rem;
    border-radius: 12px;
    text-decoration: none;
    font-weight: 500;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    transition: var(--transition);
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(99, 102, 241, 0.3);
}

.posts-table-container {
    background: var(--dark-card);
    border-radius: 16px;
    border: 1px solid var(--dark-border);
    overflow: hidden;
}

.posts-table {
    width: 100%;
    border-collapse: collapse;
}

.posts-table thead {
    background: rgba(255, 255, 255, 0.03);
    border-bottom: 1px solid var(--dark-border);
}

.posts-table th {
    padding: 1.25rem 1.5rem;
    text-align: left;
    font-weight: 600;
    color: var(--text-secondary);
    font-size: 0.9rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.posts-table tbody tr {
    border-bottom: 1px solid var(--dark-border);
    transition: var(--transition);
}

.posts-table tbody tr:hover {
    background: rgba(99, 102, 241, 0.05);
}

.posts-table td {
    padding: 1.25rem 1.5rem;
}

.post-title {
    display: flex;
    flex-direction: column;
    gap: 0.25rem;
}

.post-title strong {
    font-weight: 500;
}

.post-slug {
    font-size: 0.85rem;
    color: var(--text-secondary);
    font-family: monospace;
}

.category-badge {
    padding: 0.25rem 0.75rem;
    border-radius: 20px;
    font-size: 0.85rem;
    font-weight: 500;
    display: inline-block;
}

.status-badge {
    padding: 0.25rem 0.75rem;
    border-radius: 20px;
    font-size: 0.85rem;
    font-weight: 500;
    display: inline-block;
}

.status-badge.published {
    background: rgba(16, 185, 129, 0.1);
    color: #10b981;
}

.action-buttons {
    display: flex;
    gap: 0.5rem;
}

.action-btn {
    width: 35px;
    height: 35px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    text-decoration: none;
    transition: var(--transition);
    border: 1px solid transparent;
}

.action-btn.view {
    background: rgba(59, 130, 246, 0.1);
    color: #3b82f6;
    border-color: rgba(59, 130, 246, 0.2);
}

.action-btn.edit {
    background: rgba(16, 185, 129, 0.1);
    color: #10b981;
    border-color: rgba(16, 185, 129, 0.2);
}

.action-btn.delete {
    background: rgba(239, 68, 68, 0.1);
    color: #ef4444;
    border-color: rgba(239, 68, 68, 0.2);
    border: none;
    cursor: pointer;
}

.action-btn:hover {
    transform: translateY(-2px);
}

.action-btn.view:hover {
    background: rgba(59, 130, 246, 0.2);
}

.action-btn.edit:hover {
    background: rgba(16, 185, 129, 0.2);
}

.action-btn.delete:hover {
    background: rgba(239, 68, 68, 0.2);
}

@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
</style>

<script>
function confirmDelete(postId) {
    if (confirm('Are you sure you want to delete this post?')) {
        // In a real app, this would make an AJAX request
        window.location.href = `/denisblog/public/admin/posts/delete/${postId}`;
    }
}
</script>