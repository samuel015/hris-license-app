<?php
class Controller
{
    protected function view($view, $data = [])
    {
        extract($data);
        $viewFile = base_path('views/' . $view . '.php');
        $layoutFile = base_path('views/layouts/main.php');
        if (!file_exists($viewFile)) {
            throw new Exception('View tidak ditemukan: ' . $view);
        }
        include $layoutFile;
    }

    protected function renderPartial($view, $data = [])
    {
        extract($data);
        $viewFile = base_path('views/' . $view . '.php');
        include $viewFile;
    }

    protected function standalone($view, $data = [])
    {
        extract($data);
        $viewFile = base_path('views/' . $view . '.php');
        if (!file_exists($viewFile)) {
            throw new Exception('View tidak ditemukan: ' . $view);
        }
        include $viewFile;
    }

    protected function input($key, $default = null)
    {
        return isset($_POST[$key]) ? trim($_POST[$key]) : (isset($_GET[$key]) ? trim($_GET[$key]) : $default);
    }
}
