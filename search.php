<?php
get_header();

$q     = get_search_query();
$found = isset($GLOBALS['wp_query']->found_posts) ? (int) $GLOBALS['wp_query']->found_posts : 0;
?>

<article class="single-post search-page">
  <header class="single-header">
    <h1 class="single-title">关键词：<span class="search-kw">“<?php echo esc_html($q); ?>”</span></h1>
    <p class="nav-page-desc">
      <?php if ($found > 0) : ?>
        为你找到 <?php echo $found; ?> 条相关结果
      <?php else : ?>
        没有找到相关内容
      <?php endif; ?>
    </p>
  </header>

  <div class="search-wrap">
    <form role="search" method="get" class="search-form" action="<?php echo esc_url(home_url('/')); ?>">
      <label>
        <span class="screen-reader-text">搜索：</span>
        <input type="search" class="search-field" placeholder="搜索…" value="<?php echo esc_attr($q); ?>" name="s" autocomplete="off" />
      </label>
      <input type="submit" class="search-submit" value="搜索" />
    </form>
  </div>

  <?php if (have_posts()) : ?>
    <div class="search-list">
      <?php while (have_posts()) : the_post(); ?>
        <article <?php post_class('search-item'); ?>>
          <a class="search-item-title" href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
          <p class="search-item-excerpt"><?php echo esc_html(wp_trim_words(wp_strip_all_tags(get_the_excerpt()), 80, '…')); ?></p>
          <div class="search-item-meta">
            <time datetime="<?php echo esc_attr(get_the_date('c')); ?>"><?php echo esc_html(get_the_date('Y年m月d日')); ?></time>
            <?php $cats = get_the_category(); if (!empty($cats)) : ?>
              <span class="sep">·</span><a href="<?php echo esc_url(get_category_link($cats[0]->term_id)); ?>"><?php echo esc_html($cats[0]->name); ?></a>
            <?php endif; ?>
          </div>
        </article>
      <?php endwhile; ?>
    </div>

    <nav class="pagination">
      <?php the_posts_pagination(array('mid_size' => 1, 'prev_text' => '←', 'next_text' => '→')); ?>
    </nav>
  <?php else : ?>
    <div class="search-empty">
      <p class="search-empty-tip">可能是词太长，也可能只是我还没写到这里。换个短一点的词，或者从下面走：</p>
      <ul class="search-empty-links">
        <li><a href="<?php echo esc_url(home_url('/')); ?>">文章首页</a></li>
        <li><a href="<?php echo esc_url(get_permalink(898)); ?>">按标签找</a></li>
        <li><a href="<?php echo esc_url(get_permalink(40)); ?>">按时间翻归档</a></li>
        <li><a href="<?php echo esc_url(get_permalink(500)); ?>">看看好链</a></li>
        <li><a href="<?php echo esc_url(get_permalink(37)); ?>">留言告诉我</a></li>
      </ul>
    </div>
  <?php endif; ?>
</article>

<?php get_footer(); ?>
