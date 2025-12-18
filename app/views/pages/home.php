<h1>Welcome to Denis Blog</h1>
<p>Exploring lifestyle, health, nature, coding, games, and travel.</p>

<?php if (!empty($posts)): ?>
<div class="posts-grid">
    <?php foreach ($posts as $post): ?>
    <article class="post-card">
        <h2>
            <a href="/denisblog/public/post/<?= $this->e($post['slug']) ?>">
                <?= $this->e($post['title']) ?>
            </a>
        </h2>
        <p><?= $this->excerpt($post['content']) ?></p>
        <div class="post-meta">
            <span>Category: <?= $this->e(ucfirst($post['category'])) ?></span>
            <span>Date: <?= $this->formatDate($post['created_at']) ?></span>
        </div>
        <a href="/denisblog/public/post/<?= $this->e($post['slug']) ?>" class="btn">Read More →</a>
    </article>
    <?php endforeach; ?>
</div>
<?php else: ?>
<p>No posts yet. Check back soon!</p>
<?php endif; ?>