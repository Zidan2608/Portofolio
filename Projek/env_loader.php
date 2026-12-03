<?php
/**
 * Lightweight .env loader for local portfolio projects.
 */
if (!function_exists('portfolio_load_env')) {
    function portfolio_load_env($extraDir = null)
    {
        static $loadedPaths = [];
        $candidates = [dirname(__DIR__) . DIRECTORY_SEPARATOR . '.env'];
        if ($extraDir) {
            $candidates[] = rtrim($extraDir, '/\\') . DIRECTORY_SEPARATOR . '.env';
        }

        foreach ($candidates as $path) {
            if (isset($loadedPaths[$path]) || !is_file($path) || !is_readable($path)) {
                continue;
            }
            $loadedPaths[$path] = true;
            $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            if ($lines === false) {
                continue;
            }
            foreach ($lines as $line) {
                $trimmed = trim($line);
                if ($trimmed === '' || $trimmed[0] === '#' || strpos($trimmed, '=') === false) {
                    continue;
                }
                list($name, $value) = explode('=', $trimmed, 2);
                $name = trim($name);
                $value = trim($value);
                if ($name === '') {
                    continue;
                }
                if (
                    strlen($value) >= 2 &&
                    (($value[0] === '"' && $value[strlen($value) - 1] === '"') ||
                     ($value[0] === "'" && $value[strlen($value) - 1] === "'"))
                ) {
                    $value = substr($value, 1, -1);
                }
                if (!array_key_exists($name, $_ENV)) {
                    $_ENV[$name] = $value;
                }
                if (!array_key_exists($name, $_SERVER)) {
                    $_SERVER[$name] = $value;
                }
                if (getenv($name) === false) {
                    putenv($name . '=' . $value);
                }
            }
        }
    }

    function portfolio_env($key, $default = '')
    {
        if (array_key_exists($key, $_ENV)) {
            return $_ENV[$key];
        }
        if (array_key_exists($key, $_SERVER)) {
            return $_SERVER[$key];
        }
        $val = getenv($key);
        return $val !== false ? $val : $default;
    }
}
