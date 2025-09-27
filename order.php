<?php
require_once 'includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $article_id = $_POST['article_id'] ?? null;
    $customer_name = $_POST['customer_name'] ?? null;
    $phone = $_POST['phone'] ?? null;
    $address = $_POST['address'] ?? null;
    
    if (!$article_id || !$customer_name || !$phone || !$address) {
        echo json_encode(['success' => false, 'message' => 'جميع الحقول مطلوبة']);
        exit;
    }
    
    try {
        $stmt = $pdo->prepare("INSERT INTO orders (article_id, customer_name, phone, address) VALUES (?, ?, ?, ?)");
        $result = $stmt->execute([$article_id, $customer_name, $phone, $address]);
        
        if ($result) {
            echo json_encode(['success' => true, 'message' => 'تم إرسال طلبك بنجاح']);
        } else {
            echo json_encode(['success' => false, 'message' => 'حدث خطأ أثناء إرسال الطلب']);
        }
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'خطأ في قاعدة البيانات: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'طريقة غير مسموحة']);
}
?>