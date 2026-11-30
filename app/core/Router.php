<?php
namespace App\Core;

class Router
{
    private $routes = [];
    private $basePath = '';
    /** @var callable|null */
    private $notFound = null;

    public function setBasePath($path)
    {
        $this->basePath = rtrim(str_replace('\\', '/', (string) $path), '/');
    }

    public function add($method, $pattern, $handler)
    {
        $this->routes[] = [
            'method' => strtoupper($method),
            'pattern' => $pattern,
            'handler' => $handler,
        ];
        return $this;
    }

    public function get($pattern, $handler)
    {
        return $this->add('GET', $pattern, $handler);
    }

    public function post($pattern, $handler)
    {
        return $this->add('POST', $pattern, $handler);
    }

    public function notFound($handler)
    {
        $this->notFound = $handler;
    }

    public function dispatch($method, $uri)
    {
        $path = parse_url($uri, PHP_URL_PATH);
        if ($path === null || $path === false) {
            $path = '/';
        }
        $path = str_replace('\\', '/', $path);

        // Strip base path (subfolder)
        if ($this->basePath !== '' && strpos($path, $this->basePath) === 0) {
            $path = substr($path, strlen($this->basePath));
            if ($path === '' || $path === false) {
                $path = '/';
            }
        }

        // Strip index.php remnants from rewrite failures
        $path = preg_replace('#/index\.php(/|$)#', '/', $path);
        $path = preg_replace('#^/index\.php$#', '/', $path);

        // Normalize
        $path = '/' . trim($path, '/');
        if ($path !== '/') {
            $path = rtrim($path, '/');
        }

        foreach ($this->routes as $route) {
            if ($route['method'] !== strtoupper($method)) {
                continue;
            }
            $segments = preg_split('#\{([^}]+)\}#', $route['pattern'], -1, PREG_SPLIT_DELIM_CAPTURE);
            $regex = '#^';
            foreach ($segments as $i => $seg) {
                $regex .= ($i % 2 === 0) ? preg_quote($seg, '#') : '([^/]+)';
            }
            $regex .= '$#';
            if (preg_match($regex, $path, $matches)) {
                array_shift($matches);
                call_user_func_array($route['handler'], $matches);
                return;
            }
        }

        if (is_callable($this->notFound)) {
            call_user_func($this->notFound, $path, $uri, $this->basePath);
            return;
        }
        http_response_code(404);
        echo '404 Not Found';
    }
}
