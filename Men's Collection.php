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

// Fetch men's categories
$categories = $conn->query("SELECT * FROM categories WHERE name IN ('T-Shirts', 'Shirts', 'Jackets', 'Jeans')");

// Handle filter parameters
$category_filter = isset($_GET['category']) && $_GET['category'] !== 'All' ? $_GET['category'] : null;
$size_filter = isset($_GET['size']) ? $_GET['size'] : null;
$price_filter = isset($_GET['price']) ? $_GET['price'] : null;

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
} else {
    $query .= " LEFT JOIN product_categories pc ON p.id = pc.product_id";
    $category_ids = implode(',', array_column($categories->fetch_all(MYSQLI_ASSOC), 'id'));
    if ($category_ids) {
        $conditions[] = "pc.category_id IN ($category_ids)";
    } else {
        $conditions[] = "1=0"; // No categories available
    }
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
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VELVET VOUGE - Men's Collection</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
    /* =========================
   VELVET VOUGE - MEN'S COLLECTION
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
   HEADER (works with your HTML)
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

    /* NAV */
    nav ul {
        display: flex;
        list-style: none;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
        justify-content: flex-end;
    }

    nav ul li {
        margin-left: 0;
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

    /* icon pills */
    .nav-icon {
        position: relative;
        display: flex;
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

    .icon-badge {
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

    /* =========================
   HERO (mens-header)
   ========================= */
    .mens-header {
        padding: 110px 0;
        margin-bottom: 34px;
        position: relative;
        color: #fff;
        text-align: center;
        background:
            radial-gradient(900px 520px at 10% 20%, rgba(29, 155, 240, 0.35), transparent 55%),
            radial-gradient(900px 520px at 90% 20%, rgba(34, 197, 94, 0.35), transparent 55%),
            url("System Images/Men's Collection/Mens collection header.jpg") no-repeat center/cover;
    }

    .mens-header::before {
        content: '';
        position: absolute;
        inset: 0;
        background: rgba(0, 0, 0, 0.55);
    }

    .mens-header .container {
        position: relative;
        z-index: 1;
    }

    .mens-header h1 {
        font-size: clamp(2.1rem, 4vw, 3rem);
        font-weight: 950;
        margin-bottom: 14px;
        text-shadow: 0 12px 40px rgba(0, 0, 0, 0.35);
    }

    /* Breadcrumb */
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
   FILTERS BAR
   ========================= */
    .filters {
        display: flex;
        flex-wrap: wrap;
        /* FIX: you had flexible-wrap typo */
        gap: 16px;
        margin: 10px 0 26px;
        padding: 18px;
        border-radius: var(--radius-lg);
        border: 1px solid rgba(11, 18, 32, 0.10);
        background: rgba(255, 255, 255, 0.82);
        box-shadow: var(--shadow-sm);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
    }

    .filter-group {
        flex: 1;
        min-width: 220px;
    }

    .filter-title {
        font-weight: 950;
        margin-bottom: 10px;
        color: rgba(11, 18, 32, 0.88);
    }

    .filter-options {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }

    .filter-btn {
        padding: 9px 14px;
        border-radius: 999px;
        cursor: pointer;
        font-weight: 850;
        border: 1px solid rgba(11, 18, 32, 0.12);
        background: rgba(11, 18, 32, 0.03);
        color: rgba(11, 18, 32, 0.82);
        transition: transform var(--transition), background var(--transition), color var(--transition), box-shadow var(--transition), border-color var(--transition);
    }

    .filter-btn:hover {
        transform: translateY(-1px);
        background: rgba(29, 155, 240, 0.10);
        border-color: rgba(29, 155, 240, 0.30);
        box-shadow: 0 10px 24px rgba(29, 155, 240, 0.10);
    }

    .filter-btn.active {
        background: linear-gradient(135deg, var(--blue), var(--green));
        color: #fff;
        border-color: transparent;
        box-shadow: 0 18px 45px rgba(29, 155, 240, 0.16), 0 18px 45px rgba(34, 197, 94, 0.12);
    }

    /* =========================
   PRODUCT GRID + CARD
   ========================= */
    .product-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        gap: 22px;
        margin-bottom: 60px;
    }

    .product-card {
        overflow: hidden;
        border-radius: var(--radius-lg);
        border: 1px solid rgba(11, 18, 32, 0.10);
        background: rgba(255, 255, 255, 0.86);
        box-shadow: var(--shadow-sm);
        transition: transform var(--transition), box-shadow var(--transition);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
    }

    .product-card:hover {
        transform: translateY(-4px);
        box-shadow: var(--shadow-md);
    }

    /* image */
    .product-img {
        width: 100%;
        height: 340px;
        object-fit: cover;
        display: block;
        transition: transform 380ms ease;
    }

    .product-card:hover .product-img {
        transform: scale(1.04);
    }

    .product-info {
        padding: 16px 16px 18px;
    }

    .product-title {
        font-size: 1.05rem;
        font-weight: 950;
        margin-bottom: 8px;
        color: rgba(11, 18, 32, 0.92);
    }

    .product-price {
        margin: 10px 0 10px;
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .price-container {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .original-price {
        text-decoration: line-through;
        color: rgba(11, 18, 32, 0.45);
        font-weight: 850;
        font-size: 0.92rem;
    }

    .discounted-price {
        font-weight: 950;
        font-size: 1.08rem;
        background: linear-gradient(90deg, var(--blue), var(--green));
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
    }

    .regular-price {
        font-weight: 950;
        font-size: 1.06rem;
        color: rgba(11, 18, 32, 0.88);
    }

    .discount-badge {
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 0.78rem;
        font-weight: 950;
        color: #fff;
        background: linear-gradient(135deg, var(--blue), var(--green));
    }

    /* Add to cart button */
    .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        width: 100%;
        padding: 12px 16px;
        margin-top: 10px;
        border: none;
        border-radius: 999px;
        cursor: pointer;
        font-weight: 950;
        text-decoration: none;
        color: #fff;
        background: linear-gradient(135deg, var(--blue), var(--green));
        box-shadow: 0 18px 45px rgba(29, 155, 240, 0.16), 0 18px 45px rgba(34, 197, 94, 0.12);
        transition: transform var(--transition), box-shadow var(--transition), filter var(--transition);
    }

    .btn:hover {
        transform: translateY(-2px);
        filter: brightness(1.02);
        box-shadow: 0 26px 70px rgba(29, 155, 240, 0.20), 0 26px 70px rgba(34, 197, 94, 0.16);
    }

    .btn:active {
        transform: translateY(0);
    }

    /* =========================
   FOOTER (same theme)
   ========================= */
    footer {
        background: rgba(10, 15, 25, 0.96);
        color: #fff;
        padding: 55px 0 22px;
    }

    .footer-container {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 26px;
        margin-bottom: 26px;
    }

    .footer-logo {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 14px;
    }

    .footer-logo img {
        height: 42px;
        border-radius: 12px;
    }

    .footer-logo-text {
        font-family: cursive;
        font-size: 20px;
        font-weight: 950;
    }

    .footer-about p {
        color: rgba(255, 255, 255, 0.68);
        margin-bottom: 16px;
    }

    .social-links {
        display: flex;
        gap: 12px;
    }

    .social-links a {
        width: 38px;
        height: 38px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.10);
        color: #fff;
        text-decoration: none;
        transition: transform var(--transition), background var(--transition);
    }

    .social-links a:hover {
        transform: translateY(-2px);
        background: linear-gradient(135deg, var(--blue), var(--green));
    }

    .footer-title {
        font-size: 1.12rem;
        font-weight: 950;
        margin-bottom: 14px;
        padding-bottom: 10px;
        position: relative;
    }

    .footer-title::after {
        content: '';
        position: absolute;
        left: 0;
        bottom: 0;
        width: 46px;
        height: 3px;
        border-radius: 999px;
        background: linear-gradient(135deg, var(--blue), var(--green));
    }

    .footer-links {
        list-style: none;
    }

    .footer-links li {
        margin-bottom: 10px;
    }

    .footer-links a {
        color: rgba(255, 255, 255, 0.68);
        text-decoration: none;
        font-weight: 750;
        transition: color var(--transition);
    }

    .footer-links a:hover {
        color: #fff;
    }

    .footer-contact p {
        display: flex;
        align-items: center;
        gap: 10px;
        color: rgba(255, 255, 255, 0.70);
        margin-bottom: 12px;
        font-weight: 750;
    }

    .footer-contact i {
        color: rgba(255, 255, 255, 0.90);
    }

    .footer-bottom {
        text-align: center;
        padding-top: 18px;
        border-top: 1px solid rgba(255, 255, 255, 0.14);
        color: rgba(255, 255, 255, 0.62);
        font-size: 0.92rem;
        font-weight: 700;
    }

    /* =========================
   RESPONSIVE
   ========================= */
    @media (max-width: 768px) {
        .header-container {
            flex-direction: column;
            gap: 12px;
        }

        nav ul {
            justify-content: center;
        }

        .mens-header {
            padding: 90px 0;
        }

        .filters {
            flex-direction: column;
        }

        .product-grid {
            grid-template-columns: 1fr 1fr;
        }
    }

    @media (max-width: 480px) {
        .product-grid {
            grid-template-columns: 1fr;
        }

        .product-img {
            height: 320px;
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
                    <li><a href="shop.php">Shop</a></li>
                    <li><a href="categories.php" class="active">Categories</a></li>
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

    <section class="mens-header">
        <div class="container">
            <h1>Men's Collection</h1>
            <ul class="breadcrumb">
                <li><a href="index.php">Home</a></li>
                <li><a href="categories.php">Categories</a></li>
                <li>Men's Collection</li>
            </ul>
        </div>
    </section>

    <section class="container">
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

        <div class="product-grid">
            <?php while ($product = $products->fetch_assoc()): ?>
            <div class="product-card">
                <img src="<?php echo $product['image_path'] ?: 'System Images/placeholder.jpg'; ?>"
                    alt="<?php echo htmlspecialchars($product['name']); ?>" class="product-img">
                <div class="product-info">
                    <h3 class="product-title"><?php echo htmlspecialchars($product['name']); ?></h3>
                    <div class="product-price">
                        <?php if ($product['discount_percentage'] > 0): ?>
                        <div class="price-container">
                            <span class="original-price">Rs.
                                <?php echo number_format($product['price'] / (1 - $product['discount_percentage'] / 100), 2); ?></span>
                            <span class="discounted-price">Rs. <?php echo number_format($product['price'], 2); ?></span>
                            <span class="discount-badge"><?php echo $product['discount_percentage']; ?>% OFF</span>
                        </div>
                        <?php else: ?>
                        <span class="regular-price">Rs. <?php echo number_format($product['price'], 2); ?></span>
                        <?php endif; ?>
                    </div>
                    <?php if (isset($_SESSION['user_id'])): ?>
                    <form method="POST" action="Men's Collection.php">
                        <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                        <input type="hidden" name="action" value="add">
                        <input type="hidden" name="quantity" value="1">
                        <button type="submit" class="btn">Add to Cart</button>
                    </form>
                    <?php else: ?>
                    <a href="Account.php?redirect=Men's Collection.php&product_id=<?php echo $product['id']; ?>&quantity=1"
                        class="btn">Add to Cart</a>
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
                    <p>Redefining fashion with timeless elegance and contemporary style since 2025. We're committed to
                        quality craftsmanship and sustainable practices.</p>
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
                    <p><i class="fas fa-map-marker-alt"></i> No. 56, Galle Road, Colombo 03, Sri Lanka</p>
                    <p><i class="fas fa-phone-alt"></i> +94 71 123 4567</p>
                    <p><i class="fas fa-envelope"></i> info@velvetvogue.com</p>
                    <p><i class="fas fa-clock"></i> Mon-Fri: 9am-6pm (IST)</p>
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
            if (filterValue === 'All' && filterType === 'category') {
                urlParams.delete('category');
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