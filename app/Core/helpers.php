<?php
function env($key, $default = null)
{
    if (isset($_ENV[$key])) {
        return $_ENV[$key];
    }
    if (isset($_SERVER[$key])) {
        return $_SERVER[$key];
    }
    return $default;
}

function base_path($path = '')
{
    $base = dirname(__DIR__, 2);
    return $path ? $base . '/' . ltrim($path, '/') : $base;
}

function public_path($path = '')
{
    $base = base_path('public');
    return $path ? $base . '/' . ltrim($path, '/') : $base;
}

function storage_path($path = '')
{
    $base = base_path('storage');
    return $path ? $base . '/' . ltrim($path, '/') : $base;
}

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function app_base_url_path()
{
    $scriptName = str_replace('\\', '/', (string) ($_SERVER['SCRIPT_NAME'] ?? '/index.php'));
    $dir = str_replace('\\', '/', dirname($scriptName));
    if ($dir === '.' || $dir === '/') {
        $dir = '';
    }
    if (preg_match('~/public(?:$|/)~', $dir)) {
        $dir = preg_replace('~/public(?:$|/.*$)~', '', $dir);
    }
    $dir = rtrim((string) $dir, '/');
    return $dir === '' ? '' : $dir;
}

function route_url($route = '')
{
    $base = app_base_url_path();
    $url = ($base === '' ? '' : $base) . '/index.php';
    $route = trim((string) $route, '/');
    if ($route !== '') {
        $url .= '?route=' . $route;
    }
    return $url;
}


function route($route = '')
{
    return route_url($route);
}

function csrf_token()
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        if (!isset($_SESSION)) {
            return '';
        }
    }

    if (empty($_SESSION['_csrf_token'])) {
        try {
            $_SESSION['_csrf_token'] = bin2hex(random_bytes(32));
        } catch (Throwable $e) {
            $_SESSION['_csrf_token'] = sha1(uniqid((string) mt_rand(), true));
        }
    }

    return (string) $_SESSION['_csrf_token'];
}

function redirect($route)
{
    header('Location: ' . route_url($route), true, 302);
    exit;
}

function flash($key, $message = null)
{
    if ($message === null) {
        if (!isset($_SESSION['_flash'][$key])) {
            return null;
        }
        $value = $_SESSION['_flash'][$key];
        unset($_SESSION['_flash'][$key]);
        return $value;
    }

    $_SESSION['_flash'][$key] = $message;
}

function request_method()
{
    return strtoupper($_SERVER['REQUEST_METHOD']);
}

function old($key, $default = '')
{
    return isset($_SESSION['_old'][$key]) ? $_SESSION['_old'][$key] : $default;
}

function remember_input($input)
{
    $_SESSION['_old'] = $input;
}

function clear_old_input()
{
    unset($_SESSION['_old']);
}

function asset($path)
{
    $path = ltrim((string) $path, '/');
    if ($path === '') {
        return '';
    }
    if (preg_match('~^(?:https?:)?//|^data:~i', $path)) {
        return $path;
    }
    $scriptName = str_replace('\\', '/', (string) ($_SERVER['SCRIPT_NAME'] ?? ''));
    $insidePublic = strpos($scriptName, '/public/') !== false || substr($scriptName, -11) === '/public.php';
    if ($insidePublic) {
        return $path;
    }
    if (strpos($path, 'public/') === 0) {
        return $path;
    }
    return 'public/' . $path;
}

function is_post()
{
    return request_method() === 'POST';
}

function uploaded_file_path($dir, $name)
{
    $folder = storage_path('uploads/' . trim($dir, '/'));
    if (!is_dir($folder)) {
        mkdir($folder, 0777, true);
    }
    return $folder . '/' . $name;
}
