<?php
session_start();

// --- معلومات الاتصال ---
$host = 'localhost';
$db_name = 'news_system_db'; // تأكد من أن هذا هو اسم قاعدة بياناتك
$username = 'root';
$password = '';

// --- إنشاء الاتصال ---
try {
    $pdo = new PDO("mysql:host=$host;dbname=$db_name;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("فشل الاتصال بقاعدة البيانات: " . $e->getMessage());
}

// --- دالة حماية الصفحات ---
function check_login() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit;
    }
}
?>

