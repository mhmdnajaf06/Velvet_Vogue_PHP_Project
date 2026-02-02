<?php
session_start();
$conn = new mysqli("localhost", "root", "", "velvet_vouge_admin");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle add-to-cart action for logged-in users
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add' && isset($_SESSION['user_id'])) {
    $product_id = (int)$_POST['product_id'];
    $quantity = isset($_POST['quantity']) ? max(1, (int)$_POST['quantity']) : 1;

    if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id] += $quantity;
    } else {
        $_SESSION['cart'][$product_id] = $quantity;
    }

    header("Location: cart.php");
    exit();
}

// Fetch products based on categories
$hot_deals = $conn->query("SELECT * FROM products WHERE is_hot_deal = 'yes' LIMIT 4");
$new_arrivals = $conn->query("SELECT * FROM products WHERE is_new_arrival = 'yes' LIMIT 4");
$top_products = $conn->query("SELECT * FROM products WHERE is_top_product = 'yes' LIMIT 4");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VELVET VOUGE - Home</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
    :root {
        --bg: #ffffff;
        --text: #0b1220;
        --muted: rgba(11, 18, 32, 0.65);
        --border: rgba(11, 18, 32, 0.10);

        --blue: #1d9bf0;
        --green: #22c55e;

        --shadow-sm: 0 10px 25px rgba(0, 0, 0, 0.08);
        --shadow-md: 0 22px 55px rgba(0, 0, 0, 0.12);

        --radius-sm: 12px;
        --radius-md: 18px;
        --radius-lg: 24px;

        --transition: 220ms ease;
    }

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    html {
        scroll-behavior: smooth;
    }

    body {
        font-family: 'Poppins', sans-serif;
        color: var(--text);
        background:
            radial-gradient(1000px 520px at 10% -10%, rgba(29, 155, 240, 0.10), transparent 55%),
            radial-gradient(900px 520px at 110% 10%, rgba(34, 197, 94, 0.10), transparent 55%),
            #ffffff;
    }

    .container {
        width: 92%;
        max-width: 1200px;
        margin: auto;
        padding: 0 16px;
    }

    header {
        background: rgba(255, 255, 255, 0.85);
        backdrop-filter: blur(12px);
        border-bottom: 1px solid var(--border);
        box-shadow: var(--shadow-sm);
        position: sticky;
        top: 0;
        z-index: 1000;
    }

    .header-container {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 14px 0;
    }

    .logo {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .logo img {
        height: 48px;
        width: 48px;
        border-radius: 14px;
        box-shadow: var(--shadow-sm);
    }

    .logo-text {
        font-family: cursive;
        font-size: 22px;
        font-weight: 900;
        background: linear-gradient(90deg, var(--blue), var(--green));
        -webkit-background-clip: text;
        color: transparent;
    }

    nav ul {
        list-style: none;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    nav ul li a {
        text-decoration: none;
        padding: 10px 14px;
        border-radius: 999px;
        font-weight: 600;
        color: var(--text);
        transition: var(--transition);
    }

    nav ul li a:hover {
        background: rgba(29, 155, 240, 0.10);
    }

    nav ul li a.active {
        background: linear-gradient(135deg, var(--blue), var(--green));
        color: #fff;
    }

    .nav-icon {
        width: 42px;
        height: 42px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: #fff;
        border: 1px solid var(--border);
        box-shadow: var(--shadow-sm);
        position: relative;
    }

    .icon-badge {
        position: absolute;
        top: -6px;
        right: -6px;
        width: 20px;
        height: 20px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--blue), var(--green));
        color: #fff;
        font-size: 11px;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .hero {
        height: 80vh;
        background: url('uploads/banner.png') center/cover no-repeat;
        display: flex;
        align-items: center;
        text-align: center;
        position: relative;
    }

    .hero::before {
        content: '';
        position: absolute;
        inset: 0;
        background: rgba(0, 0, 0, 0.45);
    }

    .hero-content {
        position: relative;
        color: #fff;
        width: 100%;
    }

    .hero h1 {
        font-size: 3rem;
        margin-bottom: 16px;
    }

    .hero p {
        max-width: 700px;
        margin: auto;
        margin-bottom: 28px;
    }

    .btn {
        padding: 12px 30px;
        border-radius: 999px;
        font-weight: 700;
        color: #fff;
        background: linear-gradient(135deg, var(--blue), var(--green));
        text-decoration: none;
        box-shadow: 0 15px 40px rgba(29, 155, 240, 0.35);
        display: inline-flex;
        align-items: center;
        gap: 10px;
    }

    .btn:hover {
        opacity: 0.95;
    }

    .section-title {
        text-align: center;
        margin: 56px 0 30px;
        font-size: 2rem;
    }

    .section-title::after {
        content: '';
        width: 90px;
        height: 4px;
        display: block;
        margin: 10px auto 0;
        background: linear-gradient(90deg, var(--blue), var(--green));
        border-radius: 999px;
    }

    .products {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        gap: 28px;
    }

    .product-card {
        background: #fff;
        border-radius: var(--radius-lg);
        overflow: hidden;
        box-shadow: var(--shadow-sm);
        transition: var(--transition);
        position: relative;
    }

    .product-card:hover {
        transform: translateY(-6px);
        box-shadow: var(--shadow-md);
    }

    .product-img {
        width: 100%;
        height: 350px;
        object-fit: cover;
    }

    .product-info {
        padding: 18px;
        text-align: center;
    }

    .product-title {
        font-weight: 700;
        margin-bottom: 10px;
    }

    .price-container {
        margin-bottom: 14px;
        display: flex;
        justify-content: center;
        gap: 10px;
        flex-wrap: wrap;
        align-items: baseline;
    }

    .offer-price {
        color: var(--blue);
        font-weight: 800;
    }

    .regular-price {
        font-weight: 800;
    }

    .original-price {
        font-weight: 800;
        color: rgba(11, 18, 32, 0.45);
        text-decoration: line-through;
    }

    .discount-badge {
        position: absolute;
        top: 14px;
        right: 14px;
        background: linear-gradient(135deg, var(--blue), var(--green));
        color: #fff;
        padding: 6px 12px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 700;
        box-shadow: 0 14px 35px rgba(29, 155, 240, 0.18);
    }

    .add-to-cart {
        width: 100%;
        padding: 12px;
        border: none;
        border-radius: 999px;
        font-weight: 700;
        color: #fff;
        background: linear-gradient(135deg, var(--blue), var(--green));
        cursor: pointer;
        text-decoration: none;
        display: inline-flex;
        justify-content: center;
        align-items: center;
        gap: 10px;
    }

    /* ================= BIGGER PREMIUM COUNTDOWN BANNER ================= */
    .promo-wrap {
        margin-top: 28px;
        margin-bottom: 18px;
    }

    .promo-banner {
        position: relative;
        min-height: 240px;
        border-radius: 30px;
        overflow: hidden;
        border: 1px solid rgba(11, 18, 32, 0.12);
        box-shadow: 0 30px 90px rgba(0, 0, 0, 0.18);
        background: url("uploads/ban.png") center/cover no-repeat;
        transition: opacity 280ms ease, transform 280ms ease, height 280ms ease, margin 280ms ease, padding 280ms ease;
    }

    .promo-banner::before {
        content: "";
        position: absolute;
        inset: 0;
        background: linear-gradient(90deg, rgba(0, 0, 0, 0.72), rgba(0, 0, 0, 0.18), rgba(0, 0, 0, 0.62));
    }

    .promo-banner::after {
        content: "";
        position: absolute;
        inset: 0;
        border-radius: 30px;
        pointer-events: none;
        box-shadow:
            inset 0 0 0 1px rgba(255, 255, 255, 0.10),
            inset 0 0 80px rgba(29, 155, 240, 0.22),
            inset 0 0 80px rgba(34, 197, 94, 0.18);
    }

    .promo-inner {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 18px;
        padding: 26px 26px;
        min-height: 240px;
    }

    .promo-left {
        display: flex;
        align-items: center;
        gap: 16px;
        min-width: 0;
    }

    .promo-badge {
        flex: 0 0 auto;
        width: 66px;
        height: 66px;
        border-radius: 22px;
        display: grid;
        place-items: center;
        background: linear-gradient(135deg, var(--blue), var(--green));
        color: #fff;
        box-shadow: 0 20px 65px rgba(29, 155, 240, 0.25), 0 20px 65px rgba(34, 197, 94, 0.20);
        font-size: 22px;
    }

    .promo-title {
        color: #fff;
        font-weight: 900;
        font-size: 1.7rem;
        line-height: 1.15;
        letter-spacing: 0.2px;
    }

    .promo-sub {
        margin-top: 8px;
        color: rgba(255, 255, 255, 0.82);
        font-weight: 600;
        font-size: 1.05rem;
        max-width: 760px;
    }

    .promo-right {
        flex: 0 0 auto;
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
        justify-content: flex-end;
    }

    .time-grid {
        display: flex;
        gap: 10px;
        padding: 14px 14px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.12);
        border: 1px solid rgba(255, 255, 255, 0.18);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        box-shadow: 0 18px 55px rgba(0, 0, 0, 0.25);
    }

    .time-box {
        min-width: 70px;
        padding: 10px 10px;
        border-radius: 18px;
        background: rgba(0, 0, 0, 0.30);
        border: 1px solid rgba(255, 255, 255, 0.14);
        text-align: center;
        color: #fff;
    }

    .time-num {
        font-size: 1.25rem;
        font-weight: 950;
        letter-spacing: 0.6px;
        line-height: 1;
    }

    .time-lbl {
        margin-top: 6px;
        font-size: 0.72rem;
        font-weight: 800;
        letter-spacing: 1px;
        text-transform: uppercase;
        color: rgba(255, 255, 255, 0.75);
    }

    /*  Banner button */
    .promo-cta {
        padding: 12px 18px;
        border-radius: 999px;
        font-weight: 900;
        color: #fff;
        text-decoration: none;
        background: linear-gradient(135deg, var(--blue), var(--green));
        box-shadow: 0 18px 55px rgba(29, 155, 240, 0.22), 0 18px 55px rgba(34, 197, 94, 0.18);
        display: inline-flex;
        align-items: center;
        gap: 10px;
        white-space: nowrap;
        transition: transform var(--transition), filter var(--transition);
    }

    .promo-cta:hover {
        transform: translateY(-2px);
        filter: brightness(1.02);
    }

    .promo-hidden {
        opacity: 0 !important;
        transform: translateY(-10px) !important;
        height: 0 !important;
        margin: 0 !important;
        padding: 0 !important;
        border: 0 !important;
        overflow: hidden !important;
    }

    footer {
        background: #0b1220;
        color: #fff;
        padding: 50px 0 20px;
        margin-top: 60px;
    }

    .footer-bottom {
        text-align: center;
        border-top: 1px solid rgba(255, 255, 255, 0.1);
        padding-top: 20px;
        color: rgba(255, 255, 255, 0.6);
    }

    @media(max-width:768px) {
        .hero h1 {
            font-size: 2rem;
        }

        .products {
            grid-template-columns: 1fr 1fr;
        }

        .promo-inner {
            flex-direction: column;
            align-items: flex-start;
            justify-content: center;
        }

        .promo-right {
            width: 100%;
            justify-content: center;
        }

        .promo-banner {
            min-height: 280px;
        }

        .time-grid {
            width: 100%;
            justify-content: center;
            flex-wrap: wrap;
            border-radius: 22px;
        }
    }

    @media(max-width:480px) {
        .products {
            grid-template-columns: 1fr;
        }

        .time-box {
            min-width: 66px;
        }

        .promo-cta {
            width: 100%;
            justify-content: center;
        }
    }
    </style>
</head>

<body>
    <!-- Header -->
    <header>
        <div class="container header-container">
            <div class="logo">
                <img src="uploads/velvetvoguelogo.png" alt="Velvet Vogue Logo">
                <span class="logo-text">VELVET VOGUE</span>
            </div>
            <nav>
                <ul>
                    <li><a href="index.php" class="active">Home</a></li>
                    <li><a href="shop.php">Shop</a></li>
                    <li><a href="categories.php">Categories</a></li>
                    <li><a href="blog.php">Blog</a></li>
                    <li><a href="about.php">About</a></li>
                    <li><a href="contact.php">Contact</a></li>
                    <li>
                        <a href="cart.php" class="nav-icon">
                            <i class="fas fa-shopping-cart"></i>
                            <span class="icon-badge"><?php echo count($_SESSION['cart'] ?? []); ?></span>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo isset($_SESSION['user_id']) ? 'profile.php' : 'Account.php'; ?>"
                            class="nav-icon">
                            <i class="fas fa-user"></i>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <h1>Show Your Signature Style</h1>
            <p>Browse the latest styles in casual and formal fashion, designed for the modern youth</p>
            <a href="shop.php" class="btn"><i class="fa-solid fa-bag-shopping"></i> Shop Now</a>
        </div>
    </section>

    <!-- Hot Deals Section -->
    <section class="container">
        <h2 class="section-title">Hot Deals</h2>
        <div class="products">
            <?php while ($product = $hot_deals->fetch_assoc()): ?>
            <div class="product-card">
                <?php if ((int)$product['discount_percentage'] > 0): ?>
                <span class="discount-badge"><?php echo (int)$product['discount_percentage']; ?>% OFF</span>
                <?php endif; ?>
                <img src="<?php echo $product['image_path'] ?: 'System Images/placeholder.jpg'; ?>"
                    alt="<?php echo htmlspecialchars($product['name']); ?>" class="product-img">
                <div class="product-info">
                    <h3 class="product-title"><?php echo htmlspecialchars($product['name']); ?></h3>
                    <div class="price-container">
                        <?php if ((int)$product['discount_percentage'] > 0): ?>
                        <span class="original-price">Rs.
                            <?php echo number_format($product['price'] / (1 - $product['discount_percentage'] / 100), 2); ?></span>
                        <span class="offer-price">Rs. <?php echo number_format($product['price'], 2); ?></span>
                        <?php else: ?>
                        <span class="regular-price">Rs. <?php echo number_format($product['price'], 2); ?></span>
                        <?php endif; ?>
                    </div>

                    <?php if (isset($_SESSION['user_id'])): ?>
                    <form method="POST" action="index.php">
                        <input type="hidden" name="product_id" value="<?php echo (int)$product['id']; ?>">
                        <input type="hidden" name="action" value="add">
                        <input type="hidden" name="quantity" value="1">
                        <button type="submit" class="add-to-cart"><i class="fa-solid fa-cart-plus"></i> Add to
                            Cart</button>
                    </form>
                    <?php else: ?>
                    <a href="Account.php?redirect=index.php&product_id=<?php echo (int)$product['id']; ?>&quantity=1"
                        class="add-to-cart"><i class="fa-solid fa-cart-plus"></i> Add to Cart</a>
                    <?php endif; ?>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </section>

    <!-- New Arrivals Section -->
    <section class="container">
        <!--  PREMIUM BANNER + BUTTON TO SHOP.PHP -->
        <div class="promo-wrap">
            <div id="promoBanner" class="promo-banner">
                <div class="promo-inner">
                    <div class="promo-left">
                        <div class="promo-badge"><i class="fa-solid fa-bolt"></i></div>
                        <div>
                            <div class="promo-title">New Arrivals Flash Window</div>
                            <div class="promo-sub">Limited spotlight is running — time finishes, banner will auto hide.
                            </div>
                        </div>
                    </div>

                    <div class="promo-right">
                        <div class="time-grid" aria-label="Countdown">
                            <div class="time-box">
                                <div id="dd" class="time-num">00</div>
                                <div class="time-lbl">Days</div>
                            </div>
                            <div class="time-box">
                                <div id="hh" class="time-num">00</div>
                                <div class="time-lbl">Hours</div>
                            </div>
                            <div class="time-box">
                                <div id="mm" class="time-num">00</div>
                                <div class="time-lbl">Mins</div>
                            </div>
                            <div class="time-box">
                                <div id="ss" class="time-num">00</div>
                                <div class="time-lbl">Secs</div>
                            </div>
                        </div>

                        <!--  BUTTON -->
                        <a href="shop.php" class="promo-cta">
                            <i class="fa-solid fa-store"></i> Shop Now
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <h2 class="section-title">New Arrivals</h2>
        <div class="products">
            <?php while ($product = $new_arrivals->fetch_assoc()): ?>
            <div class="product-card">
                <img src="<?php echo $product['image_path'] ?: 'System Images/placeholder.jpg'; ?>"
                    alt="<?php echo htmlspecialchars($product['name']); ?>" class="product-img">
                <div class="product-info">
                    <h3 class="product-title"><?php echo htmlspecialchars($product['name']); ?></h3>
                    <div class="price-container">
                        <span class="regular-price">Rs. <?php echo number_format($product['price'], 2); ?></span>
                    </div>

                    <?php if (isset($_SESSION['user_id'])): ?>
                    <form method="POST" action="index.php">
                        <input type="hidden" name="product_id" value="<?php echo (int)$product['id']; ?>">
                        <input type="hidden" name="action" value="add">
                        <input type="hidden" name="quantity" value="1">
                        <button type="submit" class="add-to-cart"><i class="fa-solid fa-cart-plus"></i> Add to
                            Cart</button>
                    </form>
                    <?php else: ?>
                    <a href="Account.php?redirect=index.php&product_id=<?php echo (int)$product['id']; ?>&quantity=1"
                        class="add-to-cart"><i class="fa-solid fa-cart-plus"></i> Add to Cart</a>
                    <?php endif; ?>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </section>

    <!-- Top Products Section -->
    <section class="container">
        <h2 class="section-title">Top Products</h2>
        <div class="products">
            <?php while ($product = $top_products->fetch_assoc()): ?>
            <div class="product-card">
                <img src="<?php echo $product['image_path'] ?: 'System Images/placeholder.jpg'; ?>"
                    alt="<?php echo htmlspecialchars($product['name']); ?>" class="product-img">
                <div class="product-info">
                    <h3 class="product-title"><?php echo htmlspecialchars($product['name']); ?></h3>
                    <div class="price-container">
                        <span class="regular-price">Rs. <?php echo number_format($product['price'], 2); ?></span>
                    </div>

                    <?php if (isset($_SESSION['user_id'])): ?>
                    <form method="POST" action="index.php">
                        <input type="hidden" name="product_id" value="<?php echo (int)$product['id']; ?>">
                        <input type="hidden" name="action" value="add">
                        <input type="hidden" name="quantity" value="1">
                        <button type="submit" class="add-to-cart"><i class="fa-solid fa-cart-plus"></i> Add to
                            Cart</button>
                    </form>
                    <?php else: ?>
                    <a href="Account.php?redirect=index.php&product_id=<?php echo (int)$product['id']; ?>&quantity=1"
                        class="add-to-cart"><i class="fa-solid fa-cart-plus"></i> Add to Cart</a>
                    <?php endif; ?>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </section>

    <footer>
        <div class="container">
            <div class="footer-bottom">
                <p>© 2025 Velvet Vogue. All Rights Reserved.</p>
            </div>
        </div>
    </footer>

    <!--  AUTO HIDE AFTER TIME END (D/H/M/S) -->
    <script>
    (function() {
        //  CHANGE THIS: seconds (example: 1 day = 1*24*60*60)
        const PROMO_SECONDS = 2 * 24 * 60 * 60; // ✅ 2 days

        const KEY_END = "vv_promo_end_v4";
        const KEY_HIDE = "vv_promo_hide_v4";

        const banner = document.getElementById("promoBanner");

        const elD = document.getElementById("dd");
        const elH = document.getElementById("hh");
        const elM = document.getElementById("mm");
        const elS = document.getElementById("ss");

        function hideBanner() {
            if (!banner) return;
            banner.classList.add("promo-hidden");
        }

        if (localStorage.getItem(KEY_HIDE) === "1") {
            hideBanner();
            return;
        }

        const now = Date.now();
        let end = parseInt(localStorage.getItem(KEY_END) || "0", 10);

        if (!end || end <= now) {
            end = now + PROMO_SECONDS * 1000;
            localStorage.setItem(KEY_END, String(end));
        }

        function pad2(n) {
            return String(n).padStart(2, "0");
        }

        function tick() {
            const left = Math.max(0, Math.floor((end - Date.now()) / 1000));

            const days = Math.floor(left / 86400);
            const hours = Math.floor((left % 86400) / 3600);
            const mins = Math.floor((left % 3600) / 60);
            const secs = left % 60;

            if (elD) elD.textContent = pad2(days);
            if (elH) elH.textContent = pad2(hours);
            if (elM) elM.textContent = pad2(mins);
            if (elS) elS.textContent = pad2(secs);

            if (left <= 0) {
                localStorage.setItem(KEY_HIDE, "1");
                hideBanner();
                clearInterval(timer);
            }
        }

        const timer = setInterval(tick, 250);
        tick();
    })();
    </script>
</body>

</html>

<?php
$conn->close();
?>