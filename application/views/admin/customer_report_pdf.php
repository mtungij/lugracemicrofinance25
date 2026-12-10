<?php
$logo = '';
if (!empty($compdata->comp_logo) && is_file(FCPATH.'assets/img/'.$compdata->comp_logo)) {
    $logo = FCPATH.'assets/img/'.$compdata->comp_logo;
}
$h = function ($v) { return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8'); };
$status = array('open' => 'Active', 'close' => 'Done', 'pending' => 'Pending', 'out' => 'Default');
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<style>
body { font-family: sans-serif; font-size: 10px; }
.head td { border: none; }
.title { text-align: center; text-transform: uppercase; }
table.list { border-collapse: collapse; width: 100%; }
table.list th { background: #0891b2; color: #fff; padding: 5px; border: 1px solid #0891b2; text-align: left; }
table.list td { padding: 4px 5px; border: 1px solid #ddd; }
table.list tr:nth-child(even) td { background: #f4f8fa; }
</style>
</head>
<body>
<table class="head" width="100%">
<tr>
<td width="15%"><?php if ($logo): ?><img src="<?php echo $h($logo); ?>" style="width:90px;height:70px;"><?php endif; ?></td>
<td class="title">
  <b style="font-size:14px;"><?php echo $h(@$compdata->comp_name); ?></b><br>
  <?php echo $h(@$compdata->adress); ?><br>
  <b style="font-size:12px;">ALL CUSTOMERS (<?php echo count($customer); ?>)</b>
</td>
<td width="15%"></td>
</tr>
</table>
<br>
<table class="list">
<thead>
<tr>
<th>S/No.</th><th>Customer ID</th><th>Customer Name</th><th>Date of Birth</th><th>Age</th><th>Gender</th>
<th>Phone</th><th>Branch</th><th>District</th><th>Ward</th><th>Street</th><th>Status</th>
</tr>
</thead>
<tbody>
<?php $no = 1; foreach ($customer as $c): ?>
<tr>
<td><?php echo $no++; ?></td>
<td><?php echo $h($c->customer_code); ?></td>
<td><?php echo $h(trim($c->f_name.' '.$c->m_name.' '.$c->l_name)); ?></td>
<td><?php echo $h($c->date_birth); ?></td>
<td><?php echo $c->age ? $h($c->age) : '-'; ?></td>
<td><?php echo $h($c->gender); ?></td>
<td><?php echo $h($c->phone_no); ?></td>
<td><?php echo $h($c->blanch_name); ?></td>
<td><?php echo $h($c->district); ?></td>
<td><?php echo $h($c->ward); ?></td>
<td><?php echo $h($c->street); ?></td>
<td><?php echo $h(isset($status[$c->customer_status]) ? $status[$c->customer_status] : $c->customer_status); ?></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</body>
</html>
