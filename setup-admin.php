<?php
require_once __DIR__ . '/config.php';
$count = (int)db()->query('SELECT COUNT(*) FROM admins')->fetchColumn();
$error = '';
if ($count > 0) { http_response_code(404); exit('Setup admin sudah selesai. Hapus atau nonaktifkan file setup-admin.php.'); }
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name = trim($_POST['name'] ?? ''); $email = trim($_POST['email'] ?? ''); $password = $_POST['password'] ?? '';
    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 10) $error = 'Isi nama, email valid, dan kata sandi minimal 10 karakter.';
    else {
        $stmt = db()->prepare('INSERT INTO admins(name,email,password_hash) VALUES(?,?,?)');
        $stmt->execute([$name,$email,password_hash($password,PASSWORD_DEFAULT)]);
        flash('Akun admin dibuat. Silakan masuk.'); go('admin/login.php');
    }
}
$pageTitle='Buat akun admin'; require __DIR__.'/includes/header.php';
?><section class="page-content"><div class="container"><form method="post" class="panel auth-wrap"><h1>Buat akun admin</h1><p class="muted">Langkah ini hanya tersedia sebelum akun admin pertama dibuat.</p><?php if($error): ?><div class="flash error"><?=e($error)?></div><?php endif; ?><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><div class="field"><label>Nama</label><input name="name" required maxlength="120"></div><div class="field"><label>Email</label><input name="email" type="email" required></div><div class="field"><label>Kata sandi (minimal 10 karakter)</label><input name="password" type="password" minlength="10" required></div><button class="btn btn-primary form-submit">Buat akun</button></form></div></section><?php require __DIR__.'/includes/footer.php'; ?>
