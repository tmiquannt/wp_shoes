<?php

defined('ABSPATH') || exit;

final class SP_Admin_Page {
    private SP_Event_Repository $repository;

    public function __construct(SP_Event_Repository $repository) {
        $this->repository = $repository;
    }

    public function register(): void {
        add_action('admin_menu', array($this, 'menu'));
        add_action('admin_init', array($this, 'settings'));
    }

    public function menu(): void {
        add_menu_page('Cá nhân hoá giày', 'Cá nhân hoá giày', 'manage_woocommerce', 'shoe-personalization', array($this, 'render'), 'dashicons-chart-line', 56);
    }

    public function settings(): void {
        register_setting('sp_settings', 'sp_weights', array('sanitize_callback' => array($this, 'sanitizeWeights')));
    }

    public function sanitizeWeights(array $weights): array {
        $allowed = array('product_view', 'search', 'add_to_cart', 'purchase', 'repeat_view');
        return array_map(static fn(string $key): float => max(0, min(100, (float) ($weights[$key] ?? 0))), array_combine($allowed, $allowed));
    }

    public function render(): void {
        $overview = wp_parse_args($this->repository->overview(), array_fill_keys(array('product_view', 'search', 'add_to_cart', 'purchase', 'recommendation_click'), 0));
        $weights = wp_parse_args(get_option('sp_weights', array()), array('product_view' => 1, 'search' => 2, 'add_to_cart' => 5, 'purchase' => 10, 'repeat_view' => .5));
        ?>
        <div class="wrap sp-admin">
            <h1>Cá nhân hoá giày</h1>
            <p class="description">Theo dõi tín hiệu đã được khách đồng ý và điều chỉnh thứ tự gợi ý.</p>
            <div class="sp-admin__metrics">
                <?php foreach (array('product_view' => 'Lượt xem', 'search' => 'Tìm kiếm', 'add_to_cart' => 'Thêm giỏ', 'purchase' => 'Đã mua', 'recommendation_click' => 'Click gợi ý') as $key => $label) : ?>
                    <section><strong><?php echo esc_html(number_format_i18n((int) $overview[$key])); ?></strong><span><?php echo esc_html($label); ?></span></section>
                <?php endforeach; ?>
            </div>
            <form method="post" action="options.php" class="sp-admin__form">
                <?php settings_fields('sp_settings'); ?>
                <h2>Trọng số hành vi</h2>
                <p>View được giới hạn một lần mỗi 30 phút cho cùng sản phẩm; xem lại chỉ tăng nhẹ.</p>
                <table class="form-table"><tbody>
                <?php foreach (array('product_view' => 'Xem sản phẩm', 'repeat_view' => 'Xem lại sau cooldown', 'search' => 'Tìm kiếm phù hợp', 'add_to_cart' => 'Thêm vào giỏ', 'purchase' => 'Mua hàng') as $key => $label) : ?>
                    <tr><th scope="row"><label for="sp-<?php echo esc_attr($key); ?>"><?php echo esc_html($label); ?></label></th>
                    <td><input id="sp-<?php echo esc_attr($key); ?>" name="sp_weights[<?php echo esc_attr($key); ?>]" type="number" min="0" max="100" step="0.5" value="<?php echo esc_attr($weights[$key]); ?>"></td></tr>
                <?php endforeach; ?>
                </tbody></table>
                <?php submit_button('Lưu trọng số'); ?>
            </form>
        </div><?php
    }
}
