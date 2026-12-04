<?php
require_once __DIR__ . '/../config/db.php';
if (isset($_SESSION['admin_id'])) { header('Location: dashboard.php'); exit; }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("SELECT id, full_name, password_hash FROM admins WHERE username = ?");
    $stmt->execute([trim($_POST['username'] ?? '')]);
    $admin = $stmt->fetch();
    if ($admin && password_verify($_POST['password'] ?? '', $admin['password_hash'])) {
        $_SESSION['admin_id'] = (int)$admin['id'];
        $_SESSION['admin_name'] = $admin['full_name'];
        header('Location: dashboard.php');
        exit;
    } else {
        $error = 'Invalid credentials.';
    }
}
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
<body class="admin-auth-body">
  <div class="surface-panel" style="width:100%; max-width:420px; text-align:center;">
    <h2>إدارة رحلة أطلس</h2>
    <p>التحكم في صور الواجهة الترحيبية وحجوزات الجولات السياحية</p>
    <?php if ($error): ?><div class="alert-error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <form method="POST" style="text-align:right; margin-top:1.25rem;">
      <div class="form-group"><label>اسم المستخدم</label><input type="text" name="username" dir="ltr" value="admin" required /></div>
      <div class="form-group"><label>كلمة المرور</label><input type="password" name="password" dir="ltr" value="admin123" required /></div>
      <button type="submit" class="btn btn-primary btn-block btn-lg">دخول الإدارة</button>
    </form>
    <div style="margin-top:1rem; font-size:0.84rem; color:#64748b;">Default: <strong>admin</strong> / <strong>admin123</strong></div>
    <a href="../index.php" style="display:inline-block; margin-top:1rem; color:var(--accent-primary); font-weight:600;">العودة للموقع</a>
  </div>
</body>
</html>
