<?php
namespace App\Core;

class View
{
    private $viewPath;
    private $data = [];
    private $layout = 'app';
    /** @var array */
    public $config = [];

    public function __construct($viewPath, array $data = [])
    {
        $this->viewPath = $viewPath;
        $this->data = $data;
    }

    public static function make($viewPath, array $data = [])
    {
        return new self($viewPath, $data);
    }

    public function layout($layout)
    {
        $this->layout = $layout;
        return $this;
    }

    public function render()
    {
        if (empty($this->config)) {
            $this->config = require dirname(__DIR__) . '/config/config.php';
        }
        $content = $this->renderPartial($this->viewPath);
        $layoutFile = dirname(__DIR__, 2) . '/app/views/layouts/' . $this->layout . '.php';

        if (file_exists($layoutFile)) {
            extract($this->data, EXTR_SKIP);
            $contentForLayout = $content;
            require $layoutFile;
        } else {
            echo $content;
        }
    }

    private function renderPartial($viewPath)
    {
        $file = dirname(__DIR__, 2) . '/app/views/' . $viewPath . '.php';
        if (!file_exists($file)) {
            return '<div class="p-4 bg-red-100 text-red-700 rounded">View not found: ' . htmlspecialchars($viewPath) . '</div>';
        }
        ob_start();
        extract($this->data, EXTR_SKIP);
        require $file;
        return ob_get_clean();
    }
}
