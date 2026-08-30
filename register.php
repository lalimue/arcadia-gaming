<?php
session_start();
require_once 'db.php';
$error = '';
$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword =
        $_POST['confirm_password'] ?? '';

    if ( $name === '' || $email === '' || $phone === '' || $password === '') {
        $error = 'يرجى تعبئة جميع الحقول.';
    } 
    elseif (
        !filter_var($email, FILTER_VALIDATE_EMAIL )
    ) {
        $error ='يرجى إدخال إيميل صحيح.';
    } 
    elseif (
        !preg_match( '/^05[0-9]{8}$/',$phone)
    ) {
        $error ='رقم الجوال يجب أن يبدأ بـ 05 ويتكون من 10 أرقام.';
    } 
    elseif (
        strlen($password) < 6
    ) {
        $error ='كلمة المرور يجب أن تكون 6 أحرف أو أرقام على الأقل.';
    } 
    elseif (
        $password !== $confirmPassword
    ) {
        $error ='كلمتا المرور غير متطابقتين.';
    } 
    else {
        $check = $pdo->prepare("
            SELECT id
            FROM users
            WHERE email = ?
               OR phone = ?
            LIMIT 1
        ");

        $check->execute([$email, $phone]);
        if ($check->fetch()) {
            $error ='الإيميل أو رقم الجوال مستخدم مسبقًا.';
        } 
        else {
            $hashedPassword = password_hash( $password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("
                INSERT INTO users ( name, email, phone, password) VALUES (?, ?, ?, ?)");
            $stmt->execute([
                $name, $email, $phone,$hashedPassword]);
            $success ='تم إنشاء حسابك بنجاح! يمكنك تسجيل الدخول الآن.';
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
    <title>إنشاء حساب | Arcadia Gaming</title>
    <link rel="stylesheet"href="style.css"> 
</head>
<body>

<div class="auth-page">
    <div class="auth-card">
        <div class="brand">
            <span>⚡</span>
            <h1>ARCADIA GAMING</h1>
        </div>

        <h2>أنشئ حسابك 🎮</h2>
        <p class="subtitle">انضم لعائلة Arcadia Gaming</p>

        <?php if ($error): ?>
            <div class="error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <?php if ($success): ?>
            <div class="success">
                <?= htmlspecialchars($success) ?>
                <br>
                <a href="login.php">تسجيل الدخول</a>
            </div>
        <?php endif; ?>

        <?php if (!$success): ?>
            <form method="POST">
                <label>الاسم الكامل</label>
                <input type="text" name="name" placeholder="اكتب اسمك" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>"required>

                <label>البريد الإلكتروني</label>
                <input type="email" name="email" placeholder="example@email.com" value="<?= htmlspecialchars( $_POST['email'] ?? '' ) ?>"required>

                <label>رقم الجوال</label>
                <input type="tel" name="phone" placeholder="05xxxxxxxx" value="<?= htmlspecialchars( $_POST['phone'] ?? '' ) ?>" maxlength="10" required>

                <label> كلمة المرور</label>
                <input type="password" name="password" placeholder="6 أحرف أو أكثر" required>

                <label>تأكيد كلمة المرور</label>
                <input type="password" name="confirm_password" placeholder="أعد كتابة كلمة المرور" required>

                <label class="terms">
                    <input type="checkbox" name="terms" required>
                    <span>أوافق على شروط الاستخدام وسياسة الخصوصية</span>
                </label>

                <button class="login-btn" type="submit">إنشاء الحساب</button>
            </form>
        <?php endif; ?>
    
        <p class="register-text">عندك حساب بالفعل؟
            <a href="login.php">تسجيل الدخول</a></p>

        <a class="back-home" href="index.php">← العودة للمتجر</a>
    </div>
</div>
</body>
</html>