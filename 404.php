<?php
if (!defined('ABSPATH')) exit;
get_header();
?>

<section class="not-found">
  <header class="page-header">
    <h1>404</h1>
    <p>这个地址没有内容——可能是我改过链接，也可能是地址敲错了。</p>
  </header>

  <div class="page-content">
    <p>可以试试这几个入口：</p>
    <ul>
      <li><a href="<?php echo esc_url(home_url('/')); ?>">文章首页</a></li>
      <li><a href="<?php echo esc_url(home_url('/archives/')); ?>">按时间归档</a></li>
      <li><a href="<?php echo esc_url(home_url('/page-tags/')); ?>">按标签找</a></li>
      <li><a href="<?php echo esc_url(home_url('/goodlinks/')); ?>">好链</a></li>
      <li><a href="<?php echo esc_url(home_url('/links/')); ?>">友圈</a></li>
    </ul>
    <p>或者直接搜：</p>
    <?php get_search_form(); ?>
  </div>
</section>

<?php get_footer(); ?>
