<div class="dashboard">
    <!-- Welcome Banner -->
    <div class="welcome-banner">
        <div class="welcome-content">
            <h2>Welcome back, <?= htmlspecialchars($user['name'] ?? 'Admin') ?>! 👋</h2>
            <p>Here's what's happening with your blog today.</p>
        </div>
        <div class="welcome-actions">
            <a href="/denisblog/public/admin/posts/create" class="btn-primary">
                <i class='bx bx-plus'></i> New Post
            </a>
            <a href="/denisblog/public/" target="_blank" class="btn-secondary">
                <i class='bx bx-globe'></i> View Site
            </a>
        </div>
    </div>
    
    <!-- Stats Cards -->
    <div class="stats-grid">
        <div class="stat-card gradient-purple">
            <div class="stat-icon">
                <i class='bx bx-news'></i>
            </div>
            <div class="stat-info">
                <h3><?= $stats['total'] ?? 0 ?></h3>
                <p>Total Posts</p>
            </div>
            <div class="stat-trend">
                <i class='bx bx-trending-up'></i> <?= $stats['published'] ?? 0 ?> Published
            </div>
        </div>
        
        <div class="stat-card gradient-blue">
            <div class="stat-icon">
                <i class='bx bx-show'></i>
            </div>
            <div class="stat-info">
                <h3><?= number_format($stats['total_views'] ?? 0) ?></h3>
                <p>Total Views</p>
            </div>
            <div class="stat-trend">
                <i class='bx bx-line-chart'></i> Views
            </div>
        </div>
        
        <div class="stat-card gradient-green">
            <div class="stat-icon">
                <i class='bx bx-comment'></i>
            </div>
            <div class="stat-info">
                <h3><?= $pendingComments ?></h3>
                <p>Pending Comments</p>
            </div>
            <div class="stat-trend">
                <i class='bx bx-time'></i> Need Review
            </div>
        </div>
        
        <div class="stat-card gradient-orange">
            <div class="stat-icon">
                <i class='bx bx-image'></i>
            </div>
            <div class="stat-info">
                <h3><?= $mediaCount ?></h3>
                <p>Media Files</p>
            </div>
            <div class="stat-trend">
                <i class='bx bx-cloud-upload'></i> Storage
            </div>
        </div>
    </div>
    
    <!-- Main Dashboard Grid -->
    <div class="dashboard-grid">
        <!-- Analytics Chart -->
        <div class="dashboard-card full-width">
            <div class="card-header">
                <h3><i class='bx bx-bar-chart-alt'></i> Weekly Analytics</h3>
                <select class="chart-filter" id="analyticsFilter">
                    <option value="7">Last 7 Days</option>
                    <option value="30">Last 30 Days</option>
                </select>
            </div>
            <div class="card-body">
                <canvas id="analyticsChart" height="250"></canvas>
            </div>
        </div>
        
        <!-- Recent Posts -->
        <div class="dashboard-card">
            <div class="card-header">
                <h3><i class='bx bx-edit'></i> Recent Posts</h3>
                <a href="/denisblog/public/admin/posts" class="view-all">View All</a>
            </div>
            <div class="card-body">
                <div class="activity-list">
                    <?php foreach ($recentPosts as $post): ?>
                    <div class="activity-item">
                        <div class="activity-icon" style="background: <?= $this->getCategoryColor($post['category']) ?>20; color: <?= $this->getCategoryColor($post['category']) ?>;">
                            <?= $this->getCategoryIcon($post['category']) ?>
                        </div>
                        <div class="activity-info">
                            <h4><?= htmlspecialchars($post['title']) ?></h4>
                            <p><?= $this->formatDate($post['created_at']) ?> • 
                               <span class="status-badge <?= $post['status'] ?>"><?= ucfirst($post['status']) ?></span>
                            </p>
                        </div>
                        <div class="activity-actions">
                            <a href="/denisblog/public/admin/posts/edit/<?= $post['id'] ?>" class="action-btn" title="Edit">
                                <i class='bx bx-edit'></i>
                            </a>
                            <a href="/denisblog/public/post/<?= $post['slug'] ?>" target="_blank" class="action-btn" title="View">
                                <i class='bx bx-show'></i>
                            </a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        
        <!-- Trending Posts -->
        <div class="dashboard-card">
            <div class="card-header">
                <h3><i class='bx bx-trending-up'></i> Trending Posts</h3>
            </div>
            <div class="card-body">
                <div class="trending-list">
                    <?php foreach ($trendingPosts as $post): ?>
                    <div class="trending-item">
                        <div class="trending-rank">
                            <span class="rank-badge"><?= array_search($post, $trendingPosts) + 1 ?></span>
                        </div>
                        <div class="trending-info">
                            <h4><?= htmlspecialchars($post['title']) ?></h4>
                            <p><?= $this->getCategoryIcon($post['category']) ?> <?= ucfirst($post['category']) ?></p>
                        </div>
                        <div class="trending-stats">
                            <span class="views-count">
                                <i class='bx bx-show'></i> <?= number_format($post['views']) ?>
                            </span>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        
        <!-- Category Distribution -->
        <div class="dashboard-card">
            <div class="card-header">
                <h3><i class='bx bx-pie-chart-alt'></i> Category Distribution</h3>
            </div>
            <div class="card-body">
                <canvas id="categoryChart" height="200"></canvas>
            </div>
        </div>
        
        <!-- Recent Comments -->
        <div class="dashboard-card">
            <div class="card-header">
                <h3><i class='bx bx-comment-detail'></i> Recent Comments</h3>
                <a href="/denisblog/public/admin/comments" class="view-all">Manage</a>
            </div>
            <div class="card-body">
                <div class="comments-list">
                    <?php foreach ($recentComments as $comment): ?>
                    <div class="comment-item">
                        <div class="comment-avatar">
                            <?= strtoupper(substr($comment['author_name'], 0, 1)) ?>
                        </div>
                        <div class="comment-content">
                            <div class="comment-header">
                                <strong><?= htmlspecialchars($comment['author_name']) ?></strong>
                                <span class="comment-time"><?= $this->formatDate($comment['created_at'], 'M d') ?></span>
                            </div>
                            <p class="comment-text"><?= htmlspecialchars(substr($comment['content'], 0, 60)) ?>...</p>
                            <div class="comment-meta">
                                <span class="post-title"><?= htmlspecialchars($comment['post_title']) ?></span>
                                <span class="status-badge <?= $comment['status'] ?>"><?= ucfirst($comment['status']) ?></span>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        
        <!-- Quick Actions -->
        <div class="dashboard-card">
            <div class="card-header">
                <h3><i class='bx bx-rocket'></i> Quick Actions</h3>
            </div>
            <div class="card-body">
                <div class="quick-actions-grid">
                    <a href="/denisblog/public/admin/media" class="quick-action">
                        <div class="action-icon gradient-blue">
                            <i class='bx bx-image-add'></i>
                        </div>
                        <span>Upload Media</span>
                    </a>
                    
                    <a href="/denisblog/public/admin/comments" class="quick-action">
                        <div class="action-icon gradient-green">
                            <i class='bx bx-check-circle'></i>
                        </div>
                        <span>Approve Comments</span>
                    </a>
                    
                    <a href="/denisblog/public/admin/posts/create" class="quick-action">
                        <div class="action-icon gradient-purple">
                            <i class='bx bx-edit-alt'></i>
                        </div>
                        <span>Write Post</span>
                    </a>
                    
                    <a href="#" class="quick-action">
                        <div class="action-icon gradient-orange">
                            <i class='bx bx-cog'></i>
                        </div>
                        <span>Settings</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Include Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2.0.0"></script>

<script>
// Initialize Analytics Chart
const analyticsCtx = document.getElementById('analyticsChart').getContext('2d');
const analyticsChart = new Chart(analyticsCtx, {
    type: 'line',
    data: {
        labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
        datasets: [{
            label: 'Views',
            data: [1200, 1900, 3000, 5000, 2000, 3000, 4500],
            borderColor: '#6366f1',
            backgroundColor: 'rgba(99, 102, 241, 0.1)',
            borderWidth: 3,
            fill: true,
            tension: 0.4
        }, {
            label: 'Posts',
            data: [2, 5, 3, 6, 4, 8, 5],
            borderColor: '#10b981',
            backgroundColor: 'rgba(16, 185, 129, 0.1)',
            borderWidth: 3,
            fill: true,
            tension: 0.4
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'top',
                labels: {
                    color: '#94a3b8',
                    font: {
                        size: 12
                    }
                }
            },
            tooltip: {
                backgroundColor: '#1e293b',
                titleColor: '#f1f5f9',
                bodyColor: '#f1f5f9',
                borderColor: '#334155',
                borderWidth: 1
            }
        },
        scales: {
            x: {
                grid: {
                    color: 'rgba(148, 163, 184, 0.1)'
                },
                ticks: {
                    color: '#94a3b8'
                }
            },
            y: {
                grid: {
                    color: 'rgba(148, 163, 184, 0.1)'
                },
                ticks: {
                    color: '#94a3b8'
                }
            }
        }
    }
});

// Initialize Category Chart
const categoryCtx = document.getElementById('categoryChart').getContext('2d');
const categoryChart = new Chart(categoryCtx, {
    type: 'doughnut',
    data: {
        labels: ['Lifestyle', 'Health', 'Nature', 'Coding', 'Games', 'Travel'],
        datasets: [{
            data: [
                <?= $categoryStats['lifestyle'] ?>,
                <?= $categoryStats['health'] ?>,
                <?= $categoryStats['nature'] ?>,
                <?= $categoryStats['coding'] ?>,
                <?= $categoryStats['games'] ?>,
                <?= $categoryStats['travel'] ?>
            ],
            backgroundColor: [
                '#6c5ce7',
                '#00b894',
                '#00cec9',
                '#0984e3',
                '#a29bfe',
                '#fd79a8'
            ],
            borderWidth: 0,
            hoverOffset: 20
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'bottom',
                labels: {
                    color: '#94a3b8',
                    padding: 20,
                    font: {
                        size: 11
                    }
                }
            },
            tooltip: {
                backgroundColor: '#1e293b',
                titleColor: '#f1f5f9',
                bodyColor: '#f1f5f9',
                borderColor: '#334155',
                borderWidth: 1
            }
        },
        cutout: '65%'
    }
});

// Add glow effect to charts
function addChartGlow(chart) {
    const originalDraw = chart.constructor.prototype.draw;
    chart.constructor.prototype.draw = function() {
        originalDraw.apply(this, arguments);
        
        const ctx = this.ctx;
        const meta = this.getMeta();
        
        if (meta.type === 'doughnut') {
            meta.data.forEach((arc, i) => {
                const model = arc._model;
                
                ctx.save();
                ctx.shadowColor = model.backgroundColor;
                ctx.shadowBlur = 15;
                ctx.shadowOffsetX = 0;
                ctx.shadowOffsetY = 0;
                
                ctx.beginPath();
                ctx.arc(model.x, model.y, model.outerRadius * 0.9, 0, Math.PI * 2);
                ctx.closePath();
                ctx.fillStyle = model.backgroundColor;
                ctx.fill();
                
                ctx.restore();
            });
        }
    };
    
    chart.update();
}

// Apply glow to category chart
addChartGlow(categoryChart);

// Filter analytics data
document.getElementById('analyticsFilter').addEventListener('change', function(e) {
    const days = parseInt(e.target.value);
    
    // In a real app, you would fetch new data from the server
    // For now, we'll just update the chart with sample data
    analyticsChart.data.labels = generateDateLabels(days);
    analyticsChart.data.datasets[0].data = generateRandomData(days, 1000, 5000);
    analyticsChart.data.datasets[1].data = generateRandomData(days, 1, 10);
    analyticsChart.update();
});

function generateDateLabels(days) {
    const labels = [];
    for (let i = days - 1; i >= 0; i--) {
        const date = new Date();
        date.setDate(date.getDate() - i);
        labels.push(date.toLocaleDateString('en-US', { weekday: 'short' }));
    }
    return labels;
}

function generateRandomData(days, min, max) {
    const data = [];
    for (let i = 0; i < days; i++) {
        data.push(Math.floor(Math.random() * (max - min + 1)) + min);
    }
    return data;
}

// Real-time updates
function updateDashboardStats() {
    // In a real app, you would fetch updated stats from the server
    console.log('Updating dashboard stats...');
}

// Update every 30 seconds
setInterval(updateDashboardStats, 30000);
</script>

<style>
/* Enhanced Dashboard Styles */
.dashboard {
    animation: fadeIn 0.6s ease-out;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}

/* Welcome Banner */
.welcome-banner {
    background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
    border-radius: 16px;
    padding: 2.5rem;
    margin-bottom: 2rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
    color: white;
    position: relative;
    overflow: hidden;
}

.welcome-banner::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100" preserveAspectRatio="none"><path d="M0,0 L100,0 L100,100 Z" fill="white" opacity="0.1"/></svg>');
    background-size: cover;
}

.welcome-content h2 {
    font-size: 1.75rem;
    font-weight: 600;
    margin-bottom: 0.5rem;
}

.welcome-content p {
    opacity: 0.9;
    font-size: 1.1rem;
}

.welcome-actions {
    display: flex;
    gap: 1rem;
    z-index: 1;
}

.btn-primary, .btn-secondary {
    padding: 0.75rem 1.5rem;
    border-radius: 12px;
    text-decoration: none;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    transition: all 0.3s ease;
}

.btn-primary {
    background: white;
    color: #6366f1;
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
}

.btn-secondary {
    background: rgba(255, 255, 255, 0.2);
    color: white;
    border: 1px solid rgba(255, 255, 255, 0.3);
}

.btn-secondary:hover {
    background: rgba(255, 255, 255, 0.3);
    transform: translateY(-2px);
}

/* Enhanced Stats Grid */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
    gap: 1.5rem;
    margin-bottom: 2rem;
}

.stat-card {
    background: var(--dark-card);
    border-radius: 16px;
    padding: 1.5rem;
    border: 1px solid var(--dark-border);
    transition: var(--transition);
    position: relative;
    overflow: hidden;
}

.stat-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
}

.gradient-purple::before { background: linear-gradient(90deg, #6366f1, #8b5cf6); }
.gradient-blue::before { background: linear-gradient(90deg, #3b82f6, #06b6d4); }
.gradient-green::before { background: linear-gradient(90deg, #10b981, #84cc16); }
.gradient-orange::before { background: linear-gradient(90deg, #f59e0b, #ef4444); }

.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
}

.stat-card .stat-icon {
    font-size: 2.5rem;
    margin-bottom: 1rem;
    opacity: 0.9;
}

.stat-info h3 {
    font-size: 2.5rem;
    font-weight: 800;
    margin-bottom: 0.5rem;
    background: linear-gradient(135deg, var(--text-primary), var(--text-secondary));
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.stat-info p {
    color: var(--text-secondary);
    font-size: 0.95rem;
}

.stat-trend {
    position: absolute;
    top: 1.5rem;
    right: 1.5rem;
    font-size: 0.85rem;
    display: flex;
    align-items: center;
    gap: 0.25rem;
    font-weight: 500;
}

.gradient-purple .stat-trend { color: #8b5cf6; }
.gradient-blue .stat-trend { color: #3b82f6; }
.gradient-green .stat-trend { color: #10b981; }
.gradient-orange .stat-trend { color: #f59e0b; }

/* Dashboard Grid */
.dashboard-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
    gap: 1.5rem;
}

.dashboard-card {
    background: var(--dark-card);
    border-radius: 16px;
    border: 1px solid var(--dark-border);
    overflow: hidden;
}

.dashboard-card.full-width {
    grid-column: 1 / -1;
}

.card-header {
    padding: 1.5rem;
    border-bottom: 1px solid var(--dark-border);
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.card-header h3 {
    font-size: 1.25rem;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.card-body {
    padding: 1.5rem;
}

/* Activity List */
.activity-list {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.activity-item {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1rem;
    background: rgba(255, 255, 255, 0.03);
    border-radius: 12px;
    border: 1px solid var(--dark-border);
    transition: var(--transition);
}

.activity-item:hover {
    background: rgba(99, 102, 241, 0.1);
    border-color: var(--primary);
}

.activity-icon {
    width: 45px;
    height: 45px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
}

.activity-info {
    flex: 1;
}

.activity-info h4 {
    font-size: 0.95rem;
    margin-bottom: 0.25rem;
    font-weight: 500;
}

.activity-info p {
    font-size: 0.85rem;
    color: var(--text-secondary);
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.status-badge {
    padding: 0.2rem 0.6rem;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 600;
    display: inline-block;
}

.status-badge.published {
    background: rgba(16, 185, 129, 0.2);
    color: #10b981;
}

.status-badge.draft {
    background: rgba(148, 163, 184, 0.2);
    color: #94a3b8;
}

.activity-actions {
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
    background: rgba(255, 255, 255, 0.05);
    color: var(--text-secondary);
    border: 1px solid var(--dark-border);
}

.action-btn:hover {
    background: var(--primary);
    color: white;
    border-color: var(--primary);
    transform: translateY(-2px);
}

/* Trending List */
.trending-list {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.trending-item {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1rem;
    background: rgba(255, 255, 255, 0.03);
    border-radius: 12px;
}

.trending-rank {
    position: relative;
}

.rank-badge {
    width: 32px;
    height: 32px;
    background: linear-gradient(135deg, var(--primary), var(--primary-dark));
    color: white;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 0.9rem;
}

.trending-info {
    flex: 1;
}

.trending-info h4 {
    font-size: 0.95rem;
    margin-bottom: 0.25rem;
    font-weight: 500;
}

.trending-info p {
    font-size: 0.85rem;
    color: var(--text-secondary);
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.trending-stats {
    font-size: 0.9rem;
    color: var(--text-secondary);
    display: flex;
    align-items: center;
    gap: 0.25rem;
}

.views-count {
    display: flex;
    align-items: center;
    gap: 0.25rem;
}

/* Comments List */
.comments-list {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.comment-item {
    display: flex;
    gap: 1rem;
    padding: 1rem;
    background: rgba(255, 255, 255, 0.03);
    border-radius: 12px;
}

.comment-avatar {
    width: 40px;
    height: 40px;
    background: linear-gradient(135deg, var(--primary), var(--primary-dark));
    color: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 600;
    flex-shrink: 0;
}

.comment-content {
    flex: 1;
}

.comment-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 0.5rem;
}

.comment-header strong {
    font-size: 0.95rem;
}

.comment-time {
    font-size: 0.8rem;
    color: var(--text-secondary);
}

.comment-text {
    font-size: 0.9rem;
    color: var(--text-secondary);
    margin-bottom: 0.5rem;
    line-height: 1.5;
}

.comment-meta {
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 0.8rem;
}

.post-title {
    color: var(--text-secondary);
    max-width: 150px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

/* Quick Actions Grid */
.quick-actions-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 1rem;
}

.quick-action {
    text-decoration: none;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 0.75rem;
    padding: 1.5rem 1rem;
    background: rgba(255, 255, 255, 0.03);
    border-radius: 12px;
    border: 1px solid var(--dark-border);
    transition: var(--transition);
}

.quick-action:hover {
    background: rgba(99, 102, 241, 0.1);
    border-color: var(--primary);
    transform: translateY(-5px);
}

.action-icon {
    width: 60px;
    height: 60px;
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.75rem;
}

.quick-action span {
    font-weight: 500;
    font-size: 0.95rem;
}

/* Chart Filters */
.chart-filter {
    background: var(--dark-bg);
    color: var(--text-primary);
    border: 1px solid var(--dark-border);
    padding: 0.5rem 1rem;
    border-radius: 8px;
    font-size: 0.9rem;
    cursor: pointer;
}

.chart-filter:focus {
    outline: none;
    border-color: var(--primary);
}

.view-all {
    color: var(--primary);
    text-decoration: none;
    font-size: 0.9rem;
    font-weight: 500;
    transition: var(--transition);
}

.view-all:hover {
    text-decoration: underline;
}

/* Responsive Design */
@media (max-width: 1200px) {
    .dashboard-grid {
        grid-template-columns: 1fr;
    }
    
    .dashboard-card.full-width {
        grid-column: auto;
    }
}

@media (max-width: 768px) {
    .welcome-banner {
        flex-direction: column;
        text-align: center;
        gap: 1.5rem;
        padding: 2rem;
    }
    
    .welcome-actions {
        flex-direction: column;
        width: 100%;
    }
    
    .btn-primary, .btn-secondary {
        width: 100%;
        justify-content: center;
    }
    
    .stats-grid {
        grid-template-columns: 1fr;
    }
    
    .quick-actions-grid {
        grid-template-columns: 1fr;
    }
}
</style>