
<?php
require_once __DIR__ . '/config/db.php';
$pageTitle = t('رحلة أطلس | استكشاف المعالم السياحية وحجز الجولات حول العالم', 'Rihla Atlas | World Heritage Landmarks & Guided Tour Booking');
$sliderInterval = (int)getSetting($pdo, 'slider_interval_ms', '4200');

$heroSlides = $pdo->query("SELECT * FROM hero_slides WHERE is_active = 1 ORDER BY sort_order ASC, id DESC")->fetchAll();
$allLandmarks = $pdo->query("SELECT * FROM landmarks ORDER BY id ASC")->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>

<style>
  /* Clean borderless typography directly over hero image without pill/badge or boxes */
  .hero-banner-section {
    position: relative;
    overflow: hidden;
  }
  .hero-carousel-box {
    position: relative;
    width: 100%;
    height: 76vh;
    min-height: 540px;
    max-height: 760px;
    overflow: hidden;
    background: #181615;
  }
  .carousel-slide {
    position: absolute;
    inset: 0;
    opacity: 0;
    visibility: hidden;
    pointer-events: none;
    transition: opacity 0.85s ease, visibility 0.85s ease;
    z-index: 1;
  }
  .carousel-slide.active {
    opacity: 1 !important;
    visibility: visible !important;
    pointer-events: auto;
    z-index: 3;
  }
  .slide-photo {
    position: absolute;
    inset: 0;
    z-index: 1;
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
  }
  .slide-dark-gradient {
    position: absolute;
    inset: 0;
    z-index: 2;
    background: linear-gradient(90deg, rgba(24, 22, 21, 0.22) 0%, rgba(24, 22, 21, 0.72) 55%, rgba(24, 22, 21, 0.85) 100%);
  }
  html[dir="ltr"] .slide-dark-gradient {
    background: linear-gradient(270deg, rgba(24, 22, 21, 0.22) 0%, rgba(24, 22, 21, 0.72) 55%, rgba(24, 22, 21, 0.85) 100%);
  }
  .slide-text-container {
    position: relative;
    z-index: 10;
    height: 100%;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: flex-start;
    max-width: 800px;
    padding-bottom: 3rem;
  }
  .slide-text-container h1 {
    color: #ffffff !important;
    font-size: clamp(2rem, 4vw, 3.55rem);
    font-weight: 700;
    margin-bottom: 1rem;
    line-height: 1.22;
    text-shadow: 0 4px 24px rgba(0, 0, 0, 0.65);
  }
  .slide-text-container p {
    color: rgba(255, 255, 255, 0.95) !important;
    font-size: clamp(1rem, 1.5vw, 1.16rem);
    max-width: 56ch;
    margin-bottom: 2rem;
    line-height: 1.65;
    text-shadow: 0 2px 14px rgba(0, 0, 0, 0.6);
  }
  .hero-dots-row {
    position: absolute;
    bottom: 3.5rem;
    left: 50%;
    transform: translateX(-50%);
    z-index: 20;
    display: flex;
    gap: 0.55rem;
  }
  .line-dot {
    width: 26px;
    height: 3px;
    border: none;
    border-radius: 2px;
    background: rgba(255, 255, 255, 0.4);
    cursor: pointer;
    transition: all 0.3s;
  }
  .line-dot.active {
    width: 48px;
    background: #fbbf24;
  }
  @media (max-width: 768px) {
    .hero-carousel-box { height: 480px; min-height: 440px; }
  }
</style>

<!-- 1. AUTO-ROTATING 7-SLIDE REAL MONUMENT PHOTOGRAPHY HERO (Zero Arrows) -->
<section class="hero-banner-section" id="intro-slider" data-interval="<?= $sliderInterval ?>">
  <div class="hero-carousel-box" id="heroCarousel">
    <?php foreach ($heroSlides as $idx => $slide):
      $sTitle = $LANG === 'en' ? $slide['title_en'] : $slide['title_ar'];
      $sSub   = $LANG === 'en' ? $slide['subtitle_en'] : $slide['subtitle_ar'];
      $sBtn   = $LANG === 'en' ? $slide['btn_en'] : $slide['btn_ar'];
    ?>
      <div class="carousel-slide <?= $idx === 0 ? 'active' : '' ?>" data-index="<?= $idx ?>">
        <img src="<?= htmlspecialchars($slide['image_path']) ?>" alt="<?= htmlspecialchars($sTitle) ?>" class="slide-photo" />
        <div class="slide-dark-gradient"></div>
        <div class="container-ultra slide-text-container">
          <h1><?= htmlspecialchars($sTitle) ?></h1>
          <p><?= htmlspecialchars($sSub) ?></p>
          <div class="hero-actions-row">
            <a href="book-tour.php?code=<?= urlencode($slide['landmark_code']) ?>" class="btn btn-primary btn-lg">
              <?= htmlspecialchars($sBtn) ?>
            </a>
            <a href="landmark.php?code=<?= urlencode($slide['landmark_code']) ?>" class="btn btn-glass btn-lg">
              <?= t('تفاصيل المعلم والصور', 'View Landmark Details') ?>
            </a>
          </div>
        </div>
      </div>
    <?php endforeach; ?>

    <!-- Clean Line Indicators Only (Zero Arrows) -->
    <div class="hero-dots-row" id="heroDots">
      <?php foreach ($heroSlides as $idx => $s): ?>
        <button type="button" class="line-dot <?= $idx === 0 ? 'active' : '' ?>" data-slide="<?= $idx ?>" aria-label="Slide <?= $idx + 1 ?>"></button>
      <?php endforeach; ?>
    </div>
  </div>

  <!-- Quick Tour Appointment Search Bar -->
  <div class="container-ultra">
    <form action="book-tour.php" method="GET" class="quick-booking-bar">
      <div class="qb-field">
        <label><?= t('اختر المعلم السياحي', 'Select Landmark') ?></label>
        <select name="code">
          <?php foreach ($allLandmarks as $lm): ?>
            <option value="<?= htmlspecialchars($lm['code']) ?>">
              <?= htmlspecialchars($LANG === 'en' ? $lm['name_en'] : $lm['name_ar']) ?> (<?= htmlspecialchars($LANG === 'en' ? $lm['country_en'] : $lm['country_ar']) ?>)
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="qb-field">
        <label><?= t('تاريخ الزيارة', 'Preferred Date') ?></label>
        <input type="date" name="date" value="<?= date('Y-m-d', strtotime('+3 days')) ?>" min="<?= date('Y-m-d') ?>" />
      </div>
      <div class="qb-field">
        <label><?= t('عدد الزوار', 'Visitors') ?></label>
        <select name="guests">
          <option value="1">1 <?= t('زائر', 'Visitor') ?></option>
          <option value="2" selected>2 <?= t('زوار', 'Visitors') ?></option>
          <option value="4">4 <?= t('زوار', 'Visitors') ?></option>
          <option value="6">6 <?= t('زوار', 'Visitors') ?></option>
        </select>
      </div>
      <button type="submit" class="btn btn-primary btn-lg"><?= t('احجز موعد الجولة', 'Book Appointment') ?></button>
    </form>
  </div>
</section>

<!-- 2. ALL 16 WORLD DESTINATIONS & LANDMARKS WITH REAL PHOTOGRAPHS -->
<section class="section-padded">
  <div class="container-ultra">
    <div class="section-head-flex">
      <div>
        <span class="kicker"><?= t('دليل المعالم السياحية العالمية', 'GLOBAL LANDMARKS DIRECTORY') ?></span>
        <h2><?= t('استكشف 16 معلماً أثرياً وسياحياً حول العالم', 'Explore 16 Iconic Landmarks Across the Globe') ?></h2>
      </div>
      <div class="region-filter-pills" id="homeRegionFilters">
        <button type="button" class="reg-pill active" data-region="all"><?= t('جميع القارات (16)', 'All Regions (16)') ?></button>
        <button type="button" class="reg-pill" data-region="Middle East"><?= t('الشرق الأوسط', 'Middle East') ?></button>
        <button type="button" class="reg-pill" data-region="Europe"><?= t('أوروبا', 'Europe') ?></button>
        <button type="button" class="reg-pill" data-region="Asia"><?= t('آسيا', 'Asia') ?></button>
        <button type="button" class="reg-pill" data-region="Africa"><?= t('أفريقيا', 'Africa') ?></button>
        <button type="button" class="reg-pill" data-region="Americas"><?= t('الأمريكتان', 'Americas') ?></button>
      </div>
    </div>

    <div class="landmarks-grid-4" id="destinationsGrid">
      <?php foreach ($allLandmarks as $lm):
        $lName    = $LANG === 'en' ? $lm['name_en'] : $lm['name_ar'];
        $lCountry = $LANG === 'en' ? $lm['country_en'] : $lm['country_ar'];
        $lEra     = $LANG === 'en' ? $lm['era_en'] : $lm['era_ar'];
        $lSum     = $LANG === 'en' ? $lm['summary_en'] : $lm['summary_ar'];
      ?>
        <article class="landmark-card" data-region="<?= htmlspecialchars($lm['region']) ?>">
          <div class="lm-photo-wrap">
            <img src="<?= htmlspecialchars($lm['image_url']) ?>" alt="<?= htmlspecialchars($lName) ?>" loading="lazy" />
            <span class="unesco-badge" dir="ltr">UNESCO <?= (int)$lm['unesco_year'] ?></span>
            <span class="price-badge" dir="ltr">$<?= (int)$lm['tour_price_usd'] ?> / <?= t('شخص', 'person') ?></span>
          </div>

          <div class="lm-card-body">
            <div class="lm-country-row">
              <strong><?= htmlspecialchars($lCountry) ?></strong>
              <span>• <?= htmlspecialchars($lm['region']) ?></span>
            </div>
            <h3><?= htmlspecialchars($lName) ?></h3>
            <small class="lm-era"><?= htmlspecialchars($lEra) ?></small>
            <p><?= htmlspecialchars($lSum) ?></p>

            <div class="lm-card-actions">
              <a href="book-tour.php?code=<?= urlencode($lm['code']) ?>" class="btn btn-primary btn-sm" style="flex:1;">
                <?= t('احجز موعداً', 'Book Tour') ?>
              </a>
              <a href="landmark.php?code=<?= urlencode($lm['code']) ?>" class="btn btn-outline btn-sm">
                <?= t('التفاصيل', 'Details') ?>
              </a>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
جارٍ تحليل البيانات
