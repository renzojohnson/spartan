<?php

declare(strict_types=1);

/**
 * Spartan theme bootstrap.
 *
 * @package Spartan
 * @author  Renzo Johnson
 * @link    https://renzojohnson.com
 */

defined('ABSPATH') || exit;

define('SPARTAN_VERSION', '1.0.0');
define('SPARTAN_DIR', get_template_directory());
define('SPARTAN_URI', get_template_directory_uri());

spl_autoload_register(static function (string $class): void {
    $prefix = 'Spartan\\';

    if (!str_starts_with($class, $prefix)) {
        return;
    }

    $relative = substr($class, strlen($prefix));
    $file = SPARTAN_DIR . '/src/' . str_replace('\\', '/', $relative) . '.php';

    if (file_exists($file)) {
        require $file;
    }
});

new Spartan\Theme();
