<?php
require_once 'includes/header.php';

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // In a real application, you would process the contact form here
    $message = 'تم إرسال رسالتك بنجاح! سنقوم بالرد عليك في أقرب وقت ممكن.';
}
?>

<section class="section">
    <div class="container">
        <div class="section-title">
            <h2>اتصل بنا</h2>
            <p>نحن هنا لمساعدتك في أي استفسار أو طلب</p>
        </div>
        <div class="contact-container">
            <div class="contact-info">
                <h3>معلومات الاتصال</h3>
                <p><i class="fas fa-map-marker-alt"></i> الجزائر العاصمة، الجزائر</p>
                <p><i class="fas fa-phone"></i> +213 555 123 456</p>
                <p><i class="fas fa-envelope"></i> info@tharbat-almadina.dz</p>
                <p><i class="fas fa-clock"></i> ساعات العمل: من الأحد إلى الخميس 9:00 صباحاً - 6:00 مساءً</p>
                
                <h3 style="margin-top: 30px;">تابعنا على وسائل التواصل الاجتماعي</h3>
                <div class="social-links">
                    <a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                    <a href="#" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>
                    <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                    <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                </div>
            </div>
            <div class="contact-form">
                <?php if ($message): ?>
                    <div class="success-message" style="display: block;"><?php echo $message; ?></div>
                <?php endif; ?>
                <form method="POST">
                    <div class="form-group">
                        <label for="name">الاسم الكامل</label>
                        <input type="text" id="name" name="name" required>
                    </div>
                    <div class="form-group">
                        <label for="email">البريد الإلكتروني</label>
                        <input type="email" id="email" name="email" required>
                    </div>
                    <div class="form-group">
                        <label for="phone">رقم الهاتف</label>
                        <input type="tel" id="phone" name="phone" required>
                    </div>
                    <div class="form-group">
                        <label for="subject">الموضوع</label>
                        <input type="text" id="subject" name="subject" required>
                    </div>
                    <div class="form-group">
                        <label for="message">الرسالة</label>
                        <textarea id="message" name="message" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">إرسال الرسالة</button>
                </form>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>