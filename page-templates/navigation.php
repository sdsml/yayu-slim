<?php
/**
 * Template Name: 站点导航（分组链接）
 * Template Post Type: page
 */
if (!defined('ABSPATH')) exit;
get_header();
?>

<article class="single-post nav-page">
  <header class="single-header">
    <h1 class="single-title"><?php the_title(); ?></h1>
    <p class="nav-page-desc">常用网站与朋友链接，按分组整理。</p>
  </header>

  <div class="nav-groups">
    <?php
    // 读取友情链接分类（link_category）
    $terms = get_terms(array(
      'taxonomy'   => 'link_category',
      'hide_empty' => false,
      'orderby'    => 'name',
      'order'      => 'ASC',
    ));

    if (!is_wp_error($terms) && !empty($terms)) :
      foreach ($terms as $term) :
        // 当前分类下的友情链接
        $bookmarks = get_bookmarks(array(
          'category' => $term->term_id,
          'orderby'  => 'name',
          'order'    => 'ASC',
        ));
        if (empty($bookmarks)) continue;
    ?>
      <section class="nav-group">
        <h2><?php echo esc_html($term->name); ?></h2>
        <ul class="nav-links-grid">
          <?php foreach ($bookmarks as $bm) : ?>
            <li>
              <a href="<?php echo esc_url($bm->link_url); ?>" target="_blank" rel="external noopener noreferrer nofollow">
                <span class="title"><?php echo esc_html($bm->link_name); ?></span>

                <?php if (!empty($bm->link_description)) : ?>
                  <span class="desc"><?php echo esc_html($bm->link_description); ?></span>
                <?php else : ?>
                  <span class="desc">
                    <?php
                    // 无描述时显示简化域名
                    echo esc_html(preg_replace('#^https?://#', '', rtrim($bm->link_url, '/')));
                    ?>
                  </span>
                <?php endif; ?>
              </a>
            </li>
          <?php endforeach; ?>
        </ul>
      </section>
    <?php
      endforeach;
    else :
    ?>
      <p>暂无导航链接。请先启用友情链接功能（Link Manager 类插件），再添加链接分类与链接。</p>
    <?php endif; ?>
  </div>
</article>

<?php get_footer(); ?>
