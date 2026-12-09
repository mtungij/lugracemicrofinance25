<?php
// "Download PDF" form for a report page header.
// Needs $pdf_url; optional $pdf_with_date (bool), $blanch (branch list), $pdf_blanch_id (preselect).
$pdf_with_date = !empty($pdf_with_date);
$pdf_blanch_id = isset($pdf_blanch_id) ? (int) $pdf_blanch_id : 0;
?>
<form method="get" action="<?php echo $pdf_url; ?>" class="d-inline-flex flex-wrap align-items-center" style="gap:8px">
    <?php if ($pdf_with_date): ?>
    <input type="date" name="date" class="form-control form-control-sm" style="width:auto" value="<?php echo date('Y-m-d'); ?>" max="<?php echo date('Y-m-d'); ?>" title="<?php echo lang('ui_rp_date'); ?>">
    <?php endif; ?>
    <?php if (!empty($blanch)): ?>
    <select name="blanch_id" class="form-control form-control-sm" style="width:auto">
        <option value=""><?php echo lang('ui_nt_all_branches'); ?></option>
        <?php foreach ($blanch as $b): ?>
        <option value="<?php echo (int) $b->blanch_id; ?>"<?php echo (int) $b->blanch_id === $pdf_blanch_id ? ' selected' : ''; ?>><?php echo html_escape($b->blanch_name); ?></option>
        <?php endforeach; ?>
    </select>
    <?php endif; ?>
    <button type="submit" class="btn btn-sm btn-danger"><i class="fa fa-file-pdf-o"></i> <?php echo lang('ui_rp_download_pdf'); ?></button>
</form>
