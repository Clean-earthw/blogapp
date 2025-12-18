<article class="single-post">
    <div class="post-header">
        <span class="post-category" style="display: inline-block; margin-bottom: 1rem;">
            <?php 
            $categoryIcons = [
                'lifestyle' => '🌿',
                'health' => '💊',
                'nature' => '🌱',
                'coding' => '💻',
                'games' => '🎮',
                'travel' => '✈️'
            ];
            echo ($categoryIcons[$post['category']] ?? '📝') . ' ' . $this->e(ucfirst($post['category']));
            ?>
        </span>
        <h1><?= $this->e($post['title']) ?></h1>
        <div class="post-meta-large">
            <span>📅 <?= $this->formatDate($post['created_at'], 'F j, Y') ?></span>
            <span>⏱️ <?= $this->formatDate($post['created_at'], 'g:i A') ?></span>
            <span>📝 <?= str_word_count(strip_tags($post['content'])) ?> words</span>
        </div>
    </div>
    
    <div class="post-content">
        <?= nl2br($post['content']) ?>
        
        <?php if ($post['category'] == 'coding'): ?>
        <div style="margin-top: var(--space-lg); padding: var(--space-md); background: rgba(9, 132, 227, 0.1); border-radius: var(--radius-md); border-left: 4px solid var(--accent);">
            <strong>💻 Developer Note:</strong> This post is part of my journey building this blog from scratch. View the <a href="/denisblog/public/category/coding">coding category</a> for more technical insights.
        </div>
        <?php endif; ?>
    </div>
    
    <div class="post-navigation">
        <a href="/denisblog/public/" class="btn">← Back to Home</a>
        <a href="/denisblog/public/category/<?= $this->e($post['category']) ?>" class="btn">
            More <?= $this->e(ucfirst($post['category'])) ?> →
        </a>
    </div>
</article>