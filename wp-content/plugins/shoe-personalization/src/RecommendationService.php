<?php

defined('ABSPATH') || exit;

final class SP_Recommendation_Service {
    private SP_Event_Repository $repository;

    public function __construct(SP_Event_Repository $repository) {
        $this->repository = $repository;
    }

    public function register(): void {
        add_shortcode('shoe_recommendations', array($this, 'shortcode'));
        add_action('woocommerce_after_single_product_summary', array($this, 'singleProductRail'), 18);
    }

    public function singleProductRail(): void {
        if (! is_product()) {
            return;
        }
        echo do_shortcode('[shoe_recommendations context="product" product_id="' . absint(get_queried_object_id()) . '"]');
    }

    public function shortcode(array $atts): string {
        $atts = shortcode_atts(array('context' => 'visitor', 'product_id' => 0, 'limit' => 4), $atts, 'shoe_recommendations');
        $productId = absint($atts['product_id']);
        $products = $productId ? $this->relatedToProduct($productId, (int) $atts['limit']) : $this->forVisitor((int) $atts['limit']);
        if (! $products) {
            return '';
        }

        $reason = $productId ? 'Cùng dòng bạn vừa xem' : 'Dành cho bạn dựa trên những sản phẩm đã xem';
        ob_start(); ?>
        <section class="sp-recommendations" aria-labelledby="sp-recommendations-title">
            <div class="sp-recommendations__heading">
                <div>
                    <p class="sp-recommendations__eyebrow">Gợi ý có lý do</p>
                    <h2 id="sp-recommendations-title"><?php echo esc_html($reason); ?></h2>
                </div>
                <a href="<?php echo esc_url(wc_get_page_permalink('shop')); ?>">Xem thêm <span aria-hidden="true">→</span></a>
            </div>
            <div class="sp-recommendations__grid">
                <?php foreach ($products as $product) : ?>
                    <article class="sp-product" data-sp-recommendation-id="<?php echo esc_attr($product->get_id()); ?>">
                        <a class="sp-product__image" href="<?php echo esc_url(get_permalink($product->get_id())); ?>">
                            <?php echo $product->get_image('woocommerce_thumbnail', array('loading' => 'lazy')); ?>
                        </a>
                        <div class="sp-product__meta">
                            <p><?php echo esc_html($this->activityLabel($product->get_id())); ?></p>
                            <h3><a href="<?php echo esc_url(get_permalink($product->get_id())); ?>"><?php echo esc_html($product->get_name()); ?></a></h3>
                            <span><?php echo wp_kses_post($product->get_price_html()); ?></span>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>
        <?php return (string) ob_get_clean();
    }

    /** @return WC_Product[] */
    private function relatedToProduct(int $productId, int $limit): array {
        $terms = wp_get_post_terms($productId, 'product_cat', array('fields' => 'slugs'));
        if (! $terms) {
            return array();
        }
        return wc_get_products(array(
            'status' => 'publish',
            'limit' => max(1, min($limit, 8)),
            'category' => $terms,
            'exclude' => array($productId),
            'orderby' => 'popularity',
        ));
    }

    /** @return WC_Product[] */
    private function forVisitor(int $limit): array {
        $visitor = isset($_COOKIE['sp_visitor_id']) ? sanitize_text_field(wp_unslash($_COOKIE['sp_visitor_id'])) : '';
        if (preg_match('/^[a-f0-9-]{36}$/i', $visitor)) {
            $collaborative = $this->repository->similarVisitorProducts($visitor, $limit);
            if ($collaborative) {
                return wc_get_products(array('status' => 'publish', 'include' => $collaborative, 'limit' => $limit));
            }
        }
        $recent = preg_match('/^[a-f0-9-]{36}$/i', $visitor)
            ? $this->repository->weightedProducts($visitor, (array) get_option('sp_weights', array()), $limit)
            : array();
        foreach ($recent as $productId) {
            $products = $this->relatedToProduct($productId, $limit);
            if ($products) {
                return $products;
            }
        }
        return wc_get_products(array('status' => 'publish', 'limit' => max(1, min($limit, 8)), 'orderby' => 'popularity'));
    }

    private function activityLabel(int $productId): string {
        $terms = wp_get_post_terms($productId, 'product_cat', array('fields' => 'names'));
        return $terms ? (string) $terms[0] : 'Giày thể thao';
    }
}
