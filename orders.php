<?php
session_start();

// Redirect to login if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: Account.php");
    exit();
}

/*  CART BADGE FIX (quantity total) */
$cartCount = 0;
if (isset($_SESSION['cart']) && is_array($_SESSION['cart'])) {
    $cartCount = array_sum($_SESSION['cart']);
}

$conn = new mysqli("localhost", "root", "", "velvet_vouge_admin");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Initialize variables
$orders = [];
$error_message = '';

// Get current user data
$user_id = (int)$_SESSION['user_id'];

/*
 IMPORTANT FIX:
orders table-ல இருந்து payment_method + shipping_address fetch பண்ணுறோம்
*/
$order_stmt = $conn->prepare("
    SELECT 
        o.id AS order_id,
        o.created_at AS order_date,
        o.total_amount,
        o.status,
        o.payment_method,
        o.shipping_address
    FROM orders o
    WHERE o.user_id = ?
    ORDER BY o.created_at DESC
");
$order_stmt->bind_param("i", $user_id);
$order_stmt->execute();
$order_result = $order_stmt->get_result();

if ($order_result->num_rows > 0) {
    $orders = $order_result->fetch_all(MYSQLI_ASSOC);

    // Fetch order items for each order
    foreach ($orders as &$order) {
        $order_id = (int)$order['order_id'];

        $items_stmt = $conn->prepare("
            SELECT oi.*, p.name AS product_name, p.image_path AS image_url
            FROM order_items oi
            JOIN products p ON oi.product_id = p.id
            WHERE oi.order_id = ?
        ");
        $items_stmt->bind_param("i", $order_id);
        $items_stmt->execute();
        $items_result = $items_stmt->get_result();

        $order['items'] = ($items_result->num_rows > 0) ? $items_result->fetch_all(MYSQLI_ASSOC) : [];
        $items_stmt->close();
    }
    unset($order);

} else {
    $error_message = "You haven't placed any orders yet.";
}

$order_stmt->close();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VELVET VOUGE - My Orders</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
    /* =========================
   VELVET VOUGE - ORDERS
   Premium White + Blue Green Theme
   FULL CSS REPLACEMENT
   ========================= */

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
        --radius-lg: 26px;

        --transition: 220ms ease;
    }

    /* RESET */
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
        line-height: 1.6;
        color: var(--text);
        background:
            radial-gradient(1000px 520px at 10% -10%, rgba(29, 155, 240, 0.10), transparent 55%),
            radial-gradient(900px 520px at 110% 10%, rgba(34, 197, 94, 0.10), transparent 55%),
            #ffffff;
        -webkit-font-smoothing: antialiased;
        -moz-osx-font-smoothing: grayscale;
    }

    .container {
        width: 92%;
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 16px;
    }

    /* =========================
   HEADER
   ========================= */
    header {
        background: rgba(255, 255, 255, 0.82);
        border-bottom: 1px solid rgba(11, 18, 32, 0.10);
        box-shadow: 0 14px 40px rgba(0, 0, 0, 0.06);
        position: sticky;
        top: 0;
        z-index: 1000;
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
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
        gap: 10px;
    }

    .logo img {
        height: 50px;
        width: auto;
        border-radius: 14px;
        box-shadow: 0 10px 24px rgba(0, 0, 0, 0.10);
    }

    .logo-text {
        font-family: cursive;
        font-size: 22px;
        font-weight: 900;
        letter-spacing: 1px;
        text-transform: uppercase;
        background: linear-gradient(90deg, var(--blue), var(--green));
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
    }

    nav ul {
        display: flex;
        list-style: none;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
        justify-content: flex-end;
    }

    nav ul li a {
        text-decoration: none;
        color: rgba(11, 18, 32, 0.78);
        font-weight: 800;
        padding: 10px 14px;
        border-radius: 999px;
        transition: transform var(--transition), background var(--transition), color var(--transition), box-shadow var(--transition);
    }

    nav ul li a:hover {
        background: rgba(29, 155, 240, 0.10);
        color: rgba(11, 18, 32, 0.92);
        transform: translateY(-1px);
    }

    nav ul li a.active {
        background: linear-gradient(135deg, var(--blue), var(--green));
        color: #fff;
        box-shadow: 0 18px 45px rgba(29, 155, 240, 0.16), 0 18px 45px rgba(34, 197, 94, 0.12);
    }

    /* cart icon support */
    .cart-icon {
        position: relative;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 44px;
        height: 44px;
        border-radius: 999px;
        background: rgba(11, 18, 32, 0.04);
        padding: 0 !important;
    }

    .cart-icon:hover {
        background: rgba(29, 155, 240, 0.10);
        box-shadow: var(--shadow-sm);
    }

    .cart-icon i {
        color: rgba(11, 18, 32, 0.78);
        font-size: 18px;
    }

    .cart-count {
        position: absolute;
        top: -6px;
        right: -6px;
        width: 20px;
        height: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--blue), var(--green));
        color: #fff;
        font-size: 11px;
        font-weight: 900;
        border: 2px solid rgba(255, 255, 255, 0.95);
    }

    /* nav-icon support */
    .nav-icon {
        position: relative;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 44px;
        height: 44px;
        border-radius: 999px;
        background: rgba(11, 18, 32, 0.04);
        transition: transform var(--transition), background var(--transition), box-shadow var(--transition);
        padding: 0 !important;
    }

    .nav-icon:hover {
        background: rgba(29, 155, 240, 0.10);
        transform: translateY(-1px);
        box-shadow: var(--shadow-sm);
    }

    .nav-icon i {
        font-size: 18px;
        color: rgba(11, 18, 32, 0.78);
    }

    .nav-icon.active {
        background: linear-gradient(135deg, var(--blue), var(--green));
        box-shadow: 0 18px 45px rgba(29, 155, 240, 0.16), 0 18px 45px rgba(34, 197, 94, 0.12);
    }

    .nav-icon.active i {
        color: #fff;
    }

    /* =========================
   ORDERS HERO
   ========================= */
    .orders-header {
        padding: 110px 0;
        margin-bottom: 34px;
        position: relative;
        color: #fff;
        text-align: center;
        background:
            radial-gradient(900px 520px at 10% 20%, rgba(29, 155, 240, 0.35), transparent 55%),
            radial-gradient(900px 520px at 90% 20%, rgba(34, 197, 94, 0.35), transparent 55%),
            url("System Images/Profile img/Profile.jpg") no-repeat center/cover;
    }

    .orders-header::before {
        content: '';
        position: absolute;
        inset: 0;
        background: rgba(0, 0, 0, 0.55);
    }

    .orders-header .container {
        position: relative;
        z-index: 1;
    }

    .orders-header h1 {
        font-size: clamp(2.1rem, 4vw, 3rem);
        font-weight: 950;
        margin-bottom: 14px;
        text-shadow: 0 12px 40px rgba(0, 0, 0, 0.35);
    }

    /* breadcrumb */
    .breadcrumb {
        display: flex;
        justify-content: center;
        list-style: none;
        gap: 14px;
        flex-wrap: wrap;
        color: rgba(255, 255, 255, 0.85);
    }

    .breadcrumb li {
        position: relative;
        font-weight: 800;
    }

    .breadcrumb li:after {
        content: '/';
        position: absolute;
        right: -10px;
        top: 0;
        color: rgba(255, 255, 255, 0.65);
    }

    .breadcrumb li:last-child:after {
        display: none;
    }

    .breadcrumb a {
        color: rgba(255, 255, 255, 0.85);
        text-decoration: none;
        transition: color var(--transition);
    }

    .breadcrumb a:hover {
        color: #fff;
    }

    /* =========================
   CONTENT WRAP
   ========================= */
    .orders-container {
        max-width: 1100px;
        margin: 0 auto 60px;
    }

    /* =========================
   EMPTY STATE
   ========================= */
    .empty-state {
        text-align: center;
        padding: 46px 22px;
        border-radius: var(--radius-lg);
        border: 1px solid rgba(11, 18, 32, 0.10);
        background: rgba(255, 255, 255, 0.86);
        box-shadow: var(--shadow-md);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
    }

    .empty-icon {
        font-size: 3.2rem;
        margin-bottom: 14px;
        background: linear-gradient(135deg, var(--blue), var(--green));
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
    }

    .empty-title {
        font-size: 1.55rem;
        font-weight: 950;
        margin-bottom: 10px;
    }

    .empty-text {
        color: rgba(11, 18, 32, 0.65);
        font-weight: 750;
        margin: 0 auto 18px;
        max-width: 520px;
    }

    .shop-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 12px 18px;
        border-radius: 999px;
        font-weight: 950;
        text-decoration: none;
        color: #fff;
        background: linear-gradient(135deg, var(--blue), var(--green));
        box-shadow: 0 18px 45px rgba(29, 155, 240, 0.16), 0 18px 45px rgba(34, 197, 94, 0.12);
        transition: transform var(--transition), box-shadow var(--transition), filter var(--transition);
    }

    .shop-btn:hover {
        transform: translateY(-2px);
        filter: brightness(1.02);
        box-shadow: 0 26px 70px rgba(29, 155, 240, 0.20), 0 26px 70px rgba(34, 197, 94, 0.16);
    }

    /* =========================
   ORDER CARD
   ========================= */
    .order-card {
        border-radius: var(--radius-lg);
        border: 1px solid rgba(11, 18, 32, 0.10);
        background: rgba(255, 255, 255, 0.86);
        box-shadow: var(--shadow-md);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        padding: 22px;
        margin-bottom: 22px;
    }

    /* header row */
    .order-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 16px;
        padding-bottom: 14px;
        margin-bottom: 18px;
        border-bottom: 1px solid rgba(11, 18, 32, 0.10);
    }

    .order-id {
        font-size: 1.1rem;
        font-weight: 950;
        color: rgba(11, 18, 32, 0.92);
    }

    .order-date {
        margin-top: 4px;
        color: rgba(11, 18, 32, 0.60);
        font-weight: 750;
        font-size: 0.95rem;
    }

    /* status pill */
    .order-status {
        padding: 8px 14px;
        border-radius: 999px;
        font-size: 0.85rem;
        font-weight: 950;
        border: 1px solid transparent;
        background: rgba(11, 18, 32, 0.06);
        color: rgba(11, 18, 32, 0.85);
        white-space: nowrap;
    }

    .status-processing {
        background: rgba(29, 155, 240, 0.10);
        border-color: rgba(29, 155, 240, 0.20);
        color: rgba(11, 18, 32, 0.88);
    }

    .status-shipped {
        background: rgba(34, 197, 94, 0.12);
        border-color: rgba(34, 197, 94, 0.22);
        color: rgba(11, 18, 32, 0.88);
    }

    .status-delivered {
        background: rgba(34, 197, 94, 0.16);
        border-color: rgba(34, 197, 94, 0.28);
        color: rgba(11, 18, 32, 0.88);
    }

    .status-cancelled {
        background: rgba(239, 68, 68, 0.12);
        border-color: rgba(239, 68, 68, 0.22);
        color: rgba(11, 18, 32, 0.88);
    }

    .order-details {
        display: grid;
        grid-template-columns: 1.7fr 1fr;
        gap: 18px;
    }

    .order-items {
        margin: 0;
    }

    .order-item {
        display: flex;
        gap: 14px;
        padding: 14px 0;
        border-bottom: 1px solid rgba(11, 18, 32, 0.08);
    }

    .order-item:last-child {
        border-bottom: none;
    }

    .item-image {
        width: 82px;
        height: 82px;
        border-radius: 16px;
        object-fit: cover;
        box-shadow: 0 12px 25px rgba(0, 0, 0, 0.10);
        border: 1px solid rgba(255, 255, 255, 0.8);
    }

    .item-details {
        flex: 1;
    }

    .item-name {
        font-weight: 950;
        color: rgba(11, 18, 32, 0.92);
        margin-bottom: 4px;
    }

    .item-price {
        font-weight: 950;
        background: linear-gradient(135deg, var(--blue), var(--green));
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
        margin-bottom: 4px;
    }

    .item-quantity {
        color: rgba(11, 18, 32, 0.60);
        font-weight: 750;
        font-size: 0.92rem;
    }

    .order-summary {
        border-radius: var(--radius-md);
        border: 1px solid rgba(11, 18, 32, 0.10);
        background: rgba(11, 18, 32, 0.02);
        padding: 16px;
    }

    .summary-title {
        font-size: 1.05rem;
        font-weight: 950;
        margin-bottom: 12px;
        padding-bottom: 10px;
        border-bottom: 1px solid rgba(11, 18, 32, 0.10);
    }

    .summary-row {
        display: flex;
        justify-content: space-between;
        gap: 14px;
        margin-bottom: 10px;
    }

    .summary-label {
        color: rgba(11, 18, 32, 0.62);
        font-weight: 800;
    }

    .summary-value {
        font-weight: 950;
        color: rgba(11, 18, 32, 0.88);
    }

    .summary-total {
        margin-top: 12px;
        padding-top: 12px;
        border-top: 1px solid rgba(11, 18, 32, 0.10);
        font-weight: 950;
        font-size: 1.06rem;
    }

    .shipping-info {
        margin-top: 14px;
    }

    .info-title {
        font-weight: 950;
        margin-bottom: 8px;
    }

    .info-content {
        color: rgba(11, 18, 32, 0.65);
        font-weight: 750;
        line-height: 1.55;
    }

    .order-actions {
        display: flex;
        gap: 12px;
        justify-content: space-between;
        align-items: center;
        margin-top: 18px;
        padding-top: 16px;
        border-top: 1px solid rgba(11, 18, 32, 0.10);
        flex-wrap: wrap;
    }

    .order-btn {
        padding: 10px 14px;
        border-radius: 999px;
        font-weight: 950;
        cursor: pointer;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 1px solid transparent;
        min-width: 140px;
    }

    .btn-primary {
        background: linear-gradient(135deg, var(--blue), var(--green));
        color: #fff;
        box-shadow: 0 18px 45px rgba(29, 155, 240, 0.16), 0 18px 45px rgba(34, 197, 94, 0.12);
    }

    .btn-secondary {
        background: rgba(255, 255, 255, 0.90);
        color: rgba(11, 18, 32, 0.86);
        border-color: rgba(11, 18, 32, 0.14);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.06);
    }

    @media (max-width: 900px) {
        .order-details {
            grid-template-columns: 1fr;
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
                    <li><a href="index.php">Home</a></li>
                    <li><a href="shop.php">Shop</a></li>
                    <li><a href="categories.php">Categories</a></li>
                    <li><a href="blog.php">Blog</a></li>
                    <li><a href="about.php">About</a></li>
                    <li><a href="contact.php">Contact</a></li>
                    <li>
                        <a href="cart.php" class="cart-icon">
                            <i class="fas fa-shopping-cart"></i>
                            <!--  FIXED: correct quantity total -->
                            <span class="cart-count"><?php echo $cartCount; ?></span>
                        </a>
                    </li>
                    <li>
                        <a href="profile.php" class="nav-icon">
                            <i class="fas fa-user"></i>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Orders Header -->
    <section class="orders-header">
        <div class="container">
            <h1>My Orders</h1>
            <ul class="breadcrumb">
                <li><a href="index.php">Home</a></li>
                <li>Orders</li>
            </ul>
        </div>
    </section>

    <!-- Orders Content -->
    <section class="container">
        <div class="orders-container">
            <?php if (!empty($error_message)): ?>
            <div class="empty-state">
                <div class="empty-icon">
                    <i class="fas fa-box-open"></i>
                </div>
                <h3 class="empty-title">No Orders Found</h3>
                <p class="empty-text"><?php echo htmlspecialchars($error_message); ?></p>
                <a href="shop.php" class="shop-btn">Start Shopping</a>
            </div>
            <?php else: ?>
            <?php foreach ($orders as $order): ?>
            <div class="order-card">
                <div class="order-header">
                    <div>
                        <div class="order-id">Order #<?php echo (int)$order['order_id']; ?></div>
                        <div class="order-date">Placed on <?php echo date('F j, Y', strtotime($order['order_date'])); ?>
                        </div>
                    </div>
                    <div class="order-status status-<?php echo strtolower($order['status']); ?>">
                        <?php echo htmlspecialchars($order['status']); ?>
                    </div>
                </div>

                <div class="order-details">
                    <div class="order-items">
                        <?php foreach ($order['items'] as $item): ?>
                        <div class="order-item">
                            <img src="<?php echo htmlspecialchars($item['image_url']); ?>"
                                alt="<?php echo htmlspecialchars($item['product_name']); ?>" class="item-image">
                            <div class="item-details">
                                <div class="item-name"><?php echo htmlspecialchars($item['product_name']); ?></div>
                                <div class="item-price">Rs.<?php echo number_format((float)$item['price'], 2); ?></div>
                                <div class="item-quantity">Quantity: <?php echo (int)$item['quantity']; ?></div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="order-summary">
                        <h4 class="summary-title">Order Summary</h4>
                        <div class="summary-row">
                            <span class="summary-label">Subtotal:</span>
                            <span class="summary-value">Rs.<?php echo number_format((float)$order['total_amount'], 2); ?></span>
                        </div>
                        <div class="summary-row">
                            <span class="summary-label">Shipping:</span>
                            <span class="summary-value">Free</span>
                        </div>

                        <!--  NO WARNING: null-safe -->
                        <div class="summary-row">
                            <span class="summary-label">Payment Method:</span>
                            <span class="summary-value">
                                <?php echo htmlspecialchars($order['payment_method'] ?? 'N/A'); ?>
                            </span>
                        </div>

                        <div class="summary-row summary-total">
                            <span>Total:</span>
                            <span>Rs.<?php echo number_format((float)$order['total_amount'], 2); ?></span>
                        </div>

                        <!--  NO WARNING: null-safe -->
                        <div class="shipping-info">
                            <h4 class="info-title">Shipping Address</h4>
                            <div class="info-content">
                                <?php echo nl2br(htmlspecialchars($order['shipping_address'] ?? 'N/A')); ?>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="order-actions">
                    <a href="#" class="order-btn btn-secondary">View Invoice</a>
                    <?php if (strtolower($order['status']) == 'processing'): ?>
                    <a href="#" class="order-btn btn-secondary">Cancel Order</a>
                    <?php endif; ?>
                    <a href="shop.php" class="order-btn btn-primary">Buy Again</a>
                </div>
            </div>
            <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-bottom">
                <p>© 2025 Velvet Vogue. All Rights Reserved.</p>
            </div>
        </div>
    </footer>
</body>

</html>
<?php
$conn->close();
?>
