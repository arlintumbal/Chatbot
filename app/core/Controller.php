<?php
class Controller {

    // VIEW UNTUK HALAMAN BIASA (WEB)
    protected function view($view, $data = [], $return = false) {

        if ($return) {
            // MODE RETURN HTML (untuk DOMPDF)
            ob_start();
            extract($data);
            require __DIR__ . '/../view/' . $view . '.php';
            return ob_get_clean();
        }

        // MODE NORMAL (untuk halaman web)
        extract($data);
        require __DIR__ . '/../view/template/header.php';
        require __DIR__ . '/../view/' . $view . '.php';
        require __DIR__ . '/../view/template/footer.php';
    }

    // VIEW TANPA HEADER / FOOTER
    protected function rawView($view, $data = [], $return = false) {

        if ($return) {
            ob_start();
            extract($data);
            require __DIR__ . '/../view/' . $view . '.php';
            return ob_get_clean();
        }

        extract($data);
        require __DIR__ . '/../view/' . $view . '.php';
    }

    protected function model($model) {
        require_once __DIR__ . '/../model/' . $model . '.php';
        return new $model();
    }

    protected function redirect($path) {
        header('Location: ' . BASE_URL . '/' . ltrim($path, '/'));
        exit();
    }
}
