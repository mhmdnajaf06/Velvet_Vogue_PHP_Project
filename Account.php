<?php
session_start();

$conn = new mysqli("localhost", "root", "", "velvet_vouge_admin");

// Initialize error messages
$register_error = '';
$login_error = '';
$admin_login_error = '';

// Handle User Registration
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['register'])) {
    $full_name = $conn->real_escape_string(trim($_POST['register-name']));
    $email = $conn->real_escape_string(trim($_POST['register-email']));
    $password = $conn->real_escape_string(trim($_POST['register-password']));
    
    // Basic validation
    if (empty($full_name) || empty($email) || empty($password)) {
        $register_error = "All fields are required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $register_error = "Invalid email format";
    } elseif (strlen($password) < 6) {
        $register_error = "Password must be at least 6 characters";
    } else {
        // Check if email already exists
        $check_email = $conn->query("SELECT id FROM users WHERE email = '$email'");
        
        if ($check_email->num_rows > 0) {
            $register_error = "Email already registered";
        } else {
            // Hash password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            // Insert new user
            $insert = $conn->query("INSERT INTO users (full_name, email, password) VALUES ('$full_name', '$email', '$hashed_password')");
            
            if ($insert) {
                // Set session variables for auto-login
                $_SESSION['user_id'] = $conn->insert_id;
                $_SESSION['user_email'] = $email;
                $_SESSION['user_name'] = $full_name;
                
                // Set success message
                $_SESSION['success_message'] = "Account created successfully! You are now logged in.";
                
                // Redirect will be handled by JavaScript to allow showing the popup
            } else {
                $register_error = "Registration failed. Please try again.";
            }
        }
    }
}

// Handle User Login
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['login'])) {
    $email = $conn->real_escape_string(trim($_POST['login-email']));
    $password = $conn->real_escape_string(trim($_POST['login-password']));
    
    if (empty($email) || empty($password)) {
        $login_error = "Email and password are required";
    } else {
        // Get user from database
        $result = $conn->query("SELECT id, full_name, email, password FROM users WHERE email = '$email' LIMIT 1");
        
        if ($result->num_rows == 1) {
            $user = $result->fetch_assoc();
            
            // Verify password
            if (password_verify($password, $user['password'])) {
                // Set session variables
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['user_name'] = $user['full_name'];
                
                // Redirect to homepage or previous page
                $redirect = isset($_GET['redirect']) ? $_GET['redirect'] : 'index.php';
                header("Location: $redirect");
                exit();
            } else {
                $login_error = "Invalid email or password";
            }
        } else {
            $login_error = "Invalid email or password";
        }
    }
}

// Handle Admin Login
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['admin-login'])) {
    $username = $conn->real_escape_string($_POST['admin-username']);
    $password = $conn->real_escape_string($_POST['admin-password']);
    
    $result = $conn->query("SELECT id, password FROM admin_users WHERE username = '$username' LIMIT 1");
    
    if ($result->num_rows > 0) {
        $admin = $result->fetch_assoc();
        
        // Verify password (plain text in this example)
        if ($password === $admin['password']) {
            $_SESSION['admin_id'] = $admin['id'];
            $conn->close();
            header("Location: admin_dashboard.php");
            exit();
        } else {
            $admin_login_error = "Invalid credentials";
        }
    } else {
        $admin_login_error = "Invalid credentials";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VELVET VOUGE - Login & Register</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
    /* =========================
   VELVET VOUGE - ACCOUNT PAGE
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

    .nav-icon.active {
        background: linear-gradient(135deg, var(--blue), var(--green));
        border-color: transparent;
    }

    .nav-icon.active i {
        color: #fff;
    }

    /* ================= AUTH HEADER ================= */
    .auth-header {
        background-image: url('uploads/login.jpg');
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        padding: 110px 0;
        text-align: center;
        margin-bottom: 34px;
        position: relative;
        color: #fff;
        overflow: hidden;
    }

    .auth-header::before {
        content: '';
        position: absolute;
        inset: 0;
        background:
            linear-gradient(180deg, rgba(0, 0, 0, 0.62), rgba(0, 0, 0, 0.32) 45%, rgba(0, 0, 0, 0.68)),
            radial-gradient(900px 420px at 50% 30%, rgba(29, 155, 240, 0.22), transparent 55%),
            radial-gradient(900px 420px at 60% 70%, rgba(34, 197, 94, 0.18), transparent 60%);
    }

    .auth-header .container {
        position: relative;
        z-index: 1;
    }

    .auth-header h1 {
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

    /* ================= AUTH CONTAINER ================= */
    .auth-container {
        max-width: 520px;
        margin: 0 auto 60px;
        background: rgba(255, 255, 255, 0.82);
        border: 1px solid var(--border);
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow-sm);
        padding: 26px;
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
    }

    /* Tabs */
    .auth-tabs {
        display: flex;
        gap: 10px;
        background: rgba(11, 18, 32, 0.04);
        border: 1px solid rgba(11, 18, 32, 0.10);
        border-radius: 999px;
        padding: 6px;
        margin-bottom: 18px;
    }

    .tab {
        flex: 1;
        text-align: center;
        padding: 12px 10px;
        border-radius: 999px;
        font-weight: 900;
        color: rgba(11, 18, 32, 0.60);
        cursor: pointer;
        transition: transform var(--transition), background var(--transition), color var(--transition), box-shadow var(--transition);
        position: relative;
    }

    .tab:hover {
        transform: translateY(-1px);
        color: rgba(11, 18, 32, 0.80);
    }

    .tab.active {
        color: #fff;
        background: linear-gradient(135deg, var(--blue), var(--green));
        box-shadow: 0 18px 45px rgba(29, 155, 240, 0.16), 0 18px 45px rgba(34, 197, 94, 0.12);
    }

    .tab.active:after {
        content: none;
    }

    /* Forms */
    .auth-form {
        display: none;
        animation: fadeIn 0.35s ease;
    }

    .auth-form.active {
        display: block;
    }

    .auth-form h2 {
        font-size: 1.75rem;
        font-weight: 900;
        margin: 10px 0 18px;
        text-align: center;
        background: linear-gradient(90deg, var(--blue), var(--green));
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
    }

    /* Inputs */
    .form-group {
        margin-bottom: 16px;
    }

    .form-group label {
        display: block;
        font-weight: 800;
        margin-bottom: 8px;
        color: rgba(11, 18, 32, 0.75);
    }

    .form-group input {
        width: 100%;
        padding: 12px 14px;
        border-radius: 14px;
        border: 1px solid rgba(11, 18, 32, 0.14);
        background: rgba(255, 255, 255, 0.95);
        font-size: 1rem;
        transition: box-shadow var(--transition), border-color var(--transition), transform var(--transition);
        outline: none;
    }

    .form-group input:focus {
        border-color: rgba(29, 155, 240, 0.50);
        box-shadow: 0 0 0 6px rgba(29, 155, 240, 0.12);
    }

    .password-requirements {
        font-size: 0.82rem;
        color: rgba(11, 18, 32, 0.60);
        margin-top: 6px;
        font-weight: 700;
    }

    /* Buttons */
    .auth-btn {
        display: block;
        width: 100%;
        padding: 14px 16px;
        border-radius: 999px;
        border: none;
        cursor: pointer;
        font-weight: 900;
        font-size: 1rem;
        color: #fff;
        background: linear-gradient(135deg, var(--blue), var(--green));
        box-shadow: 0 18px 45px rgba(29, 155, 240, 0.16), 0 18px 45px rgba(34, 197, 94, 0.12);
        transition: transform var(--transition), box-shadow var(--transition), filter var(--transition);
        margin-top: 10px;
    }

    .auth-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 28px 75px rgba(29, 155, 240, 0.18), 0 28px 75px rgba(34, 197, 94, 0.14);
        filter: brightness(1.02);
    }

    /* Footer text under forms */
    .form-footer {
        text-align: center;
        margin-top: 16px;
        color: rgba(11, 18, 32, 0.62);
        font-weight: 700;
    }

    .form-footer a {
        color: rgba(11, 18, 32, 0.88);
        font-weight: 900;
        background: linear-gradient(90deg, var(--blue), var(--green));
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
    }

    .form-footer a:hover {
        text-decoration: underline;
    }

    /* ================= ALERTS ================= */
    .error-message {
        text-align: left;
        margin: 6px 0 14px;
        padding: 12px 14px;
        border-radius: 16px;
        border: 1px solid rgba(239, 68, 68, 0.25);
        background: rgba(239, 68, 68, 0.08);
        color: rgba(127, 29, 29, 0.95);
        font-weight: 800;
        border-left: 6px solid rgba(239, 68, 68, 0.75);
    }

    .success-message {
        text-align: left;
        margin: 6px 0 14px;
        padding: 12px 14px;
        border-radius: 16px;
        border: 1px solid rgba(34, 197, 94, 0.25);
        background: rgba(34, 197, 94, 0.10);
        color: rgba(20, 83, 45, 0.95);
        font-weight: 900;
        border-left: 6px solid rgba(34, 197, 94, 0.75);
    }

    /* ================= MODALS ================= */
    .modal,
    .success-modal {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.65);
        z-index: 2000;
        justify-content: center;
        align-items: center;
        padding: 18px;
    }

    .modal-content {
        position: relative;
        width: 100%;
        max-width: 420px;
        background: rgba(255, 255, 255, 0.92);
        border: 1px solid rgba(255, 255, 255, 0.35);
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow-md);
        padding: 24px;
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        animation: modalFadeIn 0.28s ease;
    }

    @keyframes modalFadeIn {
        from {
            opacity: 0;
            transform: translateY(-14px) scale(0.98);
        }

        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    .modal-title {
        font-size: 1.55rem;
        font-weight: 900;
        margin-bottom: 10px;
        text-align: center;
        background: linear-gradient(90deg, var(--blue), var(--green));
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
    }

    .modal-content p {
        text-align: center;
        color: rgba(11, 18, 32, 0.62);
        font-weight: 700;
    }

    .modal-buttons {
        display: flex;
        flex-direction: column;
        gap: 12px;
        margin-top: 16px;
    }

    .modal-btn {
        padding: 12px 14px;
        border: none;
        border-radius: 999px;
        font-weight: 900;
        cursor: pointer;
        transition: transform var(--transition), box-shadow var(--transition), filter var(--transition);
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
    }

    /* user/admin buttons */
    .user-btn {
        color: #fff;
        background: linear-gradient(135deg, var(--blue), var(--green));
        box-shadow: 0 18px 45px rgba(29, 155, 240, 0.16), 0 18px 45px rgba(34, 197, 94, 0.12);
    }

    .user-btn:hover {
        transform: translateY(-2px);
        filter: brightness(1.02);
    }

    .admin-btn {
        color: rgba(11, 18, 32, 0.92);
        background: rgba(11, 18, 32, 0.06);
        border: 1px solid rgba(11, 18, 32, 0.12);
    }

    .admin-btn:hover {
        transform: translateY(-2px);
        box-shadow: var(--shadow-sm);
    }

    /* close icon */
    .close-modal {
        position: absolute;
        top: 14px;
        right: 14px;
        width: 38px;
        height: 38px;
        border-radius: 999px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(11, 18, 32, 0.06);
        border: 1px solid rgba(11, 18, 32, 0.10);
        color: rgba(11, 18, 32, 0.65);
        cursor: pointer;
        transition: transform var(--transition), background var(--transition);
    }

    .close-modal:hover {
        transform: translateY(-2px);
        background: rgba(29, 155, 240, 0.10);
        color: rgba(11, 18, 32, 0.85);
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

    /* ================= ANIMATIONS + RESPONSIVE ================= */
    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(6px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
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

        .auth-header {
            padding: 86px 0;
        }

        .auth-container {
            padding: 18px;
        }

        .modal-content {
            padding: 18px;
        }
    }
    </style>
</head>

<body>
    <!-- Header -->
    <header>
        <div class="container header-container">
            <div class="logo">
                <img src="System Images/Index img/Velvet Vouge Logo.jpg" alt="Velvet Vogue Logo">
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
                            <span class="cart-count">0</span>
                        </a>
                    </li>
                    <li>
                        <a href="#" class="nav-icon active" onclick="openModal()">
                            <i class="fas fa-user"></i>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Auth Header -->
    <section class="auth-header">
        <div class="container">
            <h1>Login or Register</h1>
            <ul class="breadcrumb">
                <li><a href="index.php">Home</a></li>
                <li>Account</li>
            </ul>
        </div>
    </section>

    <!-- Auth Content -->
    <section class="container">
        <div class="auth-container" id="user-auth-container">
            <div class="auth-tabs">
                <div class="tab active" onclick="showForm('login')">Login</div>
                <div class="tab" onclick="showForm('register')">Register</div>
            </div>

            <!-- Login Form -->
            <div id="login" class="auth-form active">
                <h2>Login to Your Account</h2>
                <?php if (!empty($login_error)): ?>
                <div class="error-message"><?php echo htmlspecialchars($login_error); ?></div>
                <?php endif; ?>
                <form method="POST" action="">
                    <div class="form-group">
                        <label for="login-email">Email</label>
                        <input type="email" id="login-email" name="login-email" placeholder="Enter your email" required>
                    </div>
                    <div class="form-group">
                        <label for="login-password">Password</label>
                        <input type="password" id="login-password" name="login-password"
                            placeholder="Enter your password" required>
                    </div>
                    <button type="submit" name="login" class="auth-btn">Login</button>
                    <div class="form-footer">
                        <p><a href="#">Forgot your password?</a></p>
                    </div>
                </form>
            </div>

            <!-- Registration Form -->
            <div id="register" class="auth-form">
                <h2>Create an Account</h2>
                <?php if (!empty($register_error)): ?>
                <div class="error-message"><?php echo htmlspecialchars($register_error); ?></div>
                <?php endif; ?>
                <form method="POST" action="">
                    <div class="form-group">
                        <label for="register-name">Full Name</label>
                        <input type="text" id="register-name" name="register-name" placeholder="Enter your full name"
                            required>
                    </div>
                    <div class="form-group">
                        <label for="register-email">Email</label>
                        <input type="email" id="register-email" name="register-email" placeholder="Enter your email"
                            required>
                    </div>
                    <div class="form-group">
                        <label for="register-password">Password</label>
                        <input type="password" id="register-password" name="register-password"
                            placeholder="Create a password (min 6 characters)" required>
                        <div class="password-requirements">Password must be at least 6 characters</div>
                    </div>
                    <button type="submitseys=" r" submit" name="register" class="auth-btn">Register</button>
                    <div class="form-footer">
                        <p>Already have an account? <a href="#" onclick="showForm('login')">Login here</a></p>
                    </div>
                </form>
            </div>
        </div>

        <!-- Admin Login -->
        <div class="auth-container" id="admin-auth-container" style="display: none;">
            <div class="auth-tabs">
                <div class="tab active">Admin Login</div>
            </div>
            <div id="admin-login" class="auth-form active">
                <h2>Admin Login</h2>
                <?php if (!empty($admin_login_error)): ?>
                <div class="error-message"><?php echo htmlspecialchars($admin_login_error); ?></div>
                <?php endif; ?>
                <form method="post">
                    <div class="form-group">
                        <label for="admin-username">Username</label>
                        <input type="text" id="admin-username" name="admin-username" placeholder="Enter admin username"
                            required>
                    </div>
                    <div class="form-group">
                        <label for="admin-password">Password</label>
                        <input type="password" id="admin-password" name="admin-password"
                            placeholder="Enter your password" required>
                    </div>
                    <button type="submit" class="auth-btn" name="admin-login">Login as Admin</button>
                    <div class="form-footer">
                        <p><a href="#" onclick="switchToUser()">Back to User Login</a></p>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <!-- Account Type Modal -->
    <div class="modal" id="accountModal">
        <div class="modal-content">
            <span class="close-modal" onclick="closeModal()">&times;</span>
            <h2 class="modal-title">Select Account Type</h2>
            <p>Please choose whether you want to access as a user or administrator.</p>
            <div class="modal-buttons">
                <button class="modal-btn user-btn" onclick="selectUser()">
                    <i class="fas fa-user"></i> User Account
                </button>
                <button class="modal-btn admin-btn" onclick="selectAdmin()">
                    <i class="fas fa-lock"></i> Admin Login
                </button>
            </div>
        </div>
    </div>

    <!-- Success Modal -->
    <div class="success-modal" id="successModal">
        <div class="modal-content">
            <span class="close-modal" onclick="closeSuccessModal()">&times;</span>
            <h2 class="modal-title">Success</h2>
            <p class="success-message">
                <?php echo isset($_SESSION['success_message']) ? htmlspecialchars($_SESSION['success_message']) : ''; ?>
            </p>
            <button class="modal-btn user-btn" onclick="closeSuccessModal()">OK</button>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-container">
                <div class="footer-about">
                    <div class="footer-logo">
                        <img src="System Images/Index img/Velvet Vouge Logo.jpg" alt="Velvet Vogue Logo">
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
    // Show/hide forms
    function showForm(formId) {
        document.querySelectorAll('.auth-form').forEach(form => form.classList.remove('active'));
        document.querySelectorAll('.tab').forEach(tab => tab.classList.remove('active'));
        document.getElementById(formId).classList.add('active');
        document.querySelector(`.tab[onclick="showForm('${formId}')"]`).classList.add('active');
    }

    // Account Type Modal functions
    function openModal() {
        document.getElementById('accountModal').style.display = 'flex';
    }

    function closeModal() {
        document.getElementById('accountModal').style.display = 'none';
    }

    function selectUser() {
        document.getElementById('user-auth-container').style.display = 'block';
        document.getElementById('admin-auth-container').style.display = 'none';
        closeModal();
        showForm('login');
    }

    function selectAdmin() {
        document.getElementById('user-auth-container').style.display = 'none';
        document.getElementById('admin-auth-container').style.display = 'block';
        closeModal();
    }

    function switchToUser() {
        document.getElementById('user-auth-container').style.display = 'block';
        document.getElementById('admin-auth-container').style.display = 'none';
        showForm('login');
    }

    // Success Modal functions
    function showSuccessModal() {
        document.getElementById('successModal').style.display = 'flex';
    }

    function closeSuccessModal() {
        document.getElementById('successModal').style.display = 'none';
        // Redirect to homepage or previous page after closing
        const redirect = '<?php echo isset($_GET['redirect']) ? htmlspecialchars($_GET['redirect']) : 'index.php'; ?>';
        window.location.href = redirect;
    }

    // Check for success message on page load
    window.onload = function() {
        // Check for success message
        <?php if (isset($_SESSION['success_message'])): ?>
        showSuccessModal();
        // Clear success message after displaying
        <?php unset($_SESSION['success_message']); ?>
        <?php else: ?>
        // Check if we came from a direct link to admin login
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.get('admin') === 'true') {
            selectAdmin();
        } else {
            // Otherwise show account type modal if no auth type is selected
            const authType = localStorage.getItem('authType');
            if (!authType) {
                openModal();
            } else if (authType === 'admin') {
                selectAdmin();
            }
        }
        <?php endif; ?>
    };
    </script>
</body>

</html>
<?php
$conn->close();
?>