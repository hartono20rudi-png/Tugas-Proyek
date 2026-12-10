<?php
require_once __DIR__ . '/includes/functions.php';
require_login();
verify_csrf();
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old = isset($_POST['password_lama']) ? $_POST['password_lama'] : '';
    $new = isset($_POST['password_baru']) ? $_POST['password_baru'] : '';
    $confirm = isset($_POST['konfirmasi']) ? $_POST['konfirmasi'] : '';
    try {
        if (strlen($new) < 8) {
            throw new RuntimeException('Password baru minimal 8 karakter.');
        }
        if ($new !== $confirm) {
            throw new RuntimeException('Konfirmasi password tidak sama.');
        }
        $stmt = db()->prepare('SELECT password FROM users WHERE id = ? AND aktif = 1');
        $stmt->execute(array(current_user()['id']));
        $row = $stmt->fetch();
        if (!$row || !password_verify($old, $row['password'])) {
            throw new RuntimeException('Password lama tidak benar.');
        }
        $update = db()->prepare('UPDATE users SET password = ? WHERE id = ?');
        $update->execute(array(password_hash($new, PASSWORD_DEFAULT), current_user()['id']));
        flash('success', 'Password berhasil diubah.');
        redirect('/index.php');
    } catch (Exception $e) {
        $error = $e->getMessage();
    } catch (Throwable $e) {
        $error = 'Gagal mengubah password. Silakan coba kembali.';
    }
}
include __DIR__ . '/includes/header.php';
?>
<h2 class="page-title mb-3">Ubah Password</h2>
<div class="card p-4" style="max-width:560px">
<?php if ($error !== ''): ?><div class="alert alert-danger"><?php echo e($error); ?></div><?php endif; ?>
<form method="post">
<input type="hidden" name="csrf" value="<?php echo e(csrf_token()); ?>">
<div class="mb-3"><label class="form-label">Password Lama</label><input class="form-control" type="password" name="password_lama" required autocomplete="current-password"></div>
<div class="mb-3"><label class="form-label">Password Baru</label><input class="form-control" type="password" name="password_baru" minlength="8" required autocomplete="new-password"></div>
<div class="mb-3"><label class="form-label">Konfirmasi Password Baru</label><input class="form-control" type="password" name="konfirmasi" minlength="8" required autocomplete="new-password"></div>
<button class="btn btn-primary">Simpan Password</button>
</form>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
