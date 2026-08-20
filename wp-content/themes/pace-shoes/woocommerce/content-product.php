<?php
defined('ABSPATH') || exit;
global $product;
if (! $product || ! $product->is_visible()) {
    return;
}
?>
<li <?php wc_product_class('pace-catalog-product', $product); ?>>
  <a class="pace-catalog-product__image" href="<?php echo esc_url($product->get_permalink()); ?>">
    <?php echo $product->get_image('woocommerce_thumbnail', array('loading' => 'lazy')); ?>
  </a>
  <div class="pace-catalog-product__details">
    <div class="pace-catalog-product__meta"><span><?php echo esc_html($product->is_on_sale() ? 'Đang ưu đãi' : 'Pace selection'); ?></span><?php woocommerce_template_loop_price(); ?></div>
    <?php do_action('woocommerce_before_shop_loop_item_title'); ?>
    <h2 class="woocommerce-loop-product__title"><a href="<?php echo esc_url($product->get_permalink()); ?>"><?php echo esc_html($product->get_name()); ?></a></h2>
    <?php do_action('woocommerce_after_shop_loop_item_title'); ?>
    <a class="pace-product-link" href="<?php echo esc_url($product->get_permalink()); ?>">Xem chi tiết <span aria-hidden="true">→</span></a>
  </div>
</li>
