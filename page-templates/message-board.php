<?php
/**
 * Template Name: 留言板
 * Template Post Type: page
 * Description: 展示访客留言列表，提供留言表单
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
            echo esc_html(!empty($page_desc) ? $page_desc : '留下你的足迹，分享你的想法。');
            ?>
        </p>
    </header>

    <div class="links-wrap">

        <!-- ====== 留言统计 ====== -->
        <?php
        $comments_count = get_comments(array(
            'post_id' => get_the_ID(),
            'count'   => true,
            'status'  => 'approve',
        ));
        ?>
        <p class="links-total">当前共收到 <strong><?php echo intval($comments_count); ?></strong> 条留言</p>

        <!-- ====== 留言列表 ====== -->
        <section class="nav-group link-group">
            <h2>留言列表</h2>
            <?php
            $comments = get_comments(array(
                'post_id' => get_the_ID(),
                'status'  => 'approve',
                'order'   => 'DESC',
            ));

            if (!empty($comments)) : ?>
                <ul class="nav-links-grid message-list">
                    <?php foreach ($comments as $comment) : ?>
                        <li class="message-item">
                            <div class="message-header">
<span class="message-author"><?php echo esc_html($comment->comment_author); ?></span>
                                <span class="message-time"><?php echo get_comment_date('Y-m-d H:i', $comment); ?></span>
                            </div>
                            <div class="message-content">
                                <?php echo nl2br(esc_html($comment->comment_content)); ?>
                            </div>
                            <?php if ($comment->comment_author_url) : ?>
                                <div class="message-site">
                                    <a href="<?php echo esc_url($comment->comment_author_url); ?>" target="_blank" rel="noopener noreferrer nofollow"><?php echo esc_url($comment->comment_author_url); ?></a>
                                </div>
                            <?php endif; ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php else : ?>
                <div class="links-empty">
                    <p>还没有留言，来做第一个留言的人吧！</p>
                </div>
            <?php endif; ?>
        </section>

    </div>

    <!-- ====== 留言表单 ====== -->
    <section class="links-apply">
        <h2>留下你的留言</h2>
        <p>欢迎在下方留下你的想法、建议或问题，我会尽快回复。</p>

        <?php
        // 检查是否允许评论
        if (comments_open()) {
            // 自定义评论表单参数
            $commenter = wp_get_current_commenter();
            $req = get_option('require_name_email');
            $aria_req = ($req ? " aria-required='true'" : '');

            $fields = array(
                'author' => '<p class="comment-form-author">' .
                            '<label for="author">名称' . ($req ? ' <span class="required">*</span>' : '') . '</label> ' .
                            '<input id="author" name="author" type="text" value="' . esc_attr($commenter['comment_author']) . '" size="30"' . $aria_req . ' /></p>',
                'email'  => '<p class="comment-form-email">' .
                            '<label for="email">邮箱' . ($req ? ' <span class="required">*</span>' : '') . '</label> ' .
                            '<input id="email" name="email" type="email" value="' . esc_attr($commenter['comment_author_email']) . '" size="30"' . $aria_req . ' /></p>',
                'url'    => '<p class="comment-form-url">' .
                            '<label for="url">网站</label> ' .
                            '<input id="url" name="url" type="url" value="' . esc_attr($commenter['comment_author_url']) . '" size="30" /></p>',
            );

            $comments_args = array(
                'fields'               => $fields,
                'comment_field'        => '<p class="comment-form-comment"><label for="comment">留言内容 <span class="required">*</span></label><textarea id="comment" name="comment" cols="45" rows="6" aria-required="true"></textarea></p>',
                'must_log_in'          => '<p class="must-log-in">' . sprintf(__('请先 <a href="%s">登录</a> 后再留言。'), wp_login_url(apply_filters('the_permalink', get_permalink(get_the_ID())))) . '</p>',
                'logged_in_as'         => '<p class="logged-in-as">' . sprintf(__('以 <a href="%1$s">%2$s</a> 身份登录。 <a href="%3$s">退出</a>'), admin_url('profile.php'), $user_identity, wp_logout_url(apply_filters('the_permalink', get_permalink(get_the_ID())))) . '</p>',
                'comment_notes_before' => '<p class="comment-notes">' . __('你的邮箱不会被公开。') . '</p>',
                'comment_notes_after'  => '',
                'title_reply'          => '',
                'title_reply_to'       => '',
                'cancel_reply_link'    => __('取消回复'),
                'label_submit'         => __('提交留言'),
                'submit_button'        => '<input name="%1$s" type="submit" id="%2$s" class="%3$s" value="%4$s" />',
                'submit_field'         => '<p class="form-submit">%1$s %2$s</p>',
                'format'               => 'html5',
            );

            comment_form($comments_args);
        } else {
            echo '<p style="color: #999; font-size: 15px;">当前页面已关闭留言功能。</p>';
        }
        ?>
    </section>

</article>

<?php get_footer(); ?>