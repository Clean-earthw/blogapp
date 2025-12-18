<div class="post-editor">
    <!-- Editor Header -->
    <div class="editor-header">
        <h2><i class='bx bx-edit-alt'></i> Create New Post</h2>
        <div class="editor-actions">
            <button type="button" id="saveDraft" class="btn-secondary">
                <i class='bx bx-save'></i> Save Draft
            </button>
            <button type="button" id="previewPost" class="btn-secondary">
                <i class='bx bx-show'></i> Preview
            </button>
            <button type="submit" form="postForm" class="btn-primary" name="status" value="published">
                <i class='bx bx-cloud-upload'></i> Publish Now
            </button>
        </div>
    </div>
    
    <form id="postForm" method="POST" enctype="multipart/form-data">
        <!-- Editor Grid -->
        <div class="editor-grid">
            <!-- Main Editor Column -->
            <div class="editor-main">
                <!-- Title Input -->
                <div class="form-group">
                    <label for="title">Post Title *</label>
                    <input type="text" id="title" name="title" class="form-input-lg" 
                           placeholder="Enter post title..." required 
                           value="<?= htmlspecialchars($post['title'] ?? '') ?>">
                    <div class="form-hint">
                        <span id="slugPreview">Slug: <?= $post['slug'] ?? 'auto-generated' ?></span>
                        <span id="titleCount">0/100</span>
                    </div>
                </div>
                
                <!-- Content Editor -->
                <div class="form-group">
                    <label>Content *</label>
                    <div class="editor-toolbar">
                        <div class="toolbar-group">
                            <button type="button" class="toolbar-btn" data-command="bold" title="Bold">
                                <i class='bx bx-bold'></i>
                            </button>
                            <button type="button" class="toolbar-btn" data-command="italic" title="Italic">
                                <i class='bx bx-italic'></i>
                            </button>
                            <button type="button" class="toolbar-btn" data-command="underline" title="Underline">
                                <i class='bx bx-underline'></i>
                            </button>
                        </div>
                        
                        <div class="toolbar-group">
                            <button type="button" class="toolbar-btn" data-command="insertUnorderedList" title="Bullet List">
                                <i class='bx bx-list-ul'></i>
                            </button>
                            <button type="button" class="toolbar-btn" data-command="insertOrderedList" title="Numbered List">
                                <i class='bx bx-list-ol'></i>
                            </button>
                        </div>
                        
                        <div class="toolbar-group">
                            <button type="button" class="toolbar-btn" data-command="createLink" title="Insert Link">
                                <i class='bx bx-link'></i>
                            </button>
                            <button type="button" class="toolbar-btn" id="insertImage" title="Insert Image">
                                <i class='bx bx-image-add'></i>
                            </button>
                            <button type="button" class="toolbar-btn" data-command="formatBlock" data-value="blockquote" title="Quote">
                                <i class='bx bx-quote-right'></i>
                            </button>
                        </div>
                        
                        <div class="toolbar-group">
                            <button type="button" class="toolbar-btn" data-command="formatBlock" data-value="h2" title="Heading 2">
                                <i class='bx bx-heading'></i> H2
                            </button>
                            <button type="button" class="toolbar-btn" data-command="formatBlock" data-value="h3" title="Heading 3">
                                <i class='bx bx-heading'></i> H3
                            </button>
                        </div>
                        
                        <div class="toolbar-group">
                            <button type="button" class="toolbar-btn" data-command="undo" title="Undo">
                                <i class='bx bx-undo'></i>
                            </button>
                            <button type="button" class="toolbar-btn" data-command="redo" title="Redo">
                                <i class='bx bx-redo'></i>
                            </button>
                        </div>
                    </div>
                    
                    <div id="editor" class="editor-content" contenteditable="true">
                        <?= $post['content'] ?? '<p>Start writing your amazing content here...</p>' ?>
                    </div>
                    <textarea id="content" name="content" style="display: none;" required><?= htmlspecialchars($post['content'] ?? '') ?></textarea>
                    
                    <div class="editor-stats">
                        <span id="wordCount">Words: 0</span>
                        <span id="charCount">Characters: 0</span>
                        <span id="readTime">Read time: 0 min</span>
                    </div>
                </div>
                
                <!-- Excerpt -->
                <div class="form-group">
                    <label for="excerpt">Excerpt</label>
                    <textarea id="excerpt" name="excerpt" class="form-input" rows="3" 
                              placeholder="Brief summary of your post (optional)..."><?= htmlspecialchars($post['excerpt'] ?? '') ?></textarea>
                    <div class="form-hint">
                        <span id="excerptCount">0/300</span>
                    </div>
                </div>
            </div>
            
            <!-- Sidebar Column -->
            <div class="editor-sidebar">
                <!-- Publishing Card -->
                <div class="sidebar-card">
                    <h3><i class='bx bx-cloud-upload'></i> Publishing</h3>
                    <div class="card-body">
                        <div class="form-group">
                            <label>Status</label>
                            <select name="status" class="form-input">
                                <option value="draft" <?= ($post['status'] ?? 'draft') === 'draft' ? 'selected' : '' ?>>Draft</option>
                                <option value="published" <?= ($post['status'] ?? '') === 'published' ? 'selected' : '' ?>>Published</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label>Category *</label>
                            <select name="category" class="form-input" required>
                                <option value="">Select Category</option>
                                <?php foreach ($categories as $category): ?>
                                <option value="<?= $category ?>" 
                                    <?= ($post['category'] ?? '') === $category ? 'selected' : '' ?>>
                                    <?= ucfirst($category) ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label>Publish Date</label>
                            <input type="datetime-local" name="published_at" class="form-input" 
                                   value="<?= $post['published_at'] ?? date('Y-m-d\TH:i') ?>">
                        </div>
                        
                        <div class="form-actions">
                            <button type="submit" class="btn-primary full-width" name="status" value="published">
                                <i class='bx bx-cloud-upload'></i> Publish
                            </button>
                            <button type="submit" class="btn-secondary full-width" name="status" value="draft">
                                <i class='bx bx-save'></i> Save Draft
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- Featured Image Card -->
                <div class="sidebar-card">
                    <h3><i class='bx bx-image'></i> Featured Image</h3>
                    <div class="card-body">
                        <div class="featured-image-preview" id="imagePreview">
                            <?php if (!empty($post['featured_image'])): ?>
                            <img src="<?= htmlspecialchars($post['featured_image']) ?>" alt="Featured Image">
                            <button type="button" class="remove-image" onclick="removeFeaturedImage()">
                                <i class='bx bx-x'></i>
                            </button>
                            <?php else: ?>
                            <div class="placeholder">
                                <i class='bx bx-image'></i>
                                <span>No image selected</span>
                            </div>
                            <?php endif; ?>
                        </div>
                        
                        <input type="hidden" id="featured_image" name="featured_image" 
                               value="<?= htmlspecialchars($post['featured_image'] ?? '') ?>">
                        
                        <button type="button" class="btn-secondary full-width" onclick="openMediaLibrary()">
                            <i class='bx bx-image-add'></i> Choose Image
                        </button>
                        
                        <div class="upload-area" id="uploadArea">
                            <i class='bx bx-cloud-upload'></i>
                            <p>Drag & drop or click to upload</p>
                            <input type="file" id="imageUpload" accept="image/*" style="display: none;">
                        </div>
                    </div>
                </div>
                
                <!-- Tags Card -->
                <div class="sidebar-card">
                    <h3><i class='bx bx-tag'></i> Tags</h3>
                    <div class="card-body">
                        <div class="tags-input-container">
                            <div class="selected-tags" id="selectedTags">
                                <?php foreach ($postTags ?? [] as $tag): ?>
                                <span class="tag" data-id="<?= $tag['id'] ?>">
                                    <?= htmlspecialchars($tag['name']) ?>
                                    <button type="button" class="remove-tag">&times;</button>
                                </span>
                                <?php endforeach; ?>
                            </div>
                            <input type="text" id="tagInput" class="form-input" placeholder="Add tags...">
                            <input type="hidden" id="tags" name="tags" value="<?= implode(',', array_column($postTags ?? [], 'id')) ?>">
                        </div>
                        
                        <div class="suggested-tags">
                            <h4>Popular Tags:</h4>
                            <div class="tag-cloud">
                                <?php foreach ($tags as $tag): ?>
                                <button type="button" class="tag-suggestion" data-id="<?= $tag['id'] ?>">
                                    <?= htmlspecialchars($tag['name']) ?>
                                    <span class="tag-count"><?= $tag['post_count'] ?? 0 ?></span>
                                </button>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- SEO Card -->
                <div class="sidebar-card">
                    <h3><i class='bx bx-search-alt'></i> SEO</h3>
                    <div class="card-body">
                        <div class="form-group">
                            <label>Meta Description</label>
                            <textarea name="meta_description" class="form-input" rows="3" 
                                      placeholder="SEO meta description..."><?= htmlspecialchars($post['meta_description'] ?? '') ?></textarea>
                            <div class="form-hint">
                                <span id="metaCount">0/160</span>
                            </div>
                        </div>
                        
                        <div class="seo-preview">
                            <h4>Search Preview:</h4>
                            <div class="preview-content">
                                <p class="preview-title" id="seoTitle"><?= htmlspecialchars($post['title'] ?? 'Post Title') ?></p>
                                <p class="preview-url" id="seoUrl"><?= $_SERVER['HTTP_HOST'] ?>/post/<?= $post['slug'] ?? 'slug' ?></p>
                                <p class="preview-description" id="seoDescription"><?= htmlspecialchars($post['excerpt'] ?? 'Meta description will appear here...') ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<!-- Media Library Modal -->
<div class="modal" id="mediaModal">
    <div class="modal-content">
        <div class="modal-header">
            <h3><i class='bx bx-images'></i> Media Library</h3>
            <button class="modal-close" onclick="closeMediaLibrary()">&times;</button>
        </div>
        <div class="modal-body">
            <div class="media-library">
                <div class="media-grid" id="mediaGrid">
                    <!-- Media items will be loaded here -->
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn-secondary" onclick="closeMediaLibrary()">Cancel</button>
        </div>
    </div>
</div>

<!-- Link Insert Modal -->
<div class="modal" id="linkModal">
    <div class="modal-content small">
        <div class="modal-header">
            <h3>Insert Link</h3>
            <button class="modal-close" onclick="closeLinkModal()">&times;</button>
        </div>
        <div class="modal-body">
            <div class="form-group">
                <label>URL</label>
                <input type="url" id="linkUrl" class="form-input" placeholder="https://example.com">
            </div>
            <div class="form-group">
                <label>Text (optional)</label>
                <input type="text" id="linkText" class="form-input" placeholder="Link text">
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn-secondary" onclick="closeLinkModal()">Cancel</button>
            <button class="btn-primary" onclick="insertLink()">Insert</button>
        </div>
    </div>
</div>

<script>
// Editor functionality
document.addEventListener('DOMContentLoaded', function() {
    const editor = document.getElementById('editor');
    const contentInput = document.getElementById('content');
    const titleInput = document.getElementById('title');
    const excerptInput = document.getElementById('excerpt');
    
    // Update content input when editor changes
    editor.addEventListener('input', function() {
        contentInput.value = editor.innerHTML;
        updateStats();
    });
    
    // Toolbar buttons
    document.querySelectorAll('.toolbar-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const command = this.dataset.command;
            const value = this.dataset.value;
            
            if (command === 'createLink') {
                openLinkModal();
            } else if (command === 'formatBlock' && value) {
                document.execCommand(command, false, value);
            } else {
                document.execCommand(command, false, null);
            }
            editor.focus();
        });
    });
    
    // Image insertion
    document.getElementById('insertImage').addEventListener('click', openMediaLibrary);
    
    // Update title and slug
    titleInput.addEventListener('input', function() {
        updateSlugPreview();
        updateSeoPreview();
        updateTitleCount();
    });
    
    // Update excerpt
    excerptInput.addEventListener('input', function() {
        updateExcerptCount();
        updateSeoPreview();
    });
    
    // Initial updates
    updateStats();
    updateSlugPreview();
    updateTitleCount();
    updateExcerptCount();
    updateSeoPreview();
});

function updateStats() {
    const editor = document.getElementById('editor');
    const text = editor.textContent || editor.innerText;
    
    // Word count
    const words = text.trim().split(/\s+/).filter(word => word.length > 0);
    document.getElementById('wordCount').textContent = `Words: ${words.length}`;
    
    // Character count
    document.getElementById('charCount').textContent = `Characters: ${text.length}`;
    
    // Read time (assuming 200 words per minute)
    const readTime = Math.ceil(words.length / 200);
    document.getElementById('readTime').textContent = `Read time: ${readTime} min`;
}

function updateSlugPreview() {
    const title = document.getElementById('title').value;
    let slug = title.toLowerCase()
        .replace(/[^\w\s]/gi, '')
        .replace(/\s+/g, '-')
        .replace(/-+/g, '-')
        .trim();
    
    document.getElementById('slugPreview').textContent = `Slug: ${slug || 'auto-generated'}`;
}

function updateTitleCount() {
    const title = document.getElementById('title').value;
    document.getElementById('titleCount').textContent = `${title.length}/100`;
}

function updateExcerptCount() {
    const excerpt = document.getElementById('excerpt').value;
    document.getElementById('excerptCount').textContent = `${excerpt.length}/300`;
}

function updateSeoPreview() {
    const title = document.getElementById('title').value || 'Post Title';
    const excerpt = document.getElementById('excerpt').value || 'Meta description will appear here...';
    
    document.getElementById('seoTitle').textContent = title;
    document.getElementById('seoDescription').textContent = excerpt.substring(0, 160);
    document.getElementById('metaCount').textContent = `${excerpt.length}/160`;
}

// Tag functionality
const tagInput = document.getElementById('tagInput');
const tagsInput = document.getElementById('tags');
const selectedTags = document.getElementById('selectedTags');

tagInput.addEventListener('keydown', function(e) {
    if (e.key === 'Enter' || e.key === ',') {
        e.preventDefault();
        addTag(this.value.trim());
        this.value = '';
    }
});

function addTag(tagName) {
    if (!tagName) return;
    
    // Check if tag already exists
    const existingTags = Array.from(selectedTags.querySelectorAll('.tag'))
        .map(tag => tag.textContent.replace('×', '').trim());
    
    if (existingTags.includes(tagName)) return;
    
    // Create tag element
    const tag = document.createElement('span');
    tag.className = 'tag';
    tag.innerHTML = `
        ${tagName}
        <button type="button" class="remove-tag" onclick="removeTag(this)">&times;</button>
    `;
    
    selectedTags.appendChild(tag);
    updateTagsInput();
}

function removeTag(button) {
    button.parentElement.remove();
    updateTagsInput();
}

function updateTagsInput() {
    const tags = Array.from(selectedTags.querySelectorAll('.tag'))
        .map(tag => tag.textContent.replace('×', '').trim())
        .join(',');
    tagsInput.value = tags;
}

// Suggested tags
document.querySelectorAll('.tag-suggestion').forEach(btn => {
    btn.addEventListener('click', function() {
        const tagName = this.textContent.replace(/\d+/, '').trim();
        addTag(tagName);
    });
});

// Media Library
function openMediaLibrary() {
    document.getElementById('mediaModal').style.display = 'flex';
    loadMediaLibrary();
}

function closeMediaLibrary() {
    document.getElementById('mediaModal').style.display = 'none';
}

function loadMediaLibrary() {
    // In a real app, you would fetch media from the server
    const mediaGrid = document.getElementById('mediaGrid');
    mediaGrid.innerHTML = `
        <div class="loading">Loading media...</div>
    `;
    
    // Simulate loading
    setTimeout(() => {
        mediaGrid.innerHTML = `
            <div class="media-item" onclick="selectImage('https://via.placeholder.com/300x200')">
                <img src="https://via.placeholder.com/300x200" alt="Placeholder">
                <div class="media-overlay">
                    <i class='bx bx-check'></i>
                </div>
            </div>
            <div class="media-item" onclick="selectImage('https://via.placeholder.com/300x200/6366f1/ffffff')">
                <img src="https://via.placeholder.com/300x200/6366f1/ffffff" alt="Placeholder">
                <div class="media-overlay">
                    <i class='bx bx-check'></i>
                </div>
            </div>
        `;
    }, 500);
}

function selectImage(url) {
    document.getElementById('featured_image').value = url;
    document.getElementById('imagePreview').innerHTML = `
        <img src="${url}" alt="Featured Image">
        <button type="button" class="remove-image" onclick="removeFeaturedImage()">
            <i class='bx bx-x'></i>
        </button>
    `;
    closeMediaLibrary();
}

function removeFeaturedImage() {
    document.getElementById('featured_image').value = '';
    document.getElementById('imagePreview').innerHTML = `
        <div class="placeholder">
            <i class='bx bx-image'></i>
            <span>No image selected</span>
        </div>
    `;
}

// Link Modal
function openLinkModal() {
    document.getElementById('linkModal').style.display = 'flex';
}

function closeLinkModal() {
    document.getElementById('linkModal').style.display = 'none';
}

function insertLink() {
    const url = document.getElementById('linkUrl').value;
    const text = document.getElementById('linkText').value || url;
    
    if (url) {
        document.execCommand('createLink', false, url);
        // Update text if provided
        if (text && text !== url) {
            const selection = window.getSelection();
            if (selection.rangeCount > 0) {
                const range = selection.getRangeAt(0);
                range.deleteContents();
                range.insertNode(document.createTextNode(text));
            }
        }
    }
    
    closeLinkModal();
    document.getElementById('editor').focus();
}

// Upload area
const uploadArea = document.getElementById('uploadArea');
const imageUpload = document.getElementById('imageUpload');

uploadArea.addEventListener('click', () => imageUpload.click());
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
    
    const file = e.dataTransfer.files[0];
    if (file && file.type.startsWith('image/')) {
        uploadImage(file);
    }
});

imageUpload.addEventListener('change', (e) => {
    const file = e.target.files[0];
    if (file) {
        uploadImage(file);
    }
});

function uploadImage(file) {
    // In a real app, you would upload to the server
    const reader = new FileReader();
    reader.onload = function(e) {
        const url = e.target.result;
        selectImage(url);
    };
    reader.readAsDataURL(file);
}

// Form submission
document.getElementById('saveDraft').addEventListener('click', function() {
    document.querySelector('button[name="status"][value="draft"]').click();
});

document.getElementById('previewPost').addEventListener('click', function() {
    // Save draft and open preview
    const form = document.getElementById('postForm');
    form.target = '_blank';
    form.action = '/denisblog/public/admin/preview';
    form.submit();
    form.target = '';
    form.action = '';
});

// Auto-save draft
let autoSaveTimeout;
function autoSave() {
    clearTimeout(autoSaveTimeout);
    autoSaveTimeout = setTimeout(() => {
        console.log('Auto-saving draft...');
        // In a real app, you would send an AJAX request to save the draft
    }, 30000); // Every 30 seconds
}

// Auto-save on changes
document.getElementById('title').addEventListener('input', autoSave);
document.getElementById('editor').addEventListener('input', autoSave);
document.getElementById('excerpt').addEventListener('input', autoSave);

// Initialize auto-save
autoSave();
</script>

<style>
/* Editor Styles */
.post-editor {
    animation: fadeIn 0.6s ease-out;
}

.editor-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 2rem;
    padding-bottom: 1.5rem;
    border-bottom: 1px solid var(--dark-border);
}

.editor-header h2 {
    font-size: 1.75rem;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.editor-actions {
    display: flex;
    gap: 1rem;
}

.editor-grid {
    display: grid;
    grid-template-columns: 1fr 350px;
    gap: 2rem;
}

.editor-main {
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
}

.form-group {
    margin-bottom: 1.5rem;
}

.form-group label {
    display: block;
    margin-bottom: 0.5rem;
    font-weight: 600;
    color: var(--text-primary);
}

.form-input-lg {
    width: 100%;
    padding: 1rem;
    background: var(--dark-bg);
    border: 1px solid var(--dark-border);
    border-radius: 12px;
    color: var(--text-primary);
    font-size: 1.5rem;
    font-weight: 600;
    transition: var(--transition);
}

.form-input-lg:focus {
    outline: none;
    border-color: var(--primary);
    box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.2);
}

.form-input {
    width: 100%;
    padding: 0.75rem 1rem;
    background: var(--dark-bg);
    border: 1px solid var(--dark-border);
    border-radius: 8px;
    color: var(--text-primary);
    font-size: 0.95rem;
    transition: var(--transition);
}

.form-input:focus {
    outline: none;
    border-color: var(--primary);
    box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.2);
}

.form-hint {
    display: flex;
    justify-content: space-between;
    margin-top: 0.5rem;
    font-size: 0.85rem;
    color: var(--text-secondary);
}

/* Editor Toolbar */
.editor-toolbar {
    background: var(--dark-bg);
    border: 1px solid var(--dark-border);
    border-radius: 8px 8px 0 0;
    padding: 0.75rem;
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
    border-bottom: none;
}

.toolbar-group {
    display: flex;
    gap: 0.25rem;
    padding-right: 0.75rem;
    border-right: 1px solid var(--dark-border);
}

.toolbar-group:last-child {
    border-right: none;
}

.toolbar-btn {
    background: transparent;
    border: 1px solid transparent;
    color: var(--text-secondary);
    width: 36px;
    height: 36px;
    border-radius: 6px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: var(--transition);
}

.toolbar-btn:hover {
    background: rgba(99, 102, 241, 0.1);
    color: var(--primary);
    border-color: var(--dark-border);
}

.toolbar-btn.active {
    background: var(--primary);
    color: white;
}

/* Editor Content */
.editor-content {
    min-height: 400px;
    padding: 1.5rem;
    background: var(--dark-bg);
    border: 1px solid var(--dark-border);
    border-radius: 0 0 8px 8px;
    color: var(--text-primary);
    font-size: 1rem;
    line-height: 1.6;
    outline: none;
    transition: var(--transition);
}

.editor-content:focus {
    border-color: var(--primary);
    box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.2);
}

.editor-content h1, .editor-content h2, .editor-content h3 {
    margin-top: 1.5rem;
    margin-bottom: 1rem;
    color: var(--text-primary);
}

.editor-content p {
    margin-bottom: 1rem;
}

.editor-content ul, .editor-content ol {
    margin-left: 1.5rem;
    margin-bottom: 1rem;
}

.editor-content blockquote {
    border-left: 4px solid var(--primary);
    padding-left: 1rem;
    margin: 1.5rem 0;
    color: var(--text-secondary);
    font-style: italic;
}

.editor-content a {
    color: var(--primary);
    text-decoration: none;
}

.editor-content a:hover {
    text-decoration: underline;
}

.editor-content img {
    max-width: 100%;
    height: auto;
    border-radius: 8px;
    margin: 1rem 0;
}

.editor-stats {
    display: flex;
    justify-content: space-between;
    margin-top: 1rem;
    font-size: 0.85rem;
    color: var(--text-secondary);
}

/* Sidebar */
.editor-sidebar {
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
}

.sidebar-card {
    background: var(--dark-card);
    border-radius: 12px;
    border: 1px solid var(--dark-border);
    overflow: hidden;
}

.sidebar-card h3 {
    padding: 1rem 1.5rem;
    font-size: 1.1rem;
    font-weight: 600;
    border-bottom: 1px solid var(--dark-border);
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.card-body {
    padding: 1.5rem;
}

.full-width {
    width: 100%;
}

.form-actions {
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
}

/* Featured Image */
.featured-image-preview {
    position: relative;
    width: 100%;
    height: 200px;
    background: var(--dark-bg);
    border: 2px dashed var(--dark-border);
    border-radius: 12px;
    margin-bottom: 1rem;
    overflow: hidden;
}

.featured-image-preview img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.placeholder {
    width: 100%;
    height: 100%;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    color: var(--text-secondary);
}

.placeholder i {
    font-size: 3rem;
    margin-bottom: 0.5rem;
}

.remove-image {
    position: absolute;
    top: 0.5rem;
    right: 0.5rem;
    width: 30px;
    height: 30px;
    background: rgba(239, 68, 68, 0.9);
    color: white;
    border: none;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: var(--transition);
}

.remove-image:hover {
    background: #ef4444;
    transform: scale(1.1);
}

.upload-area {
    width: 100%;
    padding: 2rem 1rem;
    background: var(--dark-bg);
    border: 2px dashed var(--dark-border);
    border-radius: 12px;
    text-align: center;
    cursor: pointer;
    transition: var(--transition);
    margin-top: 1rem;
}

.upload-area:hover, .upload-area.dragover {
    border-color: var(--primary);
    background: rgba(99, 102, 241, 0.05);
}

.upload-area i {
    font-size: 2.5rem;
    color: var(--primary);
    margin-bottom: 0.5rem;
}

.upload-area p {
    color: var(--text-secondary);
    margin: 0;
}

/* Tags */
.tags-input-container {
    position: relative;
}

.selected-tags {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
    margin-bottom: 0.75rem;
    min-height: 40px;
}

.tag {
    display: inline-flex;
    align-items: center;
    gap: 0.25rem;
    background: rgba(99, 102, 241, 0.1);
    color: var(--primary);
    padding: 0.25rem 0.75rem;
    border-radius: 20px;
    font-size: 0.85rem;
    font-weight: 500;
}

.remove-tag {
    background: none;
    border: none;
    color: inherit;
    cursor: pointer;
    font-size: 1.2rem;
    line-height: 1;
    padding: 0;
    margin-left: 0.25rem;
}

.tag-suggestion {
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid var(--dark-border);
    color: var(--text-secondary);
    padding: 0.25rem 0.75rem;
    border-radius: 20px;
    font-size: 0.85rem;
    cursor: pointer;
    transition: var(--transition);
    display: inline-flex;
    align-items: center;
    gap: 0.25rem;
    margin: 0.25rem;
}

.tag-suggestion:hover {
    background: rgba(99, 102, 241, 0.1);
    color: var(--primary);
    border-color: var(--primary);
}

.tag-count {
    font-size: 0.75rem;
    opacity: 0.7;
}

.suggested-tags {
    margin-top: 1rem;
}

.suggested-tags h4 {
    font-size: 0.9rem;
    margin-bottom: 0.5rem;
    color: var(--text-secondary);
}

.tag-cloud {
    display: flex;
    flex-wrap: wrap;
    gap: 0.25rem;
}

/* SEO Preview */
.seo-preview {
    margin-top: 1rem;
    padding-top: 1rem;
    border-top: 1px solid var(--dark-border);
}

.seo-preview h4 {
    font-size: 0.9rem;
    margin-bottom: 0.75rem;
    color: var(--text-secondary);
}

.preview-content {
    background: white;
    padding: 1rem;
    border-radius: 8px;
    border: 1px solid #e5e7eb;
}

.preview-title {
    color: #1a0dab;
    font-size: 1.1rem;
    margin: 0 0 0.25rem;
    line-height: 1.3;
}

.preview-url {
    color: #006621;
    font-size: 0.9rem;
    margin: 0 0 0.5rem;
}

.preview-description {
    color: #545454;
    font-size: 0.9rem;
    margin: 0;
    line-height: 1.4;
}

/* Modal */
.modal {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.7);
    z-index: 2000;
    align-items: center;
    justify-content: center;
    padding: 1rem;
}

.modal-content {
    background: var(--dark-card);
    border-radius: 16px;
    width: 100%;
    max-width: 900px;
    max-height: 80vh;
    display: flex;
    flex-direction: column;
    border: 1px solid var(--dark-border);
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
}

.modal-content.small {
    max-width: 500px;
}

.modal-header {
    padding: 1.5rem;
    border-bottom: 1px solid var(--dark-border);
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.modal-header h3 {
    font-size: 1.25rem;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.modal-close {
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

.modal-close:hover {
    background: rgba(239, 68, 68, 0.1);
    color: #ef4444;
}

.modal-body {
    padding: 1.5rem;
    overflow-y: auto;
    flex: 1;
}

.modal-footer {
    padding: 1.5rem;
    border-top: 1px solid var(--dark-border);
    display: flex;
    justify-content: flex-end;
    gap: 1rem;
}

/* Media Library */
.media-library {
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
}

.media-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
    gap: 1rem;
}

.media-item {
    position: relative;
    aspect-ratio: 1;
    border-radius: 8px;
    overflow: hidden;
    cursor: pointer;
    border: 2px solid transparent;
    transition: var(--transition);
}

.media-item:hover {
    border-color: var(--primary);
    transform: translateY(-2px);
}

.media-item img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.media-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(99, 102, 241, 0.7);
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: var(--transition);
}

.media-item:hover .media-overlay {
    opacity: 1;
}

.media-overlay i {
    color: white;
    font-size: 1.5rem;
}

.loading {
    grid-column: 1 / -1;
    text-align: center;
    padding: 3rem;
    color: var(--text-secondary);
}

/* Responsive Design */
@media (max-width: 1024px) {
    .editor-grid {
        grid-template-columns: 1fr;
    }
    
    .editor-sidebar {
        order: -1;
    }
}

@media (max-width: 768px) {
    .editor-header {
        flex-direction: column;
        gap: 1rem;
        text-align: center;
    }
    
    .editor-actions {
        width: 100%;
        flex-direction: column;
    }
    
    .toolbar-group {
        flex-wrap: wrap;
    }
    
    .modal-content {
        max-height: 90vh;
    }
}
</style>