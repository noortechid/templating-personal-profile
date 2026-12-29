<?php

namespace App\Core;

class Controller
{
    protected function view(
        string $view,
        array $data = [],
        ?string $layout = 'app'
    ): void {
        $viewPath = dirname(__DIR__)
            . '/Views/'
            . $view
            . '.php';

        if (!is_file($viewPath)) {
            throw new \RuntimeException(
                "View not found: {$view}"
            );
        }

        extract($data, EXTR_SKIP);

        ob_start();

        require $viewPath;

        $content = ob_get_clean();

        if ($layout === null) {
            echo $content;
            return;
        }

        $layoutPath = dirname(__DIR__)
            . '/Views/layouts/'
            . $layout
            . '.php';

        if (!is_file($layoutPath)) {
            throw new \RuntimeException(
                "Layout not found: {$layout}"
            );
        }

        require $layoutPath;
    }
}
