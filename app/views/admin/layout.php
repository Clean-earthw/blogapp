<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $this->e($title) ?> | Admin</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, sans-serif;
            background: #0f172a;
            color: #f1f5f9;
        }
        
        .admin-container {
            display: grid;
            grid-template-columns: 250px 1fr;
            min-height: 100vh;
        }
        
        .sidebar {
            background: #1e293b;
            border-right: 1px solid #334155;
            padding: 2rem 0;
        }
        
        .logo {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 0 2rem 2rem;
            color: #f1f5f9;
            text-decoration: none;
            font-size: 1.25rem;
            font-weight: bold;
            border-bottom: 1px solid #334155;
            margin-bottom: 2rem;
        }
        
        .logo:hover {
            color: #6366f1;
        }
        
        .nav {
            padding: 0 1.5rem;
        }
        
        .nav-item {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1rem;
            color: #94a3b8;
            text-decoration: none;
            border-radius: 8px;
            margin-bottom: 0.5rem;
            transition: all 0.3s ease;
        }
        
        .nav-item:hover, .nav-item.active {
            background: rgba(99, 102, 241, 0.1);
            color: #6366f1;
        }
        
        .main-content {
            padding: 2rem;
        }
        
        .header {
            background: #1e293b;
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .header h1 {
            font-size: 1.5rem;
            color: #6366f1;
        }
        
        .logout-btn {
            background: rgba(239, 68, 68, 0.1);
            color: #ef4444;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        
        .logout-btn:hover {
            background: #ef4444;
            color: white;
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <aside class="sidebar">
            <a href="/denisblog/public/admin/dashboard" class="logo">
                🚀 Rooted Admin
            </a>
            
            <nav class="nav">
                <a href="/denisblog/public/admin/dashboard" class="nav-item <?= ($page ?? '') === 'dashboard' ? 'active' : '' ?>">
                    📊 Dashboard
                </a>
                <a href="/denisblog/public/admin/posts" class="nav-item <?= ($page ?? '') === 'posts' ? 'active' : '' ?>">
                    📝 Posts
                </a>
                <a href="/denisblog/public/admin/posts/create" class="nav-item">
                    ✨ Create Post
                </a>
                <a href="/denisblog/public/" target="_blank" class="nav-item">
                    🌐 View Site
                </a>
                <a href="/denisblog/public/admin/logout" class="nav-item">
                    🔓 Logout
                </a>
            </nav>
        </aside>
        
        <main class="main-content">
            <header class="header">
                <h1><?= $this->e($title) ?></h1>
                <a href="/denisblog/public/admin/logout" class="logout-btn">Logout</a>
            </header>
            
            <?= $content ?>
        </main>
    </div>
</body>
</html>