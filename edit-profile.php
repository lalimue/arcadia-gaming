<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$userId = $_SESSION['user_id'];
$error = '';

$stmt = $pdo->prepare("
    SELECT id, name, email, phone, password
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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');

    $currentPassword = $_POST['current_password'] ?? '';
    $newPassword = $_POST['new_password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    if ($name === '') {
        $error = 'يرجى إدخال الاسم.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'يرجى إدخال بريد إلكتروني صحيح.';
    } elseif (!preg_match('/^05[0-9]{8}$/', $phone)) {
        $error = 'رقم الجوال يجب أن يبدأ بـ 05 ويتكون من 10 أرقام.';
    } elseif ($newPassword !== '') {
        if ($currentPassword === '') {
            $error = 'يرجى إدخال كلمة المرور الحالية أولاً.';
        } elseif (!password_verify($currentPassword, $user['password'])) {
            $error = 'كلمة المرور الحالية غير صحيحة.';
        } elseif (strlen($newPassword) < 6) {
            $error = 'كلمة المرور الجديدة يجب أن تكون 6 أحرف أو أرقام على الأقل.';
        } elseif ($newPassword !== $confirmPassword) {
            $error = 'كلمتا المرور غير متطابقتين.';
        }
    } elseif ($confirmPassword !== '') {
        $error = 'يرجى إدخال كلمة المرور الجديدة.';
    }

    if ($error === '') {
        $check = $pdo->prepare("
            SELECT id
            FROM users
            WHERE
                (email = ? OR phone = ?)
                AND id != ?
            LIMIT 1
        ");

        $check->execute([
            $email,
            $phone,
            $userId
        ]);

        if ($check->fetch()) {
            $error = 'الإيميل أو رقم الجوال مستخدم من حساب آخر.';
        } else {
            if ($newPassword === '') {
                $update = $pdo->prepare("
                    UPDATE users
                    SET
                        name = ?,
                        email = ?,
                        phone = ?
                    WHERE id = ?
                ");

                $update->execute([
                    $name,
                    $email,
                    $phone,
                    $userId
                ]);
            } else {
                $hashedPassword = password_hash(
                    $newPassword,
                    PASSWORD_DEFAULT
                );

                $update = $pdo->prepare("
                    UPDATE users
                    SET
                        name = ?,
                        email = ?,
                        phone = ?,
                        password = ?
                    WHERE id = ?
                ");

                $update->execute([
                    $name,
                    $email,
                    $phone,
                    $hashedPassword,
                    $userId
                ]);
            }

            $_SESSION['user_name'] = $name;
            $_SESSION['profile_success'] =
                'تم تحديث بيانات حسابك بنجاح ✓';

            header('Location: profile.php');
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>
        تعديل الملف الشخصي | Arcadia Gaming
    </title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <div class="nav-container">

        <a href="index.php" class="logo">
            ⚡ ARCADIA GAMING
        </a>

        <div class="nav-actions">

            <a href="profile.php">
                👤 حسابي
            </a>

            <a href="logout.php" class="logout-small">
                تسجيل الخروج
            </a>

        </div>
    </div>
</header>

<main class="edit-profile-container">

    <div class="page-heading">

        <span class="heading-icon">
            ⚙️
        </span>

        <div>

            <h1>
                تعديل الملف الشخصي
            </h1>

            <p>
                حدّث معلومات حسابك في Arcadia Gaming
            </p>

        </div>

    </div>

    <section class="edit-profile-card">

        <div class="edit-profile-header">

            <div class="edit-avatar">

                <?= htmlspecialchars(
                    mb_strtoupper(
                        mb_substr(
                            $user['name'],
                            0,
                            1,
                            'UTF-8'
                        ),
                        'UTF-8'
                    )
                ) ?>

            </div>

            <div>

                <h2>
                    <?= htmlspecialchars(
                        $user['name']
                    ) ?>
                </h2>

                <p>
                    🎮 حساب Arcadia Gaming
                </p>

            </div>

        </div>

        <?php if ($error): ?>

            <div class="profile-error">
                <?= htmlspecialchars($error) ?>
            </div>

        <?php endif; ?>

        <form method="POST">

            <div class="form-section">

                <h3>
                    المعلومات الشخصية
                </h3>

                <div class="form-grid">

                    <div class="form-group">

                        <label>
                            الاسم الكامل
                        </label>

                        <input
                            type="text"
                            name="name"
                            value="<?= htmlspecialchars(
                                $user['name']
                            ) ?>"
                            placeholder="اكتب اسمك"
                            required>

                    </div>

                    <div class="form-group">

                        <label>
                            البريد الإلكتروني
                        </label>

                        <input
                            type="email"
                            name="email"
                            value="<?= htmlspecialchars(
                                $user['email']
                            ) ?>"
                            placeholder="example@email.com"
                            required>

                    </div>

                    <div class="form-group">

                        <label>
                            رقم الجوال
                        </label>

                        <input
                            type="tel"
                            name="phone"
                            value="<?= htmlspecialchars(
                                $user['phone']
                            ) ?>"
                            placeholder="05xxxxxxxx"
                            maxlength="10"
                            required>

                    </div>

                </div>

            </div>

            <div class="form-section password-section">

                <h3>
                    تغيير كلمة المرور
                </h3>

                <p class="section-note">
                    أدخل كلمة المرور الحالية أولاً إذا كنت تريد تغييرها.
                </p>

                <div class="form-grid">

                    <div class="form-group">

                        <label>
                            كلمة المرور الحالية
                        </label>

                        <input
                            type="password"
                            name="current_password"
                            placeholder="••••••••">

                    </div>

                    <div class="form-group">

                        <label>
                            كلمة المرور الجديدة
                        </label>

                        <input
                            type="password"
                            name="new_password"
                            placeholder="••••••••">

                    </div>

                    <div class="form-group">

                        <label>
                            تأكيد كلمة المرور الجديدة
                        </label>

                        <input
                            type="password"
                            name="confirm_password"
                            placeholder="••••••••">

                    </div>

                </div>

            </div>

            <div class="edit-buttons">

                <a
                    href="profile.php"
                    class="cancel-edit">
                    إلغاء
                </a>

                <button
                    type="submit"
                    class="save-profile">
                    💾 حفظ التغييرات
                </button>

            </div>

        </form>

    </section>

</main>

</body>
</html>