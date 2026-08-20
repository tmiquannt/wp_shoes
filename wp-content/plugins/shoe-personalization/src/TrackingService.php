<?php

defined('ABSPATH') || exit;

final class SP_Tracking_Service {
    private SP_Event_Repository $repository;
    private array $eventTypes = array('product_view', 'repeat_view', 'search', 'add_to_cart', 'purchase', 'recommendation_click');

    public function __construct(SP_Event_Repository $repository) {
        $this->repository = $repository;
    }

    public function register(): void {
        add_action('rest_api_init', array($this, 'routes'));
        add_action('wp_enqueue_scripts', array($this, 'assets'));
        add_action('woocommerce_thankyou', array($this, 'recordPurchase'));
        add_action('wp_login', array($this, 'mergeVisitor'), 10, 2);
    }

    public function routes(): void {
        register_rest_route('shoe-personalization/v1', '/event', array(
            'methods' => WP_REST_Server::CREATABLE,
            'callback' => array($this, 'storeEvent'),
            'permission_callback' => '__return_true',
        ));
    }

    public function assets(): void {
        if (is_admin()) {
            return;
        }
        wp_enqueue_style('shoe-personalization', SP_URL . 'assets/frontend.css', array(), SP_VERSION);
        wp_enqueue_script('shoe-personalization', SP_URL . 'assets/tracking.js', array(), SP_VERSION, true);
        wp_localize_script('shoe-personalization', 'shoePersonalization', array(
            'endpoint' => esc_url_raw(rest_url('shoe-personalization/v1/event')),
            'productId' => is_product() ? get_queried_object_id() : 0,
            'searchTerm' => is_search() ? get_search_query() : '',
        ));
    }

    public function storeEvent(WP_REST_Request $request): WP_REST_Response {
        $type = sanitize_key((string) $request->get_param('type'));
        $visitor = sanitize_text_field((string) $request->get_param('visitor_id'));
        $session = sanitize_text_field((string) $request->get_param('session_id'));
        $productId = absint($request->get_param('product_id')) ?: null;
        $search = sanitize_text_field((string) $request->get_param('search_term'));
        $consented = (bool) $request->get_param('consented');

        if (! $consented || ! in_array($type, $this->eventTypes, true) || ! preg_match('/^[a-f0-9-]{36}$/i', $visitor)) {
            return new WP_REST_Response(array('stored' => false), 202);
        }

        $userId = get_current_user_id() ?: null;
        $this->repository->upsertVisitor($visitor, $userId, true);

        if ($type === 'product_view' && $productId) {
            if ($this->repository->hasRecentView($visitor, $productId)) {
                return new WP_REST_Response(array('stored' => false, 'deduped' => true), 200);
            }
            $viewCount = $this->repository->productViewsToday($visitor, $productId);
            if ($viewCount >= 3) {
                return new WP_REST_Response(array('stored' => false, 'capped' => true), 200);
            }
            $type = $viewCount > 0 ? 'repeat_view' : 'product_view';
        }

        $this->repository->record($visitor, $userId, $type, $productId, $search, $session);
        return new WP_REST_Response(array('stored' => true), 201);
    }

    public function recordPurchase(int $orderId): void {
        $order = wc_get_order($orderId);
        if (! $order) {
            return;
        }
        $visitor = isset($_COOKIE['sp_visitor_id']) ? sanitize_text_field(wp_unslash($_COOKIE['sp_visitor_id'])) : '';
        if (! preg_match('/^[a-f0-9-]{36}$/i', $visitor)) {
            return;
        }
        foreach ($order->get_items() as $item) {
            $this->repository->record($visitor, $order->get_user_id() ?: null, 'purchase', $item->get_product_id(), '', '');
        }
    }

    public function mergeVisitor(string $login, WP_User $user): void {
        $visitor = isset($_COOKIE['sp_visitor_id']) ? sanitize_text_field(wp_unslash($_COOKIE['sp_visitor_id'])) : '';
        if (preg_match('/^[a-f0-9-]{36}$/i', $visitor)) {
            $this->repository->upsertVisitor($visitor, $user->ID, true);
        }
    }
}
