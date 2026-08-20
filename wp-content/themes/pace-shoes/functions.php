<?php
defined('ABSPATH') || exit;

add_action('after_setup_theme', static function (): void {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('woocommerce');
    register_nav_menus(array('primary' => 'Điều hướng chính'));
});

add_action('wp_enqueue_scripts', static function (): void {
    wp_enqueue_style('pace-shoes', get_stylesheet_uri(), array(), '0.2.0');
    wp_enqueue_script('pace-consent', get_template_directory_uri() . '/assets/consent.js', array(), '0.1.0', true);
    wp_enqueue_script('pace-navigation', get_template_directory_uri() . '/assets/navigation.js', array(), '0.2.0', true);
});

function pace_asset(string $name): string {
    return esc_url(get_template_directory_uri() . '/assets/images/' . ltrim($name, '/'));
}

function pace_shop_url(): string {
    return function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : home_url('/shop/');
}

function pace_account_url(): string {
    return function_exists('wc_get_page_permalink') ? wc_get_page_permalink('myaccount') : wp_login_url();
}

function pace_cart_url(): string {
    return function_exists('wc_get_cart_url') ? wc_get_cart_url() : home_url('/cart/');
}
