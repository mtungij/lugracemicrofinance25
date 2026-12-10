<?php
// Confirm dialog for delete links. Any element with data-confirm-delete="URL"
// (optional data-title / data-text) opens it; "Delete" POSTs to that URL with
// the CSRF token. Include once per page, after the footer (needs jQuery).
?>
<style>
.cd-modal .modal-content { border: 0; border-radius: 14px; background: var(--surface, #fff); color: var(--text, #111827); }
.cd-modal .modal-body { display: flex; gap: 16px; padding: 24px 24px 18px; }
.cd-modal .cd-icon { flex: 0 0 48px; height: 48px; border-radius: 50%; background: rgba(239, 68, 68, .14); color: #dc2626; display: flex; align-items: center; justify-content: center; font-size: 22px; }
.cd-modal h5 { font-weight: 800; margin: 2px 0 6px; color: var(--text, #111827); }
.cd-modal p { margin: 0; color: var(--text-2, #4b5563); }
.cd-modal .modal-footer { border-top: 1px solid var(--border, #e5e7eb); }
.cd-modal .btn-danger { background: #dc2626; border-color: #dc2626; font-weight: 700; }
</style>
<div class="modal fade cd-modal" id="confirmDeleteModal" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <form method="post" id="confirmDeleteForm" action="">
        <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
        <div class="modal-body">
          <div class="cd-icon"><i class="fa fa-exclamation-triangle"></i></div>
          <div>
            <h5 id="confirmDeleteTitle"></h5>
            <p id="confirmDeleteText"></p>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal"><?php echo lang('ui_pd_cancel'); ?></button>
          <button type="submit" class="btn btn-danger"><i class="fa fa-trash"></i> <?php echo lang('ui_cd_delete'); ?></button>
        </div>
      </form>
    </div>
  </div>
</div>
<script>
$(document).on('click', '[data-confirm-delete]', function (e) {
    e.preventDefault();
    var b = $(this);
    $('#confirmDeleteForm').attr('action', b.data('confirm-delete'));
    $('#confirmDeleteTitle').text(b.data('title') || <?php echo json_encode(lang('ui_cd_title')); ?>);
    $('#confirmDeleteText').text(b.data('text') || <?php echo json_encode(lang('ui_cd_text')); ?>);
    $('#confirmDeleteModal').modal('show');
});
$('#confirmDeleteForm').on('submit', function () { $(this).find('button[type=submit]').prop('disabled', true); });
</script>
