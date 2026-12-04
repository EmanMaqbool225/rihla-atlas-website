<?php
require_once __DIR__ . '/config/db.php';
$pageTitle = t('حجز موعد جولة سياحية | رحلة أطلس', 'Book Guided Tour Appointment | Rihla Atlas');

$allLandmarks = $pdo->query("SELECT * FROM landmarks ORDER BY id ASC")->fetchAll();
$selectedCode = $_GET['code'] ?? ($allLandmarks[1]['code'] ?? 'SAU-ULA');
$defaultDate  = $_GET['date'] ?? date('Y-m-d', strtotime('+3 days'));
$defaultGuests = isset($_GET['guests']) ? max(1, (int)$_GET['guests']) : 2;

$activeLandmark = $allLandmarks[0];
foreach ($allLandmarks as $lm) {
    if ($lm['code'] === $selectedCode) {
        $activeLandmark = $lm;
        break;
    }
}

$visitorNameDefault  = $_SESSION['user_name'] ?? '';
$visitorPhoneDefault = $_SESSION['user_phone'] ?? '';

require_once __DIR__ . '/includes/header.php';
?>

<main class="section-padded">
  <div class="container-ultra">
    <div class="section-head-flex">
      <div>
        <span class="kicker"><?= t('حجز فوري ومؤكد', 'INSTANT TOUR APPOINTMENT') ?></span>
        <h1><?= t('احجز موعد جولتك السياحية مع مرشد معتمد', 'Book Your Guided World Heritage Tour') ?></h1>
      </div>
    </div>

    <div class="booking-split-grid">
      <!-- Booking Form -->
      <div class="surface-panel">
        <form id="tourBookingForm">
          <div class="form-group">
            <label><?= t('1. اختر المعلم السياحي', '1. Select Destination / Landmark') ?> *</label>
            <select id="bookLandmarkSelect" name="landmark_code" onchange="location.href='book-tour.php?code='+this.value">
              <?php foreach ($allLandmarks as $lm): ?>
                <option value="<?= htmlspecialchars($lm['code']) ?>"
                        data-price="<?= (int)$lm['tour_price_usd'] ?>"
                        <?= $lm['code'] === $selectedCode ? 'selected' : '' ?>>
                  <?= htmlspecialchars($LANG === 'en' ? $lm['name_en'] : $lm['name_ar']) ?> — $<?= (int)$lm['tour_price_usd'] ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="form-row-2">
            <div class="form-group">
              <label><?= t('2. تاريخ الجولة', '2. Tour Date') ?> *</label>
              <input type="date" name="tour_date" value="<?= htmlspecialchars($defaultDate) ?>" min="<?= date('Y-m-d') ?>" required />
            </div>
            <div class="form-group">
              <label><?= t('3. توقيت الجولة', '3. Preferred Time Slot') ?> *</label>
              <select name="tour_time" required>
                <option value="09:00 AM">09:00 AM (<?= t('جولة الصباح الباكر', 'Morning Tour') ?>)</option>
                <option value="11:30 AM">11:30 AM (<?= t('جولة منتصف النهار', 'Midday Tour') ?>)</option>
                <option value="04:00 PM" selected>04:00 PM (<?= t('جولة الغروب الذهبي', 'Golden Hour Tour') ?>)</option>
                <option value="07:30 PM">07:30 PM (<?= t('جولة مسائية مضاءة', 'Evening Illuminated Tour') ?>)</option>
              </select>
            </div>
          </div>

          <div class="form-row-2">
            <div class="form-group">
              <label><?= t('4. عدد الزوار', '4. Number of Visitors') ?></label>
              <input type="number" id="bookGuestsInput" name="guests_count" value="<?= $defaultGuests ?>" min="1" max="25" required />
            </div>
            <div class="form-group">
              <label><?= t('لغة المرشد السياحي', 'Tour Guide Language') ?></label>
              <select name="guide_language">
                <option value="العربية / Arabic">العربية / Arabic</option>
                <option value="English">English</option>
                <option value="Français">Français</option>
                <option value="Español">Español</option>
              </select>
            </div>
          </div>

          <div class="form-row-2">
            <div class="form-group">
              <label><?= t('الاسم الكامل للزائر', 'Visitor Full Name') ?> *</label>
              <input type="text" name="visitor_name" value="<?= htmlspecialchars($visitorNameDefault) ?>" required placeholder="<?= t('أدخل اسمك الكامل', 'Enter full name') ?>" />
            </div>
            <div class="form-group">
              <label><?= t('رقم الجوال للتواصل', 'Phone / WhatsApp') ?> *</label>
              <input type="text" name="visitor_phone" value="<?= htmlspecialchars($visitorPhoneDefault) ?>" dir="ltr" required placeholder="+966 5XXXXXXXX" />
            </div>
          </div>

          <div class="form-group">
            <label><?= t('ملاحظات أو طلبات خاصة (اختياري)', 'Special Requests (Optional)') ?></label>
            <textarea name="notes" rows="2" placeholder="<?= t('مثال: توفير مواصلات من الفندق أو كرسي متحرك...', 'e.g., Hotel pickup or accessibility assistance...') ?>"></textarea>
          </div>

          <div class="booking-total-bar">
            <span><?= t('التكلفة الإجمالية للجولة:', 'Total Tour Fee:') ?></span>
            <strong id="bookingTotalDisplay" dir="ltr">$<?= (int)$activeLandmark['tour_price_usd'] * $defaultGuests ?> USD</strong>
          </div>

          <button type="submit" class="btn btn-primary btn-block btn-lg" style="margin-top:1.25rem;">
            <?= t('تأكيد حجز موعد الجولة الآن', 'Confirm Tour Appointment') ?>
          </button>
        </form>
      </div>

      <!-- Selected Landmark Preview Card -->
      <div>
        <div class="surface-panel" style="padding:0; overflow:hidden; margin-bottom:1.5rem;">
          <img src="<?= htmlspecialchars($activeLandmark['image_url']) ?>" alt="" style="width:100%; height:260px; object-fit:cover; display:block;" />
          <div style="padding:1.5rem;">
            <span class="unesco-badge" style="position:static; display:inline-block; margin-bottom:0.65rem;" dir="ltr">
              UNESCO <?= (int)$activeLandmark['unesco_year'] ?>
            </span>
            <h3><?= htmlspecialchars($LANG === 'en' ? $activeLandmark['name_en'] : $activeLandmark['name_ar']) ?></h3>
            <p style="font-size:0.92rem;"><?= htmlspecialchars($LANG === 'en' ? $activeLandmark['summary_en'] : $activeLandmark['summary_ar']) ?></p>
            <div style="border-top:1px solid var(--border-light); padding-top:0.85rem; font-size:0.88rem;">
              <strong><?= t('رسوم الفرد:', 'Rate per visitor:') ?></strong>
              <span dir="ltr">$<?= (int)$activeLandmark['tour_price_usd'] ?> USD</span>
            </div>
          </div>
        </div>

        <div id="bookingTicketCard" class="surface-panel ticket-confirmed-box" hidden>
          <span class="unesco-badge" style="position:static; display:inline-block; background:#dcfce7; color:#166534; border-color:#86efac;">
            <?= t('تم تأكيد موعد جولتك بنجاح ✓', 'Tour Appointment Confirmed ✓') ?>
          </span>
          <h3 style="margin-top:0.75rem;"><?= t('رقم الحجز:', 'Booking Reference:') ?> <span id="ticketRefDisplay" dir="ltr"></span></h3>
          <p id="ticketSummaryDisplay" style="margin-bottom:1rem;"></p>
          <a href="my-bookings.php" class="btn btn-primary btn-block"><?= t('عرض في صفحة حجوزاتي', 'View in My Bookings') ?></a>
        </div>
      </div>
    </div>
  </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
