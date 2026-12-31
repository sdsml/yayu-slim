<?php
/**
 * Template Name: 标签云
 * Template Post Type: page
 * Description: 按标签聚合文章，点击标签查看对应文章列表
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();

$tags = get_tags(array(
    'orderby' => 'count',
    'order'   => 'DESC',
));
$tag_count   = count($tags);
$total_posts = 0;
foreach ($tags as $tag) {
    $total_posts += $tag->count;
}
?>

<article class="single-post links-page">
    <header class="single-header">
        <h1 class="single-title"><?php the_title(); ?></h1>
        <p class="nav-page-desc">
            <?php
            $page_desc = get_post_meta(get_the_ID(), 'page_desc', true);
            echo esc_html(!empty($page_desc) ? $page_desc : '按标签浏览所有文章。');
            ?>
        </p>
    </header>

    <div class="links-wrap">
        <p class="links-total">
            共 <strong><?php echo intval($tag_count); ?></strong> 个标签 · 覆盖 <strong><?php echo intval($total_posts); ?></strong> 篇文章
        </p>

        <?php if (!empty($tags)) : ?>
            <div class="tag-cloud">
                <?php foreach ($tags as $tag) : ?>
                    <a href="<?php echo esc_url(get_tag_link($tag->term_id)); ?>"
                       class="tag-item<?php echo $tag->count <= 2 ? ' is-minor' : ''; ?>">
                        <?php echo esc_html($tag->name); ?><span class="tag-count"><?php echo intval($tag->count); ?></span>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php else : ?>
            <p class="links-total">还没有标签。</p>
        <?php endif; ?>
    </div>
</article>

<?php get_footer(); ?>
