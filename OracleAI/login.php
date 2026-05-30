<?php
require_once __DIR__ . '/includes/layout.php';

if (current_user()) {
    redirect(is_admin() ? 'admin/index.php' : 'divination.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = strtolower(trim($_POST['email'] ?? ''));
    $pass = $_POST['password'] ?? '';

    if ($email === '' || $pass === '') {
        flash('error', '請輸入 Email 與密碼。');
        redirect('login.php');
    }

    $stmt = $pdo->prepare('SELECT id, name, email, password, role, status FROM users WHERE email = ? LIMIT 1');
    $stmt->execute([$email]);
    $u = $stmt->fetch();

    if ($u && $u['status'] === 'active' && password_verify($pass, $u['password'])) {
        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id' => (int)$u['id'],
            'name' => $u['name'],
            'email' => $u['email'],
            'role' => $u['role'],
        ];
        redirect($u['role'] === 'admin' ? 'admin/index.php' : 'divination.php');
    }

    flash('error', '帳號或密碼錯誤，或帳號已停用。');
    redirect('login.php');
}

render_header('登入');
?>
<main class="container">
  <form class="form-card" method="post" autocomplete="on">
    <h2>登入系統</h2>
    <p class="muted"></p>
    <label>Email</label>
    <input name="email" type="email" required autocomplete="email">
    <label>密碼</label>
    <input name="password" type="password" required autocomplete="current-password">
    <p><button type="submit">登入</button></p>
  </form>
</main>
<?php render_footer(); ?>
