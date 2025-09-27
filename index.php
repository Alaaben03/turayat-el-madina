<?php require_once 'includes/header.php'; ?>

<section class="hero">
    <div class="hero-content">
        <h1 style="color: white">ثريات المدينة</h1>
        <p style="color: white">أرقى الثريات الفاخرة لمنازلكم، تصاميم فريدة تجمع بين الأناقة والرقي</p>
        <a style="color: white" href="categories.php" class="btn btn-primary">تصفح المجموعة</a>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-title">
            <h2>أحدث الثريات</h2>
            <p>اكتشف أحدث مجموعاتنا من الثريات الفاخرة المصممة خصيصاً لتناسب ذوقك الرفيع</p>
        </div>
        <div class="articles-grid">
            <?php
            $stmt = $pdo->query("SELECT * FROM articles ORDER BY created_at DESC LIMIT 6");
            while ($article = $stmt->fetch(PDO::FETCH_ASSOC)):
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
            <?php endwhile; ?>
        </div>
    </div>
</section>

<section class="section" style="background-color: var(--light-gray);">
    <div class="container">
        <div class="section-title">
            <h2>لماذا تختار ثريات المدينة؟</h2>
            <p>نحن نقدم أعلى جودة وأفضل خدمة لعملائنا الكرام</p>
        </div>
        <div class="categories">
            <div class="category-card">
                <div class="category-img">
                    <i class="fas fa-crown fa-2x"></i>
                </div>
                <div class="category-info">
                    <h3>جودة عالية</h3>
                    <p>نستخدم أفضل المواد الخام لضمان متانة وجمال الثريات</p>
                </div>
            </div>
            <div class="category-card">
                <div class="category-img">
                    <i class="fas fa-shipping-fast fa-2x"></i>
                </div>
                <div class="category-info">
                    <h3>توصيل سريع</h3>
                    <p>نضمن وصول طلبك في أسرع وقت ممكن إلى باب منزلك</p>
                </div>
            </div>
            <div class="category-card">
                <div class="category-img">
                    <i class="fas fa-headset fa-2x"></i>
                </div>
                <div class="category-info">
                    <h3>دعم فني</h3>
                    <p>فريق دعم فني متاح لمساعدتك في أي وقت</p>
                </div>
            </div>
            <div class="category-card">
                <div class="category-img">
                    <i class="fas fa-sync-alt fa-2x"></i>
                </div>
                <div class="category-info">
                    <h3>ضمان الجودة</h3>
                    <p>جميع منتجاتنا تأتي مع ضمان ضد عيوب الصناعة</p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>