<?php
defined('ABSPATH') || exit;
get_header();
?>
<section class="pace-catalog" aria-labelledby="pace-catalog-title">
  <div class="pace-catalog__topline">
    <div>
      <?php woocommerce_breadcrumb(); ?>
      <h1 id="pace-catalog-title"><?php woocommerce_page_title(); ?></h1>
      <p class="pace-catalog__intro">Tìm đôi giày theo hoạt động, cảm giác và nhịp sống của bạn.</p>
    </div>
    <form class="pace-catalog__search" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
      <label class="screen-reader-text" for="pace-catalog-search">Tìm trong sản phẩm</label>
      <input id="pace-catalog-search" type="search" name="s" placeholder="Tìm sản phẩm" value="<?php echo esc_attr(get_search_query()); ?>">
      <input type="hidden" name="post_type" value="product">
      <button class="pace-button pace-button--dark" type="submit">Tìm</button>
    </form>
  </div>
  <div class="pace-catalog__bar">
    <span><?php woocommerce_result_count(); ?></span>
    <div class="pace-catalog__sort"><?php woocommerce_catalog_ordering(); ?></div>
  </div>
  <?php if (woocommerce_product_loop()) : ?>
    <?php do_action('woocommerce_before_shop_loop'); ?>
    <?php woocommerce_product_loop_start(); ?>
      <?php while (have_posts()) : the_post(); ?>
        <?php do_action('woocommerce_shop_loop'); ?>
        <?php wc_get_template_part('content', 'product'); ?>
      <?php endwhile; ?>
    <?php woocommerce_product_loop_end(); ?>
    <?php do_action('woocommerce_after_shop_loop'); ?>
  <?php else : ?>
    <?php do_action('woocommerce_no_products_found'); ?>
  <?php endif; ?>
</section>
<?php get_footer();
