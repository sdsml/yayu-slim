<?php if (!defined('ABSPATH')) exit; ?>
</main>

<footer class="site-footer">
  <!-- 站点导航（页脚） -->
  <nav id="site-menu" class="footer-nav" aria-label="网站导航">
    <h3 class="footer-nav-title">网站导航</h3>
    <?php if (has_nav_menu('footer')) : ?>
      <?php wp_nav_menu(array('theme_location' => 'footer', 'container' => false, 'menu_class' => 'fmenu', 'depth' => 1)); ?>
    <?php else : ?>
    <ul>
      <li><a href="<?php echo esc_url(home_url('/')); ?>">文章</a></li>
      <li><a href="<?php echo esc_url(home_url('/archives/')); ?>">归档</a></li>
      <li><a href="<?php echo esc_url(home_url('/page-tags/')); ?>">标签</a></li>
      <li><a href="<?php echo esc_url(home_url('/goodlinks/')); ?>">好链</a></li>
      <li><a href="<?php echo esc_url(home_url('/links/')); ?>">友圈</a></li>
      <li><a href="<?php echo esc_url(home_url('/message-board/')); ?>">留言</a></li>
      <li><a href="<?php echo esc_url(home_url('/about/')); ?>">关于</a></li>
      <li><a href="https://www.travellings.cn/go.html">开往</a></li>
      <li><a href="https://foreverblog.cn/go.html">虫洞</a></li>
      <li><a href="<?php echo esc_url(home_url('/feed/')); ?>">订阅</a></li>
    </ul>
    <?php endif; ?>
  </nav>

  <!-- 回到顶部 -->
  <div class="footer-btt"><a href="#top"><i>&uarr;</i> 回到顶部</a></div>
  <div class="site-footer-info">

    <!-- 版权行 -->
    <div class="footer-copyright">
      <small>
        © <?php echo esc_html(date('Y')); ?>
        <a href="<?php echo esc_url(home_url('/')); ?>"><?php echo esc_html(get_bloginfo('name')); ?></a>
        <span class="footer-credit">| 主题修改自 YAYU THEME</span>
      </small>
    </div>

    <!-- 版权协议行 -->
    <div class="footer-copyright">
      <small>
        除特别声明外，本站内容均遵循
        <a href="<?php echo esc_url(get_theme_mod('footer_license_link', 'https://creativecommons.org/licenses/by-nc-nd/4.0/deed.zh-hans')); ?>" target="_blank" rel="license external noopener noreferrer">
          CC BY-NC-ND 4.0
        </a>
        协议，详见
        <a href="<?php echo esc_url(home_url('/copyright')); ?>">版权与隐私</a>。
      </small>
    </div>

    <!-- 技术说明 -->
    <div class="footer-service">
      本站使用 <a href="https://wordpress.org/" target="_blank" rel="external noopener noreferrer">WordPress</a> 创作 |
      支持 IPv6 / SSL 安全访问
    </div>

    <?php
    // 备案相关文本与链接
    $icp_text    = get_theme_mod('footer_icp_text', '皖ICP备15016037号-6');
    $icp_link    = get_theme_mod('footer_icp_link', 'https://beian.miit.gov.cn/');
    $police_text = get_theme_mod('footer_police_text', '皖公网安备34180202000647号');
    $police_link = get_theme_mod('footer_police_link', 'https://beian.mps.gov.cn/#/query/webSearch');

    // 备案图标ID
    $icp_icon_id    = absint(get_theme_mod('footer_icp_icon', 0));
    $police_icon_id = absint(get_theme_mod('footer_police_icon', 0));
    ?>

    <!-- 备案行 -->
    <div class="footer-beian">
      <?php if ($icp_text): ?>
        <a class="beian-icp-link" href="<?php echo esc_url($icp_link); ?>" target="_blank" rel="external noopener noreferrer nofollow">
          <?php
          if ($icp_icon_id) {
            echo wp_get_attachment_image($icp_icon_id, 'thumbnail', false, array(
              'alt' => 'ICP备案',
              'loading' => 'lazy',
              'class' => 'beian-icp-icon'
            ));
          }
          ?>
          <span class="beian-icp-text"><?php echo esc_html($icp_text); ?></span>
        </a>
      <?php endif; ?>

      <?php if ($icp_text && $police_text): ?>
        <span class="beian-sep"> | </span>
      <?php endif; ?>

      <?php if ($police_text): ?>
        <a class="beian-police-link" href="<?php echo esc_url($police_link); ?>" target="_blank" rel="external noopener noreferrer nofollow">
          <?php
          if ($police_icon_id) {
            echo wp_get_attachment_image($police_icon_id, 'thumbnail', false, array(
              'alt' => '公安网安备',
              'loading' => 'lazy',
              'class' => 'beian-police-icon'
            ));
          }
          ?>
          <span class="beian-police-text"><?php echo esc_html($police_text); ?></span>
        </a>
      <?php endif; ?>
    </div>

    <?php
    // 页脚徽章
    $badges = function_exists('yayu_like_get_footer_badges') ? yayu_like_get_footer_badges() : array();
    if (!empty($badges)) :
    ?>
      <div class="footer-badges">
        <?php foreach ($badges as $b): ?>
          <?php if (!empty($b['link'])): ?>
            <a href="<?php echo esc_url($b['link']); ?>" target="_blank" rel="external noopener noreferrer">
          <?php endif; ?>

          <?php
          // 徽章图优化：大图改用小尺寸 webp
          $badge_html = $b['img_html'];
          $badge_html = str_replace(
            array('2026/05/TrustSSL-simple.png', '2026/05/snzylyzs.png'),
            array('2026/12/TrustSSL-simple.webp', '2026/12/snzylyzs.webp'),
            $badge_html
          );
          if (strpos($badge_html, '.webp') !== false) {
            $badge_html = preg_replace('/\s+srcset="[^"]*"/i', '', $badge_html);
            $badge_html = preg_replace('/\s+sizes="[^"]*"/i', '', $badge_html);
          }
          echo wp_kses(
            $badge_html,
            array(
              'img' => array(
                'src' => true,
                'srcset' => true,
                'sizes' => true,
                'class' => true,
                'alt' => true,
                'loading' => true,
                'width' => true,
                'height' => true,
                'decoding' => true,
              ),
            )
          );
          ?>

          <?php if (!empty($b['link'])): ?></a><?php endif; ?>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <?php
    // CDN服务商（图标优先，失败回退文字）
    $cdn_link      = get_theme_mod('footer_cdn_link', '#');
    $cdn_link_text = get_theme_mod('footer_cdn_link_text', '又拍云');
    $cdn_logo_id   = absint(get_theme_mod('footer_cdn_logo', 0));
    ?>

    <div class="footer-upyun">
      <span>本站由</span>
      <a href="<?php echo esc_url($cdn_link); ?>" target="_blank" rel="sponsored noopener noreferrer" class="cdn-brand-link">
        <?php if ($cdn_logo_id): ?>
          <?php
          echo wp_get_attachment_image($cdn_logo_id, 'full', false, array(
            'class'    => 'cdn-brand-logo',
            'alt'      => esc_attr($cdn_link_text),
            'loading'  => 'lazy',
            'decoding' => 'async',
            // 兜底尺寸（避免历史CSS冲突时被放大）
            'style'    => 'height:18px!important;width:auto!important;max-width:58px!important;max-height:18px!important;vertical-align:middle;object-fit:contain;'
          ));
          ?>
          <span class="cdn-brand-fallback" aria-hidden="true"><?php echo esc_html($cdn_link_text); ?></span>
        <?php else: ?>
          <span class="cdn-brand-fallback is-text"><?php echo esc_html($cdn_link_text); ?></span>
        <?php endif; ?>
      </a>
      <span>提供 CDN 加速/云存储服务</span>
    </div>

    <!-- 站点徽章 -->
    <a class="footer-badge" href="<?php echo esc_url(home_url('/')); ?>" aria-label="<?php echo esc_attr(get_bloginfo('name')); ?>"></a>
  </div>
</footer>
<script data-noptimize="1">
(function(){var b=document.querySelector('.footer-badges');if(!b)return;function s(){b.classList.add('is-revealed');}if(!('IntersectionObserver' in window)){s();return;}var io=new IntersectionObserver(function(e){for(var i=0;i<e.length;i++){if(e[i].isIntersecting){s();io.disconnect();return;}}},{threshold:0.2});io.observe(b);})();
</script>
<?php wp_footer(); ?>
</body>
</html>
 