<?php

declare(strict_types=1);

namespace App;

/**
 * Global helpers: escape, CSRF, redirect, flash, etc.
 */
class Helpers
{
    private static ?string $basePath = null;

    /** Application base path when installed in a subdirectory (e.g. /qnect). Empty when at root. */
    public static function basePath(): string
    {
        if (self::$basePath === null) {
            $script = $_SERVER['SCRIPT_NAME'] ?? '';
            $dir = dirname($script);
            $dir = $dir === '.' ? '' : rtrim($dir, '/');
            self::$basePath = $dir;
        }
        return self::$basePath;
    }

    public static function e(?string $s): string
    {
        return $s === null ? '' : htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
    }

    public static function csrfField(): string
    {
        $name = Config::get('security.csrf_token_name', '_token');
        $token = $_SESSION['_csrf_token'] ??= bin2hex(random_bytes(32));
        return '<input type="hidden" name="' . self::e($name) . '" value="' . self::e($token) . '">';
    }

    public static function csrfVerify(): bool
    {
        $name = Config::get('security.csrf_token_name', '_token');
        $token = $_POST[$name] ?? '';
        $session = $_SESSION['_csrf_token'] ?? '';
        return $session !== '' && hash_equals($session, $token);
    }

    public static function redirect(string $url, int $code = 302): never
    {
        header('Location: ' . $url, true, $code);
        exit;
    }

    public static function url(string $path = '', array $query = []): string
    {
        $base = self::basePath();
        $path = '/' . ltrim($path, '/');
        $out = $base . $path;
        if ($query !== []) {
            $out .= '?' . http_build_query($query);
        }
        return $out;
    }

    /** Use when you need a full URL (e.g. share links, canonical, OG). */
    public static function absoluteUrl(string $path = '', array $query = []): string
    {
        $domain = rtrim(Config::get('app.url', ''), '/');
        $base = self::basePath();
        $path = '/' . ltrim($path, '/');
        $out = $domain . $base . $path;
        if ($query !== []) {
            $out .= '?' . http_build_query($query);
        }
        return $out;
    }

    /** Full URL of the current request (for canonical/og:url). */
    public static function currentUrl(): string
    {
        $domain = rtrim(Config::get('app.url', ''), '/');
        $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
        return $domain . ($path ?: '/');
    }

    public static function asset(string $path): string
    {
        return self::url('/assets/' . ltrim($path, '/'));
    }

    public static function flash(string $key, mixed $value = null): mixed
    {
        if ($value !== null) {
            $_SESSION['_flash'][$key] = $value;
            return null;
        }
        $v = $_SESSION['_flash'][$key] ?? null;
        unset($_SESSION['_flash'][$key]);
        return $v;
    }

    public static function old(string $key, string $default = ''): string
    {
        $old = $_SESSION['_old'] ?? [];
        return (string) ($old[$key] ?? $default);
    }

    public static function setOld(array $data): void
    {
        $_SESSION['_old'] = $data;
    }

    public static function slug(string $s): string
    {
        $s = preg_replace('/[^a-z0-9]+/i', '-', strtolower($s));
        return trim($s, '-');
    }

    public static function json(mixed $data, int $status = 200): never
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }
}
