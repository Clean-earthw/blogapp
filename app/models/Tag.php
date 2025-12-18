<?php
namespace App\Models;

use App\Core\Database;

class Tag
{
    private $db;
    
    public function __construct()
    {
        $this->db = Database::getInstance();
    }
    
    public function getAll()
    {
        $sql = "SELECT t.*, COUNT(pt.post_id) as post_count 
                FROM tags t 
                LEFT JOIN post_tags pt ON t.id = pt.tag_id 
                GROUP BY t.id 
                ORDER BY post_count DESC";
        return $this->db->fetchAll($sql);
    }
    
    public function create($name)
    {
        $slug = $this->generateSlug($name);
        $sql = "INSERT INTO tags (name, slug) VALUES (?, ?)";
        return $this->db->query($sql, [$name, $slug]);
    }
    
    public function getByPost($postId)
    {
        $sql = "SELECT t.* FROM tags t 
                JOIN post_tags pt ON t.id = pt.tag_id 
                WHERE pt.post_id = ?";
        return $this->db->fetchAll($sql, [$postId]);
    }
    
    public function addToPost($postId, $tagId)
    {
        $sql = "INSERT IGNORE INTO post_tags (post_id, tag_id) VALUES (?, ?)";
        return $this->db->query($sql, [$postId, $tagId]);
    }
    
    private function generateSlug($name)
    {
        $slug = strtolower(trim($name));
        $slug = preg_replace('/[^a-z0-9-]+/', '-', $slug);
        $slug = preg_replace('/-+/', '-', $slug);
        return trim($slug, '-');
    }
}