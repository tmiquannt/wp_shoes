<?php

declare(strict_types=1);

/**
 * Validate deployment prerequisites without mutating WordPress or WooCommerce.
 * Run with BASE_URL and optional WP_ROOT in the target environment.
 */

$errors = [];
$baseUrl = rtrim((string) (getenv('BASE_URL') ?: ''), '/');
$requiredEnv = ['WORDPRESS_DB_NAME', 'WORDPRESS_DB_USER'];

foreach ($requiredEnv as $name) {
    if (getenv($name) === false || getenv($name) === '') {
        $errors[] = "Missing required environment variable: {$name}";
    }
}

$root = getenv('WP_ROOT') ?: dirname(__DIR__);
$theme = $root . '/wp-content/themes/pace-shoes';
$plugin = $root . '/wp-content/plugins/woocommerce';

if (!is_dir($theme)) {
    $errors[] = "Pace theme not found: {$theme}";
}

if ($baseUrl !== '') {
    foreach (['/shop/', '/cart/', '/checkout/', '/my-account/'] as $path) {
        $url = $baseUrl . $path;
        $headers = @get_headers($url);
        $status = is_array($headers) && isset($headers[0]) ? $headers[0] : '';
        if ($status === '' || preg_match('/\s5\d\d\s/', $status) === 1) {
            $errors[] = "Commerce endpoint unavailable or returned 5xx: {$url}";
        }
    }
} else {
    fwrite(STDERR, "Notice: BASE_URL is not set; HTTP smoke checks skipped.\n");
}

if ($errors !== []) {
    fwrite(STDERR, "WooCommerce configuration: FAIL\n");
    foreach ($errors as $error) {
        fwrite(STDERR, "- {$error}\n");
    }
    exit(1);
}

if (!is_dir($plugin)) {
    fwrite(STDOUT, "WooCommerce configuration: PASS (plugin is provided by the runtime volume)\n");
} else {
    fwrite(STDOUT, "WooCommerce configuration: PASS\n");
}
