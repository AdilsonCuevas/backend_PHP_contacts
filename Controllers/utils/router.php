<?php

class Router
{
    private $routes = [];

    public function get($path, $handler)
    {
        $this->addRoute("GET", $path, $handler);
    }

    public function post($path, $handler)
    {
        $this->addRoute("POST", $path, $handler);
    }

    public function put($path, $handler)
    {
        $this->addRoute("PUT", $path, $handler);
    }

    public function delete($path, $handler)
    {
        $this->addRoute("DELETE", $path, $handler);
    }

    private function addRoute($method, $path, $handler)
    {
        $this->routes[] = compact('method', 'path', 'handler');
    }

    public function run()
    {
        $requestMethod = $_SERVER['REQUEST_METHOD'];
        $requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

        foreach ($this->routes as $route) {
            $pattern = preg_replace('/\{(\w+)\}/', '([^\/]+)', $route['path']);
            $pattern = "#^" . $pattern . "$#";

            if ($route['method'] === $requestMethod && preg_match($pattern, $requestUri, $matches)) {
                array_shift($matches);

                $handler = $route['handler'];
                if (is_array($handler)) {
                    $controller = new $handler[0]();
                    call_user_func_array([$controller, $handler[1]], $matches);
                } else {
                    call_user_func_array($handler, $matches);
                }
                return;
            }
        }

        header("HTTP/1.0 404 Not Found session");
        echo "404 Not Found";
    }
}
