<?php

class Router {
    private $routes = [];

    public function get($pattern, $callback)  { $this->add('GET',  $pattern, $callback); }
    public function post($pattern, $callback) { $this->add('POST', $pattern, $callback); }
    public function put($pattern, $callback)  { $this->add('PUT',  $pattern, $callback); }
    public function delete($pattern, $callback){ $this->add('DELETE',$pattern,$callback); }

    private function add($method, $pattern, $callback) {
        $pattern = '/^' . str_replace(['/', '{', '}'], ['\/','(?P<','>\d+)'], $pattern) . '$/';
        $this->routes[] = compact('method', 'pattern', 'callback');
    }

    public function dispatch() {
        $method = $_SERVER['REQUEST_METHOD'];
        $requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

        $base = rtrim(BASE_URL, '/');
        if ($base && $base !== '/' && strpos($requestUri, $base) === 0) {
            $requestUri = substr($requestUri, strlen($base));
        }
        if ($requestUri === '' || $requestUri[0] !== '/') $requestUri = '/' . $requestUri;

        foreach ($this->routes as $route) {
            if ($method !== $route['method']) continue;
            if (preg_match($route['pattern'], $requestUri, $params)) {
                $params = array_filter($params, 'is_string', ARRAY_FILTER_USE_KEY);
                return $this->invoke($route['callback'], $params);
            }
        }
        http_response_code(404);
        echo "404 - Not Found ($method $requestUri)";
    }

    private function invoke($callback, $params) {
        if (is_string($callback)) {
            [$controller, $method] = explode('@', $callback);
            require_once APP_PATH . "/controllers/{$controller}.php";
            $obj = new $controller;
            return call_user_func_array([$obj, $method], $params);
        }
        return call_user_func_array($callback, $params);
    }
}
