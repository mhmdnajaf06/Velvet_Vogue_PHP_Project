<?php
session_start();

/*  TOTAL CART ITEMS COUNT (quantity based) */
$cartCount = 0;
if (!empty($_SESSION['cart']) && is_array($_SESSION['cart'])) {
    $cartCount = array_sum($_SESSION['cart']);
}

/*  ONLY FIX: if user already logged in -> go profile.php else account.php */
$userLink = (isset($_SESSION['user_id']) && !empty($_SESSION['user_id'])) ? "profile.php" : "account.php";
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VELVET VOUGE - Blog</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
    /* =========================
   VELVET VOUGE - BLOG PAGE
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

    /* Cart Icon (your HTML uses cart-icon/cart-count) */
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

    /* User Icon */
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
        transition: color var(--transition);
    }

    .nav-icon:hover i {
        color: var(--green);
    }

    /* ================= BLOG HEADER ================= */
    .blog-header {
        background-image: url('uploads/blog.jpg');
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

    .blog-header::before {
        content: '';
        position: absolute;
        inset: 0;
        background:
            linear-gradient(180deg, rgba(0, 0, 0, 0.62), rgba(0, 0, 0, 0.32) 45%, rgba(0, 0, 0, 0.68)),
            radial-gradient(900px 420px at 50% 30%, rgba(29, 155, 240, 0.22), transparent 55%),
            radial-gradient(900px 420px at 60% 70%, rgba(34, 197, 94, 0.18), transparent 60%);
    }

    .blog-header .container {
        position: relative;
        z-index: 1;
    }

    .blog-header h1 {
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

    /* ================= BLOG POSTS GRID ================= */
    .blog-posts {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 28px;
        margin-bottom: 56px;
    }

    /* Card */
    .blog-card {
        background: #fff;
        border-radius: var(--radius-lg);
        overflow: hidden;
        box-shadow: var(--shadow-sm);
        border: 1px solid rgba(11, 18, 32, 0.08);
        transition: transform var(--transition), box-shadow var(--transition), border-color var(--transition);
        position: relative;
    }

    .blog-card::before {
        content: '';
        position: absolute;
        inset: 0;
        background:
            radial-gradient(700px 260px at 30% -10%, rgba(29, 155, 240, 0.10), transparent 55%),
            radial-gradient(700px 260px at 90% 10%, rgba(34, 197, 94, 0.10), transparent 58%);
        opacity: 0.85;
        pointer-events: none;
    }

    .blog-card:hover {
        transform: translateY(-7px);
        box-shadow: var(--shadow-md);
        border-color: rgba(29, 155, 240, 0.18);
    }

    /* Image */
    .blog-img {
        height: 220px;
        overflow: hidden;
    }

    .blog-img img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center 10%;
        display: block;
        transform: scale(1.02);
        transition: transform 420ms ease, filter 420ms ease;
        filter: saturate(1.02) contrast(1.05);
    }

    .blog-card:hover .blog-img img {
        transform: scale(1.06);
        filter: saturate(1.08) contrast(1.10);
    }

    /* Content */
    .blog-content {
        padding: 18px 18px 20px;
        position: relative;
        z-index: 1;
    }

    .blog-meta {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 10px;
        color: rgba(11, 18, 32, 0.60);
        font-size: 0.9rem;
        flex-wrap: wrap;
    }

    .blog-meta i {
        background: linear-gradient(180deg, var(--blue), var(--green));
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
    }

    .blog-title {
        font-size: 1.25rem;
        margin-bottom: 12px;
        font-weight: 900;
        color: rgba(11, 18, 32, 0.92);
        line-height: 1.25;
    }

    .blog-excerpt {
        color: rgba(11, 18, 32, 0.68);
        font-weight: 600;
        margin-bottom: 16px;
    }

    /* Read more button */
    .read-more {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 10px 16px;
        border-radius: 999px;
        font-size: 0.9rem;
        font-weight: 900;
        color: #fff;
        background: linear-gradient(135deg, var(--blue), var(--green));
        box-shadow: 0 18px 45px rgba(29, 155, 240, 0.16), 0 18px 45px rgba(34, 197, 94, 0.12);
        transition: transform var(--transition), box-shadow var(--transition), filter var(--transition);
    }

    .read-more:hover {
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
    @media (max-width: 768px) {
        .header-container {
            flex-direction: column;
            padding: 14px 0;
        }

        nav ul {
            margin-top: 10px;
            justify-content: center;
        }

        .blog-header {
            padding: 86px 0;
        }
    }

    @media (max-width: 480px) {
        .blog-img {
            height: 210px;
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
                    <li><a href="blog.php" class="active">Blog</a></li>
                    <li><a href="about.php">About</a></li>
                    <li><a href="contact.php">Contact</a></li>
                    <li>
                        <a href="cart.php" class="cart-icon">
                            <i class="fas fa-shopping-cart"></i>
                            <span class="cart-count"><?php echo $cartCount; ?></span>
                        </a>
                    </li>
                    <li>
                        <!--  ONLY CHANGE: href now depends on login -->
                        <a href="<?php echo $userLink; ?>" class="nav-icon">
                            <i class="fas fa-user"></i>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Blog Header -->
    <section class="blog-header">
        <div class="container">
            <h1>Fashion Blog</h1>
            <ul class="breadcrumb">
                <li><a href="index.php">Home</a></li>
                <li><a href="blog.php">Blog</a></li>
            </ul>
        </div>
    </section>

    <!-- Blog Content -->
    <section class="container">
        <div class="blog-posts">
            <article class="blog-card">
                <div class="blog-img">
                    <img src="uploads/blog1.jpg" alt="Summer Fashion Trends">
                </div>
                <div class="blog-content">
                    <div class="blog-meta">
                        <span><i class="far fa-calendar-alt"></i> June 15, 2025</span>
                        <span><i class="far fa-comment"></i> 5 Comments</span>
                    </div>
                    <h3 class="blog-title">Top Summer Fashion Trends for 2025</h3>
                    <p class="blog-excerpt">Discover the hottest summer fashion trends that will keep you stylish and
                        comfortable all season long.</p>
                    <a href="blog-single.php" class="read-more">Read More</a>
                </div>
            </article>

            <article class="blog-card">
                <div class="blog-img">
                    <img src="uploads/blog2.jpg" alt="Casual Outfit Ideas">
                </div>
                <div class="blog-content">
                    <div class="blog-meta">
                        <span><i class="far fa-calendar-alt"></i> May 28, 2025</span>
                        <span><i class="far fa-comment"></i> 12 Comments</span>
                    </div>
                    <h3 class="blog-title">10 Casual Outfit Ideas for Every Occasion</h3>
                    <p class="blog-excerpt">From brunch dates to weekend getaways, these casual outfits will have you
                        looking effortlessly chic.</p>
                    <a href="blog-single.php" class="read-more">Read More</a>
                </div>
            </article>

            <article class="blog-card">
                <div class="blog-img">
                    <img src="uploads/blog3.jpg" alt="Accessorizing Tips">
                </div>
                <div class="blog-content">
                    <div class="blog-meta">
                        <span><i class="far fa-calendar-alt"></i> May 10, 2025</span>
                        <span><i class="far fa-comment"></i> 8 Comments</span>
                    </div>
                    <h3 class="blog-title">How to Accessorize Like a Fashion Pro</h3>
                    <p class="blog-excerpt">Learn the art of accessorizing to elevate your outfits and express your
                        personal style.</p>
                    <a href="blog-single.php" class="read-more">Read More</a>
                </div>
            </article>

            <article class="blog-card">
                <div class="blog-img">
                    <img src="uploads/blog4.jpg" alt="Sustainable Fashion">
                </div>
                <div class="blog-content">
                    <div class="blog-meta">
                        <span><i class="far fa-calendar-alt"></i> April 22, 2025</span>
                        <span><i class="far fa-comment"></i> 15 Comments</span>
                    </div>
                    <h3 class="blog-title">The Rise of Sustainable Fashion</h3>
                    <p class="blog-excerpt">Explore how sustainable fashion is changing the industry and how you can
                        make eco-friendly choices.</p>
                    <a href="blog-single.php" class="read-more">Read More</a>
                </div>
            </article>

            <article class="blog-card">
                <div class="blog-img">
                    <img src="uploads/blog5.jpg" alt="Winter Fashion">
                </div>
                <div class="blog-content">
                    <div class="blog-meta">
                        <span><i class="far fa-calendar-alt"></i> March 30, 2025</span>
                        <span><i class="far fa-comment"></i> 7 Comments</span>
                    </div>
                    <h3 class="blog-title">Winter Fashion Essentials You Need</h3>
                    <p class="blog-excerpt">Stay warm and stylish this winter with these must-have fashion pieces for
                        the season.</p>
                    <a href="blog-single.php" class="read-more">Read More</a>
                </div>
            </article>

            <article class="blog-card">
                <div class="blog-img">
                    <img src="uploads/blog6.jpg" alt="Formal Wear">
                </div>
                <div class="blog-content">
                    <div class="blog-meta">
                        <span><i class="far fa-calendar-alt"></i> February 18, 2025</span>
                        <span><i class="far fa-comment"></i> 9 Comments</span>
                    </div>
                    <h3 class="blog-title">Mastering Formal Wear for Any Event</h3>
                    <p class="blog-excerpt">Learn how to dress appropriately for formal occasions while maintaining your
                        personal style.</p>
                    <a href="blog-single.php" class="read-more">Read More</a>
                </div>
            </article>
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
</body>

</html>
