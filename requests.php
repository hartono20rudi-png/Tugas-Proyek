<?php
require_once __DIR__.'/includes/functions.php'; require_login(); $u=current_user();
$sql="SELECT r.*,p.nama_unit,d.nama developer_nama FROM requests r JOIN perangkat_daerah p ON p.id=r.unit_id LEFT JOIN users d ON d.id=r.developer_id";
if($u['role']==='operator') $sql.=" WHERE r.unit_id=".(int)$u['unit_id'];
elseif($u['role']==='developer') $sql.=" WHERE r.developer_id=".(int)$u['id'];
$sql.=" ORDER BY r.created_at DESC"; $rows=db()->query($sql)->fetchAll();
include __DIR__.'/includes/header.php'; ?>
<div class="d-flex justify-content-between align-items-center mb-3"><h2 class="page-title">Daftar Permintaan</h2><?php if($u['role']==='operator'): ?><a class="btn btn-primary" href="request_form.php">+ Ajukan</a><?php endif; ?></div>
<div class="card p-3"><div class="table-responsive"><table class="table align-middle"><thead><tr><th>Kode</th><th>Judul</th><th>Unit</th><th>Jenis</th><th>Prioritas</th><th>Developer</th><th>Status</th><th></th></tr></thead><tbody>
<?php foreach($rows as $r): ?><tr><td><?= e($r['kode']) ?></td><td><?= e($r['judul']) ?></td><td><?= e($r['nama_unit']) ?></td><td><?= e($r['jenis']) ?></td><td><?= e($r['prioritas']??'-') ?></td><td><?= e($r['developer_nama']??'-') ?></td><td><?= status_badge($r['status']) ?></td><td><a class="btn btn-sm btn-outline-primary" href="request_detail.php?id=<?= (int)$r['id'] ?>">Detail</a></td></tr><?php endforeach; ?>
<?php if(!$rows): ?><tr><td colspan="8" class="text-center text-muted">Data belum tersedia.</td></tr><?php endif; ?>
</tbody></table></div></div><?php include __DIR__.'/includes/footer.php'; ?>