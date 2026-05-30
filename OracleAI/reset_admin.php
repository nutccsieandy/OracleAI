<?php
require_once __DIR__ . '/includes/config.php';

// 使用後請立刻刪除本檔案，避免其他人重設你的管理員密碼。
$hash = password_hash('admin1234', PASSWORD_DEFAULT);
$stmt = $pdo->prepare('UPDATE users SET password = ?, role = "admin", status = "active" WHERE email = "admin@example.com"');
$stmt->execute([$hash]);

if ($stmt->rowCount() < 1) {
    $stmt = $pdo->prepare('INSERT INTO users(name, email, password, role, status) VALUES (?, ?, ?, "admin", "active")');
    $stmt->execute(['系統管理員', 'admin@example.com', $hash]);
}

echo '<!doctype html><meta charset="utf-8"><title>重設完成</title>';
echo '<h2>管理員密碼已重設完成</h2>';
echo '<p>Email：admin@example.com</p>';
echo '<p>密碼：admin1234</p>';
echo '<p style="color:red">重要：登入成功後請刪除 reset_admin.php。</p>';
echo '<p><a href="login.php">前往登入</a></p>';
?>
