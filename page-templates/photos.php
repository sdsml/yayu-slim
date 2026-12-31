<?php
/**
 * Template Name: 光影集
 * Template Post Type: page
 * Description: 照片流页面，点击可放大查看。照片在后台「光影集」中新增。
 */
if (!defined('ABSPATH')) exit;
get_header();

$gy_q = new WP_Query(array(
    'post_type'      => 'photo',
    'post_status'    => 'publish',
    'posts_per_page' => 120,
    'orderby'        => array('menu_order' => 'ASC', 'date' => 'ASC'),
    'no_found_rows'  => true,
    'ignore_sticky_posts' => true,
));

$gy_items = array();
if ($gy_q->have_posts()) {
    while ($gy_q->have_posts()) {
        $gy_q->the_post();
        $gy_tid = get_post_thumbnail_id();
        if (!$gy_tid) continue;
        $gy_m = wp_get_attachment_metadata($gy_tid);
        $gy_w = isset($gy_m['width']) ? (int) $gy_m['width'] : 0;
        $gy_h = isset($gy_m['height']) ? (int) $gy_m['height'] : 0;
        $gy_items[] = array(
            'id'    => $gy_tid,
            'title' => get_the_title(),
            'wide'  => ($gy_w >= $gy_h),
        );
    }
}
wp_reset_postdata();

$gy_after = (int) get_post_meta(get_the_ID(), 'gy_quote_after', true);
if ($gy_after <= 0) $gy_after = 5;
$gy_quote = get_post_meta(get_the_ID(), 'gy_quote', true);
if (!$gy_quote) $gy_quote = '光不等人，所以按下快门的那一刻，拍的其实是时间。';
$gy_first = $gy_items ? wp_get_attachment_image_url($gy_items[0]['id'], 'full') : '';
?>

<article class="single-post gy-page">
  <header class="single-header">
    <h1 class="single-title"><?php the_title(); ?></h1>
    <p class="gy-lede">记录那些恰好落进镜头的光。<?php echo count($gy_items) > 0 ? '目前 ' . count($gy_items) . ' 张。' : ''; ?></p>
  </header>

  <?php if (empty($gy_items)) : ?>
    <p class="gy-empty">还没有照片。到后台「光影集 → 新增照片」，上传一张特色图就会出现在这里。</p>
  <?php else : ?>
  <div class="gy-grid" id="gyGrid">
    <?php $gy_n = 0; foreach ($gy_items as $gy_item) : $gy_n++; $gy_full = wp_get_attachment_image_url($gy_item['id'], 'full'); ?>
      <figure class="gy-shot<?php echo $gy_item['wide'] ? ' wide' : ' tall'; ?>">
        <a href="<?php echo esc_url($gy_full); ?>" aria-label="放大查看 <?php echo esc_attr($gy_item['title']); ?>">
          <span class="gy-ph"><?php echo wp_get_attachment_image($gy_item['id'], 'full', false, array('alt' => $gy_item['title'], 'loading' => 'lazy', 'data-title' => $gy_item['title'])); ?></span>
        </a>
        <figcaption><span class="gy-idx"><?php echo sprintf('%02d', $gy_n); ?></span><span class="gy-t"><?php echo esc_html($gy_item['title']); ?></span></figcaption>
      </figure>
      <?php if ($gy_n === $gy_after && $gy_n < count($gy_items)) : ?>
        <div class="gy-quote">
          <p><?php echo nl2br(esc_html($gy_quote)); ?></p>
          <span class="gy-sign">记于某个下午</span>
        </div>
      <?php endif; ?>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>
</article>

<div class="gy-lb" id="gyLb" role="dialog" aria-modal="true" aria-label="照片查看">
  <button class="gy-lb-close" id="gyClose" type="button" aria-label="关闭">✕</button>
  <img class="gy-lb-img" id="gyImg" alt="<?php echo $gy_items ? esc_attr($gy_items[0]['title']) : ''; ?>" src="<?php echo esc_url($gy_first); ?>">
  <div class="gy-lb-bar">
    <div class="gy-lb-cap"><span class="gy-lb-idx" id="gyLbIdx"></span><span class="gy-lb-t" id="gyLbT"></span></div>
    <div class="gy-lb-nav">
      <button class="gy-lb-btn" id="gyPrev" type="button" aria-label="上一张">‹</button>
      <button class="gy-lb-btn" id="gyNext" type="button" aria-label="下一张">›</button>
    </div>
  </div>
</div>

<style>
.gy-page .gy-lede{margin:12px 0 0;color:var(--muted,#57606a);font-size:14px;line-height:1.9}
.gy-empty{margin:28px 0 8px;color:var(--muted,#57606a);font-size:14px}
.gy-grid{display:grid;grid-template-columns:1fr 1fr;gap:16px;margin:28px 0 8px}
.gy-shot{margin:0;grid-column:span 1}
.gy-shot.wide{grid-column:1 / -1}
.gy-shot > a{display:block}
.gy-ph{display:block;overflow:hidden;border-radius:2px;background:var(--badge,#f6f8fa);aspect-ratio:3 / 2}
.gy-shot.tall .gy-ph{aspect-ratio:4 / 5}
.gy-ph img{display:block;width:100%;height:100%;object-fit:cover;transition:transform .8s cubic-bezier(.2,.7,.2,1)}
.gy-shot a:hover .gy-ph img{transform:scale(1.02)}
.gy-shot figcaption{display:flex;align-items:baseline;gap:9px;padding-top:9px;font-size:12.5px;color:var(--muted,#57606a)}
.gy-idx{font-size:10.5px;letter-spacing:.1em;font-variant-numeric:tabular-nums;opacity:.8}
.gy-t{color:var(--text,#1f2328);font-family:Georgia,"Songti SC","STSong",serif;letter-spacing:.04em}
.gy-quote{aspect-ratio:4 / 5;border:1px solid var(--line,#d0d7de);border-radius:2px;display:flex;flex-direction:column;justify-content:center;padding:0 26px}
.gy-quote p{margin:0;font-family:Georgia,"Songti SC","STSong",serif;font-size:15px;line-height:2.1;letter-spacing:.03em;color:var(--text,#1f2328)}
.gy-sign{margin-top:14px;font-size:10.5px;letter-spacing:.16em;color:var(--muted,#57606a);opacity:.85}
.gy-lb{position:fixed;inset:0;z-index:9999;background:rgba(10,10,9,.975);display:flex;align-items:center;justify-content:center;opacity:0;pointer-events:none;transition:opacity .3s ease}
.gy-lb.on{opacity:1;pointer-events:auto}
.gy-lb-img{max-width:90vw;max-height:76vh;object-fit:contain;display:block;box-shadow:0 30px 80px rgba(0,0,0,.45)}
.gy-lb-bar{position:absolute;left:0;right:0;bottom:0;padding:16px 22px 24px;display:flex;align-items:center;justify-content:space-between;gap:16px;color:#cfcac2}
.gy-lb-cap{display:flex;align-items:baseline;gap:10px}
.gy-lb-idx{font-size:10.5px;letter-spacing:.14em;font-variant-numeric:tabular-nums;opacity:.7}
.gy-lb-t{font-family:Georgia,"Songti SC","STSong",serif;font-size:13.5px;letter-spacing:.06em;color:#f0ece5}
.gy-lb-nav{display:flex;gap:10px}
.gy-lb-btn{width:38px;height:38px;border-radius:50%;border:1px solid rgba(255,255,255,.22);background:transparent;color:#ded9d1;cursor:pointer;font-size:15px;line-height:1;display:flex;align-items:center;justify-content:center}
.gy-lb-btn:hover{border-color:rgba(255,255,255,.5);color:#fff}
.gy-lb-close{position:absolute;top:16px;right:16px;width:36px;height:36px;border-radius:50%;border:1px solid rgba(255,255,255,.18);background:transparent;color:#ded9d1;cursor:pointer;font-size:14px;display:flex;align-items:center;justify-content:center}
body.gy-noscroll{overflow:hidden}
@media (max-width:640px){
  .gy-grid{grid-template-columns:1fr;gap:14px;margin-top:22px}
  .gy-shot.wide{grid-column:auto}
  .gy-quote{aspect-ratio:auto;padding:32px 22px}
  .gy-lb-img{max-width:96vw;max-height:74vh}
  .gy-lb-bar{padding:14px 16px 20px}
  .gy-lb-nav{display:none}
}
</style>

<script>
(function(){
  var shots = [].slice.call(document.querySelectorAll('.gy-shot'));
  if (!shots.length) return;
  var lb = document.getElementById('gyLb'),
      img = document.getElementById('gyImg'),
      idxEl = document.getElementById('gyLbIdx'),
      tEl = document.getElementById('gyLbT'),
      total = shots.length, cur = 0;

  function pad(n){ return n < 10 ? '0' + n : '' + n; }
  function render(){
    var s = shots[cur], i = s.querySelector('img');
    img.src = i.getAttribute('src');
    img.alt = i.getAttribute('alt') || '';
    tEl.textContent = i.getAttribute('data-title') || '';
    idxEl.textContent = pad(cur + 1) + ' / ' + pad(total);
  }
  function open(n){ cur = n; render(); lb.classList.add('on'); document.body.classList.add('gy-noscroll'); }
  function close(){ lb.classList.remove('on'); document.body.classList.remove('gy-noscroll'); }
  function go(d){ cur = (cur + d + total) % total; render(); }

  shots.forEach(function(s, n){
    var a = s.querySelector('a');
    a.addEventListener('click', function(e){ e.preventDefault(); open(n); });
  });
  document.getElementById('gyClose').addEventListener('click', close);
  document.getElementById('gyPrev').addEventListener('click', function(e){ e.stopPropagation(); go(-1); });
  document.getElementById('gyNext').addEventListener('click', function(e){ e.stopPropagation(); go(1); });
  lb.addEventListener('click', function(e){ if (e.target === lb) close(); });

  document.addEventListener('keydown', function(e){
    if (!lb.classList.contains('on')) return;
    if (e.key === 'Escape') close();
    else if (e.key === 'ArrowLeft') go(-1);
    else if (e.key === 'ArrowRight') go(1);
  });

  var tx = 0, ty = 0;
  lb.addEventListener('touchstart', function(e){ tx = e.changedTouches[0].clientX; ty = e.changedTouches[0].clientY; }, {passive:true});
  lb.addEventListener('touchend', function(e){
    var dx = e.changedTouches[0].clientX - tx, dy = e.changedTouches[0].clientY - ty;
    if (Math.abs(dx) > 50 && Math.abs(dx) > Math.abs(dy)) go(dx < 0 ? 1 : -1);
    else if (dy > 80 && Math.abs(dy) > Math.abs(dx)) close();
  }, {passive:true});
})();
</script>

<?php get_footer(); ?>
