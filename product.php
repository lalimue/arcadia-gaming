<?php 
session_start(); 
require_once 'db.php'; 
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: index.php');
    exit;
}
$productId = (int) $_GET['id'];
$stmt = $pdo->prepare("
    SELECT *
    FROM products
    WHERE id = ?
    LIMIT 1
");
$stmt->execute([$productId]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$product) {
    header('Location: index.php');
    exit;
}
$user = null;
$initial = '';
if (isset($_SESSION['user_id'])) {
    $userStmt = $pdo->prepare("
        SELECT id, name
        FROM users
        WHERE id = ?
        LIMIT 1
    ");
    $userStmt->execute([
        $_SESSION['user_id']
    ]);
    $user = $userStmt->fetch(PDO::FETCH_ASSOC);
    if ($user) {
        $initial = mb_strtoupper(
            mb_substr(
                $user['name'],0,1,'UTF-8'),'UTF-8');
    }
}
$relatedStmt = $pdo->prepare("
    SELECT *
    FROM products
    WHERE category = ?
      AND id != ?
    ORDER BY id DESC
    LIMIT 4
");
$relatedStmt->execute([
    $product['category'],
    $product['id']
]);
$relatedProducts =
    $relatedStmt->fetchAll(PDO::FETCH_ASSOC);?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($product['name']) ?>| Arcadia Gaming</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <div class="nav-container">
        <a href="index.php" class="logo">⚡ ARCADIA GAMING</a>
        <ul class="nav-links">
            <li><a href="index.php">الرئيسية</a></li>
            <li><a href="index.php#products">المنتجات</a></li>
        </ul>
        <div class="nav-actions">
            <button type="button" class="cart-btn" id="cart-btn">🛒 السلة
                <span id="cart-count">0</span></button>

            <?php if ($user): ?>
                <a href="profile.php" class="nav-profile-avatar" title="حسابي">
                    <?= htmlspecialchars($initial) ?></a>

            <?php else: ?>
                <a href="login.php" class="login-nav-btn">تسجيل الدخول</a>
            <?php endif; ?>
        </div>
    </div>
</header>

<main class="product-page">
    <div class="product-breadcrumb">
        <a href="index.php">الرئيسية</a>
        <span>/</span>
        <a href="index.php#products">المنتجات</a>
        <span>/</span>
        <span><?= htmlspecialchars($product['name']) ?></span>
    </div>

    <section class="product-details-card">
        <div class="product-details-image">
            <div class="product-image-badge">متوفر</div>
            <img
                src="<?= htmlspecialchars($product['image']) ?>"
                alt="<?= htmlspecialchars($product['name']) ?>">
            <div class="image-glow"></div>
        </div>
        <div class="product-details-content">
            <span class="product-details-category">
                <?= htmlspecialchars(
                    $product['category']
                ) ?>
            </span>
            <h1><?= htmlspecialchars($product['name']) ?></h1>
            <div class="product-rating">
                <span>★★★★★</span>
                <small>منتج مميز من ARCADIA Gaming</small>
            </div>
            <div class="product-details-price">
                <?= number_format($product['price'], 2) ?> <span class="currency">⃁</span>
            </div>
            <div class="product-stock">
                <span class="stock-dot"></span>متوفر حاليًا
            </div>
            <div class="product-description">
                <h3>عن المنتج</h3>
                <p><?= htmlspecialchars($product['description']) ?></p>
            </div>
            <div class="purchase-area">
                <div class="quantity-box">
                    <button type="button" onclick="changeQuantity(-1)">−</button>
                    <span id="product-quantity">1</span>
                    <button type="button" onclick="changeQuantity(1)">+</button>
                </div>
                <button type="button" class="product-add-btn" onclick="addProductToCart()">🛒 أضف للسلة</button>
            </div>
            <div class="product-services">
                <div class="product-service">
                    <span>🚚</span>
                    <div>
                        <strong>شحن سريع</strong>
                        <small>توصيل سريع وآمن</small>
                    </div>
                </div>
                <div class="product-service">
                    <span>🛡️</span>
                    <div><strong>دفع آمن </strong>
                        <small>حماية لمعلوماتك</small>
                    </div>
                </div>
                <div class="product-service">
                    <span>↩️</span>
                    <div>
                        <strong>إرجاع سهل</strong>
                        <small>خدمة عملاء لمساعدتك</small>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="product-info-sections">
        <div class="product-info-box">
            <div class="info-box-heading">
                <span>⚡</span>
                <div>
                    <h2>تفاصيل المنتج</h2>
                    <p>معلومات ومواصفات المنتج</p>
                </div>
            </div>

            <div class="product-specs">
                <div>
                    <span>اسم المنتج</span>
                    <strong><?= htmlspecialchars($product['name']) ?>
                    </strong>
                </div>

                <div>
                    <span>التصنيف</span>
                    <strong><?= htmlspecialchars($product['category']) ?>
                    </strong>
                </div>

                <div>
                    <span>الحالة</span>
                    <strong class="available">متوفر</strong>
                </div>

                <div>
                    <span>رقم المنتج</span>
                    <strong>#<?= htmlspecialchars($product['id']) ?>
                    </strong>
                </div>
            </div>
        </div>

        <div class="product-info-box">
            <div class="info-box-heading">
                <span> 🎮</span>
                <div>
                    <h2>لماذا arcaida Gaming؟</h2>
                    <p>تجربة تسوق مصممة للاعبين</p>
                </div>
            </div>

            <div class="why-nexus-list">
                <div>
                    <span>✓</span>
                    منتجات Gaming مختارة بعناية
                </div>

                <div>
                    <span>✓</span>
                    أسعار تنافسية
                </div>

                <div>
                    <span>✓</span>
                    تجربة شراء سهلة وسريعة
                </div>

                <div>
                    <span>✓</span>
                    دعم للعملاء عند الحاجة
                </div>
            </div>
        </div>
    </section>

    <?php if (!empty($relatedProducts)): ?>
        <section class="related-products">
            <div class="related-heading">
                <div>
                    <span>ARCAIDA STORE</span>
                    <h2>منتجات قد تعجبك</h2>
                </div>
                <a href="index.php#products">عرض جميع المنتجات ←</a>
            </div>

            <div class="products-grid"><?php foreach ($relatedProducts as $related): ?>
                    <div class="product-card"
                        onclick="window.location.href='product.php?id=<?= (int)$related['id'] ?>'">
                        <div class="product-image-wrapper">
                            <img src="<?= htmlspecialchars($related['image']) ?>"
                                alt="<?= htmlspecialchars($related['name']) ?>"
                                class="product-img">

                            <span class="product-badge">متوفر</span>
                        </div>

                        <div class="product-info">
                            <span class="product-category"> <?= htmlspecialchars($related['category']) ?>
                            </span>
                            <h3 class="product-title"><?= htmlspecialchars($related['name']) ?></h3>
                            <p class="product-desc"><?= htmlspecialchars($related['description']) ?>
                            </p>

                            <div class="product-footer">
                                <div class="product-details-price">
                                    <?= number_format($related['price'], 2) ?> <span class="currency">⃁</span>
                                </div>
                                <span class="view-product-btn">عرض المنتج</span>
                            </div>
                        </div>
                    </div>

                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>
</main>

<div class="cart-drawer" id="cart-drawer">
    <div class="cart-header">
        <div>
            <span class="cart-label">SHOPPING CART</span>
            <h3>سلة المشتريات</h3>
        </div>
        <button type="button" class="close-cart" id="close-cart">✕</button>
    </div>

    <div class="cart-items" id="cart-items"></div>

    <div class="cart-total">
        <span>المجموع:</span>
        <span id="cart-total-price">0.00 ⃁</span>
    </div>
    <button type="button" class="checkout-btn" onclick="checkout()">إتمام الطلب</button>
</div>

<script src="script.js"></script>
<script>

const currentProduct = {
    id: String(
        <?= (int)$product['id'] ?>
    ),
    name:
        <?= json_encode($product['name'], JSON_UNESCAPED_UNICODE) ?>,
    price: <?= (float)$product['price'] ?>
};

let productQuantity = 1;

function changeQuantity(amount) {
    productQuantity += amount;

    if (productQuantity < 1) {
        productQuantity = 1;
    }

    if (productQuantity > 99) {
        productQuantity = 99;
    }

    const quantityElement = document.getElementById('product-quantity');

    if (quantityElement) {
        quantityElement.textContent = productQuantity;
    }
}

function addProductToCart() {

    let currentCart = [];

    try {
        currentCart = JSON.parse(
            localStorage.getItem('gaming_cart')
        ) || [];
    } catch (error) {
        currentCart = [];
    }

    currentCart =
        currentCart.map(item => ({
            ...item,
            id: String(item.id),
            price: Number(item.price),
            quantity: Number(item.quantity) || 1
        }));

    const existingItem =
        currentCart.find(
            item =>
                String(item.id) === String(currentProduct.id)
        );

    if (existingItem) {
        existingItem.quantity += productQuantity;

    } else {
        currentCart.push({
            id:String(currentProduct.id),
            name:currentProduct.name,
            price:Number(currentProduct.price),
            quantity:productQuantity
        });
    }

    localStorage.setItem(
        'gaming_cart',
        JSON.stringify(currentCart)
    );

    if (typeof loadCart === 'function') {
        loadCart();
    }

    if (typeof updateCartUI === 'function') {
        updateCartUI();
    }

    if (
        typeof showNotification === 'function'
    ) {
        showNotification(
            `تم إضافة ${productQuantity} من ${currentProduct.name} إلى السلة!`
        );
    }

    const cartDrawer =
        document.getElementById('cart-drawer');

    if (cartDrawer) {
        cartDrawer.classList.add('open');
    }

    productQuantity = 1;

    const quantityElement =
        document.getElementById('product-quantity');

    if (quantityElement) {
        quantityElement.textContent ='1';
    }
}

document.addEventListener(
    'DOMContentLoaded',
    () => {

        if (typeof loadCart === 'function') {
            loadCart();
        }

        if (
            typeof updateCartUI === 'function'
        ) {
            updateCartUI();
        }
    }
);

</script>
</body>
</html>