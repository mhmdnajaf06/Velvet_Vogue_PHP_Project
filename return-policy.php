<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Return Policy - VELVET VOUGE</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
    /* =========================
   VELVET VOUGE - RETURN POLICY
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
            url("uploads/return.jpg") no-repeat center/cover;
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

    .policy-content ol li::marker {
        font-weight: 950;
        color: rgba(11, 18, 32, 0.85);
    }

    /* note box */
    .policy-note {
        margin: 18px 0 10px;
        border-radius: 16px;
        padding: 14px 16px;
        border: 1px solid rgba(29, 155, 240, 0.22);
        background:
            linear-gradient(135deg, rgba(29, 155, 240, 0.10), rgba(34, 197, 94, 0.10));
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.06);
    }

    .policy-note p {
        margin: 0;
        color: rgba(11, 18, 32, 0.85);
        font-weight: 800;
    }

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
            <h1>Return & Exchange Policy</h1>
            <ul class="breadcrumb">
                <li><a href="index.php">Home</a></li>
                <li><a href="#">Return Policy</a></li>
            </ul>
        </div>
    </section>

    <!-- Policy Section -->
    <section class="policy-section">
        <div class="container">
            <div class="policy-container">
                <div class="policy-content">
                    <h2>Our Return Policy</h2>
                    <p>At Velvet Vouge, we want you to be completely satisfied with your purchase. If you're not happy
                        with your order for any reason, we're here to help with returns or exchanges within 14 days of
                        receiving your items.</p>

                    <div class="policy-note">
                        <p><strong>Important:</strong> All returned items must be unworn, unwashed, undamaged, and in
                            their original packaging with all tags attached. Items that show signs of wear or have been
                            altered in any way will not be accepted for return or exchange.</p>
                    </div>

                    <h3>Returns Process</h3>
                    <ol>
                        <li><strong>Initiate your return:</strong> Contact our customer service team at <a
                                href="mailto:returns@velvetvouge.com">returns@velvetvouge.com</a> within 14 days of
                            receiving your order to request a return authorization.</li>
                        <li><strong>Pack your items:</strong> Once approved, securely pack the items in their original
                            packaging with all tags attached.</li>
                        <li><strong>Include documentation:</strong> Print and include the return form that will be
                            emailed to you.</li>
                        <li><strong>Ship your return:</strong> Mail your return package to the address provided in your
                            return authorization email. We recommend using a trackable shipping service.</li>
                    </ol>

                    <h3>Refund Information</h3>
                    <ul>
                        <li>Refunds will be processed within 5 business days after we receive and inspect your return.
                        </li>
                        <li>Your refund will be issued to the original payment method.</li>
                        <li>Original shipping fees are non-refundable.</li>
                        <li>Return shipping costs are the responsibility of the customer unless the return is due to our
                            error (wrong item shipped or defective item).</li>
                    </ul>

                    <h3>Exchanges</h3>
                    <p>We currently offer exchanges for different sizes of the same item, subject to availability. To
                        request an exchange:</p>
                    <ol>
                        <li>Follow the same process as initiating a return.</li>
                        <li>Clearly indicate on your return form that you would like an exchange and specify the desired
                            size.</li>
                        <li>If the requested size is not available, we will issue a refund instead.</li>
                    </ol>

                    <h3>Non-Returnable Items</h3>
                    <p>The following items cannot be returned or exchanged:</p>
                    <ul>
                        <li>Items marked as "Final Sale" or "Non-Returnable"</li>
                        <li>Swimwear, lingerie, and bodysuits (for hygiene reasons, unless defective)</li>
                        <li>Personalized or customized items</li>
                        <li>Gift cards</li>
                    </ul>

                    <h3>Damaged or Defective Items</h3>
                    <p>If you receive a damaged or defective item, please contact us immediately at <a
                            href="mailto:returns@velvetvouge.com">returns@velvetvouge.com</a> within 48 hours of
                        delivery. Include photos of the damaged item and packaging. We will arrange for a replacement or
                        refund and provide a prepaid return label if needed.</p>

                    <h3>International Returns</h3>
                    <p>International customers are responsible for all return shipping costs and any applicable customs
                        fees or import duties. We recommend declaring the package as a "Returned Goods" to potentially
                        avoid additional customs charges.</p>

                    <h3>Return Shipping Address</h3>
                    <p>Velvet Vouge Returns<br>
                        No. 56, Galle Road<br>
                        Colombo 03, Sri Lanka</p>

                    <h3>Questions?</h3>
                    <p>If you have any questions about our return policy, please contact our customer service team at <a
                            href="mailto:returns@velvetvouge.com">returns@velvetvouge.com</a> or call +94 71 123 4567
                        during business hours.</p>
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