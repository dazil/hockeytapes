<?php

if (!function_exists('env')) {
    function env($key, $default = null) {
        $value = getenv($key);
        if ($value === false) {
            return $default;
        }
        return $value;
    }
}

if (!function_exists('config')) {
    function config($key = null, $default = null) {
        static $config = [];
        
        if ($key === null) {
            return $config;
        }
        
        if (isset($config[$key])) {
            return $config[$key];
        }
        
        // Simple config loader
        $file = __DIR__ . '/../config/' . str_replace('.', '/', $key) . '.php';
        if (file_exists($file)) {
            $config[$key] = require $file;
            return $config[$key];
        }
        
        return $default;
    }
}


if (!function_exists('asset')) {
    function asset($path) {
        return '/' . ltrim($path, '/');
    }
}

if (!function_exists('url')) {
    function url($path = '') {
        $base = env('APP_URL', 'http://localhost:8080');
        return rtrim($base, '/') . '/' . ltrim($path, '/');
    }
}

if (!function_exists('number_format')) {
    // Already exists in PHP, but ensuring it's available
}

if (!function_exists('now')) {
    function now() {
        return new \DateTime();
    }
}

