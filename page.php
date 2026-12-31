<?php get_header(); ?>

<?php if (have_posts()) : while (have_posts()) : the_post(); ?>
  <article <?php post_class('single-post'); ?>>
    <header class="single-header">
      <h1 class="single-title"><?php the_title(); ?></h1>
    </header>

    <div class="single-content">
      <?php the_content(); ?>

      <?php
      // 页面内分页（<!--nextpage-->）
      wp_link_pages(array(
        'before' => '<div class="page-links">分页：',
        'after'  => '</div>',
      ));
      ?>
    </div>
  </article>
<?php endwhile; endif; ?>

<?php get_footer(); ?>
