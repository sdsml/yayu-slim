<?php get_header(); ?>

<?php if (have_posts()) : while (have_posts()) : the_post(); ?>
  <article <?php post_class('single-post'); ?>>
    <header class="single-header">
      <h1 class="single-title"><?php the_title(); ?></h1>

      <div class="single-meta">
        <time datetime="<?php echo esc_attr(get_the_date('c')); ?>">
          <?php echo esc_html(get_the_date(get_option('date_format'))); ?>
        </time>
        <span class="dot">·</span>
        <span>阅读约需<?php echo esc_html(function_exists('yayu_like_reading_time') ? yayu_like_reading_time() : 1); ?>分钟</span>
      </div>
    </header>

    <div class="single-content">
      <?php the_content(); ?>

      <?php
      // 文章内分页（<!--nextpage-->）
      wp_link_pages(array(
        'before' => '<div class="page-links">分页：',
        'after'  => '</div>',
      ));
      ?>
    </div>
  </article>

  <!-- 上一篇/下一篇 -->
  <nav class="post-nav">
    <div><?php previous_post_link('%link', '← %title'); ?></div>
    <div><?php next_post_link('%link', '%title →'); ?></div>
  </nav>

  <?php
  // 评论开关判断
  if (comments_open() || get_comments_number()) {
    comments_template();
  }
  ?>

<?php endwhile; endif; ?>

<?php get_footer(); ?>
