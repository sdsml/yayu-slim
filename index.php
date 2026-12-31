<?php
// 防止直接访问
if (!defined('ABSPATH')) exit;

// 加载头部
get_header();
?>

<?php if (have_posts()) : ?>
  <!-- 通用文章列表 -->
  <section class="post-list">
    <?php while (have_posts()) : the_post(); ?>
      <article <?php post_class('post-card'); ?>>
        <?php $cover = yayu_card_cover(); if ($cover) : ?>
        <a class="card-cover" href="<?php the_permalink(); ?>" aria-label="<?php the_title_attribute(); ?>" tabindex="-1"><?php echo $cover; ?></a>
        <?php endif; ?>
        <div class="post-meta">
          <time datetime="<?php echo esc_attr(get_the_date('c')); ?>">
            <?php
            // 使用后台“设置-常规-日期格式”
            echo esc_html(get_the_date(get_option('date_format')));
            ?>
          </time>
        </div>

        <h2 class="post-title">
          <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
        </h2>

        <div class="post-excerpt"><?php the_excerpt(); ?></div>
      </article>
    <?php endwhile; ?>
  </section>

  <!-- 分页 -->
  <nav class="pagination">
    <?php the_posts_pagination(array('mid_size' => 1, 'prev_text' => '←', 'next_text' => '→')); ?>
  </nav>
<?php else : ?>
  <p>暂无内容。</p>
<?php endif; ?>

<?php
// 加载底部
get_footer();
