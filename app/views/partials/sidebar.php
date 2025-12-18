<div class="sidebar-widget">
    <h3>About This Journey</h3>
    <p>Welcome! I'm Denis, exploring the intersection of technology, nature, and mindful living. Join me as I document adventures in coding, farming, travel, gaming, and wellness.</p>
    <p style="margin-top: 1rem; font-style: italic; color: var(--accent);">"Rooted in nature, wandering through code"</p>
</div>

<div class="sidebar-widget">
    <h3>Recent Adventures</h3>
    <ul>
        <?php 
        // Make sure $posts is available
        if (isset($posts) && !empty($posts)): 
            $recentPosts = array_slice($posts, 0, 5);
            foreach ($recentPosts as $post): 
        ?>
        <li>
            <a href="/denisblog/public/post/<?= $this->e($post['slug']) ?>">
                <?php 
                // Add icon based on category
                $icons = [
                    'lifestyle' => '🌿',
                    'health' => '💊',
                    'nature' => '🌱',
                    'coding' => '💻',
                    'games' => '🎮',
                    'travel' => '✈️'
                ];
                echo ($icons[$post['category']] ?? '📝') . ' ';
                ?>
                <?= $this->e($post['title']) ?>
            </a>
        </li>
        <?php endforeach; ?>
        <?php else: ?>
        <li>No posts yet. Check back soon!</li>
        <?php endif; ?>
    </ul>
</div>

<div class="sidebar-widget">
    <h3>Explore Categories</h3>
    <div class="category-cloud">
        <a href="/denisblog/public/category/lifestyle" class="category-tag">🌿 Lifestyle</a>
        <a href="/denisblog/public/category/health" class="category-tag">💊 Health</a>
        <a href="/denisblog/public/category/nature" class="category-tag">🌱 Nature</a>
        <a href="/denisblog/public/category/coding" class="category-tag">💻 Coding</a>
        <a href="/denisblog/public/category/games" class="category-tag">🎮 Games</a>
        <a href="/denisblog/public/category/travel" class="category-tag">✈️ Travel</a>
    </div>
</div>

<div class="sidebar-widget floating">
    <h3>Featured Project</h3>
    <p><strong>Building This Blog</strong></p>
    <p>This entire platform is built from scratch with PHP and MySQL. Follow my coding journey as I add features!</p>
    <a href="/denisblog/public/category/coding" class="btn" style="width: 100%; text-align: center; margin-top: 1rem;">
        View Coding Posts →
    </a>
</div>