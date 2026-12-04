<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../config/db.php';

$input = json_decode(file_get_contents('php://input'), true) ?: $_POST;
$action = $input['action'] ?? '';
$userId = $_SESSION['user_id'] ?? null;

if ($action === 'create') {
    $code     = trim($input['landmark_code'] ?? '');
    $date     = trim($input['tour_date'] ?? '');
    $time     = trim($input['tour_time'] ?? '04:00 PM');
    $guests   = max(1, (int)($input['guests_count'] ?? 2));
    $lang     = trim($input['guide_language'] ?? 'العربية / Arabic');
    $name     = trim($input['visitor_name'] ?? '');
    $phone    = trim($input['visitor_phone'] ?? '');
    $notes    = trim($input['notes'] ?? '');

    if ($code === '' || $date === '' || $name === '' || $phone === '') {
        echo json_encode(['success' => false, 'message' => 'Please fill all required fields.']);
        exit;
    }

    $lStmt = $pdo->prepare("SELECT name_ar, name_en, tour_price_usd FROM landmarks WHERE code = ?");
    $lStmt->execute([$code]);
    $lm = $lStmt->fetch();
    if (!$lm) {
        echo json_encode(['success' => false, 'message' => 'Landmark not found.']);
        exit;
    }

    $fullName = $lm['name_ar'] . ' — ' . $lm['name_en'];
    $totalUsd = ((int)$lm['tour_price_usd']) * $guests;
    $ref      = 'RHL-' . random_int(410, 999);

    $ins = $pdo->prepare("
        INSERT INTO tour_bookings (booking_ref, user_id, landmark_code, landmark_name, visitor_name, visitor_phone, tour_date, tour_time, guests_count, guide_language, total_usd, notes, status)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'confirmed')
    ");
    $ins->execute([$ref, $userId, $code, $fullName, $name, $phone, $date, $time, $guests, $lang, $totalUsd, $notes]);

    echo json_encode([
        'success' => true,
        'booking_ref' => $ref,
        'summary' => "{$fullName} • {$date} ({$time}) • {$guests} Visitors"
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

if ($action === 'cancel') {
    $id = (int)($input['id'] ?? 0);
    if ($id > 0) {
        $pdo->prepare("UPDATE tour_bookings SET status = 'cancelled' WHERE id = ?")->execute([$id]);
        echo json_encode(['success' => true]);
        exit;
    }
}

echo json_encode(['success' => false, 'message' => 'Invalid request']);
