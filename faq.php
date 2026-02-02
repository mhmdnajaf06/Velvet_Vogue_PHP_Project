<?php
session_start();
/*  TOTAL CART ITEMS COUNT (quantity based) */
$cartCount = 0;
if (!empty($_SESSION['cart']) && is_array($_SESSION['cart'])) {
    $cartCount = array_sum($_SESSION['cart']);
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FAQs - VELVET VOUGE</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
    /* =========================
   VELVET VOUGE - FAQ PAGE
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
   PAGE HEADER (Hero)
   ========================= */
    .page-header {
        height: 42vh;
        min-height: 320px;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        position: relative;
        color: #fff;
        background:
            radial-gradient(900px 520px at 10% 20%, rgba(29, 155, 240, 0.35), transparent 55%),
            radial-gradient(900px 520px at 90% 20%, rgba(34, 197, 94, 0.35), transparent 55%),
            url('System Images/Index img/Main cover.jpg') no-repeat center/cover;
    }

    .page-header::before {
        content: '';
        position: absolute;
        inset: 0;
        background: rgba(0, 0, 0, 0.55);
    }

    .page-header-content {
        position: relative;
        z-index: 1;
        padding: 0 16px;
    }

    .page-header h1 {
        font-size: clamp(2rem, 4vw, 3rem);
        font-weight: 950;
        letter-spacing: 0.3px;
        margin-bottom: 14px;
        text-shadow: 0 12px 40px rgba(0, 0, 0, 0.35);
    }

    /* Breadcrumb */
    .breadcrumb {
        display: flex;
        justify-content: center;
        list-style: none;
        gap: 18px;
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
        right: -12px;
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
   FAQ SECTION
   ========================= */
    .faq-section {
        padding: 70px 0 80px;
    }

    .faq-container {
        max-width: 860px;
        margin: 0 auto;
    }

    /* FAQ Item Card */
    .faq-item {
        margin-bottom: 16px;
        border-radius: var(--radius-lg);
        overflow: hidden;
        border: 1px solid rgba(11, 18, 32, 0.10);
        background: rgba(255, 255, 255, 0.82);
        box-shadow: var(--shadow-sm);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        transition: transform var(--transition), box-shadow var(--transition);
    }

    .faq-item:hover {
        transform: translateY(-2px);
        box-shadow: var(--shadow-md);
    }

    /* Question Row */
    .faq-question {
        padding: 18px 18px;
        cursor: pointer;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        font-weight: 950;
        color: rgba(11, 18, 32, 0.88);
        background:
            linear-gradient(180deg, rgba(255, 255, 255, 0.92), rgba(255, 255, 255, 0.78));
        transition: background var(--transition), color var(--transition);
    }

    .faq-question span {
        font-size: 1.02rem;
    }

    .faq-question i {
        transition: transform var(--transition);
        color: rgba(11, 18, 32, 0.65);
    }

    /* Answer */
    .faq-answer {
        padding: 0 18px;
        max-height: 0;
        overflow: hidden;
        color: rgba(11, 18, 32, 0.70);
        font-weight: 750;
        transition: max-height 260ms ease, padding 260ms ease;
    }

    .faq-answer p {
        padding-bottom: 16px;
    }

    /* Active state */
    .faq-item.active .faq-question {
        color: #fff;
        background: linear-gradient(135deg, var(--blue), var(--green));
    }

    .faq-item.active .faq-question i {
        transform: rotate(180deg);
        color: #fff;
    }

    .faq-item.active .faq-answer {
        max-height: 520px;
        padding: 16px 18px 0;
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

        .page-header {
            height: 36vh;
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
            <h1>Frequently Asked Questions</h1>
            <ul class="breadcrumb">
                <li><a href="index.php">Home</a></li>
                <li><a href="#">FAQs</a></li>
            </ul>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="faq-section">
        <div class="container">
            <div class="faq-container">
                <div class="faq-item">
                    <div class="faq-question">
                        <span>What payment methods do you accept?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>We accept all major credit and debit cards (Visa, MasterCard, American Express), PayPal, and
                            bank transfers. All payments are processed securely through our encrypted payment gateway.
                        </p>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        <span>How long does shipping take?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Standard shipping typically takes 3-5 business days within Sri Lanka. For international
                            orders, delivery times vary between 7-14 business days depending on the destination.
                            Expedited shipping options are available at checkout.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        <span>Do you offer international shipping?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Yes, we ship worldwide! Shipping costs and delivery times vary by country. You'll see the
                            exact shipping costs at checkout before you complete your purchase.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        <span>What is your return policy?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>We offer a 14-day return policy for unworn, unwashed items with original tags attached.
                            Please see our full Return Policy page for detailed instructions on how to initiate a
                            return.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        <span>How do I track my order?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Once your order has shipped, you'll receive a confirmation email with a tracking number and
                            link to track your package. You can also track your order by logging into your account on
                            our website.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        <span>What if I receive a damaged item?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>If you receive a damaged item, please contact our customer service team within 48 hours of
                            delivery with photos of the damaged item and packaging. We'll arrange for a replacement or
                            refund immediately.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        <span>How do I know what size to order?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Each product page includes detailed size charts with measurements in both inches and
                            centimeters. We recommend measuring yourself and comparing with our size chart for the best
                            fit. If you're between sizes, we suggest sizing up.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        <span>Do you offer gift wrapping?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Yes! We offer premium gift wrapping services for an additional charge. You can select this
                            option at checkout and include a personalized gift message if desired.</p>
                    </div>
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

    <script>
    // FAQ toggle functionality
    document.querySelectorAll('.faq-question').forEach(question => {
        question.addEventListener('click', () => {
            const item = question.parentElement;
            item.classList.toggle('active');

            // Close other open items
            document.querySelectorAll('.faq-item').forEach(otherItem => {
                if (otherItem !== item && otherItem.classList.contains('active')) {
                    otherItem.classList.remove('active');
                }
            });
        });
    });
    </script>
</body>

</html>