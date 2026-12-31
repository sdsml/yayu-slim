<?php
// 密码保护文章：未输入密码则不显示评论
if ( post_password_required() ) {
  return;
}
$count = intval(get_comments_number());
?>

<section class="comments-wrap">
  <h3 class="comments-title">
    <?php echo $count > 0 ? '本文有 ' . $count . ' 条评论' : '暂无评论'; ?>
  </h3>

  <?php if (have_comments()) : ?>
    <div class="comment-list">
      <?php
      wp_list_comments(array(
        'style'    => 'div',
        'callback' => 'yayu_comment',
      ));
      ?>
    </div>

    <?php if ( get_comment_pages_count() > 1 && get_option('page_comments') ) : ?>
      <div class="comment-pagination">
        <?php paginate_comments_links(); ?>
      </div>
    <?php endif; ?>
  <?php endif; ?>

  <?php
  comment_form(array(
    'title_reply'          => '留下你的评论',
    'label_submit'         => '提交',
    'comment_notes_before' => '',
    'comment_notes_after'  => '',
  ));
  ?>
</section>
