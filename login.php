<?php
session_start();
require_once 'db.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['login'] ?? '');
    $password = $_POST['password'] ?? '';
    if ($login === '' || $password === '') {
        $error ='يرجى تعبئة جميع الحقول.';
    } else {
        $stmt = $pdo->prepare("
            SELECT *
            FROM users
            WHERE email = ?
               OR phone = ?
            LIMIT 1
        ");
        $stmt->execute([$login,$login]);
        $user =
            $stmt->fetch(PDO::FETCH_ASSOC);
        if ($user &&
            password_verify($password,$user['password'])
        ) {
            $_SESSION['user_id'] =$user['id'];
            $_SESSION['user_name'] =
                $user['name'];
            header('Location: index.php');
            exit;
        } else {
            $error ='الإيميل/رقم الجوال أو كلمة المرور غير صحيحة.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول | Arcadia Gaming</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="auth-page">
    <div class="auth-card">
        <div class="brand">
            <span>⚡</span>
            <h1>Arcadia GAMING</h1>
        </div>
        <h2>مرحبًا بعودتك 🎮</h2>
        <p class="subtitle">سجّل دخولك واستكمل تجربة التسوق</p>

        <?php if ($error): ?>
            <div class="error">
                <?= htmlspecialchars($error) ?>
            </div>

        <?php endif; ?>

        <form method="POST">
            <label>الإيميل أو رقم الجوال</label>
            <input type="text" name="login" value="<?= htmlspecialchars($_POST['login'] ?? '') ?>"
                placeholder="example@email.com أو 05xxxxxxxx"
                required>
            <label>كلمة المرور</label>
            <div class="password-box">
                <input type="password" name="password" id="password" placeholder="••••••••" required>
                <button type="button" onclick="togglePassword()" aria-label="إظهار كلمة المرور">👁</button>
            </div>

            <div class="options">
                <label class="remember">
                    <input type="checkbox" name="remember">
                    <span>تذكرني</span>
                </label>

                <a href="#">نسيت كلمة المرور؟</a>
            </div>
            <button class="login-btn" type="submit">تسجيل الدخول</button>
        </form>

        <div class="divider">
            <span>أو</span>
        </div>

        <p class="register-text">ما عندك حساب؟
            <a href="register.php">إنشاء حساب جديد</a>
        </p>
        <a class="back-home" href="index.php">← العودة للمتجر</a>
    </div>
</div>

<script>
function togglePassword() {
    const password =
        document.getElementById('password');
    if (password.type === 'password') {
        password.type = 'text';
    } else {
        password.type = 'password';
    }
}
</script>
</body>
</html>