<?php

/**
 * Simple PSR-4 style autoloader for this project
 */
spl_autoload_register(function ($class) {
    // Define namespace → directory mappings
    $prefixes = [
        'Service\\' => __DIR__ . '/src/Service/',
        'Entity\\'  => __DIR__ . '/src/Entity/',
        'Views\\'   => __DIR__ . '/src/Views/',
    ];

    foreach ($prefixes as $prefix => $baseDir) {
        $len = strlen($prefix);

        // Does the class use this namespace prefix?
        if (strncmp($prefix, $class, $len) === 0) {
            // Get the relative class name
            $relativeClass = substr($class, $len);

            // Replace namespace separators with directory separators
            $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';

            if (file_exists($file)) {
                require $file;
                return;
            }
        }
    }
});
