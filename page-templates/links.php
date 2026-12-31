<?php
/**
 * Template Name: 友情链接
 * Template Post Type: page
 * Description: 展示友情链接列表，按分类分组显示，并提供友链申请入口
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>

<article class="single-post links-page">
    <header class="single-header">
        <h1 class="single-title"><?php the_title(); ?></h1>
        <p class="nav-page-desc">
            <?php
            $page_desc = get_post_meta(get_the_ID(), 'page_desc', true);
            echo esc_html(!empty($page_desc) ? $page_desc : '感谢这些优秀站点的陪伴与连接。');
            ?>
        </p>
    </header>

    <div class="links-wrap">
        <?php
        // 获取所有友链分类
        $terms = get_terms(array(
            'taxonomy'   => 'link_category',
            'hide_empty' => false,
            'orderby'    => 'name',
            'order'      => 'ASC',
        ));

        if (!is_wp_error($terms) && !empty($terms)) :
            // 统计友链总数
            $total_count = 0;
            foreach ($terms as $term) {
                $bookmarks = get_bookmarks(array(
                    'category' => $term->term_id,
                    'orderby'  => 'name',
                    'order'    => 'ASC',
                ));
                $total_count += count($bookmarks);
            }
            ?>
            <p class="links-total">当前共收录 <strong><?php echo intval($total_count); ?></strong> 个友链</p>
            <?php

            // 按分类分组渲染友链
            foreach ($terms as $term) :
                $bookmarks = get_bookmarks(array(
                    'category' => $term->term_id,
                    'orderby'  => 'name',
                    'order'    => 'ASC',
                ));

                // 跳过空分类
                if (empty($bookmarks)) {
                    continue;
                }
                ?>
                <section class="nav-group link-group">
                    <h2><?php echo esc_html($term->name); ?></h2>
                    <ul class="nav-links-grid">
                        <?php foreach ($bookmarks as $bookmark) : ?>
                            <li>
                                <a href="<?php echo esc_url($bookmark->link_url); ?>" 
                                   target="_blank" 
                                   rel="external noopener noreferrer nofollow">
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
                <p><?php _e('还没有添加友情链接。', 'text-domain'); ?></p>
                <p><?php _e('请先启用友情链接功能（Link Manager 类插件），再添加链接分类与链接项目。', 'text-domain'); ?></p>
            </div>
        <?php endif; ?>
    </div>

    <!-- 友链申请说明 -->
    <section class="links-apply">
        <h2><?php _e('申请友链', 'text-domain'); ?></h2>
        <p><?php _e('很高兴和非常多的朋友们交流，如果你也想加入友链，可以在下方留言，我会统一添加。', 'text-domain'); ?></p>

        <h3><?php _e('本站信息', 'text-domain'); ?></h3>
        <ul class="site-link-meta">
            <li><strong><?php _e('昵称：', 'text-domain'); ?></strong>思迈时光</li>
            <li><strong><?php _e('网站地址：', 'text-domain'); ?></strong><a href="https://blog.sdsml.top" target="_blank" rel="noopener noreferrer">https://blog.sdsml.top</a></li>
            <li><strong><?php _e('头像图片 URL：', 'text-domain'); ?></strong><a href="https://cdn.sdsml.top/2026/01/22/69719301af086.jpg" target="_blank" rel="noopener noreferrer">https://cdn.sdsml.top/2026/01/22/69719301af086.jpg</a></li>
            <li><strong><?php _e('RSS 地址：', 'text-domain'); ?></strong><a href="https://blog.sdsml.top/feed/" target="_blank" rel="noopener noreferrer">https://blog.sdsml.top/feed/</a></li>
            <li><strong><?php _e('描述：', 'text-domain'); ?></strong><?php _e('于思考中前行，于时光里生长', 'text-domain'); ?></li>
        </ul>
    </section>

    <?php
    // 友链页开启评论区（用于申请友链）
    if (comments_open() || get_comments_number()) {
        comments_template();
    }
    ?>
</article>

<?php get_footer(); ?>