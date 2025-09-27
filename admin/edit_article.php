<?php
require_once '../includes/db.php';

$article_id = $_GET['id'] ?? null;
if (!$article_id) {
    header('Location: dashboard.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM articles WHERE id = ?");
$stmt->execute([$article_id]);
$article = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$article) {
    header('Location: dashboard.php');
    exit;
}

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $description = $_POST['description'] ?? '';
    $price = $_POST['price'] ?? '';
    $category = $_POST['category'] ?? '';
    $current_image = $article['image'];
    
    // Handle file upload (only if new file is uploaded)
    $image_name = $current_image;
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
        $max_size = 5 * 1024 * 1024; // 5MB
        
        if (in_array($_FILES['image']['type'], $allowed_types) && $_FILES['image']['size'] <= $max_size) {
            // Delete old image if it's not the default
            if ($current_image != 'default.jpg') {
                $old_image_path = '../uploads/' . $current_image;
                if (file_exists($old_image_path)) {
                    unlink($old_image_path);
                }
            }
            
            // Upload new image
            $image_extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $image_name = 'article_' . time() . '_' . rand(1000, 9999) . '.' . $image_extension;
            $upload_path = '../uploads/' . $image_name;
            
            if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
                // Image uploaded successfully
            } else {
                $error = 'حدث خطأ أثناء رفع الصورة';
            }
        } else {
            $error = 'صيغة الصورة غير مدعومة أو حجمها كبير جداً (الحد الأقصى 5MB)';
        }
    }
    
    if (empty($error) && !empty($name) && !empty($description) && !empty($price) && !empty($category)) {
        $stmt = $pdo->prepare("UPDATE articles SET name = ?, description = ?, price = ?, category = ?, image = ? WHERE id = ?");
        if ($stmt->execute([$name, $description, $price, $category, $image_name, $article_id])) {
            $message = 'تم تحديث الثريا بنجاح';
            // Refresh article data
            $stmt = $pdo->prepare("SELECT * FROM articles WHERE id = ?");
            $stmt->execute([$article_id]);
            $article = $stmt->fetch(PDO::FETCH_ASSOC);
        } else {
            $error = 'حدث خطأ أثناء تحديث الثريا';
        }
    } elseif (empty($error)) {
        $error = 'يرجى ملء جميع الحقول المطلوبة';
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تعديل ثريا - ثربات المدينة</title>
    <link rel="stylesheet" href="/tharbat-almadina/assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700;800&display=swap" rel="stylesheet">
</head>
<body>
    <div class="admin-container">
        <div class="admin-header">
            <h1>تعديل ثريا</h1>
            <a href="dashboard.php" class="btn btn-outline">العودة للوحة التحكم</a>
        </div>
        
        <?php if ($message): ?>
            <div style="background-color: #10B981; color: white; padding: 15px; border-radius: 5px; margin: 20px 0;">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div style="background-color: #fee; color: #c00; padding: 15px; border-radius: 5px; margin: 20px 0;">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" enctype="multipart/form-data" style="max-width: 600px; margin: 0 auto;">
            <div class="form-group">
                <label for="name">اسم الثريا</label>
                <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($article['name']); ?>" required style="width: 100%; padding: 12px; border: 1px solid #CBD5E1; border-radius: 5px;">
            </div>
            <div class="form-group">
                <label for="description">الوصف</label>
                <textarea id="description" name="description" rows="4" required style="width: 100%; padding: 12px; border: 1px solid #CBD5E1; border-radius: 5px;"><?php echo htmlspecialchars($article['description']); ?></textarea>
            </div>
            <div class="form-group">
                <label for="price">السعر (دج)</label>
                <input type="number" id="price" name="price" step="0.01" min="0" value="<?php echo $article['price']; ?>" required style="width: 100%; padding: 12px; border: 1px solid #CBD5E1; border-radius: 5px;">
            </div>
            <div class="form-group">
                <label for="category">التصنيف</label>
                <input type="text" id="category" name="category" value="<?php echo htmlspecialchars($article['category']); ?>" required style="width: 100%; padding: 12px; border: 1px solid #CBD5E1; border-radius: 5px;">
            </div>
            <div class="form-group">
                <label for="image">صورة الثريا الحالية</label>
                <div style="text-align: center; margin: 10px 0;">
                    <img src="/tharbat-almadina/uploads/<?php echo htmlspecialchars($article['image']); ?>" alt="صورة الثريا" style="max-width: 200px; max-height: 200px; border: 1px solid #CBD5E1; border-radius: 5px;">
                </div>
                <label for="new_image">استبدال الصورة (اختياري)</label>
                <input type="file" id="new_image" name="image" accept="image/*" style="width: 100%; padding: 12px; border: 1px solid #CBD5E1; border-radius: 5px;">
                <small style="color: #64748b; display: block; margin-top: 5px;">الصيغ المدعومة: JPG, JPEG, PNG, GIF (الحد الأقصى 5MB)</small>
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 12px;">تحديث الثريا</button>
        </form>
    </div>
</body>
</html>