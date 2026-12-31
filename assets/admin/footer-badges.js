/* =========================================================
   Yayu Like 后台：页脚徽章管理
   功能：
   1) 徽章拖拽排序
   2) 上传/选择图标
   3) 移除图标
   4) 新增徽章项
   5) 重新编号 name，保证提交结构 badges[0..n]
   ========================================================= */
jQuery(function ($) {
  const $list = $('#yayu-badges-sortable');

  // 如果页面上没有容器，直接退出（避免JS报错）
  if (!$list.length) return;

  /**
   * 重新编号 input 的 name
   * 例如 badges[3][text] => badges[0][text]
   * 目的：拖拽后仍可正确保存顺序
   */
  function reindex() {
    $list.find('.yayu-badge-item').each(function (i) {
      $(this).find('input,textarea,select').each(function () {
        const name = $(this).attr('name');
        if (!name) return;
        $(this).attr('name', name.replace(/badges\[\d+\]/, 'badges[' + i + ']'));
      });
    });
  }

  // 初始化拖拽排序
  if ($.fn.sortable) {
    $list.sortable({
      handle: '.drag-handle',
      placeholder: 'yayu-badge-placeholder',
      update: reindex
    });
  }

  /**
   * 打开媒体库选择图片
   */
  $(document).on('click', '.select-badge-image', function (e) {
    e.preventDefault();

    // 容错：防止媒体库脚本未加载
    if (typeof wp === 'undefined' || !wp.media) {
      window.alert('媒体库未加载，请刷新页面后重试。');
      return;
    }

    const $item = $(this).closest('.yayu-badge-item');
    const $idInput = $item.find('.badge-img-id');
    const $preview = $item.find('.badge-preview');

    const frame = wp.media({
      title: '选择徽章图标',
      button: { text: '使用此图片' },
      library: { type: 'image' },
      multiple: false
    });

    frame.on('select', function () {
      const attachment = frame.state().get('selection').first().toJSON();
      $idInput.val(attachment.id);
      $preview.attr('src', attachment.url).show();
    });

    frame.open();
  });

  /**
   * 移除图片
   */
  $(document).on('click', '.remove-badge-image', function (e) {
    e.preventDefault();
    const $item = $(this).closest('.yayu-badge-item');
    $item.find('.badge-img-id').val('');
    $item.find('.badge-preview').attr('src', '').hide();
  });

  /**
   * 新增徽章项
   */
  $('#yayu-add-badge').on('click', function () {
    const tpl = $('#yayu-badge-item-template').html();
    if (!tpl) return;

    const idx = $list.find('.yayu-badge-item').length;
    const html = tpl
      .replace(/__INDEX__/g, idx)
      .replace(/__RAND__/g, Date.now());

    $list.append(html);
    reindex();

    // 自动滚动到新增项（体验更好）
    const $last = $list.find('.yayu-badge-item').last();
    if ($last.length && $last[0].scrollIntoView) {
      $last[0].scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }
  });

  // 页面初始也做一次编号修正（防止历史数据异常）
  reindex();
});
