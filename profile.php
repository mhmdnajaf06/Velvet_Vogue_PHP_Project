<?php
session_start();

/*  ONLY FIX: cart badge count (total quantity) */
$cartCount = 0;
if (isset($_SESSION['cart']) && is_array($_SESSION['cart'])) {
    $cartCount = array_sum($_SESSION['cart']);
}

// Redirect to login if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: Account.php");
    exit();
}

// Database connection
$conn = new mysqli("localhost", "root", "", "velvet_vouge_admin");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Initialize variables
$user = [];
$update_success = '';
$update_error = '';

// Get current user data
$user_id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
}

// Handle Profile Update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_profile'])) {
    $full_name = $conn->real_escape_string(trim($_POST['full_name']));
    $email = $conn->real_escape_string(trim($_POST['email']));
    $current_password = $conn->real_escape_string(trim($_POST['current_password']));
    $new_password = $conn->real_escape_string(trim($_POST['new_password']));
    
    // Validation
    if (empty($full_name) || empty($email)) {
        $update_error = "Name and email are required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $update_error = "Invalid email format";
    } else {
        // Check if email changed
        if ($email != $user['email']) {
            $check_stmt = $conn->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
            $check_stmt->bind_param("si", $email, $user_id);
            $check_stmt->execute();
            $check_result = $check_stmt->get_result();
            
            if ($check_result->num_rows > 0) {
                $update_error = "Email already in use by another account";
            }
        }
        
        if (empty($update_error)) {
            // Build update query
            $update_sql = "UPDATE users SET full_name = ?, email = ?";
            $params = [$full_name, $email];
            $types = "ss";
            
            // Handle password change
            if (!empty($current_password) && !empty($new_password)) {
                if (strlen($new_password) < 6) {
                    $update_error = "New password must be at least 6 characters";
                } elseif (!password_verify($current_password, $user['password'])) {
                    $update_error = "Current password is incorrect";
                } else {
                    $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                    $update_sql .= ", password = ?";
                    $params[] = $hashed_password;
                    $types .= "s";
                }
            }
            
            if (empty($update_error)) {
                $update_sql .= " WHERE id = ?";
                $params[] = $user_id;
                $types .= "i";
                
                $update_stmt = $conn->prepare($update_sql);
                $update_stmt->bind_param($types, ...$params);
                
                if ($update_stmt->execute()) {
                    $update_success = "Profile updated successfully!";
                    // Refresh user data
                    $result = $conn->query("SELECT * FROM users WHERE id = $user_id");
                    $user = $result->fetch_assoc();
                    $_SESSION['user_email'] = $user['email'];
                    $_SESSION['user_name'] = $user['full_name'];
                } else {
                    $update_error = "Error updating profile. Please try again.";
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VELVET VOUGE - My Profile</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
    /* =========================
   VELVET VOUGE - PROFILE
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

    /* cart icon support (your HTML uses cart-icon & cart-count) */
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

    /* nav-icon support (your HTML uses nav-icon for user) */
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
   PROFILE HERO
   ========================= */
    .profile-header {
        padding: 110px 0;
        margin-bottom: 34px;
        position: relative;
        color: #fff;
        text-align: center;
        background:
            radial-gradient(900px 520px at 10% 20%, rgba(29, 155, 240, 0.35), transparent 55%),
            radial-gradient(900px 520px at 90% 20%, rgba(34, 197, 94, 0.35), transparent 55%),
            url("uploads/profile.jpg") no-repeat center/cover;
    }

    .profile-header::before {
        content: '';
        position: absolute;
        inset: 0;
        background: rgba(0, 0, 0, 0.55);
    }

    .profile-header .container {
        position: relative;
        z-index: 1;
    }

    .profile-header h1 {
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
   PROFILE CONTAINER
   ========================= */
    .profile-container {
        max-width: 980px;
        margin: 0 auto 60px;
        padding: 22px;
        border-radius: var(--radius-lg);
        border: 1px solid rgba(11, 18, 32, 0.10);
        background: rgba(255, 255, 255, 0.86);
        box-shadow: var(--shadow-md);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);

        display: grid;
        grid-template-columns: 1fr 2fr;
        gap: 20px;
    }

    /* =========================
   SIDEBAR
   ========================= */
    .profile-sidebar {
        padding: 18px;
        border-radius: var(--radius-md);
        border: 1px solid rgba(11, 18, 32, 0.10);
        background: rgba(11, 18, 32, 0.02);
        text-align: center;
    }

    .profile-name {
        font-size: 1.25rem;
        font-weight: 950;
        margin-bottom: 4px;
        color: rgba(11, 18, 32, 0.92);
    }

    .profile-email {
        color: rgba(11, 18, 32, 0.65);
        font-weight: 700;
        margin-bottom: 18px;
    }

    /* menu */
    .profile-menu {
        list-style: none;
        text-align: left;
        margin-top: 10px;
    }

    .profile-menu li {
        margin-bottom: 10px;
    }

    .profile-menu a {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 12px 14px;
        border-radius: 14px;
        text-decoration: none;
        font-weight: 900;
        color: rgba(11, 18, 32, 0.78);
        border: 1px solid transparent;
        transition: transform var(--transition), background var(--transition), color var(--transition), border-color var(--transition), box-shadow var(--transition);
    }

    .profile-menu a i {
        width: 22px;
        text-align: center;
    }

    .profile-menu a:hover {
        transform: translateY(-1px);
        background: rgba(29, 155, 240, 0.10);
        border-color: rgba(29, 155, 240, 0.25);
        box-shadow: 0 10px 24px rgba(29, 155, 240, 0.08);
    }

    .profile-menu a.active {
        background: linear-gradient(135deg, var(--blue), var(--green));
        color: #fff;
        box-shadow: 0 18px 45px rgba(29, 155, 240, 0.16), 0 18px 45px rgba(34, 197, 94, 0.12);
    }

    .profile-menu a.active i {
        color: #fff;
    }

    /* =========================
   MAIN CONTENT
   ========================= */
    .profile-content {
        padding: 18px;
        border-radius: var(--radius-md);
        border: 1px solid rgba(11, 18, 32, 0.10);
        background: rgba(255, 255, 255, 0.92);
    }

    .profile-content h2 {
        font-size: 1.55rem;
        margin-bottom: 18px;
        font-weight: 950;
        color: rgba(11, 18, 32, 0.92);
        position: relative;
        padding-bottom: 10px;
    }

    .profile-content h2::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 64px;
        height: 3px;
        border-radius: 999px;
        background: linear-gradient(135deg, var(--blue), var(--green));
    }

    /* forms */
    .form-group {
        margin-bottom: 16px;
    }

    .form-group label {
        display: block;
        font-weight: 900;
        margin-bottom: 8px;
        color: rgba(11, 18, 32, 0.78);
    }

    .form-group input {
        width: 100%;
        padding: 12px 14px;
        border-radius: 14px;
        border: 1px solid rgba(11, 18, 32, 0.14);
        background: rgba(255, 255, 255, 0.85);
        outline: none;
        font-size: 1rem;
        transition: box-shadow var(--transition), border-color var(--transition), transform var(--transition);
    }

    .form-group input:focus {
        border-color: rgba(29, 155, 240, 0.55);
        box-shadow: 0 0 0 4px rgba(29, 155, 240, 0.15);
    }

    /* password help */
    .password-requirements {
        font-size: 0.82rem;
        color: rgba(11, 18, 32, 0.60);
        margin-top: 6px;
        font-weight: 700;
    }

    /* buttons */
    .profile-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 12px 18px;
        border: none;
        border-radius: 999px;
        cursor: pointer;
        font-weight: 950;
        color: #fff;
        background: linear-gradient(135deg, var(--blue), var(--green));
        box-shadow: 0 18px 45px rgba(29, 155, 240, 0.16), 0 18px 45px rgba(34, 197, 94, 0.12);
        transition: transform var(--transition), box-shadow var(--transition), filter var(--transition);
    }

    .profile-btn:hover {
        transform: translateY(-2px);
        filter: brightness(1.02);
        box-shadow: 0 26px 70px rgba(29, 155, 240, 0.20), 0 26px 70px rgba(34, 197, 94, 0.16);
    }

    .profile-btn:active {
        transform: translateY(0);
    }

    /* Messages */
    .success-message {
        margin-bottom: 14px;
        padding: 12px 14px;
        border-radius: 14px;
        border: 1px solid rgba(34, 197, 94, 0.22);
        background: rgba(34, 197, 94, 0.10);
        color: rgba(11, 18, 32, 0.88);
        font-weight: 850;
    }

    .error-message {
        margin-bottom: 14px;
        padding: 12px 14px;
        border-radius: 14px;
        border: 1px solid rgba(239, 68, 68, 0.25);
        background: rgba(239, 68, 68, 0.10);
        color: rgba(11, 18, 32, 0.88);
        font-weight: 850;
    }

    /* Logout Toast */
    .logout-message {
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 14px 18px;
        border-radius: 14px;
        color: #fff;
        background: linear-gradient(135deg, var(--blue), var(--green));
        box-shadow: var(--shadow-md);
        z-index: 2500;
        font-weight: 950;
        animation: fadeInOut 3s ease-in-out forwards;
    }

    @keyframes fadeInOut {
        0% { opacity: 0; transform: translateY(-20px); }
        10% { opacity: 1; transform: translateY(0); }
        90% { opacity: 1; transform: translateY(0); }
        100% { opacity: 0; transform: translateY(-20px); }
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

        .profile-header {
            padding: 90px 0;
        }

        .profile-container {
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
                            <!--  ONLY CHANGE: was 0 -->
                            <span class="cart-count"><?php echo $cartCount; ?></span>
                        </a>
                    </li>
                    <li>
                        <a href="profile.php" class="nav-icon active">
                            <i class="fas fa-user"></i>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Profile Header -->
    <section class="profile-header">
        <div class="container">
            <h1>My Profile</h1>
            <ul class="breadcrumb">
                <li><a href="index.php">Home</a></li>
                <li>Profile</li>
            </ul>
        </div>
    </section>

    <!-- Profile Content -->
    <section class="container">
        <div class="profile-container">
            <!-- Profile Sidebar -->
            <div class="profile-sidebar">
                <h3 class="profile-name"><?php echo htmlspecialchars($user['full_name'] ?? 'User'); ?></h3>
                <p class="profile-email"><?php echo htmlspecialchars($user['email'] ?? ''); ?></p>

                <ul class="profile-menu">
                    <li><a href="profile.php" class="active"><i class="fas fa-user"></i> Profile</a></li>
                    <li><a href="orders.php"><i class="fas fa-shopping-bag"></i> My Orders</a></li>
                    <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                </ul>
            </div>

            <!-- Profile Main Content -->
            <div class="profile-content">
                <h2>Personal Information</h2>

                <?php if (!empty($update_success)): ?>
                <div class="success-message"><?php echo $update_success; ?></div>
                <?php endif; ?>

                <?php if (!empty($update_error)): ?>
                <div class="error-message"><?php echo $update_error; ?></div>
                <?php endif; ?>

                <form method="POST" action="">
                    <div class="form-group">
                        <label for="full_name">Full Name</label>
                        <input type="text" id="full_name" name="full_name"
                            value="<?php echo htmlspecialchars($user['full_name'] ?? ''); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email"
                            value="<?php echo htmlspecialchars($user['email'] ?? ''); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="current_password">Current Password (leave blank to keep unchanged)</label>
                        <input type="password" id="current_password" name="current_password">
                    </div>

                    <div class="form-group">
                        <label for="new_password">New Password (leave blank to keep unchanged)</label>
                        <input type="password" id="new_password" name="new_password">
                        <div class="password-requirements">Password must be at least 6 characters</div>
                    </div>

                    <button type="submit" name="update_profile" class="profile-btn">Update Profile</button>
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

    <?php
    // Display logout message if redirected from logout.php
    if (isset($_SESSION['logout_success'])) {
        echo '<div class="logout-message">'.htmlspecialchars($_SESSION['logout_success']).'</div>';
        unset($_SESSION['logout_success']);
    }
    ?>
</body>

</html>
<?php
$conn->close();
?>
