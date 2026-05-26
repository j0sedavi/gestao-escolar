<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Helpers\Session;
use App\Helpers\View;

abstract class BaseController
{
    protected function render(string $view, array $data = [], string $layout = 'app'): void
    {
        View::render($view, $data, $layout);
    }

    protected function redirectWithMessage(string $path, string $message, string $type = 'success'): never
    {
        Session::flash($type, $message);
        redirect($path);
    }

    protected function redirectBackWithInput(string $path, array $input, string $message): never
    {
        Session::putOld($input);
        Session::flash('error', $message);
        redirect($path);
    }

    protected function sanitize(string $value): string
    {
        return trim($value);
    }
}
