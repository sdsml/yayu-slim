<?php get_header(); ?>

<?php
// 首页引言（来自自定义器）
$intro_text = get_theme_mod('home_intro_text', '茶余饭后，闲情雅致');
$intro_sub  = get_theme_mod('home_intro_sub', '');
?>
<section class="home-hero">
  <h1><?php echo esc_html($intro_text); ?></h1>
  <?php if ($intro_sub): ?>
    <p><?php echo esc_html($intro_sub); ?></p>
  <?php endif; ?>
</section>

<?php if (have_posts()) : ?>
  <section class="post-list">
    <?php while (have_posts()) : the_post(); ?>
      <?php
      // 是否判定为“图集/摄影类”文章（基于分类关键词）
      $is_photo = function_exists('yayu_like_is_photo_post') ? yayu_like_is_photo_post() : false;
      ?>
      <article <?php post_class($is_photo ? 'post-card is-photo' : 'post-card'); ?>>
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


        <div class="post-excerpt">
          <?php the_excerpt(); ?>
        </div>

        <div class="post-bottom">
          <a class="read-more" href="<?php the_permalink(); ?>">继续阅读</a>
          <span class="dot">·</span>
          <span>阅读约需<?php echo esc_html(function_exists('yayu_like_reading_time') ? yayu_like_reading_time() : 1); ?>分钟</span>

          <?php
          // 主分类徽标
          $cat = function_exists('yayu_like_primary_category_name') ? yayu_like_primary_category_name() : '';
          if ($cat):
          ?>
            <span class="dot">·</span>
            <span class="cat-badge"><?php echo esc_html($cat); ?></span>
          <?php endif; ?>
        </div>
      </article>
    <?php endwhile; ?>
  </section>

  <nav class="pagination">
    <?php
    the_posts_pagination(array(
      'mid_size'  => 1,
      'prev_text' => '←',
      'next_text' => '→',
    ));
    ?>
  </nav>

<?php else : ?>
  <p>暂无内容。</p>
<?php endif; ?>

<?php get_footer(); ?>
