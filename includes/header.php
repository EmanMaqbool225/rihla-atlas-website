<?php
if (!isset($pdo)) {
    require_once __DIR__ . '/../config/db.php';
}
$currentPage = basename($_SERVER['PHP_SELF']);
$isLoggedIn = isset($_SESSION['user_id']);
$userName = $_SESSION['user_name'] ?? '';

$toggleLang = $LANG === 'ar' ? 'en' : 'ar';
$toggleLabel = $LANG === 'ar' ? 'English' : 'العربية';
$queryParams = $_GET;
$queryParams['lang'] = $toggleLang;
$langSwitchUrl = $currentPage . '?' . http_build_query($queryParams);
?>
<!DOCTYPE html>
<html lang="<?= $LANG ?>" dir="<?= $DIR ?>">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= htmlspecialchars($pageTitle ?? 'رحلة أطلس | Rihla World Heritage & Tour Booking') ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=IBM+Plex+Sans+Arabic:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="assets/css/style.css" />
</head>
<body>
  <header class="site-header">
    <div class="container-ultra header-inner">
      <a href="index.php" class="brand">
        <span class="brand-mark">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
            <circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/>
          </svg>
        </span>
        <span class="brand-name">
          <strong><?= t('رحلة أطلس', 'RIHLA ATLAS') ?></strong>
          <small><?= t('استكشاف المعالم وحجز الجولات', 'World Heritage & Guided Tours') ?></small>
        </span>
      </a>

      <nav class="main-nav" id="mainNav">
        <a href="index.php" class="<?= $currentPage === 'index.php' ? 'active' : '' ?>"><?= t('الرئيسية', 'Home') ?></a>
        <a href="destinations.php" class="<?= $currentPage === 'destinations.php' ? 'active' : '' ?>"><?= t('المعالم السياحية (16)', 'Landmarks (16)') ?></a>
        <a href="book-tour.php" class="<?= $currentPage === 'book-tour.php' ? 'active' : '' ?>"><?= t('حجز موعد جولة', 'Book a Tour') ?></a>
        <a href="my-bookings.php" class="<?= $currentPage === 'my-bookings.php' ? 'active' : '' ?>"><?= t('حجوزاتي', 'My Bookings') ?></a>
      </nav>

      <div class="header-actions">
        <a href="<?= htmlspecialchars($langSwitchUrl) ?>" class="lang-pill">
          <span><?= $toggleLabel ?></span>
        </a>

        <?php if ($isLoggedIn): ?>
          <a href="my-bookings.php" class="user-badge">
            <span class="dot-amber"></span>
            <span><?= htmlspecialchars(mb_substr($userName, 0, 18)) ?></span>
          </a>
          <a href="api/auth.php?action=logout" class="btn btn-outline btn-sm"><?= t('خروج', 'Logout') ?></a>
        <?php else: ?>
          <a href="login.php?demo=1" class="btn btn-demo btn-sm"><?= t('دخول تجريبي Demo', 'Demo Traveler') ?></a>
          <a href="login.php" class="btn btn-primary btn-sm"><?= t('تسجيل الدخول', 'Sign In') ?></a>
        <?php endif; ?>

        <button class="mobile-menu-toggle" id="mobileMenuBtn" aria-label="Menu">
          <span></span><span></span><span></span>
        </button>
      </div>
    </div>
  </header>
