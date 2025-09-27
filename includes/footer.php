<footer class="main-footer">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-section footer-about">
                <h3>ثربات المدينة</h3>
                <p class="footer-description">أرقى الثريات الفاخرة لمنازلـكم، حيث يجتمع الفخامة مع الأناقة في كل تصميم.</p>
                <div class="social-links">
                    <a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                    <a href="#" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>
                    <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                    <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                </div>
            </div>
            
            <div class="footer-section footer-links">
                <h4>روابط سريعة</h4>
                <ul>
                    <li><a href="index.php">الرئيسية <i class="fas fa-chevron-left"></i></a></li>
                    <li><a href="categories.php">التصنيفات <i class="fas fa-chevron-left"></i></a></li>
                    <li><a href="about.php">من نحن <i class="fas fa-chevron-left"></i></a></li>
                    <li><a href="contact.php">اتصل بنا <i class="fas fa-chevron-left"></i></a></li>
                </ul>
            </div>
            
            <div class="footer-section footer-contact">
                <h4>معلومات التواصل</h4>
                <div class="contact-item">
                    <i class="fas fa-map-marker-alt contact-icon"></i>
                    <span>الجزائر العاصمة، الجزائر</span>
                </div>
                <div class="contact-item">
                    <i class="fas fa-phone contact-icon"></i>
                    <span>+213 555 123 456</span>
                </div>
                <div class="contact-item">
                    <i class="fas fa-envelope contact-icon"></i>
                    <span>info@tharbat-almadina.dz</span>
                </div>
                <div class="contact-item">
                    <i class="fas fa-clock contact-icon"></i>
                    <span>السبت - الخميس: 9:00 - 18:00</span>
                </div>
            </div>
        </div>
        
        <div class="footer-bottom">
            <div class="copyright">
                <p>&copy; <?php echo date('Y'); ?> ثربات المدينة. جميع الحقوق محفوظة.</p>
            </div>
            <div class="developer-link">
                <a href="https://alaa-web-developer.onrender.com/" target="_blank" class="developer-button">
                    <i class="fas fa-code"></i> Developed By Alaa Ben
                </a>
            </div>
        </div>
    </div>
</footer>

<div class="order-modal" id="orderModal">
    <div class="modal-content">
        <span class="close-modal" id="closeModal">&times;</span>
        <h2>طلب ثريا</h2>
        <form id="orderForm">
            <input type="hidden" id="articleId" name="article_id">
            <div class="form-group">
                <label for="customerName">الاسم الكامل</label>
                <input type="text" id="customerName" name="customer_name" required>
            </div>
            <div class="form-group">
                <label for="phone">رقم الهاتف</label>
                <input type="tel" id="phone" name="phone" required>
            </div>
            <div class="form-group">
                <label for="address">العنوان</label>
                <textarea id="address" name="address" rows="3" required></textarea>
            </div>
            <button type="submit" class="btn btn-primary">إرسال الطلب</button>
        </form>
    </div>
</div>

<script src="assets/js/main.js"></script>
</body>
</html>