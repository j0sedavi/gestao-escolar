<?php

declare(strict_types=1);

namespace App\Helpers;

final class Router
{
    /**
     * @var array<int, array{method: string, path: string, handler: callable|array, auth: bool}>
     */
    private array $routes = [];

    public function get(string $path, callable|array $handler, bool $auth = true): void
    {
        $this->add('GET', $path, $handler, $auth);
    }

    public function post(string $path, callable|array $handler, bool $auth = true): void
    {
        $this->add('POST', $path, $handler, $auth);
    }

    public function dispatch(string $method, string $uri): void
    {
        $path = $this->normalizePath($uri);

        foreach ($this->routes as $route) {
            if ($route['method'] !== strtoupper($method)) {
                continue;
            }

            $pattern = $this->compileRoutePattern($route['path']);

            if (!preg_match($pattern, $path, $matches)) {
                continue;
            }

            if ($route['auth'] && !Auth::check()) {
                Session::flash('error', 'Sua sessao expirou. Faca login novamente.');
                redirect('/login');
            }

            if (strtoupper($method) === 'POST' && !Csrf::validate($_POST['_token'] ?? null)) {
                Session::flash('error', 'Falha de validacao do formulario. Tente novamente.');
                redirect($path);
            }

            $params = array_values(array_filter(
                $matches,
                static fn (string|int $key): bool => !is_int($key),
                ARRAY_FILTER_USE_KEY
            ));

            $handler = $route['handler'];

            if (is_array($handler)) {
                [$class, $action] = $handler;
                $instance = new $class();
                $instance->{$action}(...$params);
                return;
            }

            $handler(...$params);
            return;
        }

        http_response_code(404);
        echo 'Pagina nao encontrada.';
    }

    private function add(string $method, string $path, callable|array $handler, bool $auth): void
    {
        $this->routes[] = [
            'method' => strtoupper($method),
            'path' => $path,
            'handler' => $handler,
            'auth' => $auth,
        ];
    }

    private function compileRoutePattern(string $path): string
    {
        $normalizedPath = $path === '/' ? '/' : '/' . trim($path, '/');

        $tokenizedPath = preg_replace_callback(
            '#\{([a-zA-Z_][a-zA-Z0-9_]*)\}#',
            static fn (array $matches): string => '__ROUTE_PARAM_' . $matches[1] . '__',
            $normalizedPath
        );

        $quotedPath = preg_quote($tokenizedPath ?? $normalizedPath, '#');

        $pattern = preg_replace_callback(
            '#__ROUTE_PARAM_([a-zA-Z_][a-zA-Z0-9_]*)__#',
            static fn (array $matches): string => '(?P<' . $matches[1] . '>\d+)',
            $quotedPath
        );

        return '#^' . ($pattern ?? $quotedPath) . '$#';
    }

    private function normalizePath(string $path): string
    {
        $clean = parse_url($path, PHP_URL_PATH);

        if (!is_string($clean) || $clean === '') {
            return '/';
        }

        $scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
        $scriptDir = rtrim(str_replace('\\', '/', dirname($scriptName)), '/');

        if ($scriptDir !== '' && $scriptDir !== '/' && str_starts_with($clean, $scriptDir)) {
            $clean = substr($clean, strlen($scriptDir)) ?: '/';
        }

        return '/' . trim($clean, '/');
    }
}
