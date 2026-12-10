<?php
require_once __DIR__.'/includes/functions.php';
if(current_user()) redirect('/index.php');
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){ verify_csrf(); $email=trim($_POST['email']??''); $pass=$_POST['password']??'';
$s=db()->prepare('SELECT u.*,p.nama_unit FROM users u LEFT JOIN perangkat_daerah p ON p.id=u.unit_id WHERE u.email=? AND u.aktif=1'); $s->execute([$email]); $user=$s->fetch();
if($user && password_verify($pass,$user['password'])){ session_regenerate_id(true); unset($user['password']); $_SESSION['user']=$user; redirect('/index.php'); } $error='Email atau password salah.'; }
include __DIR__.'/includes/header.php'; ?>
<div class="login-wrap"><div class="card p-4"><h3 class="page-title">LOGIN SIPAPD</h3><p class="small-muted">Sistem Pengelolaan Permintaan Pengembangan Aplikasi Perangkat
Daerah .</p></h3><p class="small-muted">Gunakan akun yang telah didaftarkan Admin Diskominfo.</p>
<?php if($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
<form method="post"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><div class="mb-3"><label class="form-label">Email</label><input class="form-control" type="email" name="email" required></div>
<div class="mb-3"><label class="form-label">Password</label><input class="form-control" type="password" name="password" required></div><button class="btn btn-primary w-100">Login</button></form>
<?php include __DIR__.'/includes/footer.php'; ?>