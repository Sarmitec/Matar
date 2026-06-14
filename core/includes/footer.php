<?php require_once __DIR__ . '/../init.php'; ?>
    </main>

    <footer class="main-footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-section">
                    <h3>مكتبة مطر</h3>
                    <p>الوجهة الأولى للمكتبات الصغيرة للحصول على أفضل الكتب بأسعار الجملة. نوفر لك منتجات عالية الجودة مع خدمة توصيل سريعة.</p>
                    <div class="social-links">
                        <a href="#" aria-label="فيسبوك"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" aria-label="تويتر"><i class="fab fa-twitter"></i></a>
                        <a href="#" aria-label="انستغرام"><i class="fab fa-instagram"></i></a>
                        <a href="#" aria-label="واتساب"><i class="fab fa-whatsapp"></i></a>
                    </div>
                </div>
                <div class="footer-section">
                    <h3>روابط سريعة</h3>
                    <ul>
                        <li><a href="<?php echo $baseUrl; ?>home.php">الرئيسية</a></li>
                        <li><a href="<?php echo $baseUrl; ?>products.php">المنتجات</a></li>
                        <li><a href="<?php echo $baseUrl; ?>cart.php">سلة المشتريات</a></li>
                        <li><a href="<?php echo $baseUrl; ?>orders.php">طلباتي</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h3>الفئات</h3>
                    <ul>
                        <?php foreach($categories as $category): ?>
                            <li><a href="<?php echo $baseUrl; ?>products.php?category=<?php echo $category['id']; ?>"><?php echo htmlspecialchars($category['name']); ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <div class="footer-section">
                    <h3>تواصل معنا</h3>
                    <ul class="contact-info">
<li><i class="fas fa-map-marker-alt"></i> اللاذقية، سوريا</li>
                    <li><i class="fas fa-phone"></i> 963941234567+</li>
                    <li><i class="fas fa-envelope"></i> info@matar.com</li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>© <?php echo date('Y'); ?> مكتبة مطر - جميع الحقوق محفوظة</p>
            </div>
        </div>
    </footer>

    <script src="<?php echo $baseUrl; ?>assets/js/main.js?v=<?php echo time(); ?>"></script>
    <?php if (isset($extraScripts)) echo $extraScripts; ?>
</body>
</html>
