<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shipping Policy - VELVET VOUGE</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
    /* =========================
   VELVET VOUGE - SHIPPING POLICY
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
        line-height: 1.7;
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

    /* nav-icon */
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
   PAGE HEADER (HERO)
   ========================= */
    .page-header {
        height: 42vh;
        min-height: 300px;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        position: relative;
        color: #fff;

        background:
            radial-gradient(900px 520px at 10% 20%, rgba(29, 155, 240, 0.35), transparent 55%),
            radial-gradient(900px 520px at 90% 20%, rgba(34, 197, 94, 0.35), transparent 55%),
            url("uploads/shiping.jpg") no-repeat center/cover;
    }

    .page-header::before {
        content: '';
        position: absolute;
        inset: 0;
        background: rgba(0, 0, 0, 0.58);
    }

    .page-header-content {
        position: relative;
        z-index: 1;
        padding: 0 16px;
    }

    .page-header h1 {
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
   POLICY SECTION
   ========================= */
    .policy-section {
        padding: 70px 0;
    }

    .policy-container {
        max-width: 920px;
        margin: 0 auto;
    }

    .policy-content {
        border-radius: var(--radius-lg);
        border: 1px solid rgba(11, 18, 32, 0.10);
        background: rgba(255, 255, 255, 0.86);
        box-shadow: var(--shadow-md);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        padding: 26px;
    }

    /* headings */
    .policy-content h2 {
        font-size: 1.9rem;
        font-weight: 950;
        margin: 8px 0 12px;
        background: linear-gradient(135deg, var(--blue), var(--green));
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
    }

    .policy-content h3 {
        font-size: 1.28rem;
        font-weight: 950;
        margin: 22px 0 10px;
        color: rgba(11, 18, 32, 0.92);
        position: relative;
        padding-left: 12px;
    }

    .policy-content h3::before {
        content: '';
        position: absolute;
        left: 0;
        top: 6px;
        width: 5px;
        height: 18px;
        border-radius: 999px;
        background: linear-gradient(135deg, var(--blue), var(--green));
    }

    /* text */
    .policy-content p {
        color: rgba(11, 18, 32, 0.78);
        margin-bottom: 14px;
        font-weight: 600;
    }

    .policy-content ul,
    .policy-content ol {
        margin: 10px 0 18px;
        padding-left: 22px;
    }

    .policy-content li {
        margin-bottom: 10px;
        color: rgba(11, 18, 32, 0.78);
        font-weight: 650;
    }

    /* links */
    .policy-content a {
        color: rgba(11, 18, 32, 0.90);
        font-weight: 900;
        text-decoration: none;
        border-bottom: 2px solid rgba(29, 155, 240, 0.35);
        transition: border-color var(--transition), color var(--transition);
    }

    .policy-content a:hover {
        color: rgba(11, 18, 32, 1);
        border-bottom-color: rgba(34, 197, 94, 0.60);
    }

    /* =========================
   FOOTER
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

        .page-header {
            height: 36vh;
        }

        .policy-content {
            padding: 18px;
        }

        .page-header h1 {
            font-size: 2rem;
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

    <!-- Page Header -->
    <section class="page-header">
        <div class="page-header-content">
            <h1>Shipping Policy</h1>
            <ul class="breadcrumb">
                <li><a href="index.php">Home</a></li>
                <li><a href="#">Shipping Policy</a></li>
            </ul>
        </div>
    </section>

    <!-- Policy Section -->
    <section class="policy-section">
        <div class="container">
            <div class="policy-container">
                <div class="policy-content">
                    <h2>Shipping Information</h2>
                    <p>At Velvet Vouge, we strive to process and ship your orders as quickly as possible. Please review
                        our shipping policy below for detailed information about our shipping methods, processing times,
                        and delivery estimates.</p>

                    <h3>Order Processing Time</h3>
                    <p>All orders are processed within 1-2 business days (excluding weekends and holidays) after
                        receiving your order confirmation email. You will receive another notification when your order
                        has shipped.</p>

                    <h3>Domestic Shipping (Within Sri Lanka)</h3>
                    <ul>
                        <li><strong>Standard Shipping:</strong> 3-5 business days - Rs. 500</li>
                        <li><strong>Express Shipping:</strong> 1-2 business days - Rs. 1,000</li>
                    </ul>
                    <p>Free standard shipping on all orders over Rs. 5,000.</p>

                    <h3>International Shipping</h3>
                    <p>We ship worldwide! International shipping rates are calculated at checkout based on weight and
                        destination. Delivery times vary by country:</p>
                    <ul>
                        <li><strong>Asia:</strong> 7-10 business days</li>
                        <li><strong>Europe & Middle East:</strong> 8-12 business days</li>
                        <li><strong>North America:</strong> 10-14 business days</li>
                        <li><strong>Australia & New Zealand:</strong> 10-14 business days</li>
                        <li><strong>Other Regions:</strong> 12-18 business days</li>
                    </ul>
                    <p>Please note that international shipments may be subject to customs fees, import duties, and taxes
                        which are the responsibility of the customer.</p>

                    <h3>Shipping Carriers</h3>
                    <p>We partner with trusted shipping carriers to ensure your order arrives safely and on time.
                        Domestic orders are shipped via Sri Lanka Post or professional courier services. International
                        orders are shipped via DHL, FedEx, or EMS depending on the destination.</p>

                    <h3>Order Tracking</h3>
                    <p>Once your order has shipped, you will receive a shipping confirmation email with your tracking
                        number and a link to track your package online.</p>

                    <h3>Shipping Restrictions</h3>
                    <p>We currently cannot ship to PO boxes or APO/FPO addresses. Please provide a complete physical
                        address for delivery.</p>

                    <h3>Delayed Orders</h3>
                    <p>While we make every effort to deliver your order within the estimated timeframe, delays may
                        occasionally occur due to unforeseen circumstances such as weather, customs inspections, or
                        carrier delays. We appreciate your patience in these situations.</p>

                    <h3>Multiple Shipments</h3>
                    <p>If your order contains multiple items, they may be shipped separately if they are not all
                        available at the same time. You will not be charged additional shipping fees for multiple
                        shipments.</p>

                    <h3>Contact Us</h3>
                    <p>If you have any questions about our shipping policy or need assistance with an order, please
                        contact our customer service team at <a
                            href="mailto:shipping@velvetvouge.com">shipping@velvetvouge.com</a> or call us at +94 71 123
                        4567 during business hours.</p>
                </div>
            </div>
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
                    <p><i class="fas fa-envelope"></i> info@velvetvouge.com</p>
                    <p><i class="fas fa-clock"></i> Mon-Fri: 9am-6pm (IST)</p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>© 2025 Velvet Vogue. All Rights Reserved.</p>
            </div>
        </div>
    </footer>
</body>

</html>