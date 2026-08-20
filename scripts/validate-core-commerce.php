<?php

declare(strict_types=1);

/** Validate the repository/runtime contract for native WooCommerce flows. */

$errors = [];
$root = dirname(__DIR__);
$themeFunctions = $root . '/wp-content/themes/pace-shoes/functions.php';
$cartTemplate = $root . '/wp-content/themes/pace-shoes/woocommerce/cart/cart.php';

if (!is_file($themeFunctions) || !is_file($cartTemplate)) {
    $errors[] = 'Pace theme files are missing.';
}

if (is_file($themeFunctions)) {
    $functions = (string) file_get_contents($themeFunctions);
    foreach (['add_theme_support(\'woocommerce\')', 'wc_get_page_permalink', 'wc_get_cart_url'] as $marker) {
        if (strpos($functions, $marker) === false) {
            $errors[] = "Theme contract missing: {$marker}";
        }
    }
}

if (is_file($cartTemplate)) {
    $cart = (string) file_get_contents($cartTemplate);
    foreach (['woocommerce-cart-form', 'woocommerce-cart-nonce', 'woocommerce_cart_actions', 'woocommerce_cart_collaterals'] as $marker) {
        if (strpos($cart, $marker) === false) {
            $errors[] = "Cart contract missing: {$marker}";
        }
    }
}

$baseUrl = rtrim((string) (getenv('BASE_URL') ?: ''), '/');
if ($baseUrl !== '') {
    foreach (['/shop/', '/cart/', '/checkout/', '/my-account/'] as $path) {
        $headers = @get_headers($baseUrl . $path);
        $status = is_array($headers) && isset($headers[0]) ? $headers[0] : '';
        if ($status === '' || preg_match('/\s5\d\d\s/', $status) === 1) {
            $errors[] = "Commerce endpoint returned unavailable/5xx: {$path}";
        }
    }
} else {
    fwrite(STDERR, "Notice: BASE_URL is not set; runtime HTTP checks skipped.\n");
}

if ($errors !== []) {
    fwrite(STDERR, "Core commerce validation: FAIL\n");
    foreach ($errors as $error) {
        fwrite(STDERR, "- {$error}\n");
    }
    exit(1);
}

fwrite(STDOUT, "Core commerce validation: PASS\n");
