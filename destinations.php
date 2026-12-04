<?php
require_once __DIR__ . '/config/db.php';
$pageTitle = t('جميع المعالم السياحية (16) | رحلة أطلس', 'All 16 World Landmarks | Rihla Atlas');

$region = $_GET['region'] ?? '';
$q = trim($_GET['q'] ?? '');

$sql = "SELECT * FROM landmarks WHERE 1=1";
$params = [];
if ($region !== '') {
    $sql .= " AND region = ?";
    $params[] = $region;
}
if ($q !== '') {
    $sql .= " AND (name_ar LIKE ? OR name_en LIKE ? OR country_ar LIKE ? OR country_en LIKE ?)";
    $like = "%$q%";
    $params[] = $like; $params[] = $like; $params[] = $like; $params[] = $like;
}
$sql .= " ORDER BY id ASC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$landmarks = $stmt->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>

<main class="section-padded">
  <div class="container-ultra">
    <div class="section-head-flex">
      <div>
        <span class="kicker"><?= t('الأطلس السياحي الكامل', 'COMPLETE HERITAGE DIRECTORY') ?></span>
        <h1><?= t('المعالم السياحية والأثرية حول العالم', 'World Landmarks & Cultural Sites') ?> (<?= count($landmarks) ?>)</h1>
      </div>
      <form method="GET" style="display:flex; gap:0.6rem; flex-wrap:wrap;">
        <select name="region" onchange="this.form.submit()" style="width:auto;">
          <option value=""><?= t('جميع القارات', 'All Regions') ?></option>
          <option value="Middle East" <?= $region === 'Middle East' ? 'selected' : '' ?>>Middle East</option>
          <option value="Europe" <?= $region === 'Europe' ? 'selected' : '' ?>>Europe</option>
          <option value="Asia" <?= $region === 'Asia' ? 'selected' : '' ?>>Asia</option>
          <option value="Africa" <?= $region === 'Africa' ? 'selected' : '' ?>>Africa</option>
          <option value="Americas" <?= $region === 'Americas' ? 'selected' : '' ?>>Americas</option>
        </select>
        <input type="text" name="q" value="<?= htmlspecialchars($q) ?>" placeholder="<?= t('ابحث باسم المدينة أو المعلم...', 'Search landmark or country...') ?>" style="width:240px;" />
      </form>
    </div>

    <div class="landmarks-grid-4">
      <?php foreach ($landmarks as $lm):
        $lName    = $LANG === 'en' ? $lm['name_en'] : $lm['name_ar'];
        $lCountry = $LANG === 'en' ? $lm['country_en'] : $lm['country_ar'];
        $lEra     = $LANG === 'en' ? $lm['era_en'] : $lm['era_ar'];
        $lSum     = $LANG === 'en' ? $lm['summary_en'] : $lm['summary_ar'];
      ?>
        <article class="landmark-card">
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
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
