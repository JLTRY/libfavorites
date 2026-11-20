<?php

// register Classes 
\spl_autoload_register(function (string $class): void {
    $prefix = 'JLTRY\\LibFavorites\\';
    $baseDir = dirname(__FILE__) ;

    if (!str_starts_with($class, $prefix)) {
        return;
    }
    $relativeClass = substr($class, strlen($prefix));
    $file = $baseDir . "/" . str_replace('\\', '/', $relativeClass) . '.php';
    if (is_file($file)) {
        require $file;
    }
});