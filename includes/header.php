<?php require_once __DIR__ . '/functions.php'; ?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e(APP_NAME) ?></title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="<?= e(BASE_URL) ?>/assets/style.css" rel="stylesheet"></head><body>
<nav class="navbar navbar-expand-lg navbar-dark bg-navy"><div class="container-fluid">
<a class="navbar-brand fw-bold" href="<?= e(BASE_URL) ?>/index.php">SIPAPD</a>
<button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav"><span class="navbar-toggler-icon"></span></button>
<div class="collapse navbar-collapse" id="nav"><?php if(current_user()): ?>
<ul class="navbar-nav me-auto"><li class="nav-item"><a class="nav-link" href="<?= e(BASE_URL) ?>/index.php">Dashboard</a></li><li class="nav-item"><a class="nav-link" href="<?= e(BASE_URL) ?>/requests.php">Permintaan</a></li>
<?php if(current_user()['role']==='admin'): ?><li class="nav-item"><a class="nav-link" href="<?= e(BASE_URL) ?>/users.php">Pengguna</a></li><?php endif; ?></ul>
<a class="nav-link me-2" href="<?= e(BASE_URL) ?>/change_password.php">Ubah Password</a><span class="navbar-text me-3"><?= e(current_user()['nama']) ?> (<?= e(current_user()['role']) ?>)</span><a class="btn btn-outline-light btn-sm" href="<?= e(BASE_URL) ?>/logout.php">Keluar</a>
<?php endif; ?></div></div></nav><main class="container py-4">
<?php if($m=flash('success')): ?><div class="alert alert-success"><?= e($m) ?></div><?php endif; ?>
<?php if($m=flash('error')): ?><div class="alert alert-danger"><?= e($m) ?></div><?php endif; ?>
