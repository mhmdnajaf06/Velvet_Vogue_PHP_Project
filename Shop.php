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

// Handle filter parameters
$category_filter = isset($_GET['category']) && $_GET['category'] !== 'All' ? $_GET['category'] : null;
$size_filter = isset($_GET['size']) && $_GET['size'] !== 'All' ? $_GET['size'] : null;
$price_filter = isset($_GET['price']) && $_GET['price'] !== 'All' ? $_GET['price'] : null;

// Build product query with filters
$query = "SELECT DISTINCT p.* FROM products p";
$conditions = [];
$params = [];
$types = '';

if ($category_filter) {
    $query .= " LEFT JOIN product_categories pc ON p.id = pc.product_id";
    $query .= " LEFT JOIN categories c ON pc.category_id = c.id";
    $conditions[] = "c.name = ?";
    $params[] = $category_filter;
    $types .= 's';
}

if ($size_filter) {
    $conditions[] = "p.size = ?";
    $params[] = $size_filter;
    $types .= 's';
}

if ($price_filter) {
    switch ($price_filter) {
        case '0-6999':
            $conditions[] = "p.price BETWEEN 0 AND 6999";
            break;
        case '7000-14999':
            $conditions[] = "p.price BETWEEN 7000 AND 14999";
            break;
        case '15000-24999':
            $conditions[] = "p.price BETWEEN 15000 AND 24999";
            break;
        case '25000+':
            $conditions[] = "p.price >= 25000";
            break;
    }
}

if (!empty($conditions)) {
    $query .= " WHERE " . implode(" AND ", $conditions);
}

$stmt = $conn->prepare($query);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$products = $stmt->get_result();

// Fetch all categories for filter
$categories = $conn->query("SELECT * FROM categories");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VELVET VOUGE - Shop</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
    /* =========================
   VELVET VOUGE - SHOP PAGE
   Premium White + Blue Green Theme
   FULL CSS REPLACEMENT (HTML unchanged)
   ========================= */

    /* ---------- ROOT ---------- */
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

    /* ---------- RESET ---------- */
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

    a {
        color: inherit;
        text-decoration: none;
    }

    .container {
        width: 92%;
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 16px;
    }

    /* ================= HEADER ================= */
    header {
        background: rgba(255, 255, 255, 0.85);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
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
        gap: 16px;
    }

    .logo {
        display: flex;
        align-items: center;
        gap: 12px;
        user-select: none;
    }

    .logo img {
        height: 48px;
        width: 48px;
        object-fit: cover;
        border-radius: 14px;
        box-shadow: var(--shadow-sm);
        border: 1px solid rgba(11, 18, 32, 0.08);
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

    /* NAV */
    nav ul {
        list-style: none;
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    nav ul li a {
        padding: 10px 14px;
        border-radius: 999px;
        font-weight: 600;
        color: var(--text);
        border: 1px solid transparent;
        transition: transform var(--transition), background-color var(--transition), border-color var(--transition), box-shadow var(--transition);
    }

    nav ul li a:hover {
        background: rgba(29, 155, 240, 0.10);
        border-color: rgba(29, 155, 240, 0.14);
        transform: translateY(-1px);
    }

    nav ul li a.active {
        background: linear-gradient(135deg, var(--blue), var(--green));
        color: #fff;
        box-shadow: 0 18px 45px rgba(29, 155, 240, 0.16), 0 18px 45px rgba(34, 197, 94, 0.12);
    }

    /* ICONS */
    .nav-icon {
        position: relative;
        width: 44px;
        height: 44px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.95);
        border: 1px solid var(--border);
        box-shadow: var(--shadow-sm);
        transition: transform var(--transition), box-shadow var(--transition), border-color var(--transition);
    }

    .nav-icon:hover {
        transform: translateY(-2px);
        box-shadow: var(--shadow-md);
        border-color: rgba(29, 155, 240, 0.18);
    }

    .nav-icon i {
        color: rgba(11, 18, 32, 0.78);
        transition: color var(--transition);
    }

    .nav-icon:hover i {
        color: var(--green);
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
        font-weight: 800;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 2px solid #fff;
    }

    /* ================= SHOP HEADER ================= */
    .shop-header {
        background-image: url('uploads/shop.jpg');
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        padding: 110px 0;
        text-align: center;
        margin-bottom: 34px;
        position: relative;
        color: white;
        border-bottom: 1px solid rgba(0, 0, 0, 0.06);
        overflow: hidden;
    }

    .shop-header::before {
        content: '';
        position: absolute;
        inset: 0;
        background:
            linear-gradient(180deg, rgba(0, 0, 0, 0.62), rgba(0, 0, 0, 0.32) 45%, rgba(0, 0, 0, 0.68)),
            radial-gradient(900px 420px at 50% 30%, rgba(29, 155, 240, 0.22), transparent 55%),
            radial-gradient(900px 420px at 60% 70%, rgba(34, 197, 94, 0.18), transparent 60%);
    }

    .shop-header .container {
        position: relative;
        z-index: 1;
    }

    .shop-header h1 {
        font-size: clamp(2rem, 4vw, 3rem);
        margin-bottom: 14px;
        text-shadow: 0 18px 45px rgba(0, 0, 0, 0.55);
    }

    .breadcrumb {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 10px;
        list-style: none;
        flex-wrap: wrap;
    }

    .breadcrumb li {
        color: rgba(255, 255, 255, 0.90);
        font-weight: 500;
    }

    .breadcrumb li a {
        color: rgba(255, 255, 255, 0.88);
        text-decoration: none;
        border-bottom: 1px solid transparent;
        transition: border-color var(--transition), color var(--transition);
    }

    .breadcrumb li a:hover {
        color: #fff;
        border-color: rgba(255, 255, 255, 0.55);
    }

    .breadcrumb li:after {
        content: '/';
        margin-left: 10px;
        color: rgba(255, 255, 255, 0.70);
    }

    .breadcrumb li:last-child:after {
        content: '';
        margin-left: 0;
    }

    /* ================= FILTERS ================= */
    .filters {
        display: flex;
        flex-wrap: wrap;
        gap: 18px;
        margin-bottom: 28px;
        padding: 18px;
        background: rgba(255, 255, 255, 0.78);
        border: 1px solid var(--border);
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow-sm);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
    }

    .filter-group {
        flex: 1;
        min-width: 220px;
    }

    .filter-title {
        font-weight: 800;
        margin-bottom: 10px;
        color: rgba(11, 18, 32, 0.90);
    }

    .filter-options {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }

    .filter-btn {
        padding: 9px 14px;
        background: rgba(255, 255, 255, 0.95);
        border: 1px solid rgba(11, 18, 32, 0.10);
        border-radius: 999px;
        cursor: pointer;
        font-weight: 700;
        color: rgba(11, 18, 32, 0.80);
        transition: transform var(--transition), box-shadow var(--transition), background-color var(--transition), border-color var(--transition), color var(--transition);
    }

    .filter-btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 12px 28px rgba(0, 0, 0, 0.10);
        border-color: rgba(29, 155, 240, 0.18);
    }

    .filter-btn.active {
        background: linear-gradient(135deg, var(--blue), var(--green));
        color: #fff;
        border-color: rgba(255, 255, 255, 0.16);
        box-shadow: 0 18px 45px rgba(29, 155, 240, 0.16), 0 18px 45px rgba(34, 197, 94, 0.12);
    }

    /* ================= PRODUCTS ================= */
    .products {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        gap: 28px;
        margin-bottom: 56px;
    }

    .product-card {
        background: #fff;
        border-radius: var(--radius-lg);
        overflow: hidden;
        box-shadow: var(--shadow-sm);
        border: 1px solid rgba(11, 18, 32, 0.08);
        transition: transform var(--transition), box-shadow var(--transition), border-color var(--transition);
        position: relative;
    }

    .product-card::before {
        content: '';
        position: absolute;
        inset: 0;
        background:
            radial-gradient(700px 260px at 30% -10%, rgba(29, 155, 240, 0.10), transparent 55%),
            radial-gradient(700px 260px at 90% 10%, rgba(34, 197, 94, 0.10), transparent 58%);
        opacity: 0.9;
        pointer-events: none;
    }

    .product-card:hover {
        transform: translateY(-7px);
        box-shadow: var(--shadow-md);
        border-color: rgba(29, 155, 240, 0.18);
    }

    .product-img {
        width: 100%;
        height: 350px;
        object-fit: cover;
        display: block;
        transform: scale(1.02);
        transition: transform 420ms ease, filter 420ms ease;
        filter: saturate(1.02) contrast(1.05);
    }

    .product-card:hover .product-img {
        transform: scale(1.06);
        filter: saturate(1.08) contrast(1.10);
    }

    .product-info {
        padding: 18px;
        text-align: center;
        position: relative;
        z-index: 1;
    }

    .product-title {
        font-size: 1.05rem;
        font-weight: 900;
        margin-bottom: 10px;
        color: rgba(11, 18, 32, 0.92);
    }

    .price-container {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 10px;
        margin-bottom: 14px;
        flex-wrap: wrap;
    }

    .original-price {
        font-weight: 600;
        color: rgba(11, 18, 32, 0.45);
        text-decoration: line-through;
    }

    .offer-price {
        font-weight: 900;
        background: linear-gradient(90deg, var(--blue), var(--green));
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
    }

    .regular-price {
        font-weight: 900;
        color: rgba(11, 18, 32, 0.86);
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
        font-weight: 900;
        z-index: 2;
        box-shadow: 0 18px 45px rgba(29, 155, 240, 0.16), 0 18px 45px rgba(34, 197, 94, 0.12);
    }

    /* ADD TO CART */
    .add-to-cart {
        width: 100%;
        padding: 12px 16px;
        border: none;
        border-radius: 999px;
        font-weight: 900;
        color: #fff;
        background: linear-gradient(135deg, var(--blue), var(--green));
        cursor: pointer;
        box-shadow: 0 20px 55px rgba(29, 155, 240, 0.14), 0 20px 55px rgba(34, 197, 94, 0.12);
        transition: transform var(--transition), box-shadow var(--transition), filter var(--transition);
        position: relative;
        overflow: hidden;
    }

    .add-to-cart::after {
        content: '';
        position: absolute;
        top: -60%;
        left: -40%;
        width: 70%;
        height: 220%;
        background: linear-gradient(120deg, transparent, rgba(255, 255, 255, 0.22), transparent);
        transform: rotate(25deg);
        transition: left 650ms ease;
    }

    .add-to-cart:hover {
        transform: translateY(-2px);
        box-shadow: 0 32px 85px rgba(29, 155, 240, 0.18), 0 32px 85px rgba(34, 197, 94, 0.14);
        filter: brightness(1.02);
    }

    .add-to-cart:hover::after {
        left: 120%;
    }

    /* ================= FOOTER ================= */
    footer {
        background: #0b1220;
        color: #fff;
        padding: 50px 0 20px;
        margin-top: 50px;
    }

    .footer-container {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 30px;
        margin-bottom: 30px;
    }

    .footer-logo {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 18px;
    }

    .footer-logo img {
        height: 42px;
        width: 42px;
        border-radius: 14px;
        object-fit: cover;
        box-shadow: 0 18px 45px rgba(0, 0, 0, 0.45);
    }

    .footer-logo-text {
        font-family: cursive;
        font-size: 20px;
        font-weight: 900;
        background: linear-gradient(90deg, var(--blue), var(--green));
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
    }

    .footer-about p {
        color: rgba(255, 255, 255, 0.72);
        margin-bottom: 18px;
    }

    .social-links {
        display: flex;
        gap: 12px;
    }

    .social-links a {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 38px;
        height: 38px;
        background: rgba(255, 255, 255, 0.08);
        color: #fff;
        border-radius: 999px;
        text-decoration: none;
        border: 1px solid rgba(255, 255, 255, 0.10);
        transition: transform var(--transition), background-color var(--transition), border-color var(--transition);
    }

    .social-links a:hover {
        transform: translateY(-2px);
        border-color: rgba(29, 155, 240, 0.22);
        background: rgba(255, 255, 255, 0.10);
    }

    .footer-title {
        font-size: 1.15rem;
        font-weight: 900;
        margin-bottom: 16px;
        color: rgba(255, 255, 255, 0.92);
        position: relative;
        padding-bottom: 10px;
    }

    .footer-title::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 56px;
        height: 3px;
        border-radius: 999px;
        background: linear-gradient(90deg, var(--blue), var(--green), transparent);
    }

    .footer-links {
        list-style: none;
    }

    .footer-links li {
        margin-bottom: 10px;
    }

    .footer-links a {
        color: rgba(255, 255, 255, 0.72);
        transition: color var(--transition);
    }

    .footer-links a:hover {
        color: rgba(255, 255, 255, 0.95);
    }

    .footer-contact p {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        color: rgba(255, 255, 255, 0.72);
        margin-bottom: 12px;
    }

    .footer-contact i {
        margin-top: 3px;
        background: linear-gradient(180deg, var(--blue), var(--green));
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
    }

    .footer-bottom {
        text-align: center;
        padding-top: 20px;
        border-top: 1px solid rgba(255, 255, 255, 0.10);
        color: rgba(255, 255, 255, 0.62);
        font-size: 0.92rem;
    }

    /* ================= RESPONSIVE ================= */
    @media (max-width: 768px) {
        .header-container {
            flex-direction: column;
            padding: 14px 0;
        }

        nav ul {
            margin-top: 10px;
            justify-content: center;
        }

        .shop-header {
            padding: 86px 0;
        }

        .filters {
            flex-direction: column;
        }

        .products {
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }

        .product-img {
            height: 320px;
        }
    }

    @media (max-width: 480px) {
        .products {
            grid-template-columns: 1fr;
        }

        .nav-icon {
            width: 42px;
            height: 42px;
        }
    }
    </style>
</head>

<body>
    <header>
        <div class="container header-container">
            <div class="logo">
                <img src="uploads/velvetvoguelogo.png" alt="Velvet Vogue Logo">
                <span class="logo-text">VELVET VOGUE</span>
            </div>
            <nav>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="shop.php" class="active">Shop</a></li>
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

    <section class="shop-header">
        <div class="container">
            <h1>Our Collection</h1>
            <ul class="breadcrumb">
                <li><a href="index.php">Home</a></li>
                <li>Shop</li>
            </ul>
        </div>
    </section>

    <section class-ja class="container">
        <div class="filters">
            <div class="filter-group">
                <div class="filter-title">Categories</div>
                <div class="filter-options">
                    <button class="filter-btn <?php echo !$category_filter ? 'active' : ''; ?>" data-filter="category"
                        data-value="All">All</button>
                    <?php
                    $categories->data_seek(0);
                    while ($category = $categories->fetch_assoc()) {
                        $active = ($category_filter === $category['name']) ? 'active' : '';
                        echo "<button class='filter-btn $active' data-filter='category' data-value='{$category['name']}'>{$category['name']}</button>";
                    }
                    ?>
                </div>
            </div>
            <div class="filter-group">
                <div class="filter-title">Size</div>
                <div class="filter-options">
                    <button class="filter-btn <?php echo !$size_filter ? 'active' : ''; ?>" data-filter="size"
                        data-value="All">All</button>
                    <?php
                    $sizes = ['S', 'M', 'L', 'XL'];
                    foreach ($sizes as $size) {
                        $active = ($size_filter === $size) ? 'active' : '';
                        echo "<button class='filter-btn $active' data-filter='size' data-value='$size'>$size</button>";
                    }
                    ?>
                </div>
            </div>
            <div class="filter-group">
                <div class="filter-title">Price Range</div>
                <div class="filter-options">
                    <?php
                    $price_ranges = [
                        '0-6999' => 'Rs. 0 - Rs. 6,999',
                        '7000-14999' => 'Rs. 7,000 - Rs. 14,999',
                        '15000-24999' => 'Rs. 15,000 - Rs. 24,999',
                        '25000+' => 'Rs. 25,000 +'
                    ];
                    foreach ($price_ranges as $key => $label) {
                        $active = ($price_filter === $key) ? 'active' : '';
                        echo "<button class='filter-btn $active' data-filter='price' data-value='$key'>$label</button>";
                    }
                    ?>
                </div>
            </div>
        </div>

        <div class="products">
            <?php while ($product = $products->fetch_assoc()): ?>
            <div class="product-card">
                <?php if ($product['discount_percentage'] > 0): ?>
                <span class="discount-badge"><?php echo $product['discount_percentage']; ?>% OFF</span>
                <?php endif; ?>
                <img src="<?php echo $product['image_path'] ?: 'System Images/placeholder.jpg'; ?>"
                    alt="<?php echo htmlspecialchars($product['name']); ?>" class="product-img">
                <div class="product-info">
                    <h3 class="product-title"><?php echo htmlspecialchars($product['name']); ?></h3>
                    <div class="price-container">
                        <?php if ($product['discount_percentage'] > 0): ?>
                        <span class="original-price">Rs.
                            <?php echo number_format($product['price'] / (1 - $product['discount_percentage'] / 100), 2); ?></span>
                        <span class="offer-price">Rs. <?php echo number_format($product['price'], 2); ?></span>
                        <?php else: ?>
                        <span class="regular-price">Rs. <?php echo number_format($product['price'], 2); ?></span>
                        <?php endif; ?>
                    </div>
                    <?php if (isset($_SESSION['user_id'])): ?>
                    <form method="POST" action="Shop.php">
                        <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                        <input type="hidden" name="action" value="add">
                        <input type="hidden" name="quantity" value="1">
                        <button type="submit" class="add-to-cart">Add to Cart</button>
                    </form>
                    <?php else: ?>
                    <a href="Account.php?redirect=Shop.php&product_id=<?php echo $product['id']; ?>&quantity=1"
                        class="add-to-cart">Add to Cart</a>
                    <?php endif; ?>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-container">
                <div class="footer-about">
                    <div class="footer-logo">
                        <img src="uploads/velvetvoguelogo.png" alt="Velvet Vogue Logo">
                        <span class="footer-logo-text">VELVET VOGUE</span>
                    </div>
                    <p>Crafting refined fashion that blends timeless sophistication with modern design since 2025. We focus on exceptional quality and responsible, sustainable craftsmanship.</p>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-pinterest-p"></i></a>
                    </div>
                </div>
                <div>
                    <h3 class="footer-title">Quick Links</h3>
                    <ul class="footer-links">
                        <li><a href="index.php">Home</a></li>
                        <li><a href="shop.php">Shop</a></li>
                        <li><a href="about.php">About Us</a></li>
                        <li><a href="blog.php">Blog</a></li>
                        <li><a href="contact.php">Contact</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="footer-title">Customer Service</h3>
                    <ul class="footer-links">
                        <li><a href="faq.php">FAQs</a></li>
                        <li><a href="shipping-policy.php">Shipping Policy</a></li>
                        <li><a href="return-policy.php">Return Policy</a></li>
                        <li><a href="privacy-policy.php">Privacy Policy</a></li>
                        <li><a href="terms-conditions.php">Terms & Conditions</a></li>
                    </ul>
                </div>
                <div class="footer-contact">
                    <h3 class="footer-title">Contact Us</h3>
                    <p><i class="fas fa-map-marker-alt"></i> No. 445, Hospital Road, Sainthamaruthu 08, Sri Lanka</p>
                    <p><i class="fas fa-phone-alt"></i> +94 76 57 84 633</p>
                    <p><i class="fas fa-envelope"></i> info@velvetvogue.com</p>
                    <p><i class="fas fa-clock"></i> Mon-Fri: 9am-10pm (IST)</p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>© 2025 Velvet Vogue. All Rights Reserved.</p>
            </div>
        </div>
    </footer>

    <script>
    document.querySelectorAll('.filter-btn').forEach(button => {
        button.addEventListener('click', () => {
            const filterType = button.getAttribute('data-filter');
            const filterValue = button.getAttribute('data-value');

            // Get current URL parameters
            const urlParams = new URLSearchParams(window.location.search);

            // Update or remove parameter
            if (filterValue === 'All') {
                urlParams.delete(filterType);
            } else {
                urlParams.set(filterType, filterValue);
            }

            // Remove parameter if it's the active button (to toggle off)
            if (button.classList.contains('active')) {
                urlParams.delete(filterType);
            }

            // Update URL and reload
            window.location.search = urlParams.toString();
        });
    });
    </script>
</body>

</html>

<?php
$conn->close();
?>