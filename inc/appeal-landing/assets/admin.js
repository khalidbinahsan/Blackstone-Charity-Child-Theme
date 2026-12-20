/* Appeal Landing — meta box tabs + media pickers */
(function ($) {
  'use strict';

  var $box = $('.bsa-mb');
  if (!$box.length) return;

  // Tabs
  $box.on('click', '.bsa-mb__tab', function () {
    var id = $(this).data('tab');
    $box.find('.bsa-mb__tab').removeClass('is-active');
    $(this).addClass('is-active');
    $box.find('.bsa-mb__panel').removeClass('is-active')
      .filter('[data-panel="' + id + '"]').addClass('is-active');
  });

  // Media pickers (single image or gallery)
  $box.on('click', '.bsa-mb__pick', function (e) {
    e.preventDefault();
    var $wrap = $(this).closest('.bsa-mb__media');
    var $input = $wrap.find('input[type=hidden]');
    var $thumbs = $wrap.find('.bsa-mb__thumbs');
    var multiple = $wrap.data('multiple') === 1;

    var frame = wp.media({
      title: multiple ? 'Select images' : 'Select image',
      button: { text: 'Use ' + (multiple ? 'these images' : 'this image') },
      library: { type: 'image' },
      multiple: multiple ? 'add' : false
    });

    frame.on('open', function () {
      var sel = frame.state().get('selection');
      String($input.val()).split(',').forEach(function (id) {
        id = parseInt(id, 10);
        if (id) {
          var att = wp.media.attachment(id);
          att.fetch();
          sel.add(att);
        }
      });
    });

    frame.on('select', function () {
      var ids = [];
      $thumbs.empty();
      frame.state().get('selection').each(function (att) {
        var a = att.toJSON();
        ids.push(a.id);
        var src = (a.sizes && a.sizes.thumbnail) ? a.sizes.thumbnail.url : a.url;
        $('<img alt="">').attr('src', src).appendTo($thumbs);
      });
      $input.val(ids.join(','));
    });

    frame.open();
  });

  $box.on('click', '.bsa-mb__clear', function (e) {
    e.preventDefault();
    var $wrap = $(this).closest('.bsa-mb__media');
    $wrap.find('input[type=hidden]').val('');
    $wrap.find('.bsa-mb__thumbs').empty();
  });
})(jQuery);
