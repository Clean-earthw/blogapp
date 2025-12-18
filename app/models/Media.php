<?php
namespace App\Models;

use App\Core\Database;

class Media
{
    private $db;
    
    public function __construct()
    {
        $this->db = Database::getInstance();
    }
    
    public function getAll($limit = 50, $offset = 0)
    {
        $sql = "SELECT * FROM media ORDER BY created_at DESC LIMIT ? OFFSET ?";
        return $this->db->fetchAll($sql, [$limit, $offset]);
    }
    
    public function getById($id)
    {
        $sql = "SELECT * FROM media WHERE id = ?";
        return $this->db->fetchOne($sql, [$id]);
    }
    
    public function upload($data)
    {
        $sql = "INSERT INTO media (filename, original_name, mime_type, size, path, alt_text, uploaded_by) 
                VALUES (?, ?, ?, ?, ?, ?, ?)";
        return $this->db->query($sql, [
            $data['filename'],
            $data['original_name'],
            $data['mime_type'],
            $data['size'],
            $data['path'],
            $data['alt_text'] ?? '',
            $data['uploaded_by']
        ]);
    }
    
    public function delete($id)
    {
        // First get file info
        $media = $this->getById($id);
        if (!$media) return false;
        
        // Delete from database
        $sql = "DELETE FROM media WHERE id = ?";
        $this->db->query($sql, [$id]);
        
        // Delete actual file
        $filePath = __DIR__ . '/../../public' . $media['path'];
        if (file_exists($filePath)) {
            unlink($filePath);
        }
        
        return true;
    }
    
    public function getByType($type)
    {
        $sql = "SELECT * FROM media WHERE mime_type LIKE ? ORDER BY created_at DESC";
        return $this->db->fetchAll($sql, ["%$type%"]);
    }
    
    public function getTotalCount()
    {
        $sql = "SELECT COUNT(*) as count FROM media";
        $result = $this->db->fetchOne($sql);
        return $result['count'] ?? 0;
    }
}