<?php
namespace App\Models;

use App\Core\Database;

class Post
{
    private $db;
    
    public function __construct()
    {
        $this->db = Database::getInstance();
    }
    
    public function getAll($status = null)
    {
        $sql = "SELECT p.*, u.username as author_name 
                FROM posts p 
                LEFT JOIN users u ON p.author_id = u.id";
        
        if ($status) {
            $sql .= " WHERE p.status = ?";
            return $this->db->fetchAll($sql . " ORDER BY p.created_at DESC", [$status]);
        }
        
        return $this->db->fetchAll($sql . " ORDER BY p.created_at DESC");
    }
    
    public function getPublished()
    {
        return $this->getAll('published');
    }
    
    public function getDrafts()
    {
        return $this->getAll('draft');
    }
    
    public function getBySlug($slug)
    {
        $sql = "SELECT p.*, u.username as author_name 
                FROM posts p 
                LEFT JOIN users u ON p.author_id = u.id 
                WHERE p.slug = ?";
        return $this->db->fetchOne($sql, [$slug]);
    }
    
    public function getById($id)
    {
        $sql = "SELECT p.*, u.username as author_name 
                FROM posts p 
                LEFT JOIN users u ON p.author_id = u.id 
                WHERE p.id = ?";
        return $this->db->fetchOne($sql, [$id]);
    }
    
    public function getByCategory($category)
    {
        $sql = "SELECT p.*, u.username as author_name 
                FROM posts p 
                LEFT JOIN users u ON p.author_id = u.id 
                WHERE p.category = ? AND p.status = 'published' 
                ORDER BY p.created_at DESC";
        return $this->db->fetchAll($sql, [$category]);
    }
    
    public function create($data)
    {
        $sql = "INSERT INTO posts (title, slug, content, excerpt, category, featured_image, 
                status, author_id, published_at) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $publishedAt = ($data['status'] === 'published') ? date('Y-m-d H:i:s') : null;
        
        return $this->db->query($sql, [
            $data['title'],
            $data['slug'],
            $data['content'],
            $data['excerpt'] ?? '',
            $data['category'],
            $data['featured_image'] ?? null,
            $data['status'] ?? 'draft',
            $data['author_id'] ?? 1,
            $publishedAt
        ]);
    }
    
    public function update($id, $data)
    {
        $sql = "UPDATE posts SET 
                title = ?, 
                slug = ?, 
                content = ?, 
                excerpt = ?, 
                category = ?, 
                featured_image = ?, 
                status = ?, 
                updated_by = ?,
                published_at = CASE 
                    WHEN ? = 'published' AND published_at IS NULL THEN CURRENT_TIMESTAMP
                    WHEN ? = 'draft' THEN NULL
                    ELSE published_at
                END
                WHERE id = ?";
        
        return $this->db->query($sql, [
            $data['title'],
            $data['slug'],
            $data['content'],
            $data['excerpt'] ?? '',
            $data['category'],
            $data['featured_image'] ?? null,
            $data['status'] ?? 'draft',
            $data['updated_by'] ?? null,
            $data['status'] ?? 'draft',
            $data['status'] ?? 'draft',
            $id
        ]);
    }
    
    public function delete($id)
    {
        $sql = "DELETE FROM posts WHERE id = ?";
        return $this->db->query($sql, [$id]);
    }
    
    public function incrementViews($id)
    {
        $sql = "UPDATE posts SET views = views + 1 WHERE id = ?";
        return $this->db->query($sql, [$id]);
    }
    
    public function getStats()
    {
        $stats = [];
        
        // Total posts
        $sql = "SELECT COUNT(*) as count FROM posts";
        $result = $this->db->fetchOne($sql);
        $stats['total'] = $result['count'] ?? 0;
        
        // Published posts
        $sql = "SELECT COUNT(*) as count FROM posts WHERE status = 'published'";
        $result = $this->db->fetchOne($sql);
        $stats['published'] = $result['count'] ?? 0;
        
        // Drafts
        $sql = "SELECT COUNT(*) as count FROM posts WHERE status = 'draft'";
        $result = $this->db->fetchOne($sql);
        $stats['drafts'] = $result['count'] ?? 0;
        
        // Total views
        $sql = "SELECT SUM(views) as total FROM posts";
        $result = $this->db->fetchOne($sql);
        $stats['total_views'] = $result['total'] ?? 0;
        
        // Most viewed post
        $sql = "SELECT title, views FROM posts ORDER BY views DESC LIMIT 1";
        $result = $this->db->fetchOne($sql);
        $stats['most_viewed'] = $result;
        
        return $stats;
    }
    
    public function getTrending($limit = 5)
    {
        $sql = "SELECT id, title, slug, views, category 
                FROM posts 
                WHERE status = 'published' 
                ORDER BY views DESC 
                LIMIT ?";
        return $this->db->fetchAll($sql, [$limit]);
    }
}