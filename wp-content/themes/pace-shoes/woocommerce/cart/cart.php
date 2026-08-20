<?php
defined('ABSPATH') || exit;
do_action('woocommerce_before_cart');
?>
<section class="pace-cart" aria-labelledby="pace-cart-title">
  <div class="pace-cart__heading"><div><?php woocommerce_breadcrumb(); ?><h1 id="pace-cart-title">Giỏ hàng</h1><p><?php echo esc_html(WC()->cart->get_cart_contents_count()); ?> sản phẩm đang chờ bạn.</p></div></div>
  <form class="woocommerce-cart-form pace-cart__form" action="<?php echo esc_url(wc_get_cart_url()); ?>" method="post">
    <?php do_action('woocommerce_before_cart_table'); ?>
    <div class="pace-cart__items">
      <?php do_action('woocommerce_before_cart_contents'); ?>
      <?php foreach (WC()->cart->get_cart() as $cart_item_key => $cart_item) : ?>
        <?php $_product = apply_filters('woocommerce_cart_item_product', $cart_item['data'], $cart_item, $cart_item_key); if (! $_product || ! $_product->exists() || $cart_item['quantity'] <= 0 || ! apply_filters('woocommerce_cart_item_visible', true, $cart_item, $cart_item_key)) { continue; } ?>
        <article class="pace-cart-item <?php echo esc_attr(apply_filters('woocommerce_cart_item_class', 'cart_item', $cart_item, $cart_item_key)); ?>">
          <div class="pace-cart-item__image"><?php echo wp_kses_post(apply_filters('woocommerce_cart_item_thumbnail', $_product->get_image(), $cart_item, $cart_item_key)); ?></div>
          <div class="pace-cart-item__body"><h2><?php echo wp_kses_post(apply_filters('woocommerce_cart_item_name', sprintf('<a href="%s">%s</a>', esc_url($_product->get_permalink($cart_item)), $_product->get_name()), $cart_item, $cart_item_key)); ?></h2><div class="pace-cart-item__price"><?php echo wp_kses_post(WC()->cart->get_product_price($_product)); ?></div><?php echo wc_get_formatted_cart_item_data($cart_item); ?><div class="pace-cart-item__controls"><?php echo woocommerce_quantity_input(array('input_name' => "cart[{$cart_item_key}][qty]", 'input_value' => $cart_item['quantity'], 'max_value' => $_product->get_max_purchase_quantity(), 'min_value' => '0', 'product_name' => $_product->get_name()), $_product, false); ?><a class="remove" href="<?php echo esc_url(wc_get_cart_remove_url($cart_item_key)); ?>" aria-label="Xóa <?php echo esc_attr($_product->get_name()); ?>">Xóa</a></div></div>
          <div class="pace-cart-item__subtotal"><?php echo wp_kses_post(WC()->cart->get_product_subtotal($_product, $cart_item['quantity'])); ?></div>
        </article>
      <?php endforeach; ?>
      <?php do_action('woocommerce_cart_contents'); ?>
    </div>
    <div class="pace-cart__actions"><button type="submit" class="button" name="update_cart" value="Cập nhật">Cập nhật giỏ hàng</button><?php do_action('woocommerce_cart_actions'); ?><?php wp_nonce_field('woocommerce-cart', 'woocommerce-cart-nonce'); ?></div>
    <?php do_action('woocommerce_after_cart_contents'); do_action('woocommerce_after_cart_table'); ?>
  </form>
  <aside class="pace-cart__summary"><?php do_action('woocommerce_cart_collaterals'); ?></aside>
</section>
<?php do_action('woocommerce_after_cart');
