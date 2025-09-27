<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require_once '../includes/db.php';

// Get all orders with article details
$stmt = $pdo->query("
    SELECT o.*, a.name as article_name, a.price as article_price
    FROM orders o 
    JOIN articles a ON o.article_id = a.id 
    ORDER BY o.order_date DESC
");
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<?php require_once '../includes/header.php'; ?>

<div class="admin-container">
    <div class="admin-header">
        <h1>جميع الطلبات</h1>
        <a href="dashboard.php" class="btn btn-outline">العودة للوحة التحكم</a>
    </div>
    
    <table class="admin-table">
        <thead>
            <tr>
                <th>العميل</th>
                <th>الهاتف</th>
                <th>العنوان</th>
                <th>الثريا</th>
                <th>السعر</th>
                <th>التاريخ</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($orders as $order): ?>
            <tr>
                <td><?php echo htmlspecialchars($order['customer_name']); ?></td>
                <td><?php echo htmlspecialchars($order['phone']); ?></td>
                <td><?php echo htmlspecialchars($order['address']); ?></td>
                <td><?php echo htmlspecialchars($order['article_name']); ?></td>
                <td><?php echo number_format($order['article_price'], 2, ',', '.'); ?> دج</td>
                <td><?php echo date('Y-m-d H:i', strtotime($order['order_date'])); ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once '../includes/footer.php'; ?>