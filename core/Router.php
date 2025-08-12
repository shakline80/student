<?php
/**
 * Router Class
 * 
 * Handles URL routing and dispatches requests to appropriate controllers.
 */

class Router {
    private $routes = [];
    private $params = [];

    /**
     * Add a route to the router
     */
    public function addRoute($method, $path, $handler) {
        $this->routes[] = [
            "method" => $method,
            "path" => $path,
            "handler" => $handler
        ];
    }

    /**
     * Match the current request to a route
     */
    private function matchRoute($method, $uri) {
        foreach ($this->routes as $route) {
            if ($route["method"] !== $method) {
                continue;
            }

            $pattern = $this->convertPathToRegex($route["path"]);
            if (preg_match($pattern, $uri, $matches)) {
                $this->params = array_slice($matches, 1);
                return $route["handler"];
            }
        }
        return false;
    }

    /**
     * Convert route path to regex pattern
     */
    private function convertPathToRegex($path) {
        return "#^" . preg_replace("#\{([a-zA-Z0-9]+)\}#", "([^/]+)", $path) . "$#";
    }

    /**
     * Dispatch the request to the appropriate controller
     */
    public function dispatch() {
        $method = $_SERVER["REQUEST_METHOD"];
        $uri = parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH);
        
        // Remove base path if exists
        $basePath = dirname($_SERVER["SCRIPT_NAME"]);
        if ($basePath !== "/") {
            $uri = substr($uri, strlen($basePath));
        }
        
        if (empty($uri)) {
            $uri = "/";
        }

        $handler = $this->matchRoute($method, $uri);
        
        if ($handler === false) {
            $this->handle404();
            return;
        }

        list($controllerName, $methodName) = explode("@", $handler);
        $controllerFile = "../controllers/{$controllerName}.php";
        
        if (!file_exists($controllerFile)) {
            $this->handle404();
            return;
        }

        require_once $controllerFile;
        $controller = new $controllerName();
        
        if (!method_exists($controller, $methodName)) {
            $this->handle404();
            return;
        }

        call_user_func_array([$controller, $methodName], $this->params);
    }

    /**
     * Handle 404 errors
     */
    private function handle404() {
        http_response_code(404);
        echo "<h1>404 - Page Not Found</h1>";
        echo "<p>The requested page could not be found.</p>";
    }
}
