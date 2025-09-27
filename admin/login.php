<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Start session
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Database connection
$host = 'localhost';
$dbname = 'tharbat_almadina';
$username = 'root'; // Change if needed
$password = ''; // Change if needed

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

// Redirect if already logged in
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header('Location: dashboard.php');
    exit;
}

$error = '';
$debug_info = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input_username = $_POST['username'] ?? '';
    $input_password = $_POST['password'] ?? '';
    
    $debug_info .= "Input username: '$input_username'<br>";
    $debug_info .= "Input password length: " . strlen($input_password) . "<br>";
    
    if (empty($input_username) || empty($input_password)) {
        $error = 'يرجى إدخال اسم المستخدم وكلمة المرور';
    } else {
        try {
            // Get all admin users for debugging
            $stmt = $pdo->query("SELECT * FROM admin");
            $all_admins = $stmt->fetchAll(PDO::FETCH_ASSOC);
            $debug_info .= "Total admin users in database: " . count($all_admins) . "<br>";
            
            foreach ($all_admins as $admin) {
                $debug_info .= "Admin found - Username: '{$admin['username']}', Hash: '{$admin['password']}'<br>";
            }
            
            // Check specific user
            $stmt = $pdo->prepare("SELECT * FROM admin WHERE username = ?");
            $stmt->execute([$input_username]);
            $admin = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($admin) {
                $debug_info .= "User found in database!<br>";
                $debug_info .= "Stored hash: " . $admin['password'] . "<br>";
                $debug_info .= "Password verify result: " . (password_verify($input_password, $admin['password']) ? "MATCH" : "NO MATCH") . "<br>";
                
                if (password_verify($input_password, $admin['password'])) {
                    $_SESSION['admin_logged_in'] = true;
                    $_SESSION['admin_id'] = $admin['id'];
                    header('Location: dashboard.php');
                    exit;
                } else {
                    $error = 'كلمة المرور غير صحيحة';
                }
            } else {
                $debug_info .= "No user found with username: '$input_username'<br>";
                $error = 'اسم المستخدم غير موجود';
            }
        } catch (PDOException $e) {
            $error = 'خطأ في قاعدة البيانات: ' . $e->getMessage();
            $debug_info .= "Database error: " . $e->getMessage() . "<br>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول للإدارة - ثربات المدينة</title>
    <link rel="stylesheet" href="/tharbat-almadina/assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700;800&display=swap" rel="stylesheet">
</head>
<body>
    <div class="login-form">
        <h2>تسجيل الدخول للإدارة</h2>
        
        <?php if ($error): ?>
            <div style="background-color: #fee; color: #c00; padding: 10px; border-radius: 5px; margin-bottom: 20px;">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>
        
        <!-- DEBUG INFO - Remove this in production -->
        <?php if ($debug_info): ?>
            <div style="background-color: #e6f3ff; color: #0066cc; padding: 10px; border-radius: 5px; margin-bottom: 20px; font-size: 12px;">
                <strong>Debug Information:</strong><br>
                <?php echo $debug_info; ?>
            </div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="form-group">
                <label for="username">اسم المستخدم</label>
                <input type="text" id="username" name="username" value="admin" required>
            </div>
            <div class="form-group">
                <label for="password">كلمة المرور</label>
                <input type="password" id="password" name="password" value="admin123" required>
            </div>
            <button type="submit" class="btn btn-primary">تسجيل الدخول</button>
        </form>
        
    </div>
</body>
</html>