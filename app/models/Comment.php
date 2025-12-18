<?php
namespace App\Models;

use App\Core\Database;

class Comment
{
    private $db;
    
    public function __construct()
    {
        $this->db = Database::getInstance();
    }
    
    public function getRecent($limit = 10)
    {
        $sql = "SELECT c.*, p.title as post_title 
                FROM comments c 
                JOIN posts p ON c.post_id = p.id 
                ORDER BY c.created_at DESC 
                LIMIT ?";
        return $this->db->fetchAll($sql, [$limit]);
    }
    
    public function getPendingCount()
    {
        $sql = "SELECT COUNT(*) as count FROM comments WHERE status = 'pending'";
        $result = $this->db->fetchOne($sql);
        return $result['count'] ?? 0;
    }
    
    public function updateStatus($id, $status)
    {
        $sql = "UPDATE comments SET status = ? WHERE id = ?";
        return $this->db->query($sql, [$status, $id]);
    }
}