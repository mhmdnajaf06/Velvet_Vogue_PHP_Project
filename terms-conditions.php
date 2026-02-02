<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Terms & Conditions - VELVET VOUGE</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
    /* =========================
   VELVET VOUGE - TERMS & CONDITIONS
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
            url("uploads/terms.jpg") no-repeat center/cover;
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

    /* highlight note */
    .policy-note {
        border-radius: var(--radius-md);
        padding: 16px;
        margin: 18px 0;
        border: 1px solid rgba(11, 18, 32, 0.10);
        background:
            linear-gradient(135deg, rgba(29, 155, 240, 0.12), rgba(34, 197, 94, 0.12));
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
            <h1>Terms & Conditions</h1>
            <ul class="breadcrumb">
                <li><a href="index.php">Home</a></li>
                <li><a href="#">Terms & Conditions</a></li>
            </ul>
        </div>
    </section>

    <!-- Policy Section -->
    <section class="policy-section">
        <div class="container">
            <div class="policy-container">
                <div class="policy-content">
                    <h2>Terms of Use</h2>
                    <p>Welcome to Velvet Vouge! These Terms and Conditions govern your use of our website and services.
                        By accessing or using our website, you agree to be bound by these terms. If you disagree with
                        any part of these terms, please do not use our website.</p>

                    <div class="policy-note">
                        <p><strong>Last Updated:</strong> January 1, 2025</p>
                    </div>

                    <h3>1. General Terms</h3>
                    <ul>
                        <li>You must be at least 16 years old to use this website.</li>
                        <li>You agree to use this website only for lawful purposes and in a way that does not infringe
                            the rights of others.</li>
                        <li>All content on this website (images, text, logos) is the property of Velvet Vouge and
                            protected by copyright laws.</li>
                    </ul>

                    <h3>2. Account Registration</h3>
                    <ul>
                        <li>You may need to create an account to access certain features.</li>
                        <li>You are responsible for maintaining the confidentiality of your account credentials.</li>
                        <li>You must provide accurate and complete information when creating an account.</li>
                        <li>We reserve the right to suspend or terminate accounts that violate these terms.</li>
                    </ul>

                    <h3>3. Product Information</h3>
                    <ul>
                        <li>We make every effort to display product colors and details as accurately as possible, but
                            screen settings may vary.</li>
                        <li>All products are subject to availability. We reserve the right to limit quantities.</li>
                        <li>Prices are subject to change without notice.</li>
                    </ul>

                    <h3>4. Orders and Payment</h3>
                    <ul>
                        <li>By placing an order, you make an offer to purchase subject to these terms.</li>
                        <li>We reserve the right to refuse or cancel any order for any reason.</li>
                        <li>Payment must be completed before order processing begins.</li>
                        <li>We accept various payment methods as listed on our website.</li>
                    </ul>

                    <h3>5. Shipping and Delivery</h3>
                    <ul>
                        <li>Shipping times are estimates and not guaranteed.</li>
                        <li>Risk of loss passes to you upon delivery to the carrier.</li>
                        <li>You are responsible for any customs fees or import duties for international orders.</li>
                    </ul>

                    <h3>6. Returns and Refunds</h3>
                    <p>Please refer to our <a href="return-policy.php">Return Policy</a> for detailed information about
                        returns and refunds.</p>

                    <h3>7. Intellectual Property</h3>
                    <ul>
                        <li>All content on this website is owned by Velvet Vouge or its licensors.</li>
                        <li>You may not reproduce, distribute, or create derivative works without our express
                            permission.</li>
                        <li>The Velvet Vouge name and logo are registered trademarks.</li>
                    </ul>

                    <h3>8. User Content</h3>
                    <ul>
                        <li>You retain ownership of any content you submit (reviews, comments, etc.).</li>
                        <li>By submitting content, you grant us a license to use, display, and modify it.</li>
                        <li>You agree not to submit unlawful, offensive, or infringing content.</li>
                    </ul>

                    <h3>9. Limitation of Liability</h3>
                    <p>Velvet Vouge shall not be liable for any indirect, incidental, or consequential damages arising
                        from your use of this website or products purchased.</p>

                    <h3>10. Indemnification</h3>
                    <p>You agree to indemnify and hold harmless Velvet Vouge from any claims arising from your breach of
                        these terms or misuse of the website.</p>

                    <h3>11. Governing Law</h3>
                    <p>These terms shall be governed by and construed in accordance with the laws of Sri Lanka. Any
                        disputes shall be subject to the exclusive jurisdiction of the courts in Colombo.</p>

                    <h3>12. Changes to Terms</h3>
                    <p>We reserve the right to modify these terms at any time. Changes will be effective immediately
                        upon posting on the website.</p>

                    <h3>13. Contact Information</h3>
                    <p>For questions about these Terms and Conditions, please contact us:</p>
                    <p>Velvet Vouge<br>
                        No. 56, Galle Road<br>
                        Colombo 03, Sri Lanka<br>
                        Email: <a href="mailto:legal@velvetvouge.com">legal@velvetvouge.com</a><br>
                        Phone: +94 71 123 4567</p>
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