<?php get_header(); ?>

<header class="archive-header">
  <!-- 分类/标签/作者/日期归档标题 -->
  <h1><?php the_archive_title(); ?></h1>
  <!-- 归档描述（分类描述等） -->
  <div><?php the_archive_description(); ?></div>
</header>

<?php if (have_posts()) : ?>
  <section class="post-list">
    <?php while (have_posts()) : the_post(); ?>
      <article <?php post_class('post-card'); ?>>
        <?php $cover = yayu_card_cover(); if ($cover) : ?>
        <a class="card-cover" href="<?php the_permalink(); ?>" aria-label="<?php the_title_attribute(); ?>" tabindex="-1"><?php echo $cover; ?></a>
        <?php endif; ?>
        <div class="post-meta">
          <time datetime="<?php echo esc_attr(get_the_date('c')); ?>">
            <?php echo esc_html(get_the_date(get_option('date_format'))); ?>
          </time>
        </div>

        <h2 class="post-title">
          <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
        </h2>

        <div class="post-excerpt"><?php the_excerpt(); ?></div>
      </article>
    <?php endwhile; ?>
  </section>

  <nav class="pagination">
    <?php the_posts_pagination(array('mid_size' => 1, 'prev_text' => '←', 'next_text' => '→')); ?>
  </nav>
<?php else : ?>
  <p>该归档下暂无内容。</p>
<?php endif; ?>

<?php get_footer(); ?>
