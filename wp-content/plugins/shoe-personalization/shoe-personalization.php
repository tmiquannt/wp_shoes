<?php
/**
 * Plugin Name: Shoe Personalization
 * Description: Consent-aware behavioral tracking and explainable WooCommerce recommendations.
 * Version: 0.1.0
 * Requires Plugins: woocommerce
 */

defined('ABSPATH') || exit;

define('SP_VERSION', '0.1.0');
define('SP_PATH', plugin_dir_path(__FILE__));
define('SP_URL', plugin_dir_url(__FILE__));

require_once SP_PATH . 'src/Installer.php';
require_once SP_PATH . 'src/EventRepository.php';
require_once SP_PATH . 'src/TrackingService.php';
require_once SP_PATH . 'src/RecommendationService.php';
require_once SP_PATH . 'src/AdminPage.php';

register_activation_hook(__FILE__, array('SP_Installer', 'activate'));

add_action('plugins_loaded', static function (): void {
    if (! class_exists('WooCommerce')) {
        add_action('admin_notices', static function (): void {
            echo '<div class="notice notice-error"><p>Shoe Personalization cần WooCommerce để hoạt động.</p></div>';
        });
        return;
    }

    $repository = new SP_Event_Repository();
    $tracking = new SP_Tracking_Service($repository);
    $recommendations = new SP_Recommendation_Service($repository);

    $tracking->register();
    $recommendations->register();
    (new SP_Admin_Page($repository))->register();
});
