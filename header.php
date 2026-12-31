<?php if (!defined('ABSPATH')) exit; ?>
<!doctype html>
<html <?php language_attributes(); ?> data-theme="light">
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="icon" href="<?php echo esc_url(get_template_directory_uri()); ?>/assets/img/icon-book-light-32.png" type="image/png" sizes="32x32" media="(prefers-color-scheme: light)">
  <link rel="icon" href="<?php echo esc_url(get_template_directory_uri()); ?>/assets/img/icon-book-dark-32.png" type="image/png" sizes="32x32" media="(prefers-color-scheme: dark)">
  <link rel="apple-touch-icon" href="<?php echo esc_url(get_template_directory_uri()); ?>/assets/img/apple-touch-icon.png">
  <?php
  // 预连接域名由站点通过 yayu_slim_preconnect 过滤器注入，主题本身不绑定任何域名
  foreach ((array) apply_filters('yayu_slim_preconnect', array()) as $origin) {
    printf('<link rel="preconnect" href="%s" crossorigin>\n', esc_url($origin));
    printf('<link rel="dns-prefetch" href="%s">\n', esc_url($origin));
  }
  ?>
  <link rel="icon" href="/favicon.ico" sizes="any">
  <meta name="theme-color" content="#faf8f1" media="(prefers-color-scheme: light)">
  <meta name="theme-color" content="#14130f" media="(prefers-color-scheme: dark)">
  <link rel="manifest" href="/site.webmanifest">
  <?php
  // 社交分享卡片（Open Graph / Twitter Card）
  $og_title = wp_get_document_title();
  $og_desc  = get_bloginfo('description');
  if (is_front_page()) { $og_desc = '思迈时光个人博客，记录每一刻思考的闪光，于生活中探索成长，于时光里沉淀美好。'; }
  $og_img   = get_template_directory_uri() . '/assets/img/og-cover.jpg';
  $og_type  = 'website';
  if (is_singular()) {
    global $post;
    $raw = has_excerpt($post) ? get_the_excerpt($post) : wp_strip_all_tags(strip_shortcodes($post->post_content));
    $raw = trim(preg_replace('/\s+/u', ' ', $raw));
    if ($raw !== '') { $og_desc = mb_substr($raw, 0, 110); }
    $has_thumb = false;
    if (has_post_thumbnail($post)) {
      $u = wp_get_attachment_image_url(get_post_thumbnail_id($post), 'large');
      if ($u) { $og_img = $u; $has_thumb = true; }
    }
    // 没有特色图时，取正文第一张图
    if (!$has_thumb && preg_match('/<img[^>]+src=["\']([^"\']+)["\']/i', $post->post_content, $m)) {
      $og_img = $m[1];
    }
    if (is_single()) { $og_type = 'article'; }
  }
  $og_url = is_singular() ? get_permalink() : home_url('/');
  ?>
  <meta property="og:type" content="<?php echo esc_attr($og_type); ?>">
  <meta property="og:site_name" content="<?php echo esc_attr(get_bloginfo('name')); ?>">
  <meta property="og:title" content="<?php echo esc_attr($og_title); ?>">
  <meta property="og:description" content="<?php echo esc_attr($og_desc); ?>">
  <meta property="og:url" content="<?php echo esc_url($og_url); ?>">
  <meta property="og:image" content="<?php echo esc_url($og_img); ?>">
  <meta name="twitter:card" content="summary_large_image">
  <?php wp_head(); // 主题/插件注入头部资源 ?>
</head>
<body id="top" <?php body_class(); ?>>
<a class="skip-link" href="#main">跳到正文</a>
<?php wp_body_open(); // WP 5.2+ 推荐钩子 ?>
	
<header class="site-header">
  <div class="header-bar">
    <div class="guide">
      <?php if (is_front_page() || is_home()) : ?>
        <a class="g-home" href="<?php echo esc_url(home_url('/')); ?>">首页</a>
      <?php else : ?>
        <a class="g-home" href="<?php echo esc_url(home_url('/')); ?>"><span class="gh-arrow">&larr;</span><span class="gh-name"><?php bloginfo('name'); ?></span></a>
      <?php endif; ?>
      <span class="bar-sep">｜</span>
      <a class="g-search" href="<?php echo esc_url(home_url('/search/')); ?>">搜索</a>
      <span class="bar-sep sep-search">｜</span>
      <a class="g-tags" href="<?php echo esc_url(home_url('/page-tags/')); ?>">标签</a>
      <span class="bar-sep sep-tags">｜</span>
      <a href="#site-menu">导航 &darr;</a>
    </div>
    <div class="top-nav">
      <?php if (has_nav_menu('header_top')) : ?>
        <?php wp_nav_menu(array('theme_location' => 'header_top', 'container' => false, 'menu_class' => 'tmenu', 'depth' => 1)); ?>
      <?php else : ?>
        <a href="<?php echo esc_url(home_url('/archives/')); ?>">归档</a>
        <a href="<?php echo esc_url(home_url('/links/')); ?>">友圈</a>
        <a href="<?php echo esc_url(home_url('/message-board/')); ?>">留言</a>
        <a href="<?php echo esc_url(home_url('/about/')); ?>">关于</a>
      <?php endif; ?><button class="theme-toggle" type="button" aria-label="切换深浅色">◐</button>
      <button class="mobile-menu-btn" type="button" aria-label="打开菜单" aria-expanded="false" aria-controls="mobile-drawer">☰</button>
    </div>
  </div>

  <?php if (is_front_page() || is_home()) : ?>
  <div class="header-brand">
    <h1 class="site-name-h1"><a class="site-name" href="<?php echo esc_url(home_url('/')); ?>"><?php bloginfo('name'); ?></a></h1>
    <?php if (get_bloginfo('description')) : ?>
      <p class="site-lead"><?php bloginfo('description'); ?></p>
    <?php endif; ?>
  </div>
  <?php endif; ?>
</header>

<!-- 移动抽屉菜单 -->
<div id="mobile-drawer" class="mobile-drawer" aria-hidden="true">
  <div class="mobile-drawer-mask"></div>
  <aside class="mobile-drawer-panel">
    <button class="mobile-drawer-close" type="button" aria-label="关闭菜单">✕</button>
    <?php
    wp_nav_menu(array(
      'theme_location' => 'mobile',
      'container'      => false,
      'menu_class'     => 'mobile-menu',
      'fallback_cb'    => '__return_false'
    ));
    ?>
  </aside>
</div>

<main id="main" class="site-main container">
