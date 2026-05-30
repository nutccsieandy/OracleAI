<?php require_once __DIR__ . '/config.php'; ?>
<?php function render_header($title=''){ ?>
<!doctype html>
<html lang="zh-Hant">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= h($title ?: APP_NAME) ?></title>
<link rel="stylesheet" href="<?= h(url('assets/css/style.css')) ?>">
</head>
<body>
<nav class="navbar">
  <a class="brand" href="<?= h(url('index.php')) ?>">✦ OracleAI</a>
  <div class="navlinks">
    <a href="<?= h(url('index.php')) ?>">首頁</a>
    <?php if(current_user()): ?>
      <a href="<?= h(url('divination.php')) ?>">開始卜卦</a>
      <a href="<?= h(url('history.php')) ?>">歷史紀錄</a>
      <?php if(is_admin()): ?><a href="<?= h(url('admin/index.php')) ?>">後台</a><?php endif; ?>
      <a href="<?= h(url('logout.php')) ?>">登出</a>
    <?php else: ?>
      <a href="<?= h(url('login.php')) ?>">登入</a>
      <a class="btn small" href="<?= h(url('register.php')) ?>">註冊</a>
    <?php endif; ?>
  </div>
</nav>
<?php show_flash(); ?>
<?php } ?>
<?php function render_footer(){ ?>
<footer class="footer">OracleAI © <?= date('Y') ?>｜本系統為反思與決策輔助，不宣稱預測未來。</footer>
<script src="<?= h(url('assets/js/app.js')) ?>"></script>
</body>
</html>
<?php } ?>
