<?php
require_once __DIR__.'/includes/functions.php'; require_login();
$u=current_user(); $where=''; $params=[];
if($u['role']==='operator'){ $where='WHERE unit_id=?'; $params[]=$u['unit_id']; }
elseif($u['role']==='developer'){ $where='WHERE developer_id=?'; $params[]=$u['id']; }
$st=db()->prepare("SELECT status,COUNT(*) jumlah FROM requests $where GROUP BY status"); $st->execute($params); $counts=[];
foreach($st as $row) $counts[$row['status']]=$row['jumlah'];
$total=array_sum($counts);
include __DIR__.'/includes/header.php';
?>
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4"><div><h2 class="page-title mb-1">Dashboard</h2><div class="small-muted">Ringkasan pengelolaan permintaan pengembangan aplikasi</div></div>
<?php if($u['role']==='operator'): ?><a class="btn btn-primary" href="request_form.php">+ Ajukan Permintaan</a><?php endif; ?></div>
<div class="row g-3 mb-4">
<?php foreach(['Total'=>$total,'Diajukan'=>$counts['Diajukan']??0,'Diverifikasi'=>$counts['Diverifikasi']??0,'Disetujui'=>$counts['Disetujui']??0,'Dikerjakan'=>$counts['Dikerjakan']??0,'Selesai'=>$counts['Selesai']??0,'Ditolak'=>$counts['Ditolak']??0] as $label=>$num): ?>
<div class="col-6 col-md-3 col-xl"><div class="card p-3 h-100"><div class="small-muted"><?= e($label) ?></div><div class="stat"><?= (int)$num ?></div></div></div>
<?php endforeach; ?></div>
<div class="card p-3"><h5 class="mb-3">Permintaan Terbaru</h5>
<?php
$sql="SELECT r.id,r.kode,r.judul,r.status,r.created_at,p.nama_unit FROM requests r JOIN perangkat_daerah p ON p.id=r.unit_id ";
if($u['role']==='operator') $sql.="WHERE r.unit_id=".(int)$u['unit_id'];
elseif($u['role']==='developer') $sql.="WHERE r.developer_id=".(int)$u['id'];
$sql.=" ORDER BY r.created_at DESC LIMIT 8";
$rows=db()->query($sql)->fetchAll();
?>
<div class="table-responsive"><table class="table align-middle"><thead><tr><th>Kode</th><th>Judul</th><th>Perangkat Daerah</th><th>Status</th><th></th></tr></thead><tbody>
<?php foreach($rows as $r): ?><tr><td><?= e($r['kode']) ?></td><td><?= e($r['judul']) ?></td><td><?= e($r['nama_unit']) ?></td><td><?= status_badge($r['status']) ?></td><td><a class="btn btn-sm btn-outline-primary" href="request_detail.php?id=<?= (int)$r['id'] ?>">Detail</a></td></tr><?php endforeach; ?>
<?php if(!$rows): ?><tr><td colspan="5" class="text-center text-muted">Belum ada permintaan.</td></tr><?php endif; ?>
</tbody></table></div></div>
<?php include __DIR__.'/includes/footer.php'; ?>