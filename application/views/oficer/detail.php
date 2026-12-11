<?php include('incs/header.php'); ?>
<?php include('incs/nav.php'); ?>
<?php include('incs/side.php'); ?>
<?php
$cust_id = (int) $customer->customer_id;
$cust_name = trim("{$customer->f_name} {$customer->m_name} {$customer->l_name}");
$photo = !empty($customer->passport) ? base_url($customer->passport) : '';
?>
<style>
    .ph-title { font-size: 30px; font-weight: 800; color: var(--text); margin: 0; }
    .ph-subtitle { color: var(--muted); margin: 4px 0 22px; font-size: 15px; }
    .ph-card { padding: 34px 24px 28px !important; text-align: center; }
    .ph-frame { width: 230px; height: 230px; margin: 0 auto 18px; border-radius: 50%; position: relative;
        background: var(--surface-2); border: 4px solid var(--primary-soft); overflow: hidden;
        display: flex; align-items: center; justify-content: center; color: var(--muted); }
    .ph-frame img { width: 100%; height: 100%; object-fit: cover; }
    .ph-frame .ph-empty .ui-icon { width: 72px; height: 72px; opacity: .45; }
    .ph-frame.has-photo { border-color: var(--primary); }
    .ph-status { font-size: 14px; color: var(--muted); margin-bottom: 22px; min-height: 20px; }
    .ph-status.ok { color: #16a34a; font-weight: 600; }
    .ph-status.err { color: #dc2626; font-weight: 600; }
    .ph-buttons { display: flex; gap: 12px; justify-content: center; flex-wrap: wrap; }
    .ph-btn { display: inline-flex; align-items: center; gap: 10px; height: 54px; padding: 0 26px; border-radius: 14px;
        font-weight: 600; font-size: 16px; border: 0; cursor: pointer; }
    .ph-btn .ui-icon { width: 22px; height: 22px; }
    .ph-btn.primary { background: var(--primary-grad); color: #fff; box-shadow: 0 8px 20px rgba(8,145,178,.35); }
    .ph-btn.soft { background: var(--primary-soft); color: var(--primary-soft-text); }
    .ph-actions { border-top: 1px solid var(--border); margin-top: 28px; padding-top: 22px;
        display: flex; justify-content: space-between; align-items: center; gap: 12px; }
    .ph-actions .btn { height: 46px; min-width: 110px; font-weight: 600; }
    .ph-input { display: none; }

    /* camera + crop modals */
    .ph-modal .modal-content { overflow: hidden; }
    .ph-video-wrap { position: relative; background: #000; border-radius: 12px; overflow: hidden; aspect-ratio: 1 / 1; }
    .ph-video-wrap video { width: 100%; height: 100%; object-fit: cover; }
    .ph-video-wrap video.mirror { transform: scaleX(-1); }
    .ph-video-wrap .ph-guide { position: absolute; inset: 12%; border: 3px dashed rgba(255,255,255,.7); border-radius: 50%; pointer-events: none; }
    .ph-cam-bar { display: flex; justify-content: space-between; align-items: center; margin-top: 16px; }
    .ph-shutter { width: 70px; height: 70px; border-radius: 50%; border: 5px solid var(--primary-soft);
        background: var(--primary-grad); cursor: pointer; }
    .ph-round { width: 48px; height: 48px; border-radius: 50%; border: 1px solid var(--border);
        background: var(--surface); color: var(--text); display: inline-flex; align-items: center; justify-content: center; cursor: pointer; }
    .ph-round .ui-icon { width: 20px; height: 20px; }
    .ph-crop-wrap { max-height: 60vh; }
    .ph-crop-wrap img { display: block; max-width: 100%; }
#btnFinish.disabled { pointer-events: auto; cursor: not-allowed; opacity: .55; }
</style>

<div id="main-content">
    <div class="container-fluid">
        <h1 class="ph-title"><?php echo lang('ui_photo_title'); ?></h1>
        <p class="ph-subtitle"><?php echo lang('ui_photo_sub'); ?> &mdash; <strong><?php echo htmlspecialchars($cust_name); ?></strong></p>

        <div class="card ph-card">
            <div class="ph-frame <?php echo $photo ? 'has-photo' : ''; ?>" id="phFrame">
                <?php if ($photo): ?>
                    <img src="<?php echo $photo; ?>" alt="" id="phImg">
                <?php else: ?>
                    <span class="ph-empty"><?php echo ui_icon('users'); ?></span>
                <?php endif; ?>
            </div>
            <div class="ph-status" id="phStatus"><?php echo $photo ? lang('ui_photo_saved_hint') : lang('ui_photo_none'); ?></div>

            <div class="ph-buttons">
                <button type="button" class="ph-btn primary" id="btnCamera"><?php echo ui_icon('camera'); ?> <?php echo lang('ui_photo_take'); ?></button>
                <button type="button" class="ph-btn soft" id="btnFile"><?php echo ui_icon('image'); ?> <?php echo lang('ui_photo_choose'); ?></button>
            </div>
            <!-- Phones: "capture" opens the camera app directly. -->
            <input type="file" class="ph-input" id="cameraInput" accept="image/*" capture="user">
            <input type="file" class="ph-input" id="fileInput" accept="image/*">

            <div class="ph-actions">
                <a href="<?php echo base_url('oficer/customer_extra/' . $cust_id); ?>" class="btn btn-default">&larr; <?php echo lang('ui_back'); ?></a>
                <a href="<?php echo base_url('oficer/search_customer?customer_id=' . (int) $cust_id); ?>" class="btn btn-primary<?php echo $photo ? '' : ' disabled'; ?>" id="btnFinish" aria-disabled="<?php echo $photo ? 'false' : 'true'; ?>"><?php echo lang('ui_finish'); ?></a>
            </div>
        </div>
    </div>
</div>

<!-- Live camera (desktop / webcam) -->
<div class="modal fade ph-modal" id="camModal" tabindex="-1" role="dialog" aria-hidden="true" data-backdrop="static">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><?php echo lang('ui_photo_take'); ?></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body">
                <div class="ph-video-wrap">
                    <video id="phVideo" autoplay playsinline muted class="mirror"></video>
                    <div class="ph-guide"></div>
                </div>
                <div class="ph-cam-bar">
                    <button type="button" class="ph-round" data-dismiss="modal" title="<?php echo lang('ui_cancel'); ?>">&times;</button>
                    <button type="button" class="ph-shutter" id="btnShutter" title="<?php echo lang('ui_photo_capture'); ?>"></button>
                    <button type="button" class="ph-round" id="btnSwitch" title="<?php echo lang('ui_photo_switch'); ?>"><?php echo ui_icon('refresh'); ?></button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Crop -->
<div class="modal fade ph-modal" id="cropModal" tabindex="-1" role="dialog" aria-hidden="true" data-backdrop="static">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><?php echo lang('ui_photo_crop'); ?></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body">
                <div class="ph-crop-wrap"><img id="cropImg" alt=""></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" id="btnRetake"><?php echo lang('ui_photo_retake'); ?></button>
                <button type="button" class="btn btn-primary" id="btnSave"><?php echo lang('ui_save'); ?></button>
            </div>
        </div>
    </div>
</div>

<?php include('incs/footer.php'); ?>

<script>
(function () {
    var SAVE_URL = <?php echo json_encode(base_url('oficer/save_customer_photo/' . $cust_id)); ?>;
    var T = <?php echo json_encode([
        'required' => lang('ui_photo_required'), 'saving' => lang('ui_photo_saving'), 'saved' => lang('ui_photo_saved'),
        'failed' => lang('ui_photo_save_failed'), 'session' => lang('ui_photo_session'), 'noCamera' => lang('ui_photo_no_camera'),
    ]); ?>;

    var isPhone = window.matchMedia && window.matchMedia('(pointer: coarse)').matches;
    var canLive = !!(navigator.mediaDevices && navigator.mediaDevices.getUserMedia) && window.isSecureContext;

    var $cam = $('#camModal'), $crop = $('#cropModal');
    var video = document.getElementById('phVideo');
    var cropImg = document.getElementById('cropImg');
    var statusEl = document.getElementById('phStatus');
    var stream = null, facing = 'user', cropper = null, lastSource = 'camera';

    function setStatus(text, cls) { statusEl.textContent = text; statusEl.className = 'ph-status' + (cls ? ' ' + cls : ''); }

    function stopStream() {
        if (stream) { stream.getTracks().forEach(function (t) { t.stop(); }); stream = null; }
    }
    function startStream() {
        stopStream();
        return navigator.mediaDevices.getUserMedia({ video: { facingMode: facing, width: { ideal: 1280 }, height: { ideal: 1280 } }, audio: false })
            .then(function (s) { stream = s; video.srcObject = s; video.classList.toggle('mirror', facing === 'user'); });
    }

    // Take photo: phones -> native camera app; desktop -> live webcam; fallback -> file picker.
    $('#btnCamera').on('click', function () {
        lastSource = 'camera';
        if (isPhone || !canLive) { document.getElementById('cameraInput').click(); return; }
        startStream().then(function () { $cam.modal('show'); })
            .catch(function () { setStatus(T.noCamera, 'err'); document.getElementById('fileInput').click(); });
    });
    $('#btnFile').on('click', function () { lastSource = 'file'; document.getElementById('fileInput').click(); });

    $('#btnSwitch').on('click', function () {
        facing = (facing === 'user') ? 'environment' : 'user';
        startStream().catch(function () { facing = 'user'; startStream(); });
    });
    $cam.on('hidden.bs.modal', stopStream);

    $('#btnShutter').on('click', function () {
        var c = document.createElement('canvas');
        c.width = video.videoWidth; c.height = video.videoHeight;
        var ctx = c.getContext('2d');
        if (facing === 'user') { ctx.translate(c.width, 0); ctx.scale(-1, 1); }   // save as seen (un-mirrored selfie)
        ctx.drawImage(video, 0, 0);
        $cam.modal('hide');
        openCrop(c.toDataURL('image/jpeg', 0.92));
    });

    $('#cameraInput, #fileInput').on('change', function () {
        var f = this.files && this.files[0];
        this.value = '';
        if (!f) return;
        openCrop(URL.createObjectURL(f));
    });

    function openCrop(src) {
        cropImg.src = src;
        $crop.modal('show');
    }
    $crop.on('shown.bs.modal', function () {
        cropper = new Cropper(cropImg, { aspectRatio: 1, viewMode: 1, autoCropArea: 0.9, dragMode: 'move' });
    }).on('hidden.bs.modal', function () {
        if (cropper) { cropper.destroy(); cropper = null; }
    });
    $('#btnRetake').on('click', function () {
        $crop.modal('hide');
        setTimeout(function () { (lastSource === 'file' ? $('#btnFile') : $('#btnCamera')).trigger('click'); }, 350);
    });

    // A passport photo is required before the officer can finish.
    $('#btnFinish').on('click', function (e) {
        if ($(this).hasClass('disabled')) { e.preventDefault(); setStatus(T.required, 'err'); }
    });

    $('#btnSave').on('click', function () {
        if (!cropper) return;
        var btn = this; btn.disabled = true;
        var data = cropper.getCroppedCanvas({ width: 600, height: 600, fillColor: '#fff' }).toDataURL('image/jpeg', 0.9);
        setStatus(T.saving);
        var fd = new FormData(); fd.append('image', data);
        fetch(SAVE_URL, { method: 'POST', body: fd, credentials: 'same-origin' })
            .then(function (r) {
                // Not JSON: logged out (redirected to the login page) or a server error page.
                return r.json().catch(function () {
                    if (r.redirected || /employee_login/.test(r.url)) { return { ok: false, error: T.session }; }
                    return { ok: false, error: T.failed + ' (HTTP ' + r.status + ')' };
                });
            })
            .then(function (res) {
                btn.disabled = false;
                if (!res.ok) { setStatus(res.error || T.failed, 'err'); return; }
                $crop.modal('hide');
                var frame = document.getElementById('phFrame');
                frame.innerHTML = '<img id="phImg" alt="" src="' + res.url + '?t=' + Date.now() + '">';
                frame.classList.add('has-photo');
                setStatus(T.saved, 'ok');
                $('#btnFinish').removeClass('disabled').attr('aria-disabled', 'false');
            })
            .catch(function () { btn.disabled = false; setStatus(T.failed, 'err'); });
    });
})();
</script>
