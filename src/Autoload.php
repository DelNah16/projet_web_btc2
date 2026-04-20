<?php
/**
 * Autoloader - Charge les classes automatiquement
 */

function autoload($class) {
    $paths = [
        BASE_PATH . '/src/Models/',
        BASE_PATH . '/src/Services/',
        BASE_PATH . '/src/Controllers/',
        BASE_PATH . '/config/',
    ];

    foreach ($paths as $path) {
        $file = $path . $class . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
}

spl_autoload_register('autoload');
