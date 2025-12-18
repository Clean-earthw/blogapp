<?php
namespace App\Core;

class Upload
{
    private $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg', 'bmp'];
    private $maxSize = 5 * 1024 * 1024; // 5MB
    private $uploadPath = '/uploads/';
    
    public function __construct()
    {
        $this->uploadPath = $_SERVER['DOCUMENT_ROOT'] . '/denisblog/public/uploads/';
        
        // Create upload directory if it doesn't exist
        if (!is_dir($this->uploadPath)) {
            mkdir($this->uploadPath, 0755, true);
        }
    }
    
    public function handleImageUpload($file, $userId)
    {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            throw new \Exception('Upload error: ' . $file['error']);
        }
        
        // Validate file type
        $fileExtension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($fileExtension, $this->allowedExtensions)) {
            throw new \Exception('File type not allowed. Allowed: ' . implode(', ', $this->allowedExtensions));
        }
        
        // Validate file size
        if ($file['size'] > $this->maxSize) {
            throw new \Exception('File too large. Maximum size: ' . ($this->maxSize / 1024 / 1024) . 'MB');
        }
        
        // Generate unique filename
        $uniqueName = uniqid() . '_' . time() . '.' . $fileExtension;
        $destination = $this->uploadPath . $uniqueName;
        
        // Move uploaded file
        if (!move_uploaded_file($file['tmp_name'], $destination)) {
            throw new \Exception('Failed to move uploaded file');
        }
        
        // Create thumbnail for images
        if (in_array($fileExtension, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
            $this->createThumbnail($destination, 300, 200);
        }
        
        return [
            'filename' => $uniqueName,
            'original_name' => $file['name'],
            'mime_type' => mime_content_type($destination),
            'size' => $file['size'],
            'path' => '/denisblog/public/uploads/' . $uniqueName,
            'uploaded_by' => $userId
        ];
    }
    
    private function createThumbnail($sourcePath, $width, $height)
    {
        $info = getimagesize($sourcePath);
        $mime = $info['mime'];
        
        switch ($mime) {
            case 'image/jpeg':
                $image = imagecreatefromjpeg($sourcePath);
                break;
            case 'image/png':
                $image = imagecreatefrompng($sourcePath);
                break;
            case 'image/gif':
                $image = imagecreatefromgif($sourcePath);
                break;
            case 'image/webp':
                $image = imagecreatefromwebp($sourcePath);
                break;
            default:
                return false;
        }
        
        $thumb = imagecreatetruecolor($width, $height);
        
        // Preserve transparency for PNG and GIF
        if ($mime === 'image/png' || $mime === 'image/gif') {
            imagecolortransparent($thumb, imagecolorallocatealpha($thumb, 0, 0, 0, 127));
            imagealphablending($thumb, false);
            imagesavealpha($thumb, true);
        }
        
        // Get original dimensions
        $srcWidth = imagesx($image);
        $srcHeight = imagesy($image);
        
        // Calculate aspect ratio
        $srcRatio = $srcWidth / $srcHeight;
        $dstRatio = $width / $height;
        
        if ($dstRatio > $srcRatio) {
            $newHeight = $height;
                $newWidth = $height * $srcRatio;
            } else {
                $newWidth = $width;
                $newHeight = $width / $srcRatio;
            }
        
        $xOffset = ($width - $newWidth) / 2;
        $yOffset = ($height - $newHeight) / 2;
        
        // Resize and crop
        imagecopyresampled($thumb, $image, $xOffset, $yOffset, 0, 0, $newWidth, $newHeight, $srcWidth, $srcHeight);
        
        // Save thumbnail
        $thumbPath = dirname($sourcePath) . '/thumbs/' . basename($sourcePath);
        $thumbDir = dirname($thumbPath);
        
        if (!is_dir($thumbDir)) {
            mkdir($thumbDir, 0755, true);
        }
        
        switch ($mime) {
            case 'image/jpeg':
                imagejpeg($thumb, $thumbPath, 85);
                break;
            case 'image/png':
                imagepng($thumb, $thumbPath, 8);
                break;
            case 'image/gif':
                imagegif($thumb, $thumbPath);
                break;
            case 'image/webp':
                imagewebp($thumb, $thumbPath, 85);
                break;
        }
        
        imagedestroy($image);
        imagedestroy($thumb);
        
        return true;
    }
    
    public function getUploadedFiles()
    {
        $files = [];
        $uploadDir = scandir($this->uploadPath);
        
        foreach ($uploadDir as $file) {
            if ($file !== '.' && $file !== '..') {
                $filePath = $this->uploadPath . $file;
                if (is_file($filePath)) {
                    $files[] = [
                        'name' => $file,
                        'path' => '/denisblog/public/uploads/' . $file,
                        'size' => filesize($filePath),
                        'type' => mime_content_type($filePath)
                    ];
                }
            }
        }
        
        return $files;
    }
}