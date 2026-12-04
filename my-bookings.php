<?php
require_once __DIR__ . '/config/db.php';
$pageTitle = t('حجوزاتي ومواعيد الجولات | رحلة أطلس', 'My Tour Bookings | Rihla Atlas');

$bookings = $pdo->query("SELECT * FROM tour_bookings ORDER BY id DESC LIMIT 25")->fetchAll();
require_once __DIR__ . '/includes/header.php';
?>

<main class="section-padded">
  <div class="container-ultra">
    <div class="section-head-flex">
      <div>
        <span class="kicker"><?= t('سجل المواعيد', 'TOUR RESERVATIONS') ?></span>
        <h1><?= t('حجوزات الجولات السياحية المؤكدة', 'My Scheduled Landmark Tours') ?> (<?= count($bookings) ?>)</h1>
      </div>
      <a href="book-tour.php" class="btn btn-primary">+ <?= t('حجز موعد جولة جديد', 'Book New Tour') ?></a>
    </div>

    <div class="surface-panel">
      <div class="table-responsive">
        <table class="clean-table">
          <thead>
            <tr>
              <th><?= t('رقم المرجع', 'Ref') ?></th>
              <th><?= t('المعلم السياحي', 'Landmark') ?></th>
              <th><?= t('اسم الزائر', 'Visitor') ?></th>
              <th><?= t('التاريخ والوقت', 'Date & Time') ?></th>
              <th><?= t('الزوار', 'Guests') ?></th>
              <th><?= t('لغة المرشد', 'Guide') ?></th>
              <th><?= t('الإجمالي', 'Total') ?></th>
              <th><?= t('الحالة', 'Status') ?></th>
              <th><?= t('إجراء', 'Action') ?></th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($bookings as $b): ?>
              <tr>
                <td dir="ltr"><strong><?= htmlspecialchars($b['booking_ref']) ?></strong></td>
                <td><strong><?= htmlspecialchars($b['landmark_name']) ?></strong></td>
                <td><?= htmlspecialchars($b['visitor_name']) ?></td>
                <td><?= htmlspecialchars($b['tour_date']) ?> — <strong><?= htmlspecialchars($b['tour_time']) ?></strong></td>
                <td><?= (int)$b['guests_count'] ?></td>
                <td><?= htmlspecialchars($b['guide_language']) ?></td>
                <td dir="ltr"><strong>$<?= number_format((int)$b['total_usd']) ?></strong></td>
                <td>
                  <span class="status-pill st-<?= htmlspecialchars($b['status']) ?>">
                    <?= strtoupper(htmlspecialchars($b['status'])) ?>
                  </span>
                </td>
                <td>
                  <?php if ($b['status'] === 'confirmed'): ?>
                    <button type="button" class="cancel-tour-btn" data-id="<?= (int)$b['id'] ?>">
                      <?= t('إلغاء', 'Cancel') ?>
                    </button>
                  <?php else: ?>
                    <span>—</span>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
