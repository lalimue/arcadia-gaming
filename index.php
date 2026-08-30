<?php
session_start();
require_once 'db.php';
$user = null;

if (isset($_SESSION['user_id'])) {
    $userId = $_SESSION['user_id'];
    $userStmt = $pdo->prepare("SELECT id, name FROM users WHERE id = ? LIMIT 1");
    $userStmt->execute([$userId]);
    $user = $userStmt->fetch(PDO::FETCH_ASSOC);
}

$stmt = $pdo->query("SELECT * FROM products ORDER BY id DESC");
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

$initial = '';
if ($user) {
    $initial = mb_strtoupper(mb_substr($user['name'], 0, 1, 'UTF-8'), 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Arcadia Gaming | متجر الجيمينج</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <div class="nav-container">
        <a href="index.php" class="logo">⚡ ARCADIA GAMING</a>

        <ul class="nav-links">
            <li><a href="index.php">الرئيسية</a></li>
            <li><a href="#products">المنتجات</a></li>
        </ul>

        <div class="nav-actions">
            <button class="cart-btn" id="cart-btn" type="button">
                🛒 السلة
                <span id="cart-count">0</span>
            </button>

            <?php if ($user): ?>
                <a href="profile.php" class="nav-profile-avatar" title="حسابي">
                    <?= htmlspecialchars($initial) ?>
                </a>
            <?php else: ?>
                <a href="login.php" class="login-nav-btn">تسجيل الدخول</a>
            <?php endif; ?>
        </div>
    </div>
</header>

<section class="hero">
    <div class="hero-content">
        <span class="hero-badge">🎮 ARCADIA GAMING STORE</span>

        <h1>ارتقِ بمستوى لعبك إلى القمة</h1>

        <p>
            أحدث عتاد اللاعبين، الماوسات،
            الكيبوردات، والشاشات المصممة
            لأداء خارق.
        </p>

        <div class="hero-buttons">
            <a href="#products" class="btn-main">🛒 تصفح المنتجات</a>

            <?php if (!$user): ?>
                <a href="login.php" class="btn-secondary">👤 إنشاء حساب</a>
            <?php else: ?>
                <a href="profile.php" class="btn-secondary">👤 حسابي</a>
            <?php endif; ?>
        </div>
    </div>
</section>

<section class="features">

    <div class="feature-card">
        <span>🚚</span>
        <div>
            <h3>شحن سريع</h3>
            <p>نوصل طلبك بأسرع وقت</p>
        </div>
    </div>

    <div class="feature-card">
        <span>🛡️</span>
        <div>
            <h3>منتجات موثوقة</h3>
            <p>جودة عالية تناسب كل Gamer</p>
        </div>
    </div>

    <div class="feature-card">
        <span>💳</span>
        <div>
            <h3>دفع آمن</h3>
            <p>حماية وأمان في عمليات الشراء</p>
        </div>
    </div>

    <div class="feature-card">
        <span>🎧</span>
        <div>
            <h3>دعم العملاء</h3>
            <p>فريق Arcadia Gaming هنا لمساعدتك</p>
        </div>
    </div>

</section>

<main class="container" id="products">

    <div class="section-heading">
        <div>
            <span class="section-label">ARCADIA STORE</span>
            <h2 class="section-title">منتجات مميزة</h2>
        </div>

        <p>اكتشف أحدث معدات الالعاب</p>
    </div>

    <div class="products-grid">

        <?php if (empty($products)): ?>

            <div class="empty-products">
                <span>🎮</span>
                <h3>لا توجد منتجات حاليًا</h3>
                <p>سيتم إضافة المنتجات قريبًا.</p>
            </div>

        <?php else: ?>

            <?php foreach ($products as $product): ?>

                <div class="product-card">

                    <a
                        href="product.php?id=<?= (int)$product['id'] ?>"
                        class="product-link"
                    >

                        <div class="product-image-wrapper">

                            <img
                                src="<?= htmlspecialchars($product['image']) ?>"
                                alt="<?= htmlspecialchars($product['name']) ?>"
                                class="product-img"
                            >

                            <span class="product-badge">
                                متوفر
                            </span>

                        </div>

                        <div class="product-info">

                            <span class="product-category">
                                <?= htmlspecialchars($product['category']) ?>
                            </span>

                            <h3 class="product-title">
                                <?= htmlspecialchars($product['name']) ?>
                            </h3>

                            <p class="product-desc">
                                <?= htmlspecialchars($product['description']) ?>
                            </p>

                        </div>

                    </a>

                    <div class="product-footer">

                        <span class="product-price">
                            <?= number_format($product['price'], 2) ?> ⃁
                        </span>

                        <button
                            type="button"
                            class="add-to-cart"
                            data-id="<?= (int)$product['id'] ?>"
                            data-name="<?= htmlspecialchars($product['name']) ?>"
                            data-price="<?= htmlspecialchars($product['price']) ?>"
                        >
                            أضف للسلة
                        </button>

                    </div>

                </div>

            <?php endforeach; ?>

        <?php endif; ?>

    </div>

</main>

<div class="cart-drawer" id="cart-drawer">

    <div class="cart-header">

        <div>
            <span class="cart-label">SHOPPING CART</span>
            <h3>سلة المشتريات</h3>
        </div>

        <button
            type="button"
            class="close-cart"
            id="close-cart"
        >
            ✕
        </button>

    </div>

    <div class="cart-items" id="cart-items"></div>

    <div class="cart-total">
        <span>المجموع:</span>
        <span id="cart-total-price">0.00 ⃁</span>
    </div>

    <button
        type="button"
        class="checkout-btn"
        onclick="checkout()"
    >
        إتمام الطلب
    </button>

</div>

<footer>

    <div class="footer-content">

        <div>

            <div class="logo">
                ⚡ ARCADIA GAMING
            </div>

            <p>
                متجرك المتخصص في معدات الالعاب
            </p>

        </div>

        <div class="footer-links">

            <a href="index.php">الرئيسية</a>
            <a href="#products">المنتجات</a>

            <?php if ($user): ?>

                <a href="profile.php">حسابي</a>

            <?php else: ?>

                <a href="login.php">تسجيل الدخول</a>

            <?php endif; ?>

        </div>

    </div>

    <div class="footer-bottom">

        <p>
            جميع الحقوق محفوظة © 2026 Arcadia Gaming Store
        </p>

    </div>

</footer>

<script src="script.js"></script>

</body>
</html>