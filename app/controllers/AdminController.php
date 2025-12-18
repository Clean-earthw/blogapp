<?php
namespace App\Controllers;

use App\Core\Template;
use App\Core\Auth;
use App\Models\Post;

class AdminController
{
    private $template;
    private $auth;
    private $postModel;
    
    public function __construct()
    {
        $this->template = new Template();
        $this->auth = new Auth();
        $this->postModel = new Post();
    }
    
    public function login()
    {
        if ($this->auth->isLoggedIn() && $this->auth->isAdmin()) {
            header('Location: /denisblog/public/admin/dashboard');
            exit;
        }
        
        $error = null;
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim($_POST['username'] ?? '');
            $password = trim($_POST['password'] ?? '');
            
            if (empty($username) || empty($password)) {
                $error = "Please enter both username and password";
            } elseif ($this->auth->login($username, $password)) {
                if ($this->auth->isAdmin()) {
                    header('Location: /denisblog/public/admin/dashboard');
                    exit;
                } else {
                    $error = "Access denied. Admin privileges required.";
                    $this->auth->logout();
                }
            } else {
                $error = "Invalid username or password";
            }
        }
        
        $data = [
            'title' => 'Admin Login',
            'error' => $error
        ];
        
        echo $this->template->render('admin/login.php', $data);
    }
    
    public function logout()
    {
        $this->auth->logout();
        header('Location: /denisblog/public/');
        exit;
    }
    
    public function dashboard()
    {
        $this->auth->requireAdmin();
        
        $user = $this->auth->getUser();
        $posts = $this->postModel->getAll();
        $totalPosts = count($posts);
        $recentPosts = array_slice($posts, 0, 5);
        
        // Get post count by category
        $categories = ['lifestyle', 'health', 'nature', 'coding', 'games', 'travel'];
        $categoryStats = [];
        foreach ($categories as $category) {
            $categoryPosts = $this->postModel->getByCategory($category);
            $categoryStats[$category] = count($categoryPosts);
        }
        
        $data = [
            'title' => 'Admin Dashboard',
            'totalPosts' => $totalPosts,
            'recentPosts' => $recentPosts,
            'categoryStats' => $categoryStats,
            'user' => $user,
            'page' => 'dashboard'
        ];
        
        echo $this->template->renderWithLayout('admin/dashboard.php', 'admin/layout', $data);
    }
    
    public function managePosts()
    {
        $this->auth->requireAdmin();
        
        $posts = $this->postModel->getAll();
        
        $data = [
            'title' => 'Manage Posts',
            'posts' => $posts,
            'user' => $this->auth->getUser(),
            'page' => 'posts'
        ];
        
        echo $this->template->renderWithLayout('admin/posts/index.php', 'admin/layout', $data);
    }
    
    public function createPost()
    {
        $this->auth->requireAdmin();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'title' => $_POST['title'],
                'slug' => $this->generateSlug($_POST['title']),
                'content' => $_POST['content'],
                'category' => $_POST['category'],
                'status' => $_POST['status'] ?? 'draft'
            ];
            
            $this->postModel->create($data);
            header('Location: /denisblog/public/admin/posts');
            exit;
        }
        
        $data = [
            'title' => 'Create New Post',
            'user' => $this->auth->getUser(),
            'categories' => ['lifestyle', 'health', 'nature', 'coding', 'games', 'travel'],
            'page' => 'posts'
        ];
        
        echo $this->template->renderWithLayout('admin/posts/create.php', 'admin/layout', $data);
    }
    
    private function generateSlug($title)
    {
        $slug = strtolower(trim($title));
        $slug = preg_replace('/[^a-z0-9-]+/', '-', $slug);
        $slug = preg_replace('/-+/', '-', $slug);
        return trim($slug, '-') . '-' . time();
    }
}