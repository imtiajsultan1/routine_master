<?php

declare(strict_types=1);

class BaseController
{
    protected function render(string $view, array $data = [], ?string $layout = null): void
    {
        $viewPath = __DIR__ . '/../views/' . $view . '.php';
        if (!file_exists($viewPath)) {
            http_response_code(404);
            echo 'View not found.';
            return;
        }
        extract($data, EXTR_SKIP);
        ob_start();
        include $viewPath;
        $content = ob_get_clean();

        if ($layout) {
            $layoutPath = __DIR__ . '/../views/' . $layout . '.php';
            if (!file_exists($layoutPath)) {
                http_response_code(500);
                echo 'Layout not found.';
                return;
            }
            include $layoutPath;
            return;
        }

        echo $content;
    }
}

