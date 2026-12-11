<?php
/*
 * Guarantor registration form (search_customer and sponser_view).
 * A customer can have one or more guarantors. If some are already
 * registered (e.g. from the previous loan) the officer is asked whether they
 * still guarantee the new loan; the form for another (optional) guarantor is
 * hidden behind "Add another guarantor" unless the last submit failed.
 * Needs: $customer, $sponsers_data (guarantors already registered).
 */
$sf_old = $this->session->flashdata('sp_old');
$sf_old = is_array($sf_old) ? $sf_old : array();
$sf_val = function ($k) use ($sf_old) { return isset($sf_old[$k]) ? html_escape($sf_old[$k]) : ''; };
$sf_count = is_array($sponsers_data) ? count($sponsers_data) : 0;
$sf_draft = $this->session->userdata('sp_draft');
// Photo / PDFs kept from an earlier rejected submit for this customer.
$sf_draft = is_array($sf_draft) && (int) $sf_draft['customer_id'] === (int) $customer->customer_id ? $sf_draft : array();
$sf_has = function ($k) use ($sf_draft) { return !empty($sf_draft[$k]); };
$sf_err = $this->session->flashdata('sp_errors');
$sf_err = is_array($sf_err) ? $sf_err : array();
// Red border class + message under a field that failed validation.
$sf_bad = function ($k) use ($sf_err) { return isset($sf_err[$k]) ? ' is-invalid' : ''; };
$sf_msg = function ($k) use ($sf_err) { return isset($sf_err[$k]) ? '<div class="sf-err">' . html_escape($sf_err[$k]) . '</div>' : ''; };
?>
<style>
.sf-card { background: var(--surface, #fff); border: 1px solid var(--border, #e5e7eb); border-radius: var(--radius, 12px); padding: 30px 28px 26px; margin-bottom: 24px; }
.sf-title { font-size: 1.6rem; font-weight: 800; color: var(--text, #111827); margin: 0 0 22px; }
.sf-card label { font-weight: 600; color: var(--text, #111827); margin-bottom: 8px; }
.sf-card label .req { margin-right: 3px; }
.sf-card label .opt { color: var(--muted, #9ca3af); font-weight: 500; }
.sf-card .form-control { height: 52px; font-size: 15px; }
.sf-card .form-control.up::placeholder { text-transform: uppercase; }
.sf-file { display: flex; align-items: center; gap: 16px; flex-wrap: wrap; }
.sf-file input[type=file] { display: none; }
.sf-file-btn { background: var(--primary-soft, #ecfeff); color: var(--primary-soft-text, #0e7490); font-weight: 600; padding: 12px 20px; border-radius: 8px; cursor: pointer; margin: 0 !important; }
.sf-file-name { color: var(--text-2, #4b5563); word-break: break-all; }
.sf-cam { display: inline-flex; align-items: center; gap: 8px; margin-top: 12px; background: var(--primary, #0891b2); color: #fff; border: 0; border-radius: 6px; padding: 9px 16px; font-weight: 600; cursor: pointer; }
.sf-cam svg { width: 18px; height: 18px; }
.sf-cam-note { color: #dc2626; font-size: .875rem; margin-top: 6px; }
.sf-video { position: relative; background: #000; border-radius: 12px; overflow: hidden; aspect-ratio: 1 / 1; }
.sf-video video { width: 100%; height: 100%; object-fit: cover; display: block; }
.sf-video video.mirror { transform: scaleX(-1); }
.sf-video .guide { position: absolute; inset: 12%; border: 3px dashed rgba(255,255,255,.7); border-radius: 50%; pointer-events: none; }
.sf-cam-bar { display: flex; justify-content: space-between; align-items: center; margin-top: 16px; }
.sf-shutter { width: 70px; height: 70px; border-radius: 50%; border: 5px solid var(--primary-soft, #cffafe); background: var(--primary-grad, #0891b2); cursor: pointer; }
.sf-round { width: 48px; height: 48px; border-radius: 50%; border: 1px solid var(--border, #e5e7eb); background: var(--surface, #fff); color: var(--text, #111827); display: inline-flex; align-items: center; justify-content: center; cursor: pointer; font-size: 22px; }
.sf-round svg { width: 20px; height: 20px; }
.sf-preview { width: 160px; height: 160px; border: 1px solid var(--text, #111827); margin-top: 14px; display: flex; align-items: center; justify-content: center; overflow: hidden; background: var(--surface, #fff); }
.sf-preview img { width: 100%; height: 100%; object-fit: cover; max-width: none; display: block; }
.sf-actions { border-top: 1px solid var(--border, #e5e7eb); margin-top: 24px; padding-top: 24px; text-align: center; }
.sf-actions .btn { min-width: 160px; height: 50px; font-weight: 600; font-size: 16px; }
.sf-next { display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap; border: 1px solid var(--border, #e5e7eb); border-left: 4px solid var(--primary, #0891b2); background: var(--surface-2, #f9fafb); border-radius: var(--radius, 12px); padding: 16px 18px; margin-bottom: 24px; }
.sf-next p { margin: 0; color: var(--text-2, #374151); }
.sf-next .btn { font-weight: 600; white-space: nowrap; }
.sf-err { color: #dc2626; font-size: .875rem; margin-top: 6px; }
.sf-card .form-control.is-invalid { border-color: #dc2626; }
.sf-errors { background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; border-radius: 8px; padding: 14px 18px; margin-bottom: 20px; }
.sf-errors ul { margin: 6px 0 0 18px; padding: 0; }
html[data-theme="dark"] .sf-errors { background: rgba(220,38,38,.12); border-color: rgba(220,38,38,.4); color: #fca5a5; }
</style>

<?php if ($sf_count > 0):
    // Ask the officer straight away whether the previous guarantor stays.
    $sq_g = $sponsers_data[0];
    $sq_customer = trim($customer->f_name . ' ' . $customer->m_name . ' ' . $customer->l_name);
    $sq_guarantor = trim($sq_g->sp_name . ' ' . $sq_g->sp_mname . ' ' . $sq_g->sp_lname);
    $sq_loan = isset($data_loan_desc) && !empty($data_loan_desc) ? $data_loan_desc : null;
    $sq_photo = !empty($sq_g->sp_passport) ? base_url($sq_g->sp_passport) : base_url('assets/img/male.jpeg');
?>
<style>
.sq-modal .modal-content { border-radius: var(--radius, 12px); border: 0; overflow: hidden; background: var(--surface, #fff); color: var(--text, #111827); }
.sq-modal .modal-header { background: var(--primary-grad, #0891b2); color: #fff; border: 0; }
.sq-modal .modal-title { font-weight: 700; color: #fff; }
.sq-modal .sq-text { font-size: 1.05rem; line-height: 1.6; }
.sq-modal .sq-g { display: flex; align-items: center; gap: 14px; background: var(--surface-2, #f9fafb); border: 1px solid var(--border, #e5e7eb); border-radius: 10px; padding: 12px 14px; margin: 16px 0; }
.sq-modal .sq-g img { width: 64px; height: 64px; border-radius: 50%; object-fit: cover; border: 3px solid #10b981; max-width: none; display: block; }
.sq-modal .sq-g .nm { font-weight: 700; text-transform: uppercase; }
.sq-modal .sq-g .meta { color: var(--muted, #6b7280); font-size: .9rem; }
.sq-modal .sq-ask { font-weight: 700; font-size: 1.1rem; }
.sq-modal .modal-footer { border-top: 1px solid var(--border, #e5e7eb); display: flex; gap: 10px; justify-content: flex-end; flex-wrap: wrap; }
.sq-modal .modal-footer form { margin: 0; }
.sq-modal .modal-footer .btn { font-weight: 600; min-width: 150px; }
</style>

<div class="modal fade sq-modal" id="sponsorQuestion" tabindex="-1" role="dialog" aria-labelledby="sponsorQuestionTitle" aria-hidden="true" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="sponsorQuestionTitle"><?php echo lang('ui_sq_title'); ?></h5>
            </div>
            <div class="modal-body">
                <div class="sq-text">
                    <?php if ($sq_loan): ?>
                        <?php echo sprintf(lang('ui_sq_text_loan'), '<strong>' . html_escape($sq_customer) . '</strong>', '<strong>TZS ' . number_format((float) $sq_loan->how_loan) . '</strong>'); ?>
                    <?php else: ?>
                        <?php echo sprintf(lang('ui_sq_text'), '<strong>' . html_escape($sq_customer) . '</strong>'); ?>
                    <?php endif; ?>
                </div>
                <?php foreach ($sponsers_data as $sq_row):
                    $sq_nm = trim($sq_row->sp_name . ' ' . $sq_row->sp_mname . ' ' . $sq_row->sp_lname);
                    $sq_ph = !empty($sq_row->sp_passport) ? base_url($sq_row->sp_passport) : base_url('assets/img/male.jpeg'); ?>
                <div class="sq-g">
                    <img src="<?php echo $sq_ph; ?>" alt="">
                    <div style="flex:1;">
                        <div class="nm"><?php echo html_escape($sq_nm); ?></div>
                        <div class="meta"><?php echo html_escape($sq_row->sp_phone_no); ?> &middot; <?php echo html_escape($sq_row->sp_relation); ?></div>
                    </div>
                    <?php if ($sf_count > 1): ?>
                    <?php echo form_open('oficer/delete_sponser/' . (int) $sq_row->sp_id, array('style' => 'margin:0')); ?>
                        <button type="submit" class="btn btn-sm btn-outline-danger"><?php echo lang('ui_sp_remove_one'); ?></button>
                    <?php echo form_close(); ?>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
                <div class="sq-ask"><?php echo lang('ui_sq_ask'); ?></div>
            </div>
            <div class="modal-footer">
                <?php if ($sf_count === 1): ?>
                <?php echo form_open('oficer/delete_sponser/' . (int) $sq_g->sp_id); ?>
                    <button type="submit" class="btn btn-danger"><?php echo lang('ui_sq_no'); ?></button>
                <?php echo form_close(); ?>
                <?php endif; ?>
                <button type="button" class="btn btn-info js-sf-add-another" data-dismiss="modal"><?php echo lang('ui_sp_add_another'); ?></button>
                <a href="<?php echo base_url('oficer/loan_applicationForm/' . $customer->customer_id); ?>" class="btn btn-success"><?php echo lang('ui_sq_yes'); ?></a>
            </div>
        </div>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var wrap = document.getElementById('sf-add-wrap');
    // After a failed "another guarantor" submit go straight to the form.
    if (!wrap || wrap.style.display === 'none') { $('#sponsorQuestion').appendTo('body').modal('show'); }
    document.addEventListener('click', function (e) {
        var b = e.target.closest ? e.target.closest('.js-sf-add-another') : null;
        if (!b || !wrap) return;
        wrap.style.display = '';
        setTimeout(function () { wrap.scrollIntoView({ behavior: 'smooth', block: 'start' }); var f = document.getElementById('sp_name'); if (f) f.focus(); }, 350);
    });
});
</script>

<div class="sf-next">
    <p><?php echo lang('ui_sp_review_hint'); ?></p>
    <div style="display:flex;gap:10px;flex-wrap:wrap;">
        <button type="button" class="btn btn-info js-sf-add-another">+ <?php echo lang('ui_sp_add_another'); ?></button>
        <a href="<?php echo base_url('oficer/loan_applicationForm/' . $customer->customer_id); ?>" class="btn btn-success"><?php echo lang('ui_sp_continue'); ?> &rarr;</a>
    </div>
</div>
<?php endif; ?>

<div id="sf-add-wrap"<?php echo ($sf_count > 0 && !$sf_err && !$this->input->get('add_sponsor')) ? ' style="display:none"' : ''; ?>>
<div class="sf-card">
    <h2 class="sf-title"><?php echo lang($sf_count > 0 ? 'ui_sp_register_another' : 'ui_sp_register_title'); ?></h2>

    <?php if ($sf_err): ?>
    <div class="sf-errors">
        <strong><?php echo lang('ui_form_errors_title'); ?></strong>
        <ul><?php foreach ($sf_err as $e): ?><li><?php echo html_escape($e); ?></li><?php endforeach; ?></ul>
    </div>
    <?php endif; ?>

    <?php echo form_open_multipart("oficer/create_sponser/{$customer->customer_id}", array('id' => 'sponsor-create-form', 'novalidate' => 'novalidate')); ?>
    <div class="row">
        <div class="col-lg-4 col-md-6 form-group">
            <label for="sp_name"><span class="req">*</span><?php echo lang('ui_sp_first_name'); ?>:</label>
            <input type="text" class="form-control up<?php echo $sf_bad('sp_name'); ?>" id="sp_name" name="sp_name" value="<?php echo $sf_val('sp_name'); ?>" placeholder="<?php echo lang('ui_sp_first_name_ph'); ?>" autocomplete="off" required>
            <?php echo $sf_msg('sp_name'); ?>
        </div>
        <div class="col-lg-4 col-md-6 form-group">
            <label for="sp_mname"><span class="req">*</span><?php echo lang('ui_sp_middle_name'); ?>:</label>
            <input type="text" class="form-control up<?php echo $sf_bad('sp_mname'); ?>" id="sp_mname" name="sp_mname" value="<?php echo $sf_val('sp_mname'); ?>" placeholder="<?php echo lang('ui_sp_middle_name_ph'); ?>" autocomplete="off" required>
            <?php echo $sf_msg('sp_mname'); ?>
        </div>
        <div class="col-lg-4 col-md-6 form-group">
            <label for="sp_lname"><span class="req">*</span><?php echo lang('ui_sp_last_name'); ?>:</label>
            <input type="text" class="form-control up<?php echo $sf_bad('sp_lname'); ?>" id="sp_lname" name="sp_lname" value="<?php echo $sf_val('sp_lname'); ?>" placeholder="<?php echo lang('ui_sp_last_name_ph'); ?>" autocomplete="off" required>
            <?php echo $sf_msg('sp_lname'); ?>
        </div>

        <div class="col-lg-4 col-md-6 form-group">
            <label for="sp_nickname"><?php echo lang('ui_sp_nickname'); ?> <span class="opt">(<?php echo lang('ui_optional'); ?>)</span>:</label>
            <input type="text" class="form-control<?php echo $sf_bad('sp_nickname'); ?>" id="sp_nickname" name="sp_nickname" value="<?php echo $sf_val('sp_nickname'); ?>" placeholder="<?php echo lang('ui_sp_nickname_ph'); ?>" autocomplete="off">
            <?php echo $sf_msg('sp_nickname'); ?>
        </div>
        <div class="col-lg-4 col-md-6 form-group">
            <label for="sp_phone_no"><span class="req">*</span><?php echo lang('ui_sp_phone'); ?>:</label>
            <input <?php echo tz_phone_attrs(); ?> class="form-control<?php echo $sf_bad('sp_phone_no'); ?>" id="sp_phone_no" name="sp_phone_no" value="<?php echo $sf_val('sp_phone_no'); ?>" placeholder="<?php echo lang('ui_sp_phone_ph'); ?>" autocomplete="off" required>
            <?php echo $sf_msg('sp_phone_no'); ?>
        </div>
        <div class="col-lg-4 col-md-6 form-group">
            <label for="sp_relation"><span class="req">*</span><?php echo lang('ui_sp_relation'); ?>:</label>
            <input type="text" class="form-control up<?php echo $sf_bad('sp_relation'); ?>" id="sp_relation" name="sp_relation" value="<?php echo $sf_val('sp_relation'); ?>" placeholder="<?php echo lang('ui_sp_relation_ph'); ?>" autocomplete="off" required>
            <?php echo $sf_msg('sp_relation'); ?>
        </div>

        <div class="col-lg-4 col-md-6 form-group">
            <label for="sp_bussines_area"><span class="req">*</span><?php echo lang('ui_sp_business'); ?>:</label>
            <input type="text" class="form-control up<?php echo $sf_bad('sp_bussines_area'); ?>" id="sp_bussines_area" name="sp_bussines_area" value="<?php echo $sf_val('sp_bussines_area'); ?>" placeholder="<?php echo lang('ui_sp_business_ph'); ?>" autocomplete="off" required>
            <?php echo $sf_msg('sp_bussines_area'); ?>
        </div>
        <?php foreach (array('sp_id_letter' => array('ui_sp_id_letter', false), 'sp_id_card' => array('ui_sp_id_card', false)) as $sf_field => $sf_cfg): ?>
        <div class="col-lg-4 col-md-6 form-group">
            <label>
                <?php if ($sf_cfg[1]): ?><span class="req">*</span><?php endif; ?><?php echo lang($sf_cfg[0]); ?> (PDF)<?php if (!$sf_cfg[1]): ?> <span class="opt">(<?php echo lang('ui_optional'); ?>)</span><?php endif; ?>:
            </label>
            <div class="sf-file">
                <label class="sf-file-btn" for="<?php echo $sf_field; ?>"><?php echo lang('ui_choose_file'); ?></label>
                <input type="file" id="<?php echo $sf_field; ?>" name="<?php echo $sf_field; ?>" accept="application/pdf,.pdf" <?php echo $sf_cfg[1] ? 'required' : ''; ?>
                       onchange="this.parentNode.querySelector('.sf-file-name').textContent = this.files.length ? this.files[0].name : <?php echo html_escape(json_encode(lang('ui_no_file'))); ?>">
                <span class="sf-file-name">
                    <?php if ($sf_has($sf_field)): ?>
                        &#10003; <a href="<?php echo base_url($sf_draft[$sf_field]); ?>" target="_blank" rel="noopener"><?php echo lang('ui_sp_kept_file'); ?></a>
                    <?php else: ?>
                        <?php echo lang('ui_no_file'); ?>
                    <?php endif; ?>
                </span>
            </div>
            <?php echo $sf_msg($sf_field); ?>
        </div>
        <?php endforeach; ?>

        <div class="col-12 form-group">
            <label><span class="req">*</span><?php echo lang('ui_sp_passport'); ?>:</label>
            <!-- Photo must be taken with the camera (no picking from the gallery/files).
                 Live camera when the browser allows it; otherwise the phone camera app. -->
            <input type="file" id="spPhotoCamera" accept="image/*" capture="environment" style="display:none">
            <div><button type="button" class="sf-cam" id="spTakePhoto"><?php echo ui_icon('camera'); ?> <span id="spTakeLabel"><?php echo lang($sf_has('sp_passport') ? 'ui_photo_retake' : 'ui_photo_take'); ?></span></button></div>
            <div class="sf-cam-note" id="spCamNote"></div>
            <input type="hidden" name="sp_passport_cropped" id="sp_passport_cropped">
            <?php echo $sf_msg('sp_passport'); ?>
            <div class="sf-preview" id="spPreview"><img src="<?php echo base_url($sf_has('sp_passport') ? $sf_draft['sp_passport'] : 'assets/img/male.jpeg'); ?>" alt=""></div>
        </div>
    </div>

    <div class="sf-actions">
        <button type="submit" class="btn btn-primary"><?php echo lang('ui_sp_register_btn'); ?></button>
        <button type="submit" name="add_another" value="1" class="btn btn-outline-primary"><?php echo lang('ui_sp_save_add_another'); ?></button>
    </div>
    <?php echo form_close(); ?>
</div>
</div>

<div class="modal fade" id="sponsorCamModal" tabindex="-1" role="dialog" aria-hidden="true" data-backdrop="static">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><?php echo lang('ui_photo_take'); ?></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body">
                <div class="sf-video">
                    <video id="spVideo" autoplay playsinline muted></video>
                    <div class="guide"></div>
                </div>
                <div class="sf-cam-bar">
                    <button type="button" class="sf-round" data-dismiss="modal" title="<?php echo lang('ui_cancel'); ?>">&times;</button>
                    <button type="button" class="sf-shutter" id="spShutter" title="<?php echo lang('ui_photo_capture'); ?>"></button>
                    <button type="button" class="sf-round" id="spSwitch" title="<?php echo lang('ui_photo_switch'); ?>"><?php echo ui_icon('refresh'); ?></button>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="sponsorCropModal" tabindex="-1" role="dialog" aria-hidden="true" data-backdrop="static">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><?php echo lang('ui_photo_crop'); ?></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body">
                <div style="max-height:60vh;"><img id="sponsor-crop-image" alt="" style="max-width:100%;display:block;"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" id="spRetake"><?php echo lang('ui_photo_retake'); ?></button>
                <button type="button" class="btn btn-primary" id="crop-sponsor-passport"><?php echo lang('ui_save'); ?></button>
            </div>
        </div>
    </div>
</div>

<script>
// Runs after the footer has loaded jQuery, Bootstrap and Cropper.
document.addEventListener('DOMContentLoaded', function () {
    var form = document.getElementById('sponsor-create-form');
    var image = document.getElementById('sponsor-crop-image');
    var hidden = document.getElementById('sp_passport_cropped');
    var preview = document.getElementById('spPreview');
    var note = document.getElementById('spCamNote');
    // Modals go to <body> so they are never hidden behind the backdrop.
    var $modal = $('#sponsorCropModal').appendTo('body');
    var $cam = $('#sponsorCamModal').appendTo('body');
    var video = document.getElementById('spVideo');
    var camInput = document.getElementById('spPhotoCamera');
    var cropper = null, stream = null, facing = 'environment';
    var T = <?php echo json_encode(array(
        'invalid'  => lang('ui_photo_invalid'),
        'required' => lang('ui_sp_photo_required'),
        'retake'   => lang('ui_photo_retake'),
    )); ?>;
    var HAS_PHOTO = <?php echo $sf_has('sp_passport') ? 'true' : 'false'; ?>; // kept from an earlier submit
    var canLive = !!(navigator.mediaDevices && navigator.mediaDevices.getUserMedia) && window.isSecureContext;

    function stopStream() {
        if (stream) { stream.getTracks().forEach(function (t) { t.stop(); }); stream = null; }
    }
    function startStream() {
        stopStream();
        return navigator.mediaDevices.getUserMedia({ video: { facingMode: facing, width: { ideal: 1280 }, height: { ideal: 1280 } }, audio: false })
            .then(function (s) { stream = s; video.srcObject = s; video.classList.toggle('mirror', facing === 'user'); });
    }
    function openCrop(src) {
        image.src = src;
        $modal.modal('show');
    }

    // Take photo: live camera first (back camera on phones, webcam on computers);
    // if the browser blocks it, the phone camera app via capture="environment".
    function takePhoto() {
        note.textContent = '';
        if (!canLive) { camInput.click(); return; }
        startStream().then(function () { $cam.modal('show'); })
            .catch(function () { facing = 'user'; startStream().then(function () { $cam.modal('show'); }).catch(function () { camInput.click(); }); });
    }
    document.getElementById('spTakePhoto').addEventListener('click', takePhoto);

    camInput.addEventListener('change', function () {
        var file = this.files && this.files[0];
        this.value = '';
        if (!file) return;
        if (file.type.indexOf('image/') !== 0) { note.textContent = T.invalid; return; }
        openCrop(URL.createObjectURL(file));
    });

    document.getElementById('spSwitch').addEventListener('click', function () {
        facing = (facing === 'user') ? 'environment' : 'user';
        startStream().catch(function () { facing = 'environment'; startStream(); });
    });
    $cam.on('hidden.bs.modal', stopStream);

    document.getElementById('spShutter').addEventListener('click', function () {
        if (!video.videoWidth) return;
        var c = document.createElement('canvas');
        c.width = video.videoWidth; c.height = video.videoHeight;
        var ctx = c.getContext('2d');
        if (facing === 'user') { ctx.translate(c.width, 0); ctx.scale(-1, 1); } // save as seen
        ctx.drawImage(video, 0, 0);
        $cam.modal('hide');
        openCrop(c.toDataURL('image/jpeg', 0.92));
    });

    document.getElementById('spRetake').addEventListener('click', function () {
        $modal.modal('hide');
        setTimeout(takePhoto, 350);
    });

    $modal.on('shown.bs.modal', function () {
        cropper = new Cropper(image, { aspectRatio: 1, viewMode: 1, autoCropArea: 1 });
    }).on('hidden.bs.modal', function () {
        if (cropper) { cropper.destroy(); cropper = null; }
    });

    document.getElementById('crop-sponsor-passport').addEventListener('click', function () {
        if (!cropper) return;
        var data = cropper.getCroppedCanvas({ width: 400, height: 400, fillColor: '#fff' }).toDataURL('image/jpeg', 0.9);
        hidden.value = data;
        preview.innerHTML = '<img alt="" src="' + data + '">';
        document.getElementById('spTakeLabel').textContent = T.retake;
        $modal.modal('hide');
    });

    // Check the whole form before sending and list every problem at once
    // (the server repeats the same checks).
    var PHONE_RE = new RegExp('^(?:' + <?php echo json_encode(tz_phone_pattern()); ?> + ')$');
    var LABELS = <?php echo json_encode(array(
        'sp_name' => lang('ui_sp_first_name'), 'sp_mname' => lang('ui_sp_middle_name'), 'sp_lname' => lang('ui_sp_last_name'),
        'sp_phone_no' => lang('ui_sp_phone'), 'sp_relation' => lang('ui_sp_relation'), 'sp_bussines_area' => lang('ui_sp_business'),
    )); ?>;
    var MSG = <?php echo json_encode(array(
        'required' => lang('ui_field_required'), 'phone' => lang('ui_phone_invalid'), 'title' => lang('ui_form_errors_title'),
        'idcard' => lang('ui_sp_id_card_required'), 'pdf' => lang('ui_pdf_only'),
        'idcardLabel' => lang('ui_sp_id_card'), 'idletterLabel' => lang('ui_sp_id_letter'),
    )); ?>;

    function fieldError(el, text) {
        var group = el.closest('.form-group');
        var msg = document.createElement('div');
        msg.className = 'sf-err sf-err-js'; msg.textContent = text;
        group.appendChild(msg);
        if (el.classList.contains('form-control')) el.classList.add('is-invalid');
    }

    form.addEventListener('submit', function (e) {
        form.closest('.sf-card').querySelectorAll('.sf-err, .sf-errors').forEach(function (n) { n.remove(); });
        form.querySelectorAll('.is-invalid').forEach(function (n) { n.classList.remove('is-invalid'); });
        var list = [];
        Object.keys(LABELS).forEach(function (id) {
            var el = document.getElementById(id), v = el.value.trim(), m = '';
            if (v === '') m = MSG.required.replace('{field}', LABELS[id]);
            else if (id === 'sp_phone_no' && !PHONE_RE.test(v.replace(/[\s\-.()]/g, ''))) m = MSG.phone;
            if (m) { list.push(m); fieldError(el, m); }
        });
        [['sp_id_card', false, MSG.idcardLabel], ['sp_id_letter', false, MSG.idletterLabel]].forEach(function (f) {
            var el = document.getElementById(f[0]), file = el.files[0], m = '';
            if (!file) { if (f[1]) m = MSG.idcard; }
            else if (!/\.pdf$/i.test(file.name)) m = MSG.pdf.replace('{field}', f[2]);
            if (m) { list.push(m); fieldError(el, m); }
        });
        if (!hidden.value && !HAS_PHOTO) { list.push(T.required); fieldError(hidden, T.required); }

        if (list.length) {
            e.preventDefault();
            var box = document.createElement('div');
            box.className = 'sf-errors';
            box.innerHTML = '<strong></strong><ul></ul>';
            box.querySelector('strong').textContent = MSG.title;
            list.forEach(function (t) { var li = document.createElement('li'); li.textContent = t; box.querySelector('ul').appendChild(li); });
            form.insertBefore(box, form.firstChild);
            box.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    });
});
</script>
