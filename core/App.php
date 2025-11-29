<?php
namespace Core;

class App {
    protected $controller = 'HomeController';
    protected $method = 'index';
    protected $params = [];

    public function __construct() {
        $url = $this->parseUrl();

        if (!empty($url[0])) {
            $ctrlName = ucfirst($url[0]) . 'Controller';
            if (file_exists(APP_PATH . "/controllers/$ctrlName.php")) {
                $this->controller = $ctrlName;
                unset($url[0]);
            }
        }

        require_once APP_PATH . "/controllers/{$this->controller}.php";
        $ctrlClass = "\\App\\Controllers\\{$this->controller}";
        $this->controller = new $ctrlClass;

        if (!empty($url[1]) && method_exists($this->controller, $url[1])) {
            $this->method = $url[1];
            unset($url[1]);
        }

        $this->params = $url ? array_values($url) : [];
        call_user_func_array([$this->controller, $this->method], $this->params);
    }

    protected function parseUrl() {
        // Usar parámetro 'page' para URLs limpias
        if (isset($_GET['page'])) {
            $url = rtrim($_GET['page'], '/');
            $url = filter_var($url, FILTER_SANITIZE_URL);
            return explode('/', $url);
        }
        
        return [];
    }
}
