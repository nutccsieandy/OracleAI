<?php
// OracleAI 智慧卜卦系統設定檔
// 正式環境請改用環境變數；不要把 API Key 寫死在程式碼內。
define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_NAME', getenv('DB_NAME') ?: 'oracle_ai');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') ?: 'sf6210sf'); // 若你的 XAMPP root 有密碼，請改這裡，例如：sf6210sf

define('APP_NAME', 'OracleAI 智慧卜卦系統');
define('APP_BASE', rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? ''), '/\\'));

// AI API：預設不寫死 Key。沒有 Key 時，系統會走本機規則解讀。
define('AI_PROVIDER', getenv('AI_PROVIDER') ?: 'groq');
define('AI_API_KEY', getenv('AI_API_KEY') ?: '');
define('AI_MODEL', getenv('AI_MODEL') ?: 'llama-3.1-8b-instant');

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

try {
    $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
} catch (PDOException $e) {
    die('資料庫連線失敗：' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8'));
}

function h($v) {
    return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
}

function url($path = '') {
    $base = APP_BASE === '/' ? '' : APP_BASE;
    return $base . '/' . ltrim($path, '/');
}

function current_user() {
    return $_SESSION['user'] ?? null;
}

function is_admin() {
    return current_user() && (($_SESSION['user']['role'] ?? '') === 'admin');
}

function redirect($path) {
    header('Location: ' . url($path));
    exit;
}

function require_login() {
    if (!current_user()) {
        redirect('login.php');
    }
    return current_user();
}

function require_admin() {
    if (!is_admin()) {
        redirect('login.php');
    }
}

function flash($type, $msg) {
    $_SESSION['flash'] = ['type' => $type, 'msg' => $msg];
}

function show_flash() {
    if (!empty($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        unset($_SESSION['flash']);
        echo '<div class="alert ' . h($f['type']) . '">' . h($f['msg']) . '</div>';
    }
}
?>
