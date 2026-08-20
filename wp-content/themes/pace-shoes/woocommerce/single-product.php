<?php
defined('ABSPATH') || exit;
get_header();
do_action('woocommerce_before_single_product');
?>
<article id="product-<?php the_ID(); ?>" <?php wc_product_class('pace-product-page', $product); ?>>
  <div class="pace-product-page__crumb"><?php woocommerce_breadcrumb(); ?></div>
  <div class="pace-product-page__main">
    <?php do_action('woocommerce_before_single_product_summary'); ?>
    <div class="summary entry-summary">
      <?php do_action('woocommerce_single_product_summary'); ?>
      <div class="pace-product-assurances"><span>✓ Hỗ trợ chọn size</span><span>✓ Đổi trả rõ ràng</span><span>✓ Gợi ý theo nhu cầu</span></div>
    </div>
  </div>
  <section class="pace-product-information" aria-label="Thông tin sản phẩm">
    <div><h2>Thiết kế cho chuyển động thật</h2><p>Thông tin chất liệu, cảm giác và hoạt động phù hợp được đặt cạnh quyết định mua — không cần đoán.</p></div>
    <div><?php do_action('woocommerce_after_single_product_summary'); ?></div>
  </section>
</article>
<?php do_action('woocommerce_after_single_product'); get_footer();
