<?php
require_once __DIR__ . '/config/db.php';

if (isset($_GET['demo']) && $_GET['demo'] == '1') {
    $stmt = $pdo->prepare("SELECT id, full_name, phone FROM users WHERE email = ?");
    $stmt->execute(['traveler@rihla.io']);
    $u = $stmt->fetch();
    if ($u) {
        $_SESSION['user_id'] = (int)$u['id'];
        $_SESSION['user_name'] = $u['full_name'];
        $_SESSION['user_phone'] = $u['phone'];
        header('Location: my-bookings.php');
        exit;
    }
}

$pageTitle = t('تسجيل الدخول | رحلة أطلس', 'Sign In | Rihla Atlas');
require_once __DIR__ . '/includes/header.php';
?>

<main class="section-padded" style="display:grid; place-items:center;">
  <div class="surface-panel" style="width:100%; max-width:450px;">
    <div style="text-align:center; margin-bottom:1.5rem;">
      <h2><?= t('مرحباً بك في رحلة أطلس', 'Welcome to Rihla Atlas') ?></h2>
      <p><?= t('ادخل بضغطة واحدة عبر حساب زائر تجريبي جاهز', 'Launch immediately with our pre-loaded Demo Traveler Account') ?></p>
      <a href="login.php?demo=1" class="btn btn-demo btn-block btn-lg" style="margin-top:0.75rem;">
        <?= t('دخول فوري بحساب Demo', 'One-Click Demo Traveler Login') ?>
      </a>
    </div>

    <div class="divider-line"><span><?= t('أو عبر البريد الإلكتروني', 'or sign in with email') ?></span></div>

    <form id="userLoginForm">
      <div class="form-group">
        <label><?= t('البريد الإلكتروني', 'Email') ?></label>
        <input type="email" name="email" dir="ltr" value="traveler@rihla.io" required />
      </div>
      <div class="form-group">
        <label><?= t('كلمة المرور', 'Password') ?></label>
        <input type="password" name="password" dir="ltr" value="demo1234" required />
      </div>
      <button type="submit" class="btn btn-primary btn-block btn-lg"><?= t('تسجيل الدخول', 'Sign In') ?></button>
    </form>
  </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
