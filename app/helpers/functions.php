<?php

declare(strict_types=1);

use App\Helpers\Csrf;
use App\Helpers\Session;

function env(string $key, ?string $default = null): ?string
{
    $value = $_ENV[$key] ?? $_SERVER[$key] ?? getenv($key);

    if ($value === false || $value === null || $value === '') {
        return $default;
    }

    return (string) $value;
}

function config(string $key, ?string $default = null): ?string
{
    return env($key, $default);
}

function app_name(): string
{
    return config('APP_NAME', 'Sistema de Gestao Escolar') ?? 'Sistema de Gestao Escolar';
}

function base_url(string $path = ''): string
{
    $base = rtrim(config('APP_URL', 'http://localhost:8000') ?? 'http://localhost:8000', '/');
    $path = '/' . ltrim($path, '/');

    return $path === '/' ? $base : $base . $path;
}

function public_path(string $path = ''): string
{
    return PUBLIC_PATH . ($path !== '' ? '/' . ltrim($path, '/') : '');
}

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function redirect(string $path): never
{
    header('Location: ' . base_url($path));
    exit;
}

function asset(string $path): string
{
    return base_url('/assets/' . ltrim($path, '/'));
}

function old(string $key, mixed $default = ''): mixed
{
    return Session::old($key, $default);
}

function flash(string $key, mixed $default = null): mixed
{
    return Session::getFlash($key, $default);
}

function csrf_field(): string
{
    return '<input type="hidden" name="_token" value="' . e(Csrf::token()) . '">';
}

function is_active_route(string $path): bool
{
    $currentPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';

    if ($path === '/') {
        return $currentPath === '/';
    }

    return $currentPath === $path || str_starts_with($currentPath, rtrim($path, '/') . '/');
}

function selected(mixed $value, mixed $expected): string
{
    return (string) $value === (string) $expected ? 'selected' : '';
}

function checked(bool $condition): string
{
    return $condition ? 'checked' : '';
}

function format_date_br(?string $date): string
{
    if ($date === null || $date === '') {
        return '-';
    }

    $timestamp = strtotime($date);
    return $timestamp === false ? $date : date('d/m/Y', $timestamp);
}

function to_date_input(?string $date): string
{
    if ($date === null || $date === '') {
        return '';
    }

    $timestamp = strtotime($date);
    return $timestamp === false ? $date : date('Y-m-d', $timestamp);
}

function request_value(string $key, mixed $default = ''): mixed
{
    return $_POST[$key] ?? $_GET[$key] ?? $default;
}

function format_decimal(float|string|int|null $value): string
{
    if ($value === null || $value === '') {
        return '0,00';
    }

    return number_format((float) $value, 2, ',', '.');
}
