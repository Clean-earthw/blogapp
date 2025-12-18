<?php
namespace App\Core;

class Router
{
    private $routes = [];
    
    public function add($route, $controller, $method)
    {
        $this->routes[$route] = ['controller' => $controller, 'method' => $method];
    }
    
    public function dispatch()
    {
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $uri = rtrim($uri, '/');
        
        // Default route
        if ($uri === '') {
            $uri = '/';
        }
        
        // Check for static routes first
        if (isset($this->routes[$uri])) {
            $this->callController($this->routes[$uri]);
            return;
        }
        
        // Check for dynamic routes (like /post/{slug})
        foreach ($this->routes as $route => $config) {
            if (strpos($route, '{') !== false) {
                $pattern = preg_replace('/\{[^}]+\}/', '([^/]+)', $route);
                $pattern = str_replace('/', '\/', $pattern);
                
                if (preg_match('/^' . $pattern . '$/', $uri, $matches)) {
                    array_shift($matches); // Remove full match
                    $this->callController($config, $matches);
                    return;
                }
            }
        }
        
        // 404 Not Found
        http_response_code(404);
        echo "Page not found";
    }
    
    private function callController($config, $params = [])
    {
        $controllerName = "App\\Controllers\\" . $config['controller'];
        $method = $config['method'];
        
        if (class_exists($controllerName)) {
            $controller = new $controllerName();
            
            if (method_exists($controller, $method)) {
                call_user_func_array([$controller, $method], $params);
                return;
            }
        }
        
        http_response_code(404);
        echo "Controller or method not found";
    }
}