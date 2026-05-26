<?php

declare(strict_types=1);

namespace App\Helpers;

use RuntimeException;

final class View
{
    public static function render(string $view, array $data = [], string $layout = 'app'): void
    {
        $viewFile = APP_PATH . '/views/' . str_replace('.', '/', $view) . '.php';

        if (!is_file($viewFile)) {
            throw new RuntimeException(sprintf('View "%s" nao encontrada.', $view));
        }

        extract($data, EXTR_SKIP);

        ob_start();
        require $viewFile;
        $content = (string) ob_get_clean();

        $layoutFile = APP_PATH . '/views/layouts/' . $layout . '.php';

        if (!is_file($layoutFile)) {
            throw new RuntimeException(sprintf('Layout "%s" nao encontrado.', $layout));
        }

        require $layoutFile;
        Session::clearOld();
    }
}
