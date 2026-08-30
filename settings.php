<?php
session_start();
require_once 'db.php';
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
$userId = $_SESSION['user_id'];

$stmt = $pdo->prepare("
    SELECT id, name, email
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
$success = '';
$error = '';
$pdo->exec("
    CREATE TABLE IF NOT EXISTS user_settings (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL UNIQUE,
        notifications TINYINT(1) DEFAULT 1,
        offers TINYINT(1) DEFAULT 1,
        order_updates TINYINT(1) DEFAULT 1,
        language VARCHAR(5) DEFAULT 'ar',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            ON UPDATE CURRENT_TIMESTAMP
    )
");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $notifications =isset($_POST['notifications'])? 1: 0;
    $offers =isset($_POST['offers'])? 1: 0;
    $orderUpdates =isset($_POST['order_updates'])? 1: 0;
    $language =$_POST['language'] ?? 'ar';

    if (!in_array($language, ['ar', 'en'])) {
       $language = 'ar';
    }

    $check = $pdo->prepare("
        SELECT id
        FROM user_settings
        WHERE user_id = ?
        LIMIT 1
    ");

    $check->execute([$userId]);
    if ($check->fetch()) {
        $update = $pdo->prepare("
            UPDATE user_settings
            SET
                notifications = ?,offers = ?,order_updates = ?,language = ?
            WHERE user_id = ?
        ");
        $update->execute([
            $notifications,$offers,$orderUpdates,$language,$userId]);
    } else {
        $insert = $pdo->prepare("
            INSERT INTO user_settings(user_id,notifications,offers,order_updates,language) VALUES (?, ?, ?, ?, ?)");
        $insert->execute([$userId,$notifications,$offers,$orderUpdates,$language]);
    }
    $_SESSION['settings_success'] ='تم حفظ إعداداتك بنجاح ✓';
    header('Location: settings.php');
    exit;
}

$stmt = $pdo->prepare("
    SELECT notifications,offers,order_updates,language
    FROM user_settings
    WHERE user_id = ?
    LIMIT 1
");

$stmt->execute([$userId]);
$settings = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$settings) {
    $settings = [
        'notifications' => 1,'offers' => 1,'order_updates' => 1,'language' => 'ar'

    ];
}
$settingsSuccess =
    $_SESSION['settings_success'] ?? '';
unset($_SESSION['settings_success']);

$initial = mb_strtoupper(
    mb_substr($user['name'],0,1,'UTF-8'),'UTF-8'
);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >
    <title>
        الإعدادات | Arcadia Gaming
    </title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <div class="nav-container">
        <a href="index.php" class="logo"> ⚡ ARCADIA GAMING</a>
        <div class="nav-actions">
            <a href="profile.php" class="nav-profile-avatar" title="حسابي">
                <?= htmlspecialchars($initial) ?></a>
        </div>
    </div>
</header>

<main class="settings-container">
    <div class="page-heading">
        <span class="heading-icon">⚙️</span>
        <div>
            <h1>الإعدادات</h1>
            <p>تحكم في إعدادات حسابك وتجربتك في المتجر</p>
        </div>
    </div>

    <?php if ($settingsSuccess): ?>
        <div class="profile-success-message">
            <span>✓</span><?= htmlspecialchars($settingsSuccess) ?>
        </div>
    <?php endif; ?>

    <form method="POST" class="settings-card">
        <div class="settings-section">
            <div class="settings-section-title">
                <div class="settings-icon">🔔</div>
                <div>
                    <h2>الإشعارات</h2>
                    <p>تحكم في الإشعارات التي تصلك</p>
                </div>
            </div>

            <div class="setting-row">
                <div>
                    <h3>الإشعارات</h3>
                    <p>السماح بإرسال الإشعارات المتعلقة بحسابك</p>
                </div>
                <label class="switch">
                    <input type="checkbox" name="notifications" <?= $settings['notifications']? 'checked': '' ?>>
                    <span></span>
                </label>
            </div>
            <div class="setting-row">
                <div>
                    <h3>العروض والخصومات</h3>
                    <p>استقبل أخبار العروض والخصومات الجديدة</p>
                </div>

                <label class="switch">
                    <input type="checkbox" name="offers" <?= $settings['offers'] ? 'checked': '' ?>>
                    <span></span>
                </label>
            </div>

            <div class="setting-row">
                <div>
                    <h3>تحديثات الطلبات</h3>
                    <p>إشعارات عند تحديث حالة طلبك</p>
                </div>

                <label class="switch">
                    <input type="checkbox" name="order_updates" <?= $settings['order_updates'] ? 'checked': '' ?>> 
                    <span></span>
                </label>
            </div>
        </div>

        <div class="settings-section">
            <div class="settings-section-title">
                <div class="settings-icon">🌐</div>
                <div>
                    <h2>اللغة</h2>
                    <p>اختر لغة الموقع</p>
                </div>
            </div>

            <div class="language-select">
                <label>لغة الموقع</label>
                <select name="language">
                    <option value="ar"
                        <?= $settings['language'] === 'ar' ? 'selected' : '' ?>>
                        العربية
                    </option>

                    <option
                        value="en" <?= $settings['language'] === 'en' ? 'selected' : '' ?>>
                        English
                    </option>
                </select>
            </div>
        </div>

      <div class="settings-section">

            <div class="settings-section-title">
                <div class="settings-icon">🔐</div>
                <div>
                    <h2>الأمان والحساب</h2>
                    <p>إدارة أمان حسابك</p>
                </div>
            </div>
            <div class="security-links">
                <a href="edit-profile.php">
                    <div>
                        <strong>🔑 تغيير كلمة المرور</strong>
                        <small>تحديث كلمة المرور الخاصة بك</small>
                    </div>
                    <b>←</b>
                </a>

                <a href="edit-profile.php">
                    <div>
                        <strong>👤 تعديل المعلومات الشخصية</strong>
                        <small>الاسم والإيميل ورقم الجوال</small>
                    </div>
                    <b>←</b>
                </a>
            </div>
        </div>

        <div class="settings-footer">
            <a href="profile.php" class="cancel-settings">إلغاء</a>
            <button type="submit" class="save-settings">💾 حفظ الإعدادات</button>
        </div>
    </form>

    <section class="danger-zone">
        <div>
            <h2>⚠️ تنبيه</h2>
            <p>الإجراءات الموجودة هنا قد تؤثر على حسابك بشكل دائم.</p>
        </div>

        <a href="logout.php" class="danger-logout">🚪 تسجيل الخروج</a>
    </section>
</main>
</body>
</html>