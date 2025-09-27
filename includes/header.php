<?php
// Start session only once - this is the key fix
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require_once 'db.php';
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ثريات المدينة - أرقى الثريات</title>
    <link rel="stylesheet" href="/tharbat-almadina/assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700;800&display=swap" rel="stylesheet">
</head>
<body class="<?php echo isset($_COOKIE['dark-mode']) && $_COOKIE['dark-mode'] == 'enabled' ? 'dark-mode' : ''; ?>">
    <header class="main-header">
        <div class="container">
            <div class="logo">
                <a href="/tharbat-almadina/index.php">ثريات المدينة</a>
            </div>
            <nav class="main-nav">
                <ul>
                    <li><a href="/tharbat-almadina/index.php" <?php echo (basename($_SERVER['PHP_SELF']) == 'index.php' && strpos($_SERVER['REQUEST_URI'], '/admin/') === false) ? 'class="active"' : ''; ?>>الرئيسية</a></li>
                    <li><a href="/tharbat-almadina/categories.php" <?php echo (basename($_SERVER['PHP_SELF']) == 'categories.php' && strpos($_SERVER['REQUEST_URI'], '/admin/') === false) ? 'class="active"' : ''; ?>>التصنيفات</a></li>
                    <li><a href="/tharbat-almadina/about.php" <?php echo (basename($_SERVER['PHP_SELF']) == 'about.php' && strpos($_SERVER['REQUEST_URI'], '/admin/') === false) ? 'class="active"' : ''; ?>>من نحن</a></li>
                    <li><a href="/tharbat-almadina/contact.php" <?php echo (basename($_SERVER['PHP_SELF']) == 'contact.php' && strpos($_SERVER['REQUEST_URI'], '/admin/') === false) ? 'class="active"' : ''; ?>>اتصل بنا</a></li>
                    <?php if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true): ?>
                        <li><a href="/tharbat-almadina/admin/dashboard.php">لوحة التحكم</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
            <div class="header-actions">
                <button class="theme-toggle" id="themeToggle">
                    <i class="fas fa-moon"></i>
                </button>
                <?php if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true): ?>
                    <a href="/tharbat-almadina/admin/login.php" class="btn btn-outline">تسجيل الدخول</a>
                <?php else: ?>
                    <a href="/tharbat-almadina/admin/logout.php" class="btn btn-outline">تسجيل الخروج</a>
                <?php endif; ?>
            </div>
        </div>
    </header>