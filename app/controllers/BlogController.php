<?php
namespace App\Controllers;

use App\Core\Template;
use App\Models\Post;

class BlogController
{
    private $template;
    private $postModel;
    
    public function __construct()
    {
        $this->template = new Template();
        $this->postModel = new Post();
    }
    
    public function home()
    {
        $posts = $this->postModel->getAll();
        
        $data = [
            'title' => 'Welcome to Denis Blog',
            'posts' => $posts,
            'page' => 'home'
        ];
        
        echo $this->template->renderWithLayout('pages/home.php', 'layouts/main', $data);
    }
    
    public function showPost($slug)
    {
        $post = $this->postModel->getBySlug($slug);
        
        if (!$post) {
            $this->notFound();
            return;
        }
        
        $data = [
            'title' => $post['title'] . ' | Denis Blog',
            'post' => $post,
            'page' => 'post'
        ];
        
        echo $this->template->renderWithLayout('pages/post.php', 'layouts/main', $data);
    }
    
    public function category($category)
    {
        $posts = $this->postModel->getByCategory($category);
        
        $data = [
            'title' => ucfirst($category) . ' Posts | Denis Blog',
            'posts' => $posts,
            'category' => $category,
            'page' => 'category'
        ];
        
        echo $this->template->renderWithLayout('pages/category.php', 'layouts/main', $data);
    }
    
    public function about()
    {
        $data = [
            'title' => 'About Denis | Rooted & Wandering',
            'page' => 'about'
        ];
        
        echo $this->template->renderWithLayout('pages/about.php', 'layouts/main', $data);
    }
    
    private function notFound()
    {
        http_response_code(404);
        $data = ['title' => 'Page Not Found'];
        echo $this->template->renderWithLayout('pages/404.php', 'layouts/main', $data);
    }
}