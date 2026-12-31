<?php
/**
 * Template Name: 导航页
 * Template Post Type: page
 * Description: 展示常用网站导航，按分类分组显示，支持站点图标
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>

<style>
/* ====== 导航页专属样式 ====== */

/* 导航头像容器 - 统一大小 */
.nav-avatar {
    flex-shrink: 0;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 44px;
    height: 44px;
    border-radius: 8px;
    overflow: hidden;
    background: #f0f2f5;
}

/* 导航图标图片 */
.nav-icon {
    width: 44px;
    height: 44px;
    object-fit: cover;
    display: block;
}

/* 导航图标占位符（首字母） */
.nav-icon-placeholder {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 44px;
    height: 44px;
    font-size: 18px;
    font-weight: 600;
    color: #4a90d9;
    background: #e8edf5;
    border-radius: 8px;
    flex-shrink: 0;
}

/* 导航卡片布局 */
.nav-grid .nav-item a {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 16px;
    text-decoration: none;
    color: #333;
    border-radius: 8px;
    transition: background 0.2s;
}

.nav-grid .nav-item a:hover {
    background: #f5f7fa;
}

.nav-grid .nav-item .title {
    font-weight: 600;
    font-size: 15px;
    color: #222;
}

.nav-grid .nav-item .desc {
    font-size: 13px;
    color: #999;
    display: block;
    margin-top: 2px;
}

/* 响应式调整 */
@media (max-width: 600px) {
    .nav-avatar,
    .nav-icon,
    .nav-icon-placeholder {
        width: 36px;
        height: 36px;
    }
    .nav-icon-placeholder {
        font-size: 14px;
    }
    .nav-grid .nav-item a {
        padding: 10px 12px;
        gap: 10px;
    }
    .nav-grid .nav-item .title {
        font-size: 14px;
    }
    .nav-grid .nav-item .desc {
        font-size: 12px;
    }
}
</style>

<article class="single-post links-page">
    <header class="single-header">
        <h1 class="single-title"><?php the_title(); ?></h1>
        <p class="nav-page-desc">
            <?php
            $page_desc = get_post_meta(get_the_ID(), 'page_desc', true);
            echo esc_html(!empty($page_desc) ? $page_desc : '精选常用网站，方便快速访问。');
            ?>
        </p>
    </header>

    <div class="links-wrap">

        <!-- ====== 导航统计 ====== -->
        <?php
        $nav_terms = get_terms(array(
            'taxonomy'   => 'link_category',
            'hide_empty' => false,
            'orderby'    => 'name',
            'order'      => 'ASC',
        ));

        $total_count = 0;
        if (!is_wp_error($nav_terms) && !empty($nav_terms)) {
            foreach ($nav_terms as $term) {
                $bookmarks = get_bookmarks(array(
                    'category' => $term->term_id,
                    'orderby'  => 'name',
                    'order'    => 'ASC',
                ));
                $total_count += count($bookmarks);
            }
        }
        ?>
        <p class="links-total">当前共收录 <strong><?php echo intval($total_count); ?></strong> 个导航站点</p>

        <!-- ====== 导航分类列表 ====== -->
        <?php
        if (!is_wp_error($nav_terms) && !empty($nav_terms)) :
            foreach ($nav_terms as $term) :
                $bookmarks = get_bookmarks(array(
                    'category' => $term->term_id,
                    'orderby'  => 'name',
                    'order'    => 'ASC',
                ));

                if (empty($bookmarks)) {
                    continue;
                }
                ?>
                <section class="nav-group link-group">
                    <h2><?php echo esc_html($term->name); ?></h2>
                    <ul class="nav-links-grid nav-grid">
                        <?php foreach ($bookmarks as $bookmark) : 
                            $first_char = mb_substr($bookmark->link_name, 0, 1);
                            ?>
                            <li class="nav-item">
                                <a href="<?php echo esc_url($bookmark->link_url); ?>" 
                                   target="_blank" 
                                   rel="external noopener noreferrer nofollow"
                                   title="<?php echo esc_attr($bookmark->link_description); ?>">
                                    <span class="title"><?php echo esc_html($bookmark->link_name); ?></span>
                                    <?php if (!empty($bookmark->link_description)) : ?>
                                        <span class="desc"><?php echo esc_html($bookmark->link_description); ?></span>
                                    <?php else : ?>
                                        <span class="desc"><?php echo esc_html(preg_replace('#^https?://#', '', rtrim($bookmark->link_url, '/'))); ?></span>
                                    <?php endif; ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </section>
            <?php endforeach; ?>
        <?php else : ?>
            <div class="links-empty">
                <p><?php _e('还没有添加导航站点。', 'text-domain'); ?></p>
                <p><?php _e('请先启用链接功能（Link Manager 类插件），再添加链接分类与链接项目。', 'text-domain'); ?></p>
            </div>
        <?php endif; ?>
    </div>

    <!-- ====== 申请收录 ====== -->
    <section class="links-apply">
        <h2><?php _e('申请收录', 'text-domain'); ?></h2>
        <p><?php _e('如果你有好的网站想要收录到导航中，可以在下方留言，我会统一审核添加。', 'text-domain'); ?></p>

        <h3><?php _e('申请格式', 'text-domain'); ?></h3>
        <ul class="site-link-meta">
            <li><strong><?php _e('站点名称：', 'text-domain'); ?></strong>你的网站名称</li>
            <li><strong><?php _e('站点地址：', 'text-domain'); ?></strong>https://example.com</li>
            <li><strong><?php _e('站点描述：', 'text-domain'); ?></strong>一句话介绍你的网站</li>
            <li><strong><?php _e('分类：', 'text-domain'); ?></strong>博客 / 技术 / 资源 / 其他</li>
        </ul>
    </section>

    <?php
    if (comments_open() || get_comments_number()) {
        comments_template();
    }
    ?>
</article>

<?php get_footer(); ?>