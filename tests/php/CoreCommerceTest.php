<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class CoreCommerceTest extends TestCase
{
    public function testNativeCommerceContractsRemainPresent(): void
    {
        $root = dirname(__DIR__, 2);
        $functions = (string) file_get_contents($root . '/wp-content/themes/pace-shoes/functions.php');
        $cart = (string) file_get_contents($root . '/wp-content/themes/pace-shoes/woocommerce/cart/cart.php');

        self::assertStringContainsString("add_theme_support('woocommerce')", $functions);
        self::assertStringContainsString('wc_get_page_permalink', $functions);
        self::assertStringContainsString('woocommerce-cart-nonce', $cart);
        self::assertStringContainsString('woocommerce_cart_collaterals', $cart);
    }

    public function testRepositoryContainsNoPaymentSecrets(): void
    {
        $root = dirname(__DIR__, 2);
        $output = [];
        exec('git -C ' . escapeshellarg($root) . ' ls-files', $output);
        $tracked = implode("\n", $output);
        $secretPattern = '/(?:s' . 'k_live|s' . 'k_test|webhook_' . 'secret|Apikey\s+[A-Za-z0-9_-]{20,})/i';
        self::assertDoesNotMatchRegularExpression($secretPattern, $tracked);
    }
}
