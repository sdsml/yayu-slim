<?php
/**
 * Template Name: 搜索页
 * Template Post Type: page
 * Description: 只有一个搜索框的极简搜索页
 */
if (!defined('ABSPATH')) exit;
get_header();

$total = wp_count_posts('post')->publish;
?>

<article class="single-post search-page">
  <header class="single-header">
    <h1 class="single-title"><?php the_title(); ?></h1>
    <p class="nav-page-desc">输入关键词，找你想看的内容。</p>
  </header>

  <div class="search-wrap">
    <form role="search" method="get" class="search-form" action="<?php echo esc_url(home_url('/')); ?>">
      <label>
        <span class="screen-reader-text">搜索：</span>
        <input type="search" class="search-field" placeholder="搜索…" value="" name="s" autocomplete="off" />
      </label>
      <input type="submit" class="search-submit" value="搜索" />
    </form>
    <p class="search-tips">
      站内共 <strong><?php echo intval($total); ?></strong> 篇文章，也可以
      <a href="<?php echo esc_url(home_url('/page-tags/')); ?>">按标签</a> 或
      <a href="<?php echo esc_url(home_url('/archives/')); ?>">按月归档</a> 浏览。
    </p>
  </div>
</article>

<?php get_footer(); ?>
