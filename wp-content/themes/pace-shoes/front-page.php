<?php get_header(); ?>
<?php $shop_url = function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : home_url('/shop/'); ?>
<section class="pace-hero" style="background-image:url('<?php echo pace_asset('hero-dusk-track.jpg'); ?>')">
  <div class="pace-hero__content">
    <p class="pace-kicker">Giày theo nhịp của bạn</p>
    <h1>MOVE WITH INTENT</h1>
    <p>Chọn đôi giày bắt nhịp với đường chạy, buổi tập và cách bạn sống mỗi ngày.</p>
    <div class="pace-hero__actions">
      <a class="pace-button" href="<?php echo esc_url($shop_url); ?>">Khám phá bộ sưu tập <span aria-hidden="true">→</span></a>
      <a class="pace-hero__text-link" href="#activities">Chọn theo hoạt động</a>
    </div>
  </div>
</section>

<section id="activities" class="pace-section">
  <div class="pace-section__heading">
    <h2>Bắt đầu từ cách bạn di chuyển</h2>
    <p>Không cần biết tên mẫu. Chọn mục tiêu của bạn, Pace sẽ giúp rút ngắn đường đến đôi giày phù hợp.</p>
  </div>
  <div class="pace-activities">
    <?php foreach (array('running' => array('Chạy bộ', 'Nhẹ chân, bền nhịp'), 'training' => array('Tập luyện', 'Ổn định khi tăng tốc'), 'basketball' => array('Bóng rổ', 'Bật cao, đổi hướng'), 'streetwear' => array('Phong cách', 'Thoải mái mỗi ngày')) as $slug => $copy) : ?>
      <a class="pace-activity" style="background-image:url('<?php echo pace_asset('activity-' . $slug . '.jpg'); ?>')" href="<?php echo esc_url(add_query_arg('activity', $slug, $shop_url)); ?>">
        <span><?php echo esc_html($copy[0]); ?></span><small><?php echo esc_html($copy[1]); ?> →</small>
      </a>
    <?php endforeach; ?>
  </div>
</section>

<?php if (function_exists('wc_get_products')) : ?>
  <?php $featured_products = wc_get_products(array('status' => 'publish', 'limit' => 4, 'featured' => true)); ?>
  <?php if ($featured_products) : ?>
    <section class="pace-section pace-section--products">
      <div class="pace-section__heading"><h2>Đang được chọn nhiều</h2><a class="pace-inline-link" href="<?php echo esc_url($shop_url); ?>">Xem tất cả <span aria-hidden="true">↗</span></a></div>
      <ul class="pace-product-grid">
        <?php foreach ($featured_products as $product) : ?>
          <li class="pace-product-card">
            <a href="<?php echo esc_url($product->get_permalink()); ?>"><?php echo $product->get_image('woocommerce_thumbnail', array('loading' => 'lazy')); ?></a>
            <div class="pace-product-card__meta"><span><?php echo esc_html($product->is_on_sale() ? 'Đang ưu đãi' : 'Pace selection'); ?></span><strong><?php echo wp_kses_post($product->get_price_html()); ?></strong></div>
            <h3><a href="<?php echo esc_url($product->get_permalink()); ?>"><?php echo esc_html($product->get_name()); ?></a></h3>
          </li>
        <?php endforeach; ?>
      </ul>
    </section>
  <?php endif; ?>
<?php endif; ?>

<?php echo do_shortcode('[shoe_recommendations context="visitor" limit="4"]'); ?>

<section class="pace-trust" aria-label="Cam kết mua sắm">
  <div class="pace-trust__item" id="size-guide"><strong>Chọn size tự tin</strong><span>Thông tin fit và size rõ ràng trên từng sản phẩm.</span></div>
  <div class="pace-trust__item" id="shipping"><strong>Giao hàng dễ hiểu</strong><span>Chính sách giao và đổi trả hiển thị trước khi bạn mua.</span></div>
  <div class="pace-trust__item"><strong>Gợi ý có lý do</strong><span>Bạn luôn biết vì sao một đôi giày được đề xuất.</span></div>
</section>
<?php get_footer();
