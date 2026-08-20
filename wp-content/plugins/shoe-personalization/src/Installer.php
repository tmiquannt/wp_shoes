<?php

defined('ABSPATH') || exit;

final class SP_Installer {
    public static function activate(): void {
        global $wpdb;

        $charset = $wpdb->get_charset_collate();
        $visitors = $wpdb->prefix . 'sp_visitors';
        $events = $wpdb->prefix . 'sp_events';
        $recommendations = $wpdb->prefix . 'sp_recommendations';

        require_once ABSPATH . 'wp-admin/includes/upgrade.php';

        dbDelta("CREATE TABLE {$visitors} (
            id bigint unsigned NOT NULL AUTO_INCREMENT,
            visitor_key char(36) NOT NULL,
            user_id bigint unsigned NULL,
            consented_at datetime NULL,
            last_seen_at datetime NOT NULL,
            PRIMARY KEY  (id),
            UNIQUE KEY visitor_key (visitor_key),
            KEY user_id (user_id)
        ) {$charset};");

        dbDelta("CREATE TABLE {$events} (
            id bigint unsigned NOT NULL AUTO_INCREMENT,
            visitor_key char(36) NOT NULL,
            user_id bigint unsigned NULL,
            event_type varchar(32) NOT NULL,
            product_id bigint unsigned NULL,
            search_term varchar(191) NULL,
            session_key char(36) NULL,
            occurred_at datetime NOT NULL,
            PRIMARY KEY  (id),
            KEY visitor_event (visitor_key, event_type, occurred_at),
            KEY product_event (product_id, event_type, occurred_at),
            KEY user_event (user_id, event_type, occurred_at)
        ) {$charset};");

        dbDelta("CREATE TABLE {$recommendations} (
            id bigint unsigned NOT NULL AUTO_INCREMENT,
            owner_key varchar(64) NOT NULL,
            context varchar(32) NOT NULL,
            product_id bigint unsigned NOT NULL,
            score decimal(10,3) NOT NULL DEFAULT 0,
            reason varchar(191) NOT NULL,
            expires_at datetime NOT NULL,
            PRIMARY KEY  (id),
            UNIQUE KEY owner_context_product (owner_key, context, product_id),
            KEY expires_at (expires_at)
        ) {$charset};");

        add_option('sp_weights', array(
            'product_view' => 1,
            'search' => 2,
            'add_to_cart' => 5,
            'purchase' => 10,
            'repeat_view' => 0.5,
        ));
    }
}
