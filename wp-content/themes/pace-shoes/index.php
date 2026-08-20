<?php
defined('ABSPATH') || exit;
get_header();
?>
<section class="pace-section">
  <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
    <article <?php post_class('pace-entry'); ?> id="post-<?php the_ID(); ?>">
      <h1><?php the_title(); ?></h1>
      <div class="pace-entry__content"><?php the_content(); ?></div>
    </article>
  <?php endwhile; else : ?>
    <h1>Chưa có nội dung</h1>
  <?php endif; ?>
</section>
<?php get_footer();
