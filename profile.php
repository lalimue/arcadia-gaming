<?php
session_start();
require_once 'db.php';
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
$userId = $_SESSION['user_id'];
$profileSuccess =
    $_SESSION['profile_success'] ?? '';

unset($_SESSION['profile_success']);
$stmt = $pdo->prepare("
    SELECT id, name,email, phone, created_at
    FROM users
    WHERE id = ?
    LIMIT 1
");

$stmt->execute([$userId]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    session_destroy();
    header('Location: login.php');
    exit;
}

$initial = mb_strtoupper(
    mb_substr($user['name'], 0, 1, 'UTF-8'),'UTF-8' );


$createdDate = date('Y/m/d', strtotime($user['created_at']));
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">
    <title>حسابي | Arcadia Gaming</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <div class="nav-container">
        <a href="index.php" class="logo"> ⚡ ARCADIA GAMING</a>
    </div>
</header>

<main class="profile-container">
    <div class="page-heading">
        <span class="heading-icon">👤</span>
        <div>
            <h1>حسابي</h1>
            <p>إدارة معلومات حسابك في Arcadia Gaming</p>
        </div>
    </div>
    <?php if ($profileSuccess): ?>
        <div class="profile-success-message">
            <span>✓</span>
            <?= htmlspecialchars($profileSuccess) ?>
        </div>
    <?php endif; ?>

    <section class="profile-card">
        <div class="profile-cover">
            <div class="gaming-lines"></div>
        </div>

        <div class="profile-main">
            <div class="avatar"><?= htmlspecialchars($initial) ?></div>

            <div class="profile-name">
                <h2><?= htmlspecialchars($user['name']) ?></h2>
                <span>🎮 عضو في Arcadia Gaming</span>
            </div>

            <div class="profile-status">
                <span></span>حساب نشط
            </div>
        </div>

        <div class="profile-info">
            <div class="info-box">
                <div class="info-icon">👤
                </div>

                <div>
                    <small>الاسم</small>
                    <strong><?= htmlspecialchars($user['name']) ?></strong>
    </div>
            </div>

            <div class="info-box">
                <div class="info-icon">📧</div>

                <div>
                    <small>البريد الإلكتروني</small>
                    <strong><?= htmlspecialchars($user['email']) ?></strong>
                </div>
            </div>

            <div class="info-box">
                <div class="info-icon">📱</div>
                <div>
                    <small>رقم الجوال</small>
                    <strong><?= htmlspecialchars($user['phone']) ?></strong>
                </div>
            </div>

            <div class="info-box">
                <div class="info-icon">📅</div>
                <div>
                    <small>تاريخ الانضمام</small>
                    <strong><?= htmlspecialchars($createdDate) ?></strong>
                </div>
            </div>
        </div>

        <div class="profile-actions">
            <a href="edit-profile.php" class="edit-btn">✏️ تعديل الملف الشخصي</a>
            <a href="index.php" class="store-btn">🎮 تصفح المتجر</a>
        </div>
    </section>

    <section class="quick-section">
        <h2>اختصارات حسابك</h2>
        <div class="quick-grid">
            <a href="index.php" class="quick-card">
                <span>🛒</span>
                <div>
                    <h3>المتجر</h3>
                    <p>تصفح أحدث منتجات الجيمينج</p>
                </div>
                <b>←</b>
            </a>

            <a href="settings.php" class="quick-card">
                <span>⚙️</span>
                <div>
                    <h3>إعدادات الحساب</h3>
                    <p>التحكم في إعدادات حسابك</p>
                </div>
                <b>←</b>
            </a>

            <a href="logout.php" class="quick-card danger-card">
                <span>🚪</span>
                <div>
                    <h3>تسجيل الخروج</h3>
                    <p>الخروج من حسابك</p>
                </div>
                <b>←</b>
            </a>
        </div>
    </section>
</main>
</body>
</html>