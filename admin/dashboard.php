<?php
require_once __DIR__ . '/../config/db.php';
if (!isset($_SESSION['admin_id'])) { header('Location: login.php'); exit; }

$flashMsg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'add_slide') {
        $pdo->prepare("INSERT INTO hero_slides (title_ar, title_en, subtitle_ar, subtitle_en, landmark_code, image_path, sort_order, is_active) VALUES (?, ?, ?, ?, ?, ?, 1, 1)")
            ->execute([
                trim($_POST['title_ar']),
                trim($_POST['title_en']),
                trim($_POST['subtitle_ar']),
                trim($_POST['subtitle_en']),
                strtoupper(trim($_POST['landmark_code'] ?? 'SAU-ULA')),
                trim($_POST['image_path'])
            ]);
        $flashMsg = 'تمت إضافة الصورة الترحيبية بنجاح.';
    }
    if ($action === 'delete_slide') {
        $pdo->prepare("DELETE FROM hero_slides WHERE id = ?")->execute([(int)$_POST['slide_id']]);
        $flashMsg = 'تم حذف الشريحة.';
    }
}

$slides = $pdo->query("SELECT * FROM hero_slides ORDER BY sort_order ASC, id DESC")->fetchAll();
$bookings = $pdo->query("SELECT * FROM tour_bookings ORDER BY id DESC LIMIT 20")->fetchAll();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Rihla Atlas Admin</title>
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@700&family=IBM+Plex+Sans+Arabic:wght@400;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="../assets/css/style.css" />
</head>
<body>
  <header class="site-header">
    <div class="container-ultra header-inner">
      <div class="brand">
        <span class="brand-name"><strong>RIHLA ATLAS ADMIN</strong><small><?= htmlspecialchars($_SESSION['admin_name']) ?></small></span>
      </div>
      <div class="header-actions">
        <a href="../index.php" target="_blank" class="btn btn-outline btn-sm">معاينة الموقع</a>
        <a href="logout.php" class="btn btn-outline btn-sm">خروج</a>
      </div>
    </div>
  </header>

  <main class="container-ultra" style="padding:2.5rem 1.5rem; display:flex; flex-direction:column; gap:2rem;">
    <?php if ($flashMsg): ?><div class="alert-success"><?= htmlspecialchars($flashMsg) ?></div><?php endif; ?>

    <section class="surface-panel">
      <h3 style="margin-bottom:1.25rem;">إدارة صور الواجهة الترحيبية (<?= count($slides) ?> صور)</h3>
      <div class="booking-split-grid">
        <form method="POST">
          <input type="hidden" name="action" value="add_slide" />
          <div class="form-group"><label>رابط الصورة</label><input type="url" name="image_path" dir="ltr" required placeholder="https://upload.wikimedia.org/..." /></div>
          <div class="form-group"><label>رمز المعلم</label><input type="text" name="landmark_code" dir="ltr" value="SAU-ULA" /></div>
          <div class="form-group"><label>العنوان بالعربية</label><input type="text" name="title_ar" required /></div>
          <div class="form-group"><label>Title in English</label><input type="text" name="title_en" dir="ltr" required /></div>
          <div class="form-group"><label>الوصف بالعربية</label><textarea name="subtitle_ar" rows="2"></textarea></div>
          <div class="form-group"><label>Subtitle in English</label><textarea name="subtitle_en" dir="ltr" rows="2"></textarea></div>
          <button type="submit" class="btn btn-primary btn-block">إضافة الصورة للواجهة</button>
        </form>

        <div style="display:flex; flex-direction:column; gap:0.85rem;">
          <?php foreach ($slides as $s): ?>
            <div style="display:flex; gap:0.85rem; background:var(--bg-stone); padding:0.75rem; border-radius:10px; border:1px solid var(--border-light);">
              <img src="<?= htmlspecialchars($s['image_path']) ?>" style="width:120px; height:76px; object-fit:cover; border-radius:6px;" alt="" />
              <div style="flex:1;">
                <strong><?= htmlspecialchars($s['title_ar']) ?></strong>
                <div style="font-size:0.8rem; color:#64748b;" dir="ltr"><?= htmlspecialchars($s['title_en']) ?></div>
                <form method="POST" onsubmit="return confirm('حذف؟');">
                  <input type="hidden" name="action" value="delete_slide" />
                  <input type="hidden" name="slide_id" value="<?= (int)$s['id'] ?>" />
                  <button type="submit" class="cancel-tour-btn">حذف</button>
                </form>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <section class="surface-panel">
      <h3>حجوزات الجولات السياحية الواردة (<?= count($bookings) ?>)</h3>
      <div class="table-responsive">
        <table class="clean-table">
          <thead><tr><th>المرجع</th><th>المعلم</th><th>الزائر</th><th>الجوال</th><th>الموعد</th><th>الزوار</th><th>الإجمالي</th></tr></thead>
          <tbody>
            <?php foreach ($bookings as $b): ?>
              <tr>
                <td dir="ltr"><strong><?= htmlspecialchars($b['booking_ref']) ?></strong></td>
                <td><?= htmlspecialchars($b['landmark_name']) ?></td>
                <td><?= htmlspecialchars($b['visitor_name']) ?></td>
                <td dir="ltr"><?= htmlspecialchars($b['visitor_phone']) ?></td>
                <td><?= htmlspecialchars($b['tour_date']) ?> (<?= htmlspecialchars($b['tour_time']) ?>)</td>
                <td><?= (int)$b['guests_count'] ?></td>
                <td dir="ltr">$<?= (int)$b['total_usd'] ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </section>
  </main>
</body>
</html>
