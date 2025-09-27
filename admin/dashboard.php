<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require_once '../includes/db.php';

// Since you have direct access working, we'll allow access
// You can add proper authentication back later if needed

// Get article counts by category
$stmt = $pdo->query("SELECT category, COUNT(*) as count FROM articles GROUP BY category");
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get total orders
$stmt = $pdo->query("SELECT COUNT(*) as total FROM orders");
$totalOrders = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

// Get recent orders
$stmt = $pdo->query("
    SELECT o.*, a.name as article_name 
    FROM orders o 
    JOIN articles a ON o.article_id = a.id 
    ORDER BY o.order_date DESC 
    LIMIT 5
");
$recentOrders = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<?php require_once '../includes/header.php'; ?>

<div class="admin-container">
    <div class="admin-header">
        <h1>لوحة التحكم</h1>
        <!-- Point to your working direct access files -->
        <a href="add_article_direct.php" class="btn btn-primary">إضافة ثريا جديدة</a>
    </div>
    
    <div class="categories">
        <div class="category-card">
            <div class="category-img">
                <i class="fas fa-lightbulb fa-2x"></i>
            </div>
            <div class="category-info">
                <h3>إجمالي الثريات</h3>
                <p><?php echo count($categories); ?> تصنيف</p>
            </div>
        </div>
        <div class="category-card">
            <div class="category-img">
                <i class="fas fa-shopping-cart fa-2x"></i>
            </div>
            <div class="category-info">
                <h3>إجمالي الطلبات</h3>
                <p><?php echo $totalOrders; ?> طلب</p>
            </div>
        </div>
    </div>
    
    <h2 style="margin: 40px 0 20px;">إدارة الثريات</h2>
    <table class="admin-table">
        <thead>
            <tr>
                <th>الاسم</th>
                <th>السعر</th>
                <th>التصنيف</th>
                <th>الإجراءات</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $stmt = $pdo->query("SELECT * FROM articles ORDER BY created_at DESC");
            while ($article = $stmt->fetch(PDO::FETCH_ASSOC)):
            ?>
            <tr>
                <td><?php echo htmlspecialchars($article['name']); ?></td>
                <td><?php echo number_format($article['price'], 2, ',', '.'); ?> دج</td>
                <td><?php echo htmlspecialchars($article['category']); ?></td>
                <td class="admin-actions">
                    <!-- Point to your working direct access files -->
                    <a href="edit_article.php?id=<?php echo $article['id']; ?>" class="btn btn-outline">تعديل</a>
                    <a href="delete_article.php?id=<?php echo $article['id']; ?>" class="btn btn-danger" onclick="return confirm('هل أنت متأكد من حذف هذه الثريا؟')">حذف</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
    
    <h2 style="margin: 40px 0 20px;">الطلبات الحديثة</h2>
    <table class="admin-table">
        <thead>
            <tr>
                <th>العميل</th>
                <th>الهاتف</th>
                <th>العنوان</th>
                <th>الثريا</th>
                <th>التاريخ</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($recentOrders as $order): ?>
            <tr>
                <td><?php echo htmlspecialchars($order['customer_name']); ?></td>
                <td><?php echo htmlspecialchars($order['phone']); ?></td>
                <td><?php echo htmlspecialchars($order['address']); ?></td>
                <td><?php echo htmlspecialchars($order['article_name']); ?></td>
                <td><?php echo date('Y-m-d', strtotime($order['order_date'])); ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    
    <div style="margin-top: 40px;">
        <a href="orders.php" class="btn btn-outline">عرض جميع الطلبات</a>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>