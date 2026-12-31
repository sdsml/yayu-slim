<?php
if (!defined('ABSPATH')) exit;

function yayu_like_setup() {
  add_theme_support('title-tag');
  add_theme_support('post-thumbnails');
  add_theme_support('custom-logo', array(
    'height' => 64, 'width' => 240, 'flex-height' => true, 'flex-width' => true,
  ));
  add_theme_support('html5', array('search-form','comment-form','comment-list','gallery','caption','style','script'));

  register_nav_menus(array(
    'primary' => '主导航（暂未使用）',
    'footer'  => '页脚导航（网站导航）',
    'mobile'  => '移动端抽屉菜单',
    'header_top' => '页眉右侧导航',
  ));

  add_image_size('yayu-card', 1200, 700, true);
}
add_action('after_setup_theme', 'yayu_like_setup');

function yayu_like_enqueue_assets() {
  $css_file = get_template_directory() . '/assets/css/main.css';
  $js_file  = get_template_directory() . '/assets/js/main.js';

  wp_enqueue_style(
    'yayu-like-main',
    get_template_directory_uri() . '/assets/css/main.css',
    array(),
    file_exists($css_file) ? filemtime($css_file) : '1.0.3'
  );

  wp_enqueue_script(
    'yayu-like-main',
    get_template_directory_uri() . '/assets/js/main.js',
    array(),
    file_exists($js_file) ? filemtime($js_file) : '1.0.3',
    true
  );

  // 给前端脚本提供 REST 根地址（Customizer 预览脚本可复用）
  wp_localize_script('yayu-like-main', 'wpApiSettings', array(
    'root' => esc_url_raw(rest_url()),
  ));

  if (is_singular() && comments_open() && get_option('thread_comments')) {
    wp_enqueue_script('comment-reply');
  }
}
add_action('wp_enqueue_scripts', 'yayu_like_enqueue_assets');

add_filter('excerpt_length', function() { return 90; }, 999);
add_filter('excerpt_more', function() { return '…'; });

function yayu_like_reading_time($post_id = null) {
  $post_id = $post_id ?: get_the_ID();
  $text = wp_strip_all_tags(get_post_field('post_content', $post_id), true);
  return max(1, (int) ceil(mb_strlen($text, 'UTF-8') / 300));
}
function yayu_like_primary_category_name($post_id = null) {
  $cats = get_the_category($post_id ?: get_the_ID());
  return !empty($cats) ? $cats[0]->name : '';
}
function yayu_like_is_photo_post($post_id = null) {
  $cats = get_the_category($post_id ?: get_the_ID());
  if (empty($cats)) return false;
  foreach ($cats as $cat) {
    foreach (array('照片','摄影','光影','图集','相册') as $kw) {
      if (mb_strpos($cat->name, $kw) !== false) return true;
    }
  }
  return false;
}

/* Customizer */
function yayu_like_customize_register($wp_customize) {
  $wp_customize->add_section('yayu_like_home_section', array('title' => 'Yayu Like 首页引言', 'priority' => 161));
  $wp_customize->add_setting('home_intro_text', array('default'=>'茶余饭后，闲情雅致','sanitize_callback'=>'sanitize_text_field'));
  $wp_customize->add_control('home_intro_text', array('label'=>'首页一句话','section'=>'yayu_like_home_section','type'=>'text'));
  $wp_customize->add_setting('home_intro_sub', array('default'=>'','sanitize_callback'=>'sanitize_text_field'));
  $wp_customize->add_control('home_intro_sub', array('label'=>'副标题（可选）','section'=>'yayu_like_home_section','type'=>'text'));

  $wp_customize->add_section('yayu_like_footer_pro', array('title'=>'Yayu Like 页脚设置 Pro','priority'=>162));

  $fields = array(
    'footer_line1_left'    => '第1行-左侧文本',
    'footer_backtop_text'  => '第1行-返回顶部文字',
    'footer_license_text'  => '第2行-版权协议文本',
    'footer_license_link'  => '第2行-版权协议链接',
    'footer_line3_text'    => '第3行-技术说明',
    'footer_icp_text'      => '第4行-ICP备案文本',
    'footer_icp_link'      => '第4行-ICP备案链接',
    'footer_police_text'   => '第4行-公安备案文本',
    'footer_police_link'   => '第4行-公安备案链接',
    'footer_record_extra'  => '第4行-附加备案文本',
    'footer_badges_text'   => '第5行-文本徽章回退（|分隔）',
    'footer_cdn_text'      => '第6行-CDN说明文本',
    'footer_cdn_link_text' => '第6行-CDN服务商名称',
    'footer_cdn_link'      => '第6行-CDN服务商链接',
  );

  foreach ($fields as $id => $label) {
    $is_url = in_array($id, array('footer_license_link','footer_icp_link','footer_police_link','footer_cdn_link'), true);
    $wp_customize->add_setting($id, array(
      'default' => '',
      'sanitize_callback' => $is_url ? 'esc_url_raw' : 'sanitize_text_field',
    ));
    $wp_customize->add_control($id, array('label'=>$label,'section'=>'yayu_like_footer_pro','type'=>'text'));
  }

  // 图标上传（备案 + CDN logo）
  foreach (array(
    'footer_icp_icon' => '第4行-ICP备案图标',
    'footer_record_extra_icon' => '第4行-附加备案图标',
    'footer_police_icon' => '第4行-公安备案图标',
    'footer_cdn_logo' => '第6行-CDN服务商图标',
  ) as $k => $v) {
    $wp_customize->add_setting($k, array('default'=>'','sanitize_callback'=>'absint'));
    $wp_customize->add_control(new WP_Customize_Media_Control($wp_customize, $k, array(
      'label'=>$v,'section'=>'yayu_like_footer_pro','mime_type'=>'image'
    )));
  }

  // 实时预览 transport
  foreach (array(
    'footer_cdn_link',
    'footer_cdn_link_text',
    'footer_cdn_logo',
    'footer_icp_text',
    'footer_icp_link',
    'footer_icp_icon',
    'footer_police_text',
    'footer_police_link',
    'footer_police_icon',
  ) as $setting_id) {
    $setting = $wp_customize->get_setting($setting_id);
    if ($setting) {
      $setting->transport = 'postMessage';
    }
  }
}
add_action('customize_register', 'yayu_like_customize_register');

/**
 * Customizer 预览脚本
 */
function yayu_like_customizer_preview_js() {
  $file = get_template_directory() . '/assets/js/customizer-preview.js';
  wp_enqueue_script(
    'yayu-like-customizer-preview',
    get_template_directory_uri() . '/assets/js/customizer-preview.js',
    array('customize-preview'),
    file_exists($file) ? filemtime($file) : '1.0.0',
    true
  );
}
add_action('customize_preview_init', 'yayu_like_customizer_preview_js');

/* 后台拖拽徽章 */
function yayu_like_admin_menu() {
  add_menu_page('Yayu Like 设置','Yayu Like 设置','manage_options','yayu-like-settings','yayu_like_settings_page_render','dashicons-admin-generic',62);
}
add_action('admin_menu', 'yayu_like_admin_menu');

function yayu_like_admin_assets($hook) {
  if ($hook !== 'toplevel_page_yayu-like-settings') return;
  wp_enqueue_media();
  wp_enqueue_script('jquery-ui-sortable');

  $admin_css = get_template_directory() . '/assets/admin/footer-badges.css';
  $admin_js  = get_template_directory() . '/assets/admin/footer-badges.js';

  wp_enqueue_style('yayu-like-admin-badges', get_template_directory_uri() . '/assets/admin/footer-badges.css', array(), file_exists($admin_css) ? filemtime($admin_css) : '1.0.3');
  wp_enqueue_script('yayu-like-admin-badges', get_template_directory_uri() . '/assets/admin/footer-badges.js', array('jquery', 'jquery-ui-sortable'), file_exists($admin_js) ? filemtime($admin_js) : '1.0.3', true);
}
add_action('admin_enqueue_scripts', 'yayu_like_admin_assets');

function yayu_like_get_default_badges() {
  $items = array();
  for ($i=1; $i<=6; $i++) {
    $items[] = array('id'=>uniqid('badge_', true),'enabled'=>0,'img_id'=>0,'img_url'=>'','text'=>'','link'=>'');
  }
  return $items;
}
function yayu_like_get_badges_option() {
  $badges = get_option('yayu_like_footer_badges', array());
  if (!is_array($badges) || empty($badges)) $badges = yayu_like_get_default_badges();
  return $badges;
}
function yayu_like_sanitize_badges($input) {
  $output = array();
  if (!is_array($input)) return $output;
  foreach ($input as $row) {
    $enabled = !empty($row['enabled']) ? 1 : 0;
    $img_id  = isset($row['img_id']) ? absint($row['img_id']) : 0;
    $text    = isset($row['text']) ? sanitize_text_field($row['text']) : '';
    $link    = isset($row['link']) ? esc_url_raw($row['link']) : '';
    $id      = isset($row['id']) ? sanitize_text_field($row['id']) : uniqid('badge_', true);
    $img_url = $img_id ? wp_get_attachment_image_url($img_id, 'full') : '';
    if ($enabled || $img_id || $text || $link) {
      $output[] = array('id'=>$id,'enabled'=>$enabled,'img_id'=>$img_id,'img_url'=>$img_url ? esc_url_raw($img_url) : '','text'=>$text,'link'=>$link);
    }
  }
  return $output;
}
function yayu_like_settings_page_render() {
  if (!current_user_can('manage_options')) return;
  if (isset($_POST['yayu_like_save_badges'])) {
    check_admin_referer('yayu_like_save_badges_nonce');
    $raw = isset($_POST['badges']) ? wp_unslash($_POST['badges']) : array();
    update_option('yayu_like_footer_badges', yayu_like_sanitize_badges($raw));
    echo '<div class="notice notice-success is-dismissible"><p>已保存页脚徽章设置。</p></div>';
  }
  $badges = yayu_like_get_badges_option();
  ?>
  <div class="wrap yayu-like-settings">
    <h1>Yayu Like 设置</h1>
    <p>拖拽排序页脚徽章，支持上传图标、填写文本与链接。</p>
    <form method="post">
      <?php wp_nonce_field('yayu_like_save_badges_nonce'); ?>
      <ul id="yayu-badges-sortable" class="yayu-badges-sortable">
        <?php foreach ($badges as $index => $badge): ?>
        <li class="yayu-badge-item">
          <div class="drag-handle" title="拖拽排序">☰</div>
          <input type="hidden" name="badges[<?php echo $index; ?>][id]" value="<?php echo esc_attr($badge['id'] ?? uniqid('badge_',true)); ?>">
          <label class="inline"><input type="checkbox" name="badges[<?php echo $index; ?>][enabled]" value="1" <?php checked(!empty($badge['enabled']), true); ?>> 启用</label>
          <div class="badge-media">
            <input type="hidden" class="badge-img-id" name="badges[<?php echo $index; ?>][img_id]" value="<?php echo esc_attr($badge['img_id'] ?? 0); ?>">
            <img class="badge-preview" src="<?php echo !empty($badge['img_url']) ? esc_url($badge['img_url']) : ''; ?>" alt="" <?php echo !empty($badge['img_url']) ? '' : 'style="display:none;"'; ?>>
            <button type="button" class="button select-badge-image">上传/选择图标</button>
            <button type="button" class="button remove-badge-image">移除图标</button>
          </div>
          <p><label>文本：</label><input type="text" class="regular-text" name="badges[<?php echo $index; ?>][text]" value="<?php echo esc_attr($badge['text'] ?? ''); ?>"></p>
          <p><label>链接：</label><input type="url" class="regular-text" name="badges[<?php echo $index; ?>][link]" value="<?php echo esc_url($badge['link'] ?? ''); ?>"></p>
        </li>
        <?php endforeach; ?>
      </ul>
      <p><button type="button" class="button" id="yayu-add-badge">+ 新增一项</button></p>
      <p><button type="submit" name="yayu_like_save_badges" class="button button-primary">保存设置</button></p>
    </form>
  </div>
  <script type="text/template" id="yayu-badge-item-template">
    <li class="yayu-badge-item">
      <div class="drag-handle" title="拖拽排序">☰</div>
      <input type="hidden" name="badges[__INDEX__][id]" value="badge___RAND__">
      <label class="inline"><input type="checkbox" name="badges[__INDEX__][enabled]" value="1" checked> 启用</label>
      <div class="badge-media">
        <input type="hidden" class="badge-img-id" name="badges[__INDEX__][img_id]" value="">
        <img class="badge-preview" src="" alt="" style="display:none;">
        <button type="button" class="button select-badge-image">上传/选择图标</button>
        <button type="button" class="button remove-badge-image">移除图标</button>
      </div>
      <p><label>文本：</label><input type="text" class="regular-text" name="badges[__INDEX__][text]" value=""></p>
      <p><label>链接：</label><input type="url" class="regular-text" name="badges[__INDEX__][link]" value=""></p>
    </li>
  </script>
  <?php
}
function yayu_like_get_footer_badges() {
  $badges = yayu_like_get_badges_option();
  $result = array();
  foreach ($badges as $b) {
    if (empty($b['enabled'])) continue;
    $img_id = !empty($b['img_id']) ? absint($b['img_id']) : 0;
    $text = !empty($b['text']) ? sanitize_text_field($b['text']) : '';
    $link = !empty($b['link']) ? esc_url($b['link']) : '';
    if (!$img_id && $text === '') continue;
    $img_html = $img_id ? wp_get_attachment_image($img_id, 'full', false, array('class'=>'badge-img','loading'=>'lazy','alt'=>esc_attr($text ?: 'badge'))) : '';
    $result[] = array('img_html'=>$img_html,'text'=>$text,'link'=>$link);
  }
  return $result;
}

/* 列表卡片封面：特色图优先，否则取正文首图；都没有则不输出 */
if (!function_exists('yayu_card_cover')) {
    function yayu_card_cover($post_id = null) {
        $post_id = $post_id ? (int) $post_id : get_the_ID();
        if (!$post_id) { return ''; }
        if (has_post_thumbnail($post_id)) {
            $img = get_the_post_thumbnail($post_id, 'yayu-card', array('loading' => 'lazy', 'decoding' => 'async', 'alt' => ''));
            if ($img) { return $img; }
        }
        $content = (string) get_post_field('post_content', $post_id);
        if (preg_match_all('/<img\b[^>]*>/i', $content, $m)) {
            foreach ($m[0] as $tag) {
                $src = '';
                if (preg_match('/\bdata-original=["\']([^"\']+)["\']/i', $tag, $d)) { $src = $d[1]; }
                elseif (preg_match('/\bsrc=["\']([^"\']+)["\']/i', $tag, $s)) { $src = $s[1]; }
                if ($src === '') { continue; }
                if (preg_match('/emotion|smiley|gravatar|avatar|\/icon|loading\.gif|spinner|placeholder/i', $src)) { continue; }
                if (preg_match('/\bwidth=["\']?([0-9]{1,2})\b/i', $tag)) { continue; }
                return '<img class="card-cover-img" src="' . esc_url($src) . '" alt="" loading="lazy" decoding="async">';
            }
        }
        return '';
    }
}

// 前台列表（首页/归档/搜索）不展示设置了密码的文章
add_action('pre_get_posts', function ($q) {
    if (is_admin() || !$q->is_main_query()) return;
    if ($q->is_singular()) return;
    $q->set('has_password', false);
});

/**
 * 评论回调：无头像，昵称 + 时间 + 内容 + 回复
 */
function yayu_comment($comment, $args, $depth) {
    ?>
    <div id="comment-<?php comment_ID(); ?>" <?php comment_class('c-item'); ?>>
      <article class="c-body">
        <div class="c-meta">
          <b class="c-author"><?php echo get_comment_author_link(); ?></b>
          <span class="c-time"><time datetime="<?php echo esc_attr(get_comment_time('c')); ?>"><?php echo esc_html(get_comment_date('Y年n月j日')); ?> <?php echo esc_html(get_comment_time('H:i')); ?></time></span>
        </div>
        <div class="c-content"><?php comment_text(); ?></div>
        <?php if (0 != $args['max_depth'] && $depth < $args['max_depth']) : ?>
          <div class="c-reply"><?php comment_reply_link(array_merge($args, array('depth' => $depth, 'max_depth' => $args['max_depth'], 'reply_text' => '回复'))); ?></div>
        <?php endif; ?>
      </article>
    </div>
    <?php
}

// ===== 光影集：照片条目（后台「光影集」菜单，per-photo） =====
add_action('init', function () {
    register_post_type('photo', array(
        'labels' => array(
            'name'               => '光影集',
            'singular_name'      => '照片',
            'menu_name'          => '光影集',
            'add_new'            => '新增照片',
            'add_new_item'       => '新增照片',
            'edit_item'          => '编辑照片',
            'new_item'           => '新照片',
            'all_items'          => '全部照片',
            'search_items'       => '搜索照片',
            'not_found'          => '还没有照片',
            'not_found_in_trash' => '回收站里没有照片',
        ),
        'public'        => false,
        'show_ui'       => true,
        'show_in_menu'  => true,
        'menu_position' => 21,
        'menu_icon'     => 'dashicons-format-gallery',
        'supports'      => array('title', 'thumbnail', 'page-attributes'),
        'has_archive'   => false,
        'rewrite'       => false,
        'query_var'     => false,
        'show_in_rest'  => true,
    ));
}, 9);

// ===== 光影集：后台列表缩略图 / 顺序列，新增自动排到末尾 =====
add_filter('manage_photo_posts_columns', function ($cols) {
    $new = array();
    foreach ($cols as $k => $v) {
        if ($k === 'title') { $new['gy_thumb'] = '照片'; }
        $new[$k] = $v;
        if ($k === 'title') { $new['gy_order'] = '顺序'; }
    }
    return $new;
});
add_action('manage_photo_posts_custom_column', function ($col, $post_id) {
    if ($col === 'gy_thumb') {
        $t = get_post_thumbnail_id($post_id);
        echo $t ? wp_get_attachment_image($t, 'thumbnail', false, array('style' => 'width:72px;height:54px;object-fit:cover;border-radius:2px;display:block')) : '—';
    } elseif ($col === 'gy_order') {
        echo (int) get_post_field('menu_order', $post_id);
    }
}, 10, 2);
add_action('pre_get_posts', function ($q) {
    if (!is_admin() || !$q->is_main_query()) return;
    if ($q->get('post_type') === 'photo') {
        $q->set('orderby', 'menu_order');
        $q->set('order', 'ASC');
    }
});
function gy_photo_auto_order($post_id, $post, $update) {
    if (wp_is_post_revision($post_id)) return;
    if ($post->post_status !== 'publish') return;
    if ((int) $post->menu_order !== 0) return;
    global $wpdb;
    $max = (int) $wpdb->get_var("SELECT MAX(menu_order) FROM {$wpdb->posts} WHERE post_type='photo' AND post_status='publish' AND ID != " . (int) $post_id);
    if ($max > 0) {
        remove_action('save_post_photo', 'gy_photo_auto_order', 20);
        wp_update_post(array('ID' => $post_id, 'menu_order' => $max + 1));
        add_action('save_post_photo', 'gy_photo_auto_order', 20, 3);
    }
}
add_action('save_post_photo', 'gy_photo_auto_order', 20, 3);

/**
 * 私密文章标题不加「私密：」前缀，标题保持干净
 */
add_filter( 'private_title_format', function () {
	return '%s';
} );

/**
 * 外链安全：带 target=_blank 的链接自动补 rel
 */
add_filter( 'the_content', 'yayu_external_link_rel', 20 );
function yayu_external_link_rel( $content ) {
	if ( is_admin() || empty( $content ) ) {
		return $content;
	}
	return preg_replace_callback( '/<a\b([^>]*)>/i', function ( $m ) {
		$attrs = $m[1];
		if ( stripos( $attrs, 'target="_blank"' ) === false ) {
			return $m[0];
		}
		if ( stripos( $attrs, 'rel=' ) !== false ) {
			return $m[0];
		}
		return '<a' . $attrs . ' rel="noopener noreferrer">';
	}, $content );
}

add_filter( 'nav_menu_link_attributes', function ( $atts, $item, $args, $depth ) {
	if ( ! empty( $atts['target'] ) && '_blank' === $atts['target'] && empty( $atts['rel'] ) ) {
		$atts['rel'] = 'noopener noreferrer';
	}
	return $atts;
}, 10, 4 );

/* ===== SEO：robots 与结构化数据 ===== */
function yayu_seo_head() {
    $site = get_bloginfo('name');
    $home = home_url('/');

    // robots
    if (is_search()) {
        echo '<meta name="robots" content="noindex,follow" />' . "\n";
    } else {
        echo '<meta name="robots" content="max-image-preview:large, max-snippet:-1" />' . "\n";
    }

    // 首页：WebSite + 站内搜索
    if (is_front_page()) {
        $data = array(
            '@context' => 'https://schema.org',
            '@type'    => 'WebSite',
            'name'     => $site,
            'url'      => $home,
            'inLanguage' => 'zh-CN',
            'potentialAction' => array(
                '@type'       => 'SearchAction',
                'target'      => array('@type' => 'EntryPoint', 'urlTemplate' => $home . '?s={search_term_string}'),
                'query-input' => 'required name=search_term_string',
            ),
        );
        echo '<script type="application/ld+json">' . wp_json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . "</script>\n";
        return;
    }

    if (!is_singular('post')) return;

    $pid = get_the_ID();
    $img = '';
    if (has_post_thumbnail($pid)) {
        $img = wp_get_attachment_image_url(get_post_thumbnail_id($pid), 'large');
    } else {
        $c = get_post_field('post_content', $pid);
        if (preg_match('#<img[^>]+src="([^"]+)"#', $c, $m)) $img = $m[1];
    }

    $desc = wp_trim_words(wp_strip_all_tags(get_the_excerpt()), 45, '');
    $article = array(
        '@context'      => 'https://schema.org',
        '@type'         => 'BlogPosting',
        'mainEntityOfPage' => array('@type' => 'WebPage', '@id' => get_permalink($pid)),
        'headline'      => wp_strip_all_tags(get_the_title($pid)),
        'description'   => $desc,
        'datePublished' => get_the_date('c', $pid),
        'dateModified'  => get_the_modified_date('c', $pid),
        'author'        => array('@type' => 'Person', 'name' => get_the_author_meta('display_name', get_post_field('post_author', $pid)), 'url' => $home),
        'publisher'     => array(
            '@type' => 'Organization',
            'name'  => $site,
            'logo'  => array('@type' => 'ImageObject', 'url' => $home . 'wp-content/themes/yayu-slim/screenshot.jpg'),
        ),
        'inLanguage'    => 'zh-CN',
        'wordCount'     => str_word_count(wp_strip_all_tags(get_post_field('post_content', $pid)), 0) ?: mb_strlen(wp_strip_all_tags(get_post_field('post_content', $pid))),
    );
    if ($img) $article['image'] = array($img);

    $crumbs = array(
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => array(
            array('@type' => 'ListItem', 'position' => 1, 'name' => '首页', 'item' => $home),
        ),
    );
    $cats = get_the_category($pid);
    if (!empty($cats)) {
        $crumbs['itemListElement'][] = array('@type' => 'ListItem', 'position' => 2, 'name' => $cats[0]->name, 'item' => get_category_link($cats[0]->term_id));
        $pos = 3;
    } else { $pos = 2; }
    $crumbs['itemListElement'][] = array('@type' => 'ListItem', 'position' => $pos, 'name' => wp_strip_all_tags(get_the_title($pid)), 'item' => get_permalink($pid));

    echo '<script type="application/ld+json">' . wp_json_encode($article, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . "</script>\n";
    echo '<script type="application/ld+json">' . wp_json_encode($crumbs, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . "</script>\n";
}
add_action('wp_head', 'yayu_seo_head', 2);