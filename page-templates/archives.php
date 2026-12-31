<?php
/**
 * Template Name: 文章归档（按年月）
 * Template Post Type: page
 */
if (!defined('ABSPATH')) exit;
get_header();
?>

<article class="single-post">
  <header class="single-header">
    <h1 class="single-title"><?php the_title(); ?></h1>
  </header>

  <div class="archive-groups">
    <?php
    // 一次性取所有文章（比每月循环WP_Query更省查询）
    $all_posts = get_posts(array(
      'post_type'           => 'post',
      'post_status'         => 'publish',
      'numberposts'         => -1,
      'orderby'             => 'date',
      'order'               => 'DESC',
      'no_found_rows'       => true,
      'ignore_sticky_posts' => true,
    ));

    if (!empty($all_posts)) :
      $groups = array();

      // 按 “Y年n月” 分组
      foreach ($all_posts as $p) {
        $key = get_the_date('Y年n月', $p);
        if (!isset($groups[$key])) $groups[$key] = array();
        $groups[$key][] = $p;
      }

      foreach ($groups as $month_label => $posts_in_month) :
    ?>
      <section class="archive-group">
        <h2><?php echo esc_html($month_label); ?></h2>
        <ul>
          <?php foreach ($posts_in_month as $p) : ?>
            <li>
              <time datetime="<?php echo esc_attr(get_the_date('c', $p)); ?>">
                <?php echo esc_html(get_the_date('m-d', $p)); ?>
              </time>
              <a href="<?php echo esc_url(get_permalink($p)); ?>">
                <?php echo esc_html(get_the_title($p)); ?>
              </a>
            </li>
          <?php endforeach; ?>
        </ul>
      </section>
    <?php
      endforeach;
    else :
      echo '<p>暂无归档内容。</p>';
    endif;
    ?>
  </div>
</article>

<?php get_footer(); ?>
