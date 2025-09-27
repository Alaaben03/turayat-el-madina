<?php
require_once 'includes/header.php';

// Get all categories
$stmt = $pdo->query("SELECT DISTINCT category FROM articles");
$categories = $stmt->fetchAll(PDO::FETCH_COLUMN);
?>

<section class="section">
    <div class="container">
        <div class="section-title">
            <h2>تصنيفات الثريات</h2>
            <p>اختر التصنيف الذي يناسب ذوقك واحتياجاتك</p>
        </div>
        <div class="categories">
            <?php foreach ($categories as $category): ?>
            <div class="category-card">
                <div class="category-img">
                    <i class="fas fa-lightbulb fa-2x"></i>
                </div>
                <div class="category-info">
                    <h3><?php echo htmlspecialchars($category); ?></h3>
                    <a href="#<?php echo urlencode($category); ?>" class="btn btn-outline">عرض الثريات</a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <?php foreach ($categories as $category): ?>
        <div class="section-title" id="<?php echo urlencode($category); ?>">
            <h2><?php echo htmlspecialchars($category); ?></h2>
        </div>
        <div class="articles-grid">
            <?php
            // Fetch articles for this category
            $stmt = $pdo->prepare("SELECT * FROM articles WHERE category = ?");
            $stmt->execute([$category]);
            $articles = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            if (empty($articles)) {
                echo '<p style="text-align: center; padding: 20px;">لا توجد ثريات في هذا التصنيف حالياً.</p>';
            } else {
                foreach ($articles as $article):
                ?>
                <div class="article-card">
                    <div class="article-img">
                        <img src="uploads/<?php echo htmlspecialchars($article['image']); ?>" alt="<?php echo htmlspecialchars($article['name']); ?>" style="width: 100%; height: 250px; object-fit: cover;">
                    </div>
                    <div class="article-info">
                        <h3><?php echo htmlspecialchars($article['name']); ?></h3>
                        <p><?php echo htmlspecialchars(substr($article['description'], 0, 100)) . '...'; ?></p>
                        <div class="article-price"><?php echo number_format($article['price'], 2, ',', '.'); ?> دج</div>
                        <button class="order-btn" data-article-id="<?php echo $article['id']; ?>">اطلب الآن</button>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php } ?>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>