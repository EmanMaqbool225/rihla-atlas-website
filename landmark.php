<?php
require_once __DIR__ . '/config/db.php';

$code = trim($_GET['code'] ?? 'SAU-ULA');
$stmt = $pdo->prepare("SELECT * FROM landmarks WHERE code = ?");
$stmt->execute([$code]);
$lm = $stmt->fetch();

if (!$lm) {
    $lm = $pdo->query("SELECT * FROM landmarks ORDER BY id ASC LIMIT 1")->fetch();
}

$lName    = $LANG === 'en' ? $lm['name_en'] : $lm['name_ar'];
$lCountry = $LANG === 'en' ? $lm['country_en'] : $lm['country_ar'];
$lEra     = $LANG === 'en' ? $lm['era_en'] : $lm['era_ar'];
$lSum     = $LANG === 'en' ? $lm['summary_en'] : $lm['summary_ar'];
$lHigh    = $LANG === 'en' ? $lm['highlights_en'] : $lm['highlights_ar'];
$lSeason  = $LANG === 'en' ? $lm['best_season_en'] : $lm['best_season_ar'];

$pageTitle = $lName . ' | ' . t('رحلة أطلس', 'Rihla Atlas');
require_once __DIR__ . '/includes/header.php';
?>

<main class="section-padded">
  <div class="container-ultra">
    <div class="detail-grid-2">
      <div class="detail-photo-card">
        <img src="<?= htmlspecialchars($lm['image_url']) ?>" alt="<?= htmlspecialchars($lName) ?>" />
      </div>

      <div class="surface-panel">
        <span class="unesco-badge" style="position:static; display:inline-block; margin-bottom:0.85rem;" dir="ltr">
          <?= htmlspecialchars($lm['code']) ?> • UNESCO <?= (int)$lm['unesco_year'] ?>
        </span>
        <h1 style="font-size:2.1rem; margin-bottom:0.35rem;"><?= htmlspecialchars($lName) ?></h1>
        <h3 style="color:var(--accent-primary); font-size:1.1rem; margin-bottom:1.25rem;">
          <?= htmlspecialchars($lCountry) ?> — <?= htmlspecialchars($lEra) ?>
        </h3>

        <p style="font-size:1.02rem; line-height:1.8;"><?= htmlspecialchars($lSum) ?></p>

        <div class="highlights-box">
          <h4><?= t('أبرز محطات الجولة داخل المعلم', 'Tour Highlights & Key Sites') ?></h4>
          <p style="margin:0;"><?= htmlspecialchars($lHigh) ?></p>
        </div>

        <div class="dossier-grid">
          <div>
            <small><?= t('أفضل موسم للزيارة', 'Best Season to Visit') ?></small>
            <strong><?= htmlspecialchars($lSeason) ?></strong>
          </div>
          <div>
            <small><?= t('رسوم الجولة الإرشادية', 'Guided Tour Fee') ?></small>
            <strong dir="ltr">$<?= (int)$lm['tour_price_usd'] ?> USD / <?= t('للشخص', 'person') ?></strong>
          </div>
        </div>

        <div style="display:flex; gap:0.85rem; flex-wrap:wrap; margin-top:1.75rem;">
          <a href="book-tour.php?code=<?= urlencode($lm['code']) ?>" class="btn btn-primary btn-lg" style="flex:1;">
            <?= t('احجز موعد جولة في هذا المعلم', 'Book a Tour Appointment Here') ?>
          </a>
          <a href="destinations.php" class="btn btn-outline btn-lg">
            <?= t('جميع المعالم', 'All Landmarks') ?>
          </a>
        </div>
      </div>
    </div>
  </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
