<?php
require_once __DIR__.'/includes/functions.php'; require_role(['operator']); verify_csrf();
$id=(int)($_GET['id']??0); $u=current_user(); $edit=null;
if($id){ $s=db()->prepare("SELECT * FROM requests WHERE id=? AND operator_id=? AND status='Diajukan'"); $s->execute([$id,$u['id']]); $edit=$s->fetch(); if(!$edit) {http_response_code(403);exit('Permintaan tidak dapat diubah.');} }
if($_SERVER['REQUEST_METHOD']==='POST'){
try{
$judul=trim($_POST['judul']??''); $jenis=$_POST['jenis']??''; $deskripsi=trim($_POST['deskripsi']??''); $alasan=trim($_POST['alasan']??'');
if(strlen($judul)<5 || !in_array($jenis,['Aplikasi Baru','Pengembangan Fitur','Perbaikan Bug'],true) || strlen($deskripsi)<10) throw new RuntimeException('Lengkapi data dengan benar.');
$attachment=upload_attachment('lampiran');
if($id){ $s=db()->prepare("UPDATE requests SET judul=?,jenis=?,deskripsi=?,alasan=?,lampiran=COALESCE(?,lampiran),updated_at=NOW() WHERE id=? AND operator_id=? AND status='Diajukan'"); $s->execute([$judul,$jenis,$deskripsi,$alasan,$attachment,$id,$u['id']]); flash('success','Permintaan berhasil diperbarui.'); }
else{ $kode='SIPAPD-'.date('Ymd').'-'.strtoupper(bin2hex(random_bytes(2))); $s=db()->prepare("INSERT INTO requests(kode,unit_id,operator_id,judul,jenis,deskripsi,alasan,status,lampiran) VALUES(?,?,?,?,?,?,?,'Diajukan',?)"); $s->execute([$kode,$u['unit_id'],$u['id'],$judul,$jenis,$deskripsi,$alasan,$attachment]); $rid=(int)db()->lastInsertId(); log_history($rid,null,'Diajukan','Permintaan dibuat oleh operator'); flash('success','Permintaan berhasil diajukan.'); }
redirect('/requests.php');
}catch(Throwable $e){ flash('error',$e->getMessage()); }
}
include __DIR__.'/includes/header.php'; ?>
<h2 class="page-title mb-3"><?= $edit?'Ubah':'Ajukan' ?> Permintaan</h2><div class="card p-4"><form method="post" enctype="multipart/form-data"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
<div class="mb-3"><label class="form-label">Judul Permintaan</label><input class="form-control" name="judul" required minlength="5" value="<?= e($edit['judul']??'') ?>"></div>
<div class="mb-3"><label class="form-label">Jenis Permintaan</label><select class="form-select" name="jenis" required><?php foreach(['Aplikasi Baru','Pengembangan Fitur','Perbaikan Bug'] as $v): ?><option <?= (($edit['jenis']??'')===$v)?'selected':'' ?>><?= e($v) ?></option><?php endforeach; ?></select></div>
<div class="mb-3"><label class="form-label">Deskripsi Kebutuhan</label><textarea class="form-control" name="deskripsi" rows="5" required><?= e($edit['deskripsi']??'') ?></textarea></div>
<div class="mb-3"><label class="form-label">Alasan / Urgensi</label><textarea class="form-control" name="alasan" rows="3"><?= e($edit['alasan']??'') ?></textarea></div>
<div class="mb-3"><label class="form-label">Lampiran (PDF/JPG/PNG, maks. 2MB)</label><input class="form-control" type="file" name="lampiran"></div>
<button class="btn btn-primary">Simpan Permintaan</button> <a class="btn btn-light" href="requests.php">Batal</a></form></div>
<?php include __DIR__.'/includes/footer.php'; ?>