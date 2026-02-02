<?php
session_start();
$conn = new mysqli("localhost", "root", "", "velvet_vouge_admin");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

/*  CART BADGE COUNT (quantity total) */
$cartCount = 0;
if (!empty($_SESSION['cart']) && is_array($_SESSION['cart'])) {
    $cartCount = array_sum($_SESSION['cart']);
}

/*  USER ICON LINK FIX (already login -> profile, else -> account) */
$userLink = (isset($_SESSION['user_id']) && !empty($_SESSION['user_id']))
    ? "profile.php"
    : "account.php";

// Initialize cart in session if not exists
if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Handle cart updates
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'add' && isset($_POST['product_id'])) {
        $product_id = (int)$_POST['product_id'];
        $quantity = isset($_POST['quantity']) ? max(1, (int)$_POST['quantity']) : 1;
        if (isset($_SESSION['cart'][$product_id])) {
            $_SESSION['cart'][$product_id] += $quantity;
        } else {
            $_SESSION['cart'][$product_id] = $quantity;
        }
    } elseif ($_POST['action'] === 'update' && isset($_POST['quantity'])) {
        foreach ($_POST['quantity'] as $product_id => $quantity) {
            $quantity = max(1, (int)$quantity);
            $_SESSION['cart'][(int)$product_id] = $quantity;
        }
    } elseif ($_POST['action'] === 'remove' && isset($_POST['product_id'])) {
        unset($_SESSION['cart'][(int)$_POST['product_id']]);
    }

    /*  refresh cart badge after update/remove/add */
    $cartCount = 0;
    if (!empty($_SESSION['cart']) && is_array($_SESSION['cart'])) {
        $cartCount = array_sum($_SESSION['cart']);
    }
}

// Fetch cart items from session
$cart_items = [];
$total = 0;
if (!empty($_SESSION['cart'])) {
    $product_ids = array_keys($_SESSION['cart']);
    $in_clause = implode(',', array_map('intval', $product_ids));
    $result = $conn->query("SELECT * FROM products WHERE id IN ($in_clause)");
    while ($product = $result->fetch_assoc()) {
        $quantity = $_SESSION['cart'][$product['id']];
        $price = $product['discount_percentage'] > 0 ? $product['price'] : $product['price'];
        $subtotal = $price * $quantity;
        $cart_items[] = [
            'id' => $product['id'],
            'name' => $product['name'],
            'price' => $price,
            'image_path' => $product['image_path'],
            'quantity' => $quantity,
            'subtotal' => $subtotal
        ];
        $total += $subtotal;
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VELVET VOUGE - Shopping Cart</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
    /* =========================
   VELVET VOUGE - CART PAGE
   Premium White + Blue Green Theme
   FULL CSS REPLACEMENT (HTML unchanged)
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
        --radius-lg: 24px;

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
        display: flex;
        list-style: none;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    nav ul li {
        margin-left: 0;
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

    /* CART ICON + COUNT */
    .cart-icon {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 44px;
        height: 44px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.95);
        border: 1px solid var(--border);
        box-shadow: var(--shadow-sm);
        transition: transform var(--transition), box-shadow var(--transition), border-color var(--transition);
    }

    .cart-icon:hover {
        transform: translateY(-2px);
        box-shadow: var(--shadow-md);
        border-color: rgba(29, 155, 240, 0.18);
    }

    .cart-icon i {
        color: rgba(11, 18, 32, 0.78);
    }

    .cart-count {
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

    /* USER ICON */
    .nav-icon {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 44px;
        height: 44px;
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
    }

    .nav-icon:hover i {
        color: var(--green);
    }

    /* ================= CART HEADER ================= */
    .cart-header {
        background-image: url('uploads/cart.jpg');
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        padding: 110px 0;
        text-align: center;
        margin-bottom: 34px;
        position: relative;
        color: #fff;
        border-bottom: 1px solid rgba(0, 0, 0, 0.06);
        overflow: hidden;
    }

    .cart-header::before {
        content: '';
        position: absolute;
        inset: 0;
        background:
            linear-gradient(180deg, rgba(0, 0, 0, 0.62), rgba(0, 0, 0, 0.32) 45%, rgba(0, 0, 0, 0.68)),
            radial-gradient(900px 420px at 50% 30%, rgba(29, 155, 240, 0.22), transparent 55%),
            radial-gradient(900px 420px at 60% 70%, rgba(34, 197, 94, 0.18), transparent 60%);
    }

    .cart-header .container {
        position: relative;
        z-index: 1;
    }

    .cart-header h1 {
        font-size: clamp(2rem, 4vw, 3rem);
        margin-bottom: 14px;
        text-shadow: 0 18px 45px rgba(0, 0, 0, 0.55);
    }

    /* Breadcrumb */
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

    /* ================= CART LAYOUT ================= */
    .cart-container {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 22px;
        margin-bottom: 60px;
    }

    /* MAIN CARD */
    .cart-items,
    .cart-summary {
        background: rgba(255, 255, 255, 0.82);
        border: 1px solid var(--border);
        border-radius: var(--radius-lg);
        padding: 18px;
        box-shadow: var(--shadow-sm);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
    }

    /* ================= TABLE ================= */
    .cart-table {
        width: 100%;
        border-collapse: collapse;
        overflow: hidden;
        border-radius: var(--radius-md);
    }

    .cart-table thead th {
        text-align: left;
        padding: 14px 12px;
        font-weight: 900;
        color: rgba(11, 18, 32, 0.85);
        border-bottom: 1px solid rgba(11, 18, 32, 0.10);
        background:
            linear-gradient(135deg, rgba(29, 155, 240, 0.10), rgba(34, 197, 94, 0.08));
    }

    .cart-table td {
        padding: 14px 12px;
        border-bottom: 1px solid rgba(11, 18, 32, 0.08);
        vertical-align: middle;
        color: rgba(11, 18, 32, 0.82);
        font-weight: 600;
    }

    .cart-table tbody tr {
        transition: background-color var(--transition), transform var(--transition);
    }

    .cart-table tbody tr:hover {
        background: rgba(29, 155, 240, 0.05);
    }

    /* Product info */
    .product-info {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .product-img {
        width: 86px;
        height: 120px;
        border-radius: 16px;
        overflow: hidden;
        border: 1px solid rgba(11, 18, 32, 0.10);
        box-shadow: var(--shadow-sm);
        background: #fff;
    }

    .product-img img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 320ms ease;
    }

    .cart-table tbody tr:hover .product-img img {
        transform: scale(1.03);
    }

    .product-details h3 {
        margin: 0 0 6px;
        font-size: 1rem;
        font-weight: 900;
        color: rgba(11, 18, 32, 0.92);
    }

    .product-details p {
        margin: 0;
        color: rgba(11, 18, 32, 0.60);
        font-size: 0.9rem;
        font-weight: 600;
    }

    /* ================= QUANTITY ================= */
    .quantity-control {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .quantity-btn {
        width: 36px;
        height: 36px;
        border-radius: 12px;
        border: 1px solid rgba(11, 18, 32, 0.10);
        background: rgba(11, 18, 32, 0.04);
        cursor: pointer;
        font-weight: 900;
        color: rgba(11, 18, 32, 0.82);
        transition: transform var(--transition), background-color var(--transition), border-color var(--transition), box-shadow var(--transition);
    }

    .quantity-btn:hover {
        transform: translateY(-2px);
        background: rgba(29, 155, 240, 0.10);
        border-color: rgba(29, 155, 240, 0.20);
        box-shadow: var(--shadow-sm);
    }

    .quantity-input {
        width: 64px;
        height: 36px;
        text-align: center;
        border-radius: 12px;
        border: 1px solid rgba(11, 18, 32, 0.14);
        background: rgba(255, 255, 255, 0.95);
        outline: none;
        font-family: 'Poppins', sans-serif;
        font-weight: 800;
        color: rgba(11, 18, 32, 0.85);
    }

    .quantity-input:focus {
        border-color: rgba(29, 155, 240, 0.45);
        box-shadow: 0 0 0 6px rgba(29, 155, 240, 0.12);
    }

    /* Remove */
    .remove-btn {
        width: 40px;
        height: 40px;
        border-radius: 999px;
        border: 1px solid rgba(11, 18, 32, 0.10);
        background: rgba(255, 255, 255, 0.9);
        cursor: pointer;
        transition: transform var(--transition), border-color var(--transition), box-shadow var(--transition);
    }

    .remove-btn i {
        background: linear-gradient(180deg, var(--blue), var(--green));
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
        font-size: 1.05rem;
    }

    .remove-btn:hover {
        transform: translateY(-2px);
        border-color: rgba(29, 155, 240, 0.20);
        box-shadow: var(--shadow-sm);
    }

    /* ================= ACTIONS ================= */
    .cart-actions {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        margin-top: 18px;
        flex-wrap: wrap;
    }

    /* Secondary button */
    .continue-shopping {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 12px 18px;
        border-radius: 999px;
        border: 1px solid rgba(11, 18, 32, 0.12);
        background: rgba(11, 18, 32, 0.04);
        color: rgba(11, 18, 32, 0.86);
        font-weight: 900;
        transition: transform var(--transition), background-color var(--transition), border-color var(--transition), box-shadow var(--transition);
    }

    .continue-shopping:hover {
        transform: translateY(-2px);
        background: rgba(29, 155, 240, 0.10);
        border-color: rgba(29, 155, 240, 0.18);
        box-shadow: var(--shadow-sm);
    }

    /* Primary button */
    .update-cart {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 12px 18px;
        border-radius: 999px;
        font-weight: 900;
        color: #fff;
        border: none;
        cursor: pointer;
        background: linear-gradient(135deg, var(--blue), var(--green));
        box-shadow: 0 18px 45px rgba(29, 155, 240, 0.16), 0 18px 45px rgba(34, 197, 94, 0.12);
        transition: transform var(--transition), box-shadow var(--transition), filter var(--transition);
    }

    .update-cart:hover {
        transform: translateY(-2px);
        box-shadow: 0 28px 75px rgba(29, 155, 240, 0.18), 0 28px 75px rgba(34, 197, 94, 0.14);
        filter: brightness(1.02);
    }

    /* ================= SUMMARY ================= */
    .summary-title {
        font-size: 1.35rem;
        font-weight: 900;
        margin-bottom: 14px;
        padding-bottom: 12px;
        border-bottom: 1px solid rgba(11, 18, 32, 0.10);
        background: linear-gradient(90deg, var(--blue), var(--green));
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
    }

    .summary-table {
        width: 100%;
        margin-bottom: 18px;
        border-collapse: collapse;
    }

    .summary-table td {
        padding: 10px 0;
        font-weight: 800;
        color: rgba(11, 18, 32, 0.78);
    }

    .summary-table td:last-child {
        text-align: right;
        color: rgba(11, 18, 32, 0.90);
    }

    .total-row td {
        padding-top: 12px;
        border-top: 1px solid rgba(11, 18, 32, 0.10);
        font-size: 1.08rem;
        font-weight: 900;
    }

    /* Checkout */
    .checkout-btn {
        display: block;
        width: 100%;
        padding: 12px 16px;
        border-radius: 999px;
        font-weight: 900;
        color: #fff;
        text-align: center;
        border: none;
        cursor: pointer;
        background: linear-gradient(135deg, var(--blue), var(--green));
        box-shadow: 0 18px 45px rgba(29, 155, 240, 0.16), 0 18px 45px rgba(34, 197, 94, 0.12);
        transition: transform var(--transition), box-shadow var(--transition), filter var(--transition);
    }

    .checkout-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 28px 75px rgba(29, 155, 240, 0.18), 0 28px 75px rgba(34, 197, 94, 0.14);
        filter: brightness(1.02);
    }

    /* Payment icons */
    .payment-methods {
        margin-top: 16px;
        display: flex;
        justify-content: space-between;
        gap: 10px;
        flex-wrap: wrap;
    }

    .payment-methods img {
        height: 30px;
        width: auto;
        filter: drop-shadow(0 10px 20px rgba(0, 0, 0, 0.12));
        opacity: 0.95;
    }

    /* ================= EMPTY CART ================= */
    .empty-cart {
        text-align: center;
        padding: 56px 0;
    }

    .empty-cart-icon {
        font-size: 4.2rem;
        margin-bottom: 14px;
        background: linear-gradient(135deg, var(--blue), var(--green));
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
    }

    .empty-cart h2 {
        margin-bottom: 10px;
        font-size: 1.9rem;
        font-weight: 900;
    }

    .empty-cart p {
        margin-bottom: 22px;
        color: rgba(11, 18, 32, 0.65);
        font-weight: 700;
    }

    .shop-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 12px 22px;
        border-radius: 999px;
        font-weight: 900;
        color: #fff;
        background: linear-gradient(135deg, var(--blue), var(--green));
        box-shadow: 0 18px 45px rgba(29, 155, 240, 0.16), 0 18px 45px rgba(34, 197, 94, 0.12);
        transition: transform var(--transition), box-shadow var(--transition), filter var(--transition);
    }

    .shop-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 28px 75px rgba(29, 155, 240, 0.18), 0 28px 75px rgba(34, 197, 94, 0.14);
        filter: brightness(1.02);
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
        flex-wrap: wrap;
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
    @media (max-width: 980px) {
        .cart-container {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 768px) {
        .header-container {
            flex-direction: column;
            padding: 14px 0;
        }

        nav ul {
            margin-top: 10px;
            justify-content: center;
        }

        .cart-header {
            padding: 86px 0;
        }

        .product-info {
            flex-direction: column;
            align-items: flex-start;
        }

        .product-img {
            width: 100px;
            height: 140px;
        }

        .cart-actions {
            flex-direction: column;
        }

        .continue-shopping,
        .update-cart {
            width: 100%;
            text-align: center;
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
                        <a href="cart.php" class="cart-icon active">
                            <i class="fas fa-shopping-cart"></i>
                            <!--  FIXED: quantity total -->
                            <span class="cart-count"><?php echo $cartCount; ?></span>
                        </a>
                    </li>
                    <li>
                        <!--  FIXED: login இருந்தா profile.php -->
                        <a href="<?php echo $userLink; ?>" class="nav-icon">
                            <i class="fas fa-user"></i>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Cart Header -->
    <section class="cart-header">
        <div class="container">
            <h1>Your Shopping Cart</h1>
            <ul class="breadcrumb">
                <li><a href="index.php">Home</a></li>
                <li>Cart</li>
            </ul>
        </div>
    </section>

    <!-- Cart Content -->
    <section class="container">
        <?php if (empty($cart_items)): ?>
        <div class="empty-cart">
            <div class="empty-cart-icon">
                <i class="fas fa-shopping-cart"></i>
            </div>
            <h2>Your cart is empty</h2>
            <p>Looks like you haven't added any items to your cart yet</p>
            <a href="shop.php" class="shop-btn">Shop Now</a>
        </div>
        <?php else: ?>
        <div class="cart-container">
            <div class="cart-items">
                <form method="POST" action="" id="cart-form">
                    <input type="hidden" name="action" value="update">
                    <table class="cart-table">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th>Subtotal</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($cart_items as $item): ?>
                            <tr>
                                <td>
                                    <div class="product-info">
                                        <div class="product-img">
                                            <img src="<?php echo $item['image_path'] ?: 'System Images/placeholder.jpg'; ?>"
                                                alt="<?php echo htmlspecialchars($item['name']); ?>">
                                        </div>
                                        <div class="product-details">
                                            <h3><?php echo htmlspecialchars($item['name']); ?></h3>
                                            <p>Size: Small, Color: Default</p>
                                        </div>
                                    </div>
                                </td>
                                <td>$<?php echo number_format($item['price'], 2); ?></td>
                                <td>
                                    <div class="quantity-control">
                                        <button type="button" class="quantity-btn"
                                            onclick="updateQuantity(<?php echo $item['id']; ?>, -1)">-</button>
                                        <input type="number" name="quantity[<?php echo $item['id']; ?>]"
                                            value="<?php echo $item['quantity']; ?>" min="1" class="quantity-input"
                                            onchange="submitCartForm()">
                                        <button type="button" class="quantity-btn"
                                            onclick="updateQuantity(<?php echo $item['id']; ?>, 1)">+</button>
                                    </div>
                                </td>
                                <td>$<?php echo number_format($item['subtotal'], 2); ?></td>
                                <td>
                                    <button type="button" class="remove-btn"
                                        onclick="removeItem(<?php echo $item['id']; ?>)"><i
                                            class="fas fa-times"></i></button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <div class="cart-actions">
                        <a href="shop.php" class="continue-shopping">Continue Shopping</a>
                        <button type="submit" class="update-cart">Update Cart</button>
                    </div>
                </form>
            </div>

            <div class="cart-summary">
                <h3 class="summary-title">Cart Summary</h3>
                <table class="summary-table">
                    <tr>
                        <td>Subtotal</td>
                        <td>$<?php echo number_format($total, 2); ?></td>
                    </tr>
                    <tr class="total-row">
                        <td>Total</td>
                        <td>$<?php echo number_format($total, 2); ?></td>
                    </tr>
                </table>
                <a href="checkout.php" class="checkout-btn">Proceed to Checkout</a>

                <div class="payment-methods">
                    <img src="uploads/visa.png" alt="Visa">
                    <img src="uploads/master.png" alt="Mastercard">
                    <img src="uploads/paypal.png" alt="PayPal">
                    <img src="uploads/american-express.png" alt="American Express">
                </div>
            </div>
        </div>
        <?php endif; ?>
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
    function updateQuantity(productId, change) {
        const input = document.querySelector(`input[name="quantity[${productId}]"]`);
        if (input) {
            let newValue = parseInt(input.value) + change;
            if (newValue < 1) newValue = 1;
            input.value = newValue;
            submitCartForm();
        }
    }

    function removeItem(productId) {
        if (confirm('Are you sure you want to remove this item?')) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '';
            form.innerHTML = `
                    <input type="hidden" name="action" value="remove">
                    <input type="hidden" name="product_id" value="${productId}">
                `;
            document.body.appendChild(form);
            form.submit();
        }
    }

    function submitCartForm() {
        document.getElementById('cart-form').submit();
    }
    </script>
</body>

</html>

<?php
$conn->close();
?>
