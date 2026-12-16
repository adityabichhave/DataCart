$(function () {
  // Live search / filter via AJAX (products & customers pages)
  var $body = $('#liveBody'), $box = $('#searchBox'), timer;
  function load() {
    $.get($body.data('url'), { q: $box.val() || '', category: $('#categoryFilter').val() || 0 })
      .done(function (html) { $body.html(html); })
      .fail(function () { $body.html('<tr><td colspan="9" class="text-center text-danger py-4">Could not load data. Please try again.</td></tr>'); });
  }
  if ($body.length) {
    $box.on('input', function () { clearTimeout(timer); timer = setTimeout(load, 250); });
    $('#categoryFilter').on('change', load);
  }

  // Delete confirmation (works for AJAX-loaded rows too)
  $(document).on('submit', '.js-delete', function () {
    return confirm('Delete "' + $(this).data('name') + '"? This action cannot be undone.');
  });

  // Client-side validation (Bootstrap)
  $('form.needs-validation').on('submit', function (ev) {
    if (!this.checkValidity()) { ev.preventDefault(); ev.stopPropagation(); }
    $(this).addClass('was-validated');
  });

  // Auto-hide success messages
  setTimeout(function () { $('.alert-success.auto-hide').alert('close'); }, 4000);
});
