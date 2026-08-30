let cart = JSON.parse(localStorage.getItem('gaming_cart')) || [];

function loadCart() {
    try {
        cart =
            JSON.parse(
                localStorage.getItem('gaming_cart')
            ) || [];
    } catch (error) {
        cart = [];
    }
}

document.addEventListener('DOMContentLoaded', () => {
    loadCart();
    updateCartUI();

    const addButtons = document.querySelectorAll('.add-to-cart');
    addButtons.forEach(button => {
        button.addEventListener('click', (e) => {
            e.preventDefault();
            e.stopPropagation();

            const id = String(button.dataset.id);
            const name = button.dataset.name;
            const price = parseFloat(button.dataset.price);

            addToCart(id, name, price);
        });
    });

    const cartBtn = document.getElementById('cart-btn');
    const cartDrawer = document.getElementById('cart-drawer');

    if (cartBtn && cartDrawer) {
        cartBtn.addEventListener('click', () => {
            loadCart();
            updateCartUI();
            cartDrawer.classList.add('open');
        });
    }

    const closeCart =
        document.getElementById('close-cart');

    if (closeCart && cartDrawer) {
        closeCart.addEventListener('click', () => {
            cartDrawer.classList.remove('open');
        });
    }
});

function addToCart(id, name, price, quantity = 1) {
    loadCart();

    id = String(id);
    price = Number(price);
    quantity = Number(quantity);

    const existingItem =
        cart.find(item => String(item.id) === id);

    if (existingItem) {
        existingItem.quantity += quantity;
    } else {
        cart.push({
            id: id,
            name: name,
            price: price,
            quantity: quantity
        });
    }

    saveCart();
    updateCartUI();

    showNotification(
        `تم إضافة ${name} إلى سلة المشتريات ✓`
    );
}

function addProductToCart(
    id,
    name,
    price,
    quantity = 1
) {
    if (!id) {
        if (
            typeof currentProduct !== 'undefined'
        ) {
            id = currentProduct.id;
            name = currentProduct.name;
            price = currentProduct.price;
        }
    }

    addToCart(
        id,
        name,
        price,
        quantity
    );

    const cartDrawer =
        document.getElementById('cart-drawer');

    if (cartDrawer) {
        cartDrawer.classList.add('open');
    }
}

function removeFromCart(id) {
    loadCart();

    cart =
        cart.filter(
            item =>
                String(item.id) !== String(id)
        );

    saveCart();
    updateCartUI();
}

function saveCart() {
    localStorage.setItem(
        'gaming_cart',
        JSON.stringify(cart)
    );
}

function updateCartUI() {
    loadCart();

    const cartCount =
        document.getElementById('cart-count');

    const cartItemsContainer =
        document.getElementById('cart-items');

    const cartTotalPrice =
        document.getElementById('cart-total-price');

    if (cartCount) {
        const totalItems =
            cart.reduce(
                (sum, item) =>
                    sum + Number(item.quantity),
                0
            );

        cartCount.textContent = totalItems;
    }

    if (!cartItemsContainer) {
        return;
    }

    cartItemsContainer.innerHTML = '';

    let totalPrice = 0;

    if (cart.length === 0) {
        cartItemsContainer.innerHTML = `
            <div style="text-align: center; padding: 35px 10px; color: #8b949e;">
                <div style="font-size: 38px; margin-bottom: 10px;">🛒</div>
                <p>السلة فارغة حالياً</p>
            </div>
        `;
    }

    cart.forEach(item => {
        const price = Number(item.price);
        const quantity = Number(item.quantity);

        totalPrice +=
            price * quantity;

        cartItemsContainer.innerHTML += `
            <div class="cart-item">
                <div class="cart-item-details">
                    <h4>${escapeHtml(item.name)}</h4>
                    <p>${price.toFixed(2)} ⃁ × ${quantity}</p>
                </div>

                <button
                    type="button"
                    class="remove-item"
                    onclick="removeFromCart('${item.id}')">
                    ✕
                </button>
            </div>
        `;
    });

    if (cartTotalPrice) {
        cartTotalPrice.textContent =
            totalPrice.toFixed(2) + ' ⃁';
    }
}

function escapeHtml(text) {
    const div =
        document.createElement('div');

    div.textContent = text;

    return div.innerHTML;
}

function showNotification(message) {
    const oldNotification =
        document.querySelector(
            '.cart-notification'
        );

    if (oldNotification) {
        oldNotification.remove();
    }

    const notification =
        document.createElement('div');

    notification.className =
        'cart-notification';

    notification.textContent =
        message;

    notification.style.cssText = `
        position: fixed;
        bottom: 25px;
        right: 25px;
        z-index: 99999;
        background:
            linear-gradient(
                135deg,
                #00ffcc,
                #9d4edd
            );
        color: #0b0f19;
        padding: 14px 22px;
        border-radius: 10px;
        font-weight: bold;
        box-shadow:
            0 8px 30px
            rgba(0,255,204,.25);
        opacity: 0;
        transform: translateY(15px);
        transition: .3s ease;
    `;

    document.body.appendChild(
        notification
    );

    requestAnimationFrame(() => {
        notification.style.opacity = '1';
        notification.style.transform =
            'translateY(0)';
    });

    setTimeout(() => {
        notification.style.opacity = '0';

        notification.style.transform =
            'translateY(15px)';

        setTimeout(() => {
            notification.remove();
        }, 300);
    }, 2000);
}

window.addEventListener(
    'storage',
    function(event) {
        if (
            event.key === 'gaming_cart'
        ) {
            loadCart();
            updateCartUI();
        }
    }
);

window.addEventListener(
    'pageshow',
    function() {
        loadCart();
        updateCartUI();
    }
);

function checkout() {
    loadCart();

    if (cart.length === 0) {
        alert(
            'سلة المشتريات فارغة!'
        );

        return;
    }

    fetch(
        'checkout.php',
        {
            method: 'POST',

            headers: {
                'Content-Type':
                    'application/json'
            },

            body: JSON.stringify({
                cart: cart
            })
        }
    )
    .then(
        response =>
            response.json()
    )
    .then(data => {
        if (data.success) {
            alert(
                'تم إتمام الطلب بنجاح! شكراً لتسوقك معنا.'
            );

            cart = [];

            saveCart();
            updateCartUI();

            const cartDrawer =
                document.getElementById(
                    'cart-drawer'
                );

            if (cartDrawer) {
                cartDrawer.classList.remove(
                    'open'
                );
            }

        } else {
            alert(
                data.error ||
                'حدث خطأ ما، يرجى المحاولة لاحقاً.'
            );
        }
    })
    .catch(error => {
        console.error(
            'Checkout Error:',
            error
        );

        alert(
            'حدث خطأ أثناء إتمام الطلب.'
        );
    });
}

(function () {

    function applyTheme(theme) {

        if (theme === 'light') {

            document.documentElement
                .classList.add('light-mode');

            if (document.body) {
                document.body
                    .classList.add('light-mode');
            }

        } else {

            document.documentElement
                .classList.remove('light-mode');

            if (document.body) {
                document.body
                    .classList.remove('light-mode');
            }
        }
    }

    const savedTheme =
        localStorage.getItem(
            'nexus_theme'
        ) || 'dark';

    applyTheme(savedTheme);

    document.addEventListener(
        'DOMContentLoaded',
        function () {

            applyTheme(
                localStorage.getItem(
                    'nexus_theme'
                ) || 'dark'
            );

            const themeToggle =
                document.getElementById(
                    'theme-toggle'
                );

            if (themeToggle) {

                updateThemeButton();

                themeToggle.addEventListener(
                    'click',
                    function () {

                        const currentTheme =
                            localStorage.getItem(
                                'nexus_theme'
                            ) || 'dark';

                        const newTheme =
                            currentTheme === 'dark'
                                ? 'light'
                                : 'dark';

                        localStorage.setItem(
                            'nexus_theme',
                            newTheme
                        );

                        applyTheme(
                            newTheme
                        );

                        updateThemeButton();
                    }
                );
            }

            const themeInputs =
                document.querySelectorAll(
                    'input[name="theme"]'
                );

            themeInputs.forEach(
                function (input) {

                    input.addEventListener(
                        'change',
                        function () {

                            const selectedTheme =
                                this.value === 'light'
                                    ? 'light'
                                    : 'dark';

                            localStorage.setItem(
                                'nexus_theme',
                                selectedTheme
                            );

                            applyTheme(
                                selectedTheme
                            );

                            updateThemeButton();
                        }
                    );
                }
            );
        }
    );

    function updateThemeButton() {

        const themeToggle =
            document.getElementById(
                'theme-toggle'
            );

        if (!themeToggle) {
            return;
        }

        const currentTheme =
            localStorage.getItem(
                'nexus_theme'
            ) || 'dark';

        if (currentTheme === 'light') {

            themeToggle.textContent = '🌙';

            themeToggle.title =
                'تفعيل الوضع الداكن';

        } else {

            themeToggle.textContent = '☀️';

            themeToggle.title =
                'تفعيل الوضع الفاتح';
        }
    }

})();

function applyTheme(theme) {

    if (theme === 'light') {

        document.documentElement
            .classList.add('light-mode');

        if (document.body) {
            document.body
                .classList.add('light-mode');
        }

    } else {

        document.documentElement
            .classList.remove('light-mode');

        if (document.body) {
            document.body
                .classList.remove('light-mode');
        }
    }
}

const savedTheme =
    localStorage.getItem(
        'nexus_theme'
    ) || 'dark';

applyTheme(savedTheme);

document.addEventListener(
    'DOMContentLoaded',
    function () {

        const themeInputs =
            document.querySelectorAll(
                'input[name="theme"]'
            );

        themeInputs.forEach(
            function (input) {

                input.addEventListener(
                    'change',
                    function () {

                        const theme =
                            this.value === 'light'
                                ? 'light'
                                : 'dark';

                        applyTheme(theme);

                        localStorage.setItem(
                            'nexus_theme',
                            theme
                        );
                    }
                );
            }
        );

        const themeToggle =
            document.getElementById(
                'theme-toggle'
            );

        if (themeToggle) {

            updateThemeButton();

            themeToggle.addEventListener(
                'click',
                function () {

                    const currentTheme =
                        localStorage.getItem(
                            'nexus_theme'
                        ) || 'dark';

                    const newTheme =
                        currentTheme === 'dark'
                            ? 'light'
                            : 'dark';

                    localStorage.setItem(
                        'nexus_theme',
                        newTheme
                    );

                    applyTheme(
                        newTheme
                    );

                    updateThemeButton();
                }
            );
        }
    }
);

function updateThemeButton() {

    const themeToggle =
        document.getElementById(
            'theme-toggle'
        );

    if (!themeToggle) {
        return;
    }

    const theme =
        localStorage.getItem(
            'nexus_theme'
        ) || 'dark';

    if (theme === 'light') {

        themeToggle.textContent = '🌙';

        themeToggle.title =
            'تفعيل الوضع الداكن';

    } else {

        themeToggle.textContent = '☀️';

        themeToggle.title =
            'تفعيل الوضع الفاتح';
    }
}