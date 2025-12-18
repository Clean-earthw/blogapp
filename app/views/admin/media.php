<div class="media-library-page">
    <!-- Page Header -->
    <div class="page-header">
        <div>
            <h2><i class='bx bx-images'></i> Media Library</h2>
            <p>Upload and manage your media files</p>
        </div>
        <div class="header-actions">
            <button type="button" class="btn-primary" onclick="document.getElementById('uploadModal').style.display='flex'">
                <i class='bx bx-cloud-upload'></i> Upload Files
            </button>
        </div>
    </div>
    
    <!-- Stats -->
    <div class="media-stats">
        <div class="stat-item">
            <i class='bx bx-image'></i>
            <div>
                <h3><?= count($media) ?></h3>
                <p>Total Files</p>
            </div>
        </div>
        <div class="stat-item">
            <i class='bx bx-file'></i>
            <div>
                <h3><?= $this->formatFileSize(array_sum(array_column($media, 'size'))) ?></h3>
                <p>Total Size</p>
            </div>
        </div>
    </div>
    
    <!-- Media Grid -->
    <div class="media-grid-container">
        <?php if (empty($media)): ?>
        <div class="empty-state">
            <i class='bx bx-cloud-upload'></i>
            <h3>No media files yet</h3>
            <p>Upload your first image or file to get started</p>
            <button type="button" class="btn-primary" onclick="document.getElementById('uploadModal').style.display='flex'">
                Upload Files
            </button>
        </div>
        <?php else: ?>
        <div class="media-grid">
            <?php foreach ($media as $item): ?>
            <div class="media-card">
                <div class="media-preview">
                    <?php if (strpos($item['mime_type'], 'image/') === 0): ?>
                    <img src="<?= htmlspecialchars($item['path']) ?>" 
                         alt="<?= htmlspecialchars($item['alt_text']) ?>" 
                         loading="lazy">
                    <?php else: ?>
                    <div class="file-icon">
                        <i class='bx bx-file'></i>
                        <span><?= strtoupper(pathinfo($item['filename'], PATHINFO_EXTENSION)) ?></span>
                    </div>
                    <?php endif; ?>
                    
                    <div class="media-overlay">
                        <button class="action-btn copy-link" 
                                data-link="<?= htmlspecialchars($item['path']) ?>"
                                title="Copy Link">
                            <i class='bx bx-link'></i>
                        </button>
                        <a href="<?= htmlspecialchars($item['path']) ?>" 
                           target="_blank" 
                           class="action-btn" 
                           title="View">
                            <i class='bx bx-show'></i>
                        </a>
                        <button class="action-btn delete-media" 
                                data-id="<?= $item['id'] ?>"
                                title="Delete">
                            <i class='bx bx-trash'></i>
                        </button>
                    </div>
                </div>
                
                <div class="media-info">
                    <h4><?= htmlspecialchars($item['original_name']) ?></h4>
                    <p class="file-size"><?= $this->formatFileSize($item['size']) ?></p>
                    <p class="file-date"><?= $this->formatDate($item['created_at'], 'M d, Y') ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- Upload Modal -->
<div class="modal" id="uploadModal">
    <div class="modal-content">
        <div class="modal-header">
            <h3><i class='bx bx-cloud-upload'></i> Upload Files</h3>
            <button class="modal-close" onclick="closeUploadModal()">&times;</button>
        </div>
        <div class="modal-body">
            <form id="uploadForm" method="POST" enctype="multipart/form-data">
                <div class="upload-area-large" id="uploadArea">
                    <i class='bx bx-cloud-upload'></i>
                    <h4>Drop files here or click to browse</h4>
                    <p>Supports JPG, PNG, GIF, WebP up to 5MB</p>
                    <input type="file" id="fileInput" name="file" accept="image/*" multiple style="display: none;">
                    <button type="button" class="btn-secondary" onclick="document.getElementById('fileInput').click()">
                        Browse Files
                    </button>
                </div>
                
                <div id="fileList" class="file-list"></div>
                
                <div class="form-group">
                    <label for="alt_text">Alt Text (optional)</label>
                    <input type="text" id="alt_text" name="alt_text" class="form-input" 
                           placeholder="Describe this image for accessibility...">
                </div>
            </form>
        </div>
        <div class="modal-footer">
            <button class="btn-secondary" onclick="closeUploadModal()">Cancel</button>
            <button type="submit" form="uploadForm" class="btn-primary">Upload Files</button>
        </div>
    </div>
</div>

<script>
// Upload functionality
const uploadArea = document.getElementById('uploadArea');
const fileInput = document.getElementById('fileInput');
const fileList = document.getElementById('fileList');

uploadArea.addEventListener('click', () => fileInput.click());
uploadArea.addEventListener('dragover', (e) => {
    e.preventDefault();
    uploadArea.classList.add('dragover');
});
uploadArea.addEventListener('dragleave', () => {
    uploadArea.classList.remove('dragover');
});
uploadArea.addEventListener('drop', (e) => {
    e.preventDefault();
    uploadArea.classList.remove('dragover');
    handleFiles(e.dataTransfer.files);
});

fileInput.addEventListener('change', (e) => {
    handleFiles(e.target.files);
});

function handleFiles(files) {
    fileList.innerHTML = '';
    
    for (let i = 0; i < files.length; i++) {
        const file = files[i];
        
        if (!file.type.startsWith('image/')) {
            alert('Please upload only image files.');
            continue;
        }
        
        if (file.size > 5 * 1024 * 1024) {
            alert('File too large. Maximum size is 5MB.');
            continue;
        }
        
        const reader = new FileReader();
        reader.onload = function(e) {
            const fileItem = document.createElement('div');
            fileItem.className = 'file-item';
            fileItem.innerHTML = `
                <img src="${e.target.result}" alt="${file.name}">
                <div class="file-info">
                    <h5>${file.name}</h5>
                    <p>${formatFileSize(file.size)}</p>
                </div>
                <button type="button" class="remove-file" onclick="removeFile(this)">&times;</button>
            `;
            fileList.appendChild(fileItem);
        };
        reader.readAsDataURL(file);
    }
}

function removeFile(button) {
    button.parentElement.remove();
}

function formatFileSize(bytes) {
    if (bytes === 0) return '0 Bytes';
    const k = 1024;
    const sizes = ['Bytes', 'KB', 'MB', 'GB'];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
}

function closeUploadModal() {
    document.getElementById('uploadModal').style.display = 'none';
    fileList.innerHTML = '';
    fileInput.value = '';
}

// Copy link functionality
document.querySelectorAll('.copy-link').forEach(btn => {
    btn.addEventListener('click', function() {
        const link = this.dataset.link;
        navigator.clipboard.writeText(link).then(() => {
            showNotification('Link copied to clipboard!', 'success');
        });
    });
});

// Delete media
document.querySelectorAll('.delete-media').forEach(btn => {
    btn.addEventListener('click', function() {
        const mediaId = this.dataset.id;
        if (confirm('Are you sure you want to delete this file?')) {
            window.location.href = `/denisblog/public/admin/media?delete=${mediaId}`;
        }
    });
});

function showNotification(message, type) {
    const notification = document.createElement('div');
    notification.className = `notification ${type}`;
    notification.innerHTML = `
        <i class='bx ${type === 'success' ? 'bx-check-circle' : 'bx-error-circle'}'></i>
        <span>${message}</span>
    `;
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.classList.add('show');
    }, 10);
    
    setTimeout(() => {
        notification.classList.remove('show');
        setTimeout(() => notification.remove(), 300);
    }, 3000);
}
</script>

<style>
.media-library-page {
    animation: fadeIn 0.6s ease-out;
}

.page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 2rem;
    padding-bottom: 1.5rem;
    border-bottom: 1px solid var(--dark-border);
}

.page-header h2 {
    font-size: 1.75rem;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.page-header p {
    color: var(--text-secondary);
    margin-top: 0.25rem;
}

.media-stats {
    display: flex;
    gap: 1.5rem;
    margin-bottom: 2rem;
}

.stat-item {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1.5rem;
    background: var(--dark-card);
    border-radius: 12px;
    border: 1px solid var(--dark-border);
    flex: 1;
}

.stat-item i {
    font-size: 2.5rem;
    color: var(--primary);
}

.stat-item h3 {
    font-size: 1.5rem;
    font-weight: 700;
    margin-bottom: 0.25rem;
}

.stat-item p {
    color: var(--text-secondary);
    font-size: 0.9rem;
}

.media-grid-container {
    min-height: 400px;
}

.media-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
    gap: 1.5rem;
}

.media-card {
    background: var(--dark-card);
    border-radius: 12px;
    border: 1px solid var(--dark-border);
    overflow: hidden;
    transition: var(--transition);
}

.media-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
}

.media-preview {
    position: relative;
    aspect-ratio: 1;
    background: var(--dark-bg);
    overflow: hidden;
}

.media-preview img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.media-card:hover .media-preview img {
    transform: scale(1.05);
}

.file-icon {
    width: 100%;
    height: 100%;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    color: var(--text-secondary);
}

.file-icon i {
    font-size: 3rem;
    margin-bottom: 0.5rem;
}

.media-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.7);
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    opacity: 0;
    transition: var(--transition);
}

.media-card:hover .media-overlay {
    opacity: 1;
}

.action-btn {
    width: 40px;
    height: 40px;
    background: rgba(255, 255, 255, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.2);
    color: white;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: var(--transition);
}

.action-btn:hover {
    background: var(--primary);
    border-color: var(--primary);
    transform: translateY(-2px);
}

.media-info {
    padding: 1rem;
}

.media-info h4 {
    font-size: 0.95rem;
    font-weight: 500;
    margin-bottom: 0.5rem;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.file-size, .file-date {
    font-size: 0.85rem;
    color: var(--text-secondary);
    margin: 0.25rem 0;
}

.empty-state {
    text-align: center;
    padding: 4rem 2rem;
    background: var(--dark-card);
    border-radius: 16px;
    border: 2px dashed var(--dark-border);
}

.empty-state i {
    font-size: 4rem;
    color: var(--primary);
    margin-bottom: 1.5rem;
}

.empty-state h3 {
    font-size: 1.5rem;
    margin-bottom: 1rem;
    color: var(--text-primary);
}

.empty-state p {
    color: var(--text-secondary);
    margin-bottom: 2rem;
    max-width: 300px;
    margin-left: auto;
    margin-right: auto;
}

/* Upload Area Large */
.upload-area-large {
    padding: 4rem 2rem;
    background: var(--dark-bg);
    border: 3px dashed var(--dark-border);
    border-radius: 16px;
    text-align: center;
    cursor: pointer;
    transition: var(--transition);
    margin-bottom: 2rem;
}

.upload-area-large:hover, .upload-area-large.dragover {
    border-color: var(--primary);
    background: rgba(99, 102, 241, 0.05);
}

.upload-area-large i {
    font-size: 4rem;
    color: var(--primary);
    margin-bottom: 1rem;
}

.upload-area-large h4 {
    font-size: 1.25rem;
    margin-bottom: 0.5rem;
    color: var(--text-primary);
}

.upload-area-large p {
    color: var(--text-secondary);
    margin-bottom: 1.5rem;
}

/* File List */
.file-list {
    display: flex;
    flex-direction: column;
    gap: 1rem;
    margin-bottom: 1.5rem;
}

.file-item {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1rem;
    background: var(--dark-bg);
    border-radius: 12px;
    border: 1px solid var(--dark-border);
}

.file-item img {
    width: 60px;
    height: 60px;
    object-fit: cover;
    border-radius: 8px;
}

.file-info {
    flex: 1;
}

.file-info h5 {
    font-size: 0.95rem;
    margin-bottom: 0.25rem;
    font-weight: 500;
}

.file-info p {
    font-size: 0.85rem;
    color: var(--text-secondary);
}

.remove-file {
    background: none;
    border: none;
    color: var(--text-secondary);
    font-size: 1.5rem;
    cursor: pointer;
    width: 30px;
    height: 30px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 6px;
    transition: var(--transition);
}

.remove-file:hover {
    background: rgba(239, 68, 68, 0.1);
    color: #ef4444;
}

/* Notification */
.notification {
    position: fixed;
    bottom: 2rem;
    right: 2rem;
    background: var(--dark-card);
    border: 1px solid var(--dark-border);
    border-radius: 12px;
    padding: 1rem 1.5rem;
    display: flex;
    align-items: center;
    gap: 0.75rem;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
    transform: translateY(100px);
    opacity: 0;
    transition: all 0.3s ease;
    z-index: 3000;
}

.notification.show {
    transform: translateY(0);
    opacity: 1;
}

.notification.success {
    border-left: 4px solid #10b981;
}

.notification i {
    font-size: 1.5rem;
    color: #10b981;
}

.notification span {
    font-weight: 500;
}

@media (max-width: 768px) {
    .page-header {
        flex-direction: column;
        gap: 1rem;
        text-align: center;
    }
    
    .media-stats {
        flex-direction: column;
    }
    
    .media-grid {
        grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
    }
}
</style>