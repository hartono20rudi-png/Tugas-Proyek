<?php
require_once __DIR__.'/includes/functions.php'; require_login(); $id=(int)($_GET['id']??0); $r=request_by_id($id);
if(!$r || !can_view_request($r)){http_response_code(403);exit('Permintaan tidak ditemukan atau akses ditolak.');}
$u=current_user();
if($_SERVER['REQUEST_METHOD']==='POST'){
verify_csrf(); $action=$_POST['action']??'';
try{
if($u['role']==='operator' && $action==='delete' && $r['status']==='Diajukan' && (int)$r['operator_id']===(int)$u['id']){
db()->prepare('DELETE FROM requests WHERE id=?')->execute([$id]); flash('success','Permintaan dihapus.'); redirect('/requests.php');
}
if($u['role']==='admin' && in_array($action,['verify','reject','approve'],true)){
if($r['status']!=='Diajukan' && $action!=='approve') throw new RuntimeException('Transisi status tidak valid.');
if($action==='verify'){ $new='Diverifikasi'; $note='Diverifikasi oleh admin'; }
elseif($action==='reject'){ $new='Ditolak'; $note=trim($_POST['note']??''); if($note==='') throw new RuntimeException('Alasan penolakan wajib diisi.'); }
else { if($r['status']!=='Diverifikasi') throw new RuntimeException('Permintaan harus diverifikasi sebelum disetujui.'); $new='Disetujui'; $note='Disetujui dan ditugaskan'; }
if($action==='approve'){ $priority=$_POST['prioritas']??''; $dev=(int)($_POST['developer_id']??0); if(!in_array($priority,['Rendah','Sedang','Tinggi','Kritis'],true)) throw new RuntimeException('Pilih prioritas.'); $check=db()->prepare("SELECT id FROM users WHERE id=? AND role='developer' AND aktif=1"); $check->execute([$dev]); if(!$check->fetch()) throw new RuntimeException('Developer tidak valid.'); }
db()->beginTransaction();
if($action==='approve') db()->prepare('UPDATE requests SET status=?,prioritas=?,developer_id=?,updated_at=NOW() WHERE id=?')->execute([$new,$priority,$dev,$id]);
else db()->prepare('UPDATE requests SET status=?,catatan_admin=?,updated_at=NOW() WHERE id=?')->execute([$new,$note,$id]);
log_history($id,$r['status'],$new,$note); db()->commit(); flash('success','Status berhasil diperbarui.'); redirect('/request_detail.php?id='.$id);
}
if($u['role']==='developer' && (int)$r['developer_id']===(int)$u['id'] && in_array($action,['start','finish','progress'],true)){
if($action==='start' && $r['status']==='Disetujui'){ $new='Dikerjakan'; $note='Pekerjaan dimulai'; }
elseif($action==='finish' && $r['status']==='Dikerjakan'){ $new='Selesai'; $note=trim($_POST['note']??''); if($note==='') throw new RuntimeException('Catatan penyelesaian wajib diisi.'); }
elseif($action==='progress' && $r['status']==='Dikerjakan'){ $note=trim($_POST['note']??''); if($note==='') throw new RuntimeException('Catatan progres wajib diisi.'); db()->prepare('INSERT INTO progress_notes(request_id,user_id,note) VALUES(?,?,?)')->execute([$id,$u['id'],$note]); flash('success','Catatan progres disimpan.'); redirect('/request_detail.php?id='.$id); }
else throw new RuntimeException('Transisi status tidak diizinkan.');
db()->beginTransaction(); db()->prepare('UPDATE requests SET status=?,updated_at=NOW() WHERE id=?')->execute([$new,$id]); log_history($id,$r['status'],$new,$note); db()->commit(); flash('success','Status diperbarui.'); redirect('/request_detail.php?id='.$id);
}
throw new RuntimeException('Aksi tidak diizinkan.');
}catch(Throwable $e){ if(db()->inTransaction()) db()->rollBack(); flash('error',$e->getMessage()); redirect('/request_detail.php?id='.$id); }
}
$r=request_by_id($id);
$hist=db()->prepare('SELECT h.*,u.nama FROM request_histories h JOIN users u ON u.id=h.user_id WHERE h.request_id=? ORDER BY h.created_at DESC'); $hist->execute([$id]);
$notes=db()->prepare('SELECT n.*,u.nama FROM progress_notes n JOIN users u ON u.id=n.user_id WHERE n.request_id=? ORDER BY n.created_at DESC'); $notes->execute([$id]);
include __DIR__.'/includes/header.php'; ?>
<div class="d-flex justify-content-between flex-wrap mb-3"><div><h2 class="page-title mb-1"><?= e($r['judul']) ?></h2><div class="small-muted"><?= e($r['kode']) ?> · <?= e($r['nama_unit']) ?></div></div><div><?= status_badge($r['status']) ?></div></div>
<div class="row g-3"><div class="col-lg-8"><div class="card p-4 mb-3"><div class="row g-3"><div class="col-md-6"><b>Jenis</b><div><?= e($r['jenis']) ?></div></div><div class="col-md-6"><b>Prioritas</b><div><?= e($r['prioritas']??'-') ?></div></div><div class="col-12"><b>Deskripsi</b><p><?= nl2br(e($r['deskripsi'])) ?></p></div><div class="col-12"><b>Alasan / Urgensi</b><p><?= nl2br(e($r['alasan']??'-')) ?></p></div><div class="col-md-6"><b>Operator</b><div><?= e($r['operator_nama']) ?></div></div><div class="col-md-6"><b>Developer</b><div><?= e($r['developer_nama']??'-') ?></div></div>
<?php if($r['lampiran']): ?><div class="col-12"><a href="download.php?id=<?= $id ?>">Unduh lampiran</a></div><?php endif; ?></div></div>
<div class="card p-4 mb-3"><h5>Riwayat Status</h5><?php foreach($hist as $h): ?><div class="border-start border-3 ps-3 pb-3 mb-2"><b><?= e($h['new_status']) ?></b> <span class="small-muted">· <?= e($h['nama']) ?> · <?= e($h['created_at']) ?></span><div><?= e($h['note']) ?></div><?php if($h['old_status']): ?><small class="text-muted"><?= e($h['old_status']) ?> → <?= e($h['new_status']) ?></small><?php endif; ?></div><?php endforeach; ?></div>
<div class="card p-4"><h5>Catatan Progres</h5><?php foreach($notes as $n): ?><div class="border-bottom py-2"><b><?= e($n['nama']) ?></b> <small class="text-muted"><?= e($n['created_at']) ?></small><div><?= nl2br(e($n['note'])) ?></div></div><?php endforeach; if(!$notes->rowCount()): ?><p class="text-muted">Belum ada catatan.</p><?php endif; ?></div></div>
<div class="col-lg-4"><div class="card p-3"><h5>Aksi</h5>
<?php if($u['role']==='operator' && $r['status']==='Diajukan'): ?><a class="btn btn-outline-primary w-100 mb-2" href="request_form.php?id=<?= $id ?>">Ubah Permintaan</a><form method="post" onsubmit="return confirm('Hapus permintaan ini?')"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="delete"><button class="btn btn-outline-danger w-100">Hapus Permintaan</button></form><?php endif; ?>
<?php if($u['role']==='admin' && $r['status']==='Diajukan'): ?>
<form method="post" class="mb-2"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="verify"><button class="btn btn-info w-100">Verifikasi</button></form>
<form method="post"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="reject"><label class="form-label">Alasan Penolakan</label><textarea class="form-control mb-2" name="note" required></textarea><button class="btn btn-danger w-100">Tolak Permintaan</button></form>
<?php endif; ?>
<?php if($u['role']==='admin' && $r['status']==='Diverifikasi'): $devs=db()->query("SELECT id,nama FROM users WHERE role='developer' AND aktif=1 ORDER BY nama")->fetchAll(); ?>
<form method="post"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="approve"><label class="form-label">Prioritas</label><select class="form-select mb-2" name="prioritas" required><option value="">Pilih</option><?php foreach(['Rendah','Sedang','Tinggi','Kritis'] as $p): ?><option><?= e($p) ?></option><?php endforeach; ?></select><label class="form-label">Developer</label><select class="form-select mb-3" name="developer_id" required><option value="">Pilih developer</option><?php foreach($devs as $d): ?><option value="<?= (int)$d['id'] ?>"><?= e($d['nama']) ?></option><?php endforeach; ?></select><button class="btn btn-success w-100">Setujui & Tugaskan</button></form><?php endif; ?>
<?php if($u['role']==='developer' && (int)$r['developer_id']===(int)$u['id']): ?>
<?php if($r['status']==='Disetujui'): ?><form method="post"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="start"><button class="btn btn-warning w-100">Mulai Dikerjakan</button></form><?php elseif($r['status']==='Dikerjakan'): ?>
<form method="post" class="mb-3"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="progress"><label class="form-label">Catatan Progres</label><textarea class="form-control mb-2" name="note" required></textarea><button class="btn btn-outline-primary w-100">Simpan Progres</button></form>
<form method="post"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="finish"><label class="form-label">Catatan Penyelesaian</label><textarea class="form-control mb-2" name="note" required></textarea><button class="btn btn-success w-100">Tandai Selesai</button></form><?php endif; ?><?php endif; ?>
<a class="btn btn-light w-100 mt-3" href="requests.php">Kembali</a></div></div></div>
<?php include __DIR__.'/includes/footer.php'; ?>