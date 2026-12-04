  <footer class="site-footer">
    <div class="container-ultra footer-inner">
      <div class="footer-brand">
        <strong style="font-size:1.35rem; color:#fff;"><?= t('رحلة أطلس | RIHLA ATLAS', 'RIHLA ATLAS') ?></strong>
        <p><?= t('منصة متكاملة لاستكشاف أشهر المعالم السياحية والتراث العالمي حول العالم وحجز الجولات الإرشادية والمواعيد بسهولة.', 'Curated world heritage directory and guided tour appointment booking platform across 16 global destinations.') ?></p>
      </div>
      <div class="footer-links">
        <div>
          <h4><?= t('الوجهات والخدمات', 'Explore & Book') ?></h4>
          <a href="destinations.php"><?= t('جميع المعالم السياحية (16)', 'All 16 World Landmarks') ?></a>
          <a href="book-tour.php"><?= t('حجز موعد جولة سياحية', 'Book a Guided Tour') ?></a>
          <a href="my-bookings.php"><?= t('إدارة حجوزاتي', 'Manage My Bookings') ?></a>
        </div>
        <div>
          <h4><?= t('الحساب', 'Account') ?></h4>
          <a href="login.php?demo=1"><?= t('دخول سريع بحساب زائر Demo', 'One-Click Demo Traveler') ?></a>
          <a href="login.php"><?= t('تسجيل الدخول', 'Sign In') ?></a>
        </div>
      </div>
    </div>
    <div class="container-ultra footer-bottom">
      <p>© 2026 Rihla World Heritage &amp; Tour Booking. <?= t('جميع الحقوق محفوظة.', 'All rights reserved.') ?></p>
    </div>
  </footer>

  <div class="toast" id="toastNotification" role="status" aria-live="polite"></div>
  <script>
    window.APP_LANG = <?= json_encode($LANG) ?>;
  </script>
  <script src="assets/js/app.js"></script>
</body>
</html>
