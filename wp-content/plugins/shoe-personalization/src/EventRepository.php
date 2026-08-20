<?php

defined('ABSPATH') || exit;

final class SP_Event_Repository {
    private wpdb $db;
    private string $events;
    private string $visitors;

    public function __construct() {
        global $wpdb;
        $this->db = $wpdb;
        $this->events = $wpdb->prefix . 'sp_events';
        $this->visitors = $wpdb->prefix . 'sp_visitors';
    }

    public function upsertVisitor(string $visitorKey, ?int $userId, bool $consented): void {
        if (! $userId) {
            $this->db->query($this->db->prepare(
                "INSERT INTO {$this->visitors} (visitor_key, user_id, consented_at, last_seen_at)
                 VALUES (%s, NULL, %s, UTC_TIMESTAMP())
                 ON DUPLICATE KEY UPDATE consented_at = CASE WHEN VALUES(consented_at) IS NULL THEN consented_at ELSE VALUES(consented_at) END,
                 last_seen_at = UTC_TIMESTAMP()",
                $visitorKey,
                $consented ? current_time('mysql', true) : null
            ));
            return;
        }
        $this->db->query($this->db->prepare(
            "INSERT INTO {$this->visitors} (visitor_key, user_id, consented_at, last_seen_at)
             VALUES (%s, %d, %s, UTC_TIMESTAMP())
             ON DUPLICATE KEY UPDATE user_id = COALESCE(VALUES(user_id), user_id),
             consented_at = CASE WHEN VALUES(consented_at) IS NULL THEN consented_at ELSE VALUES(consented_at) END,
             last_seen_at = UTC_TIMESTAMP()",
            $visitorKey,
            $userId,
            $consented ? current_time('mysql', true) : null
        ));
    }

    public function record(string $visitorKey, ?int $userId, string $eventType, ?int $productId, string $searchTerm, string $sessionKey): void {
        $this->db->insert($this->events, array(
            'visitor_key' => $visitorKey,
            'user_id' => $userId,
            'event_type' => $eventType,
            'product_id' => $productId,
            'search_term' => $searchTerm ?: null,
            'session_key' => $sessionKey ?: null,
            'occurred_at' => current_time('mysql', true),
        ), array('%s', '%d', '%s', '%d', '%s', '%s', '%s'));
    }

    public function hasRecentView(string $visitorKey, int $productId, int $minutes = 30): bool {
        return (bool) $this->db->get_var($this->db->prepare(
            "SELECT id FROM {$this->events} WHERE visitor_key = %s AND product_id = %d
             AND event_type = 'product_view' AND occurred_at >= DATE_SUB(UTC_TIMESTAMP(), INTERVAL %d MINUTE) LIMIT 1",
            $visitorKey,
            $productId,
            $minutes
        ));
    }

    public function productViewsToday(string $visitorKey, int $productId): int {
        return (int) $this->db->get_var($this->db->prepare(
            "SELECT COUNT(*) FROM {$this->events} WHERE visitor_key = %s AND product_id = %d
             AND event_type IN ('product_view', 'repeat_view') AND DATE(occurred_at) = UTC_DATE()",
            $visitorKey,
            $productId
        ));
    }

    /** @return int[] */
    public function recentViewedProducts(string $visitorKey, int $limit = 5): array {
        return array_map('intval', $this->db->get_col($this->db->prepare(
            "SELECT product_id FROM {$this->events} WHERE visitor_key = %s AND product_id IS NOT NULL
             AND event_type IN ('product_view', 'add_to_cart', 'purchase')
             GROUP BY product_id ORDER BY MAX(occurred_at) DESC LIMIT %d",
            $visitorKey,
            $limit
        )));
    }

    /** @return int[] Product IDs ordered by weighted, time-decayed interest. */
    public function weightedProducts(string $visitorKey, array $weights, int $limit = 5): array {
        $defaults = array('product_view' => 1, 'repeat_view' => .5, 'search' => 2, 'add_to_cart' => 5, 'purchase' => 10);
        $weights = wp_parse_args($weights, $defaults);
        $sql = $this->db->prepare(
            "SELECT product_id, SUM((CASE event_type
                WHEN 'product_view' THEN %f WHEN 'repeat_view' THEN %f WHEN 'search' THEN %f
                WHEN 'add_to_cart' THEN %f WHEN 'purchase' THEN %f ELSE 0 END)
                * EXP(-TIMESTAMPDIFF(HOUR, occurred_at, UTC_TIMESTAMP()) / 336)) AS interest
             FROM {$this->events}
             WHERE visitor_key = %s AND product_id IS NOT NULL
             GROUP BY product_id ORDER BY interest DESC, MAX(occurred_at) DESC LIMIT %d",
            (float) $weights['product_view'],
            (float) $weights['repeat_view'],
            (float) $weights['search'],
            (float) $weights['add_to_cart'],
            (float) $weights['purchase'],
            $visitorKey,
            $limit
        );
        return array_map('intval', $this->db->get_col($sql));
    }

    /** @return int[] Products interacted with by visitors who overlap with this visitor. */
    public function similarVisitorProducts(string $visitorKey, int $limit = 5): array {
        $sql = $this->db->prepare(
            "SELECT other_event.product_id
             FROM {$this->events} AS own_event
             INNER JOIN {$this->events} AS other_event
                 ON other_event.product_id = own_event.product_id
                 AND other_event.visitor_key <> own_event.visitor_key
             WHERE own_event.visitor_key = %s
                 AND own_event.product_id IS NOT NULL
                 AND other_event.event_type IN ('add_to_cart', 'purchase', 'product_view', 'repeat_view')
                 AND other_event.product_id NOT IN (
                     SELECT seen.product_id FROM {$this->events} AS seen
                     WHERE seen.visitor_key = %s AND seen.product_id IS NOT NULL
                 )
             GROUP BY other_event.product_id
             ORDER BY COUNT(DISTINCT other_event.visitor_key) DESC, MAX(other_event.occurred_at) DESC
             LIMIT %d",
            $visitorKey,
            $visitorKey,
            $limit
        );
        return array_map('intval', $this->db->get_col($sql));
    }

    public function overview(): array {
        $rows = $this->db->get_results("SELECT event_type, COUNT(*) AS total FROM {$this->events} GROUP BY event_type", ARRAY_A);
        return wp_list_pluck($rows, 'total', 'event_type');
    }
}
