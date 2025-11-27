<?php
class App {
    protected $controller = 'HomeController';
    protected $method = 'index';
    protected $params = [];

    public function __construct() {
        $url = $this->parseURL();

        // Normalisasi huruf kecil
        $controllerName = isset($url[0]) ? strtolower($url[0]) : 'home';
        $controllerFile = __DIR__ . '/../controllers/' . ucfirst($controllerName) . 'Controller.php';

        // Cek controller
        if (file_exists($controllerFile)) {
            $this->controller = ucfirst($controllerName) . 'Controller';
            unset($url[0]);
        }

        require_once __DIR__ . '/../controllers/' . $this->controller . '.php';
        $this->controller = new $this->controller;

        // Method
        if (isset($url[1])) {
            $methodName = strtolower($url[1]);
            // cari method secara case-insensitive
            foreach (get_class_methods($this->controller) as $method) {
                if (strtolower($method) === $methodName) {
                    $this->method = $method;
                    break;
                }
            }
            unset($url[1]);
        }

        // Params
        $this->params = $url ? array_values($url) : [];

        // Jalankan Controller & Method
        call_user_func_array([$this->controller, $this->method], $this->params);
    }

    private function parseURL() {
        if (isset($_GET['url'])) {
            $url = rtrim($_GET['url'], '/');
            $url = filter_var($url, FILTER_SANITIZE_URL);
            return explode('/', $url);
        }
        return [];
    }
}
