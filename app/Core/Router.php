<?php

namespace App\Core;

/**
 * Router Class
 */
class Router
{
    private $routes = [];

    public function get($path, $handler)
    {
        $this->addRoute('GET', $path, $handler);
    }

    public function post($path, $handler)
    {
        $this->addRoute('POST', $path, $handler);
    }

    public function put($path, $handler)
    {
        $this->addRoute('PUT', $path, $handler);
    }

    public function delete($path, $handler)
    {
        $this->addRoute('DELETE', $path, $handler);
    }

    private function addRoute($method, $path, $handler)
    {
        $this->routes[] = [
            'method' => $method,
            'path' => $path,
            'handler' => $handler
        ];
    }

    public function dispatch(Request $request, Container $container)
    {
        $method = $request->getMethod();
        $path = $request->getPath();

        foreach ($this->routes as $route) {
            if ($route['method'] === $method && $this->matchPath($route['path'], $path)) {
                return $this->callHandler($route['handler'], $request, $container);
            }
        }

        // 404 Not Found
        return new Response('Page not found', 404);
    }

    private function matchPath($routePath, $requestPath)
    {
        $routePattern = preg_replace('/\{[^}]+\}/', '([^/]+)', $routePath);
        $routePattern = '#^' . $routePattern . '$#';
        
        return preg_match($routePattern, $requestPath);
    }

    private function callHandler($handler, Request $request, Container $container)
    {
        if (is_string($handler)) {
            list($controller, $method) = explode('@', $handler);
            $controllerClass = "\\App\\Controllers\\{$controller}";
            
            if (class_exists($controllerClass)) {
                $controllerInstance = new $controllerClass($container);
                return $controllerInstance->$method($request);
            }
        }

        return new Response('Handler not found', 500);
    }
}
