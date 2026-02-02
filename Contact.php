<?php
session_start();

/*  ONLY CHANGE: cart badge value (quantity total) */
$cartCount = 0;
if (isset($_SESSION['cart']) && is_array($_SESSION['cart'])) {
    $cartCount = array_sum($_SESSION['cart']);
}

/*  ONLY FIX: already logged in -> profile.php else -> account.php */
$userLink = (isset($_SESSION['user_id']) && !empty($_SESSION['user_id'])) ? "profile.php" : "account.php";
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VELVET VOUGE - Contact Us</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
    /* =========================
   VELVET VOUGE - CONTACT PAGE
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

    /* Cart Icon */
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

    /* ================= CONTACT HEADER ================= */
    .contact-header {
        background-image: url('uploads/contact.jpg');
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

    .contact-header::before {
        content: '';
        position: absolute;
        inset: 0;
        background:
            linear-gradient(180deg, rgba(0, 0, 0, 0.62), rgba(0, 0, 0, 0.32) 45%, rgba(0, 0, 0, 0.68)),
            radial-gradient(900px 420px at 50% 30%, rgba(29, 155, 240, 0.22), transparent 55%),
            radial-gradient(900px 420px at 60% 70%, rgba(34, 197, 94, 0.18), transparent 60%);
    }

    .contact-header .container {
        position: relative;
        z-index: 1;
    }

    .contact-header h1 {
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

    /* ================= MESSAGE (SUCCESS/ERROR) ================= */
    .message {
        padding: 14px 16px;
        margin: 0 0 18px;
        border-radius: var(--radius-md);
        font-weight: 800;
        border: 1px solid transparent;
        box-shadow: var(--shadow-sm);
    }

    .success {
        background: rgba(34, 197, 94, 0.12);
        color: rgba(11, 18, 32, 0.92);
        border-color: rgba(34, 197, 94, 0.22);
    }

    .error {
        background: rgba(29, 155, 240, 0.10);
        color: rgba(11, 18, 32, 0.92);
        border-color: rgba(29, 155, 240, 0.22);
    }

    /* ================= CONTACT CONTENT ================= */
    .contact-container {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 26px;
        margin-bottom: 60px;
    }

    /* Left & Right cards */
    .contact-info,
    .contact-form {
        background: rgba(255, 255, 255, 0.82);
        border: 1px solid var(--border);
        border-radius: var(--radius-lg);
        padding: 22px 22px 20px;
        box-shadow: var(--shadow-sm);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
    }

    /* Titles */
    .contact-info h2,
    .contact-form h2 {
        font-size: 2rem;
        margin-bottom: 14px;
        font-weight: 900;
        position: relative;
        padding-bottom: 14px;
        background: linear-gradient(90deg, var(--blue), var(--green));
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
    }

    .contact-info h2:after,
    .contact-form h2:after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 72px;
        height: 4px;
        border-radius: 999px;
        background: linear-gradient(90deg, var(--blue), var(--green));
    }

    .contact-info p {
        margin-bottom: 18px;
        color: rgba(11, 18, 32, 0.72);
        font-weight: 600;
        line-height: 1.85;
    }

    /* Details */
    .contact-details {
        margin: 16px 0 18px;
    }

    .contact-item {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        margin-bottom: 14px;
        padding: 12px 12px;
        border-radius: var(--radius-md);
        border: 1px solid rgba(11, 18, 32, 0.08);
        background: rgba(255, 255, 255, 0.75);
        transition: transform var(--transition), border-color var(--transition), box-shadow var(--transition);
    }

    .contact-item:hover {
        transform: translateY(-3px);
        border-color: rgba(29, 155, 240, 0.18);
        box-shadow: 0 18px 45px rgba(0, 0, 0, 0.08);
    }

    .contact-icon {
        width: 42px;
        height: 42px;
        border-radius: 999px;
        background: linear-gradient(135deg, rgba(29, 155, 240, 0.14), rgba(34, 197, 94, 0.12));
        border: 1px solid rgba(11, 18, 32, 0.10);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .contact-icon i {
        background: linear-gradient(180deg, var(--blue), var(--green));
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
        font-size: 1.05rem;
    }

    .contact-text h3 {
        margin-bottom: 4px;
        font-size: 1.05rem;
        font-weight: 900;
        color: rgba(11, 18, 32, 0.92);
    }

    .contact-text p {
        margin: 0;
        color: rgba(11, 18, 32, 0.70);
        font-weight: 600;
    }

    /* Follow us */
    .contact-info h3 {
        margin-top: 16px;
        margin-bottom: 10px;
        font-weight: 900;
        color: rgba(11, 18, 32, 0.90);
    }

    /* Social links */
    .social-links {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    .social-links a {
        width: 38px;
        height: 38px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 999px;
        background: rgba(11, 18, 32, 0.06);
        border: 1px solid rgba(11, 18, 32, 0.10);
        color: rgba(11, 18, 32, 0.75);
        transition: transform var(--transition), background-color var(--transition), border-color var(--transition), color var(--transition);
    }

    .social-links a:hover {
        transform: translateY(-2px);
        background: rgba(29, 155, 240, 0.10);
        border-color: rgba(29, 155, 240, 0.18);
        color: var(--green);
    }

    /* ================= FORM ================= */
    .form-group {
        margin-bottom: 16px;
    }

    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: 800;
        color: rgba(11, 18, 32, 0.85);
    }

    .form-group input,
    .form-group textarea {
        width: 100%;
        padding: 12px 14px;
        border-radius: 14px;
        border: 1px solid rgba(11, 18, 32, 0.14);
        background: rgba(255, 255, 255, 0.92);
        outline: none;
        font-family: 'Poppins', sans-serif;
        color: rgba(11, 18, 32, 0.90);
        transition: border-color var(--transition), box-shadow var(--transition), transform var(--transition);
    }

    .form-group textarea {
        height: 150px;
        resize: vertical;
    }

    .form-group input:focus,
    .form-group textarea:focus {
        border-color: rgba(29, 155, 240, 0.45);
        box-shadow: 0 0 0 6px rgba(29, 155, 240, 0.12);
    }

    /* Submit button */
    .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 12px 20px;
        border-radius: 999px;
        font-weight: 900;
        color: #fff;
        border: none;
        cursor: pointer;
        background: linear-gradient(135deg, var(--blue), var(--green));
        box-shadow: 0 18px 45px rgba(29, 155, 240, 0.16), 0 18px 45px rgba(34, 197, 94, 0.12);
        transition: transform var(--transition), box-shadow var(--transition), filter var(--transition);
    }

    .btn:hover {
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

    /* Footer uses .social-links also */
    footer .social-links {
        display: flex;
        gap: 12px;
        justify-content: flex-start;
    }

    footer .social-links a {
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

    footer .social-links a:hover {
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
    @media (max-width: 900px) {
        .contact-container {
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

        .contact-header {
            padding: 86px 0;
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
                    <li><a href="contact.php" class="active">Contact</a></li>
                    <li>
                        <a href="cart.php" class="cart-icon">
                            <i class="fas fa-shopping-cart"></i>
                            <span class="cart-count"><?php echo $cartCount; ?></span>
                        </a>
                    </li>
                    <li>
                        <!--  ONLY CHANGE HERE -->
                        <a href="<?php echo $userLink; ?>" class="nav-icon">
                            <i class="fas fa-user"></i>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Contact Header -->
    <section class="contact-header">
        <div class="container">
            <h1>Contact Us</h1>
            <ul class="breadcrumb">
                <li><a href="index.php">Home</a></li>
                <li><a href="contact.php">Contact</a></li>
            </ul>
        </div>
    </section>

    <!-- Contact Content -->
    <section class="container">
        <?php
        // Database connection and message handling
        $conn = new mysqli("localhost", "root", "", "velvet_vouge_admin");
        
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }
        
        $message = '';
        $message_class = '';
          
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $name = $conn->real_escape_string($_POST['name']);
            $email = $conn->real_escape_string($_POST['email']);
            $subject = $conn->real_escape_string($_POST['subject']);
            $message_text = $conn->real_escape_string($_POST['message']);
            
            $sql = "INSERT INTO inquiries (name, email, subject, message, status) 
                    VALUES ('$name', '$email', '$subject', '$message_text', 'new')";
            
            if ($conn->query($sql)) {
                $message = "Thank you for your message! We'll get back to you soon.";
                $message_class = "success";
            } else {
                $message = "There was an error sending your message. Please try again later.";
                $message_class = "error";
            }
        }
        ?>

        <?php if ($message): ?>
        <div class="message <?php echo $message_class; ?>">
            <?php echo $message; ?>
        </div>
        <?php endif; ?>

        <div class="contact-container">
            <div class="contact-info">
                <h2>Get In Touch</h2>
                <p>Have questions about our products, need assistance with an order, or want to share feedback? We'd
                    love to hear from you! Our team is here to help and will respond to your inquiry as soon as
                    possible.</p>

                <div class="contact-details">
                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div class="contact-text">
                            <h3>Our Location</h3>
                            <p>No. 56, Galle Road, Colombo 03, Sri Lanka</p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-phone-alt"></i>
                        </div>
                        <div class="contact-text">
                            <h3>Phone Number</h3>
                            <p>+94 71 123 4567</p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div class="contact-text">
                            <h3>Email Address</h3>
                            <p>info@velvetvouge.com</p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="contact-text">
                            <h3>Working Hours</h3>
                            <p>Monday - Friday: 9am - 6pm EST</p>
                        </div>
                    </div>
                </div>

                <h3>Follow Us</h3>
                <div class="social-links">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-pinterest-p"></i></a>
                </div>
            </div>

            <div class="contact-form">
                <h2>Send Us a Message</h2>
                <form method="post" action="">
                    <div class="form-group">
                        <label for="name">Your Name</label>
                        <input type="text" id="name" name="name" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" required>
                    </div>
                    <div class="form-group">
                        <label for="subject">Subject</label>
                        <input type="text" id="subject" name="subject" required>
                    </div>
                    <div class="form-group">
                        <label for="message">Your Message</label>
                        <textarea id="message" name="message" required></textarea>
                    </div>
                    <button type="submit" class="btn">Send Message</button>
                </form>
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
    <?php $conn->close(); ?>
</body>

</html>
