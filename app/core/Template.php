<?php
namespace App\Core;

class Template
{
    private $templateDir;
    private $cacheDir;
    private $vars = [];
    
    public function __construct($templateDir = null, $cacheDir = null)
    {
        $this->templateDir = $templateDir ?: dirname(__DIR__, 2) . '/app/views/';
        $this->cacheDir = $cacheDir ?: dirname(__DIR__, 2) . '/storage/cache/';
        
        // Create cache directory if it doesn't exist
        if (!is_dir($this->cacheDir)) {
            mkdir($this->cacheDir, 0755, true);
        }
    }
    
    /**
     * Assign a variable to the template
     */
    public function assign($key, $value = null)
    {
        if (is_array($key)) {
            $this->vars = array_merge($this->vars, $key);
        } else {
            $this->vars[$key] = $value;
        }
    }
    
    /**
     * Render a template file
     */
    public function render($template, $data = [])
    {
        // Merge additional data
        $allData = array_merge($this->vars, $data);
        
        // Extract variables for the template
        extract($allData);
        
        // Start output buffering
        ob_start();
        
        // Include the template file
        $templatePath = $this->templateDir . $template;
        if (file_exists($templatePath)) {
            include $templatePath;
        } else {
            throw new \Exception("Template not found: " . $templatePath);
        }
        
        // Get the content and clean buffer
        $content = ob_get_clean();
        
        return $content;
    }
    
    /**
     * Render with layout
     */
    public function renderWithLayout($template, $layout = 'layouts/main', $data = [])
    {
        // Get the main content
        $content = $this->render($template, $data);
        
        // Add content to data for layout
        $layoutData = array_merge($data, ['content' => $content]);
        
        // Render the layout with content
        return $this->render($layout . '.php', $layoutData);
    }
    
    /**
     * Include a partial template
     */
    public function partial($partial, $data = [])
    {
        $partialPath = 'partials/' . $partial . '.php';
        return $this->render($partialPath, $data);
    }
    
    /**
     * Escape output for security
     */
    public function e($string)
    {
        return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
    }
    
    /**
     * Template helper: Display date in a nice format
     */
    public function formatDate($date, $format = 'F j, Y')
    {
        $dateTime = new \DateTime($date);
        return $dateTime->format($format);
    }
    
    /**
     * Template helper: Get excerpt from content
     */
    public function excerpt($content, $length = 150)
    {
        $content = strip_tags($content);
        if (strlen($content) > $length) {
            $content = substr($content, 0, $length) . '...';
        }
        return $content;
    }

    public function getCategoryColor($category)
{
    $colors = [
        'lifestyle' => '#6c5ce7',
        'health' => '#00b894',
        'nature' => '#00cec9',
        'coding' => '#0984e3',
        'games' => '#a29bfe',
        'travel' => '#fd79a8'
    ];
    
    return $colors[$category] ?? '#636e72';
}

public function getCategoryIcon($category)
{
    $icons = [
        'lifestyle' => '🌿',
        'health' => '💊',
        'nature' => '🌱',
        'coding' => '💻',
        'games' => '🎮',
        'travel' => '✈️'
    ];
    
    return $icons[$category] ?? '📝';
}
}