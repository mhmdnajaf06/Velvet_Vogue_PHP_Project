<?php
session_start();

// Database connection
$conn = new mysqli("localhost", "root", "", "velvet_vouge_admin");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Initialize cart if not exists
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Handle add to cart requests
if (isset($_GET['add_to_cart']) && is_numeric($_GET['add_to_cart'])) {
    $product_id = (int)$_GET['add_to_cart'];
    $quantity = isset($_GET['quantity']) ? (int)$_GET['quantity'] : 1;

    if (array_key_exists($product_id, $_SESSION['cart'])) {
        $_SESSION['cart'][$product_id] += $quantity;
    } else {
        $_SESSION['cart'][$product_id] = $quantity;
    }

    header("Location: checkout.php");
    exit();
}

// Handle remove from cart requests
if (isset($_GET['remove_from_cart']) && is_numeric($_GET['remove_from_cart'])) {
    $product_id = (int)$_GET['remove_from_cart'];

    if (array_key_exists($product_id, $_SESSION['cart'])) {
        unset($_SESSION['cart'][$product_id]);
    }

    header("Location: checkout.php");
    exit();
}

// Handle update quantity requests
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_cart'])) {
    if (isset($_POST['quantity']) && is_array($_POST['quantity'])) {
        foreach ($_POST['quantity'] as $product_id => $quantity) {
            $product_id = (int)$product_id;
            $quantity = (int)$quantity;

            if ($quantity > 0) {
                $_SESSION['cart'][$product_id] = $quantity;
            } else {
                unset($_SESSION['cart'][$product_id]);
            }
        }
    }

    header("Location: checkout.php");
    exit();
}

$errors = [];

// Handle checkout submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['checkout'])) {

    // Validate form data
    $required_fields = ['full_name', 'email', 'address', 'city', 'zip', 'country', 'payment_method'];

    foreach ($required_fields as $field) {
        if (empty($_POST[$field])) {
            $errors[] = ucfirst(str_replace('_', ' ', $field)) . " is required";
        }
    }

    if (!empty($_POST['email']) && !filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email address";
    }

    if (empty($_SESSION['cart'])) {
        $errors[] = "Your cart is empty";
    }

    // If no errors, process the order
    if (empty($errors)) {

        // Calculate total amount
        $total_amount = 0;
        $product_ids = array_keys($_SESSION['cart']);

        $placeholders = implode(',', array_fill(0, count($product_ids), '?'));
        $types = str_repeat('i', count($product_ids));

        $stmt = $conn->prepare("SELECT id, price FROM products WHERE id IN ($placeholders)");
        $stmt->bind_param($types, ...$product_ids);
        $stmt->execute();
        $result = $stmt->get_result();

        $products = [];
        while ($row = $result->fetch_assoc()) {
            $products[$row['id']] = $row;
            $total_amount += $row['price'] * $_SESSION['cart'][$row['id']];
        }
        $stmt->close();

        // Collect order info
        $user_id = isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : NULL;
        $payment_method = trim($_POST['payment_method']);

        // Combine full shipping address (better display in orders.php)
        $shipping_address = trim($_POST['address']) . "\n" .
                            trim($_POST['city']) . " - " . trim($_POST['zip']) . "\n" .
                            trim($_POST['country']);

        // Create order ( updated with payment_method + shipping_address)
        $stmt = $conn->prepare("
            INSERT INTO orders (user_id, total_amount, payment_method, shipping_address, status)
            VALUES (?, ?, ?, ?, 'pending')
        ");
        $stmt->bind_param("idss", $user_id, $total_amount, $payment_method, $shipping_address);
        $stmt->execute();
        $order_id = $conn->insert_id;
        $stmt->close();

        // Add order items
        foreach ($products as $product_id => $product) {
            $quantity = (int)$_SESSION['cart'][$product_id];
            $price = (float)$product['price'];

            $stmt = $conn->prepare("
                INSERT INTO order_items (order_id, product_id, quantity, price)
                VALUES (?, ?, ?, ?)
            ");
            $stmt->bind_param("iiid", $order_id, $product_id, $quantity, $price);
            $stmt->execute();
            $stmt->close();
        }

        // Clear cart
        $_SESSION['cart'] = [];

        // Redirect to thank you page
        header("Location: thank_you.php?order_id=$order_id");
        exit();
    }
}

// Get cart products
$cart_products = [];
$total_amount = 0;

if (!empty($_SESSION['cart'])) {
    $product_ids = array_keys($_SESSION['cart']);
    $placeholders = implode(',', array_fill(0, count($product_ids), '?'));
    $types = str_repeat('i', count($product_ids));

    $stmt = $conn->prepare("SELECT p.*, GROUP_CONCAT(c.name SEPARATOR ', ') as categories
                           FROM products p
                           LEFT JOIN product_categories pc ON p.id = pc.product_id
                           LEFT JOIN categories c ON pc.category_id = c.id
                           WHERE p.id IN ($placeholders)
                           GROUP BY p.id");
    $stmt->bind_param($types, ...$product_ids);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $row['quantity'] = $_SESSION['cart'][$row['id']];
        $row['subtotal'] = $row['price'] * $row['quantity'];
        $total_amount += $row['subtotal'];
        $cart_products[] = $row;
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Velvet Vogue</title>
    <style>
    /* (உங்க CSS same - change இல்லை) */
    :root {
        --bg: #ffffff;
        --text: #0b1220;
        --muted: rgba(11, 18, 32, 0.65);
        --border: rgba(11, 18, 32, 0.10);

        --blue: #1d9bf0;
        --green: #22c55e;
        --danger: #ef4444;

        --shadow-sm: 0 10px 25px rgba(0, 0, 0, 0.08);
        --shadow-md: 0 22px 55px rgba(0, 0, 0, 0.12);

        --radius-sm: 12px;
        --radius-md: 18px;
        --radius-lg: 24px;

        --transition: 220ms ease;
    }

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: 'Poppins', sans-serif;
        line-height: 1.6;
        color: var(--text);
        background:
            radial-gradient(1000px 520px at 10% -10%, rgba(29, 155, 240, 0.10), transparent 55%),
            radial-gradient(900px 520px at 110% 10%, rgba(34, 197, 94, 0.10), transparent 55%),
            #ffffff;
    }

    .container {
        width: 92%;
        max-width: 1200px;
        margin: 0 auto;
        padding: 26px 16px;
    }

    h1 {
        font-size: clamp(2rem, 3.2vw, 2.7rem);
        font-weight: 900;
        margin-bottom: 18px;
        background: linear-gradient(90deg, var(--blue), var(--green));
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
    }

    h2 {
        font-size: 1.35rem;
        font-weight: 900;
        margin-bottom: 12px;
    }

    .checkout-container {
        display: grid;
        grid-template-columns: 1.15fr 0.85fr;
        gap: 22px;
    }

    .cart-summary,
    .checkout-form {
        background: rgba(255, 255, 255, 0.85);
        border: 1px solid var(--border);
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow-sm);
        padding: 18px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin: 14px 0 10px;
        border-radius: 16px;
        overflow: hidden;
    }

    th,
    td {
        padding: 12px;
        border-bottom: 1px solid rgba(11, 18, 32, 0.08);
    }

    th {
        color: #fff;
        font-weight: 900;
        background: linear-gradient(135deg, var(--blue), var(--green));
    }

    .product-image {
        width: 70px;
        height: 70px;
        border-radius: 14px;
        object-fit: cover;
        margin-right: 10px;
    }

    td {
        font-weight: 700;
    }

    td input[type="number"] {
        width: 80px;
        padding: 10px;
        border-radius: 14px;
        border: 1px solid rgba(11, 18, 32, 0.14);
    }

    .total {
        font-size: 1.05rem;
        font-weight: 900;
        text-align: right;
        margin-top: 14px;
        padding-top: 12px;
        border-top: 1px solid rgba(11, 18, 32, 0.10);
    }

    .form-group {
        margin-bottom: 14px;
    }

    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: 900;
    }

    .form-group input,
    .form-group select,
    .form-group textarea {
        width: 100%;
        padding: 12px 14px;
        border-radius: 14px;
        border: 1px solid rgba(11, 18, 32, 0.14);
    }

    .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 12px 18px;
        border-radius: 999px;
        border: none;
        cursor: pointer;
        font-weight: 900;
        color: #fff;
        background: linear-gradient(135deg, var(--blue), var(--green));
    }

    .btn-danger {
        background: rgba(239, 68, 68, 0.10);
        color: rgba(127, 29, 29, 0.95);
        border: 1px solid rgba(239, 68, 68, 0.25);
    }

    .error {
        margin-bottom: 14px;
        padding: 12px 14px;
        border-radius: 16px;
        border: 1px solid rgba(239, 68, 68, 0.25);
        background: rgba(239, 68, 68, 0.08);
        font-weight: 800;
    }

    @media (max-width:980px) {
        .checkout-container {
            grid-template-columns: 1fr;
        }
    }
    </style>
</head>

<body>
    <div class="container">
        <h1>Checkout</h1>

        <?php if (!empty($errors)): ?>
        <div class="error">
            <?php foreach ($errors as $error): ?>
            <p><?= htmlspecialchars($error) ?></p>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <div class="checkout-container">
            <div class="cart-summary">
                <h2>Your Order</h2>

                <?php if (empty($cart_products)): ?>
                <p>Your cart is empty.</p>
                <?php else: ?>
                <form method="post" action="checkout.php">
                    <table>
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th>Subtotal</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($cart_products as $product): ?>
                            <tr>
                                <td>
                                    <?php if ($product['image_path']): ?>
                                    <img src="<?= htmlspecialchars($product['image_path']) ?>"
                                        alt="<?= htmlspecialchars($product['name']) ?>" class="product-image">
                                    <?php endif; ?>
                                    <strong><?= htmlspecialchars($product['name']) ?></strong><br>
                                    <?= htmlspecialchars($product['categories']) ?>
                                </td>
                                <td>$<?= number_format($product['price'], 2) ?></td>
                                <td>
                                    <input type="number" name="quantity[<?= $product['id'] ?>]"
                                        value="<?= $product['quantity'] ?>" min="1">
                                </td>
                                <td>$<?= number_format($product['subtotal'], 2) ?></td>
                                <td>
                                    <a href="checkout.php?remove_from_cart=<?= $product['id'] ?>"
                                        class="btn btn-danger">Remove</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>

                    <div class="total">
                        Total: $<?= number_format($total_amount, 2) ?>
                    </div>

                    <button type="submit" name="update_cart" class="btn">Update Cart</button>
                </form>
                <?php endif; ?>
            </div>

            <div class="checkout-form">
                <h2>Billing Details</h2>
                <form method="post" action="checkout.php">
                    <div class="form-group">
                        <label for="full_name">Full Name</label>
                        <input type="text" id="full_name" name="full_name" required
                            value="<?= isset($_POST['full_name']) ? htmlspecialchars($_POST['full_name']) : '' ?>">
                    </div>

                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" required
                            value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>">
                    </div>

                    <div class="form-group">
                        <label for="phone">Phone Number</label>
                        <input type="tel" id="phone" name="phone"
                            value="<?= isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : '' ?>">
                    </div>

                    <div class="form-group">
                        <label for="address">Street Address</label>
                        <textarea id="address" name="address" rows="3"
                            required><?= isset($_POST['address']) ? htmlspecialchars($_POST['address']) : '' ?></textarea>
                    </div>

                    <div class="form-group">
                        <label for="city">City</label>
                        <input type="text" id="city" name="city" required
                            value="<?= isset($_POST['city']) ? htmlspecialchars($_POST['city']) : '' ?>">
                    </div>

                    <div class="form-group">
                        <label for="zip">ZIP/Postal Code</label>
                        <input type="text" id="zip" name="zip" required
                            value="<?= isset($_POST['zip']) ? htmlspecialchars($_POST['zip']) : '' ?>">
                    </div>

                    <div class="form-group">
                        <label for="country">Country</label>
                        <select id="country" name="country" required>
                            <option value="">Select Country</option>
                            <option value="SL"
                                <?= (isset($_POST['country']) && $_POST['country'] == 'SL') ? 'selected' : '' ?>>Sri
                                Lanka</option>
                            <option value="US"
                                <?= (isset($_POST['country']) && $_POST['country'] == 'US') ? 'selected' : '' ?>>United
                                States</option>
                            <option value="UK"
                                <?= (isset($_POST['country']) && $_POST['country'] == 'UK') ? 'selected' : '' ?>>United
                                Kingdom</option>
                            <option value="CA"
                                <?= (isset($_POST['country']) && $_POST['country'] == 'CA') ? 'selected' : '' ?>>Canada
                            </option>
                        </select>
                    </div>

                    <h2>Payment Method</h2>
                    <div class="form-group">
                        <label>
                            <input type="radio" name="payment_method" value="credit_card" required
                                <?= (isset($_POST['payment_method']) && $_POST['payment_method'] == 'credit_card') ? 'checked' : '' ?>>
                            Credit Card
                        </label>
                        <label>
                            <input type="radio" name="payment_method" value="paypal"
                                <?= (isset($_POST['payment_method']) && $_POST['payment_method'] == 'paypal') ? 'checked' : '' ?>>
                            PayPal
                        </label>
                        <label>
                            <input type="radio" name="payment_method" value="bank_transfer"
                                <?= (isset($_POST['payment_method']) && $_POST['payment_method'] == 'bank_transfer') ? 'checked' : '' ?>>
                            Bank Transfer
                        </label>
                    </div>

                    <div class="form-group">
                        <label for="notes">Order Notes (optional)</label>
                        <textarea id="notes" name="notes"
                            rows="3"><?= isset($_POST['notes']) ? htmlspecialchars($_POST['notes']) : '' ?></textarea>
                    </div>

                    <button type="submit" name="checkout" class="btn"
                        <?= empty($cart_products) ? 'disabled' : '' ?>>Place Order</button>
                </form>
            </div>
        </div>
    </div>
</body>

</html>

<?php
$conn->close();
?>