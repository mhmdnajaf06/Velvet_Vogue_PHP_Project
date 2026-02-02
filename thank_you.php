<?php
session_start();

// Database connection
$conn = new mysqli("localhost", "root", "", "velvet_vouge_admin");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if order_id is provided
if (!isset($_GET['order_id']) || !is_numeric($_GET['order_id'])) {
    header("Location: index.php");
    exit();
}

$order_id = (int)$_GET['order_id'];

// Get order details
$order_stmt = $conn->prepare("SELECT o.*, u.full_name, u.email FROM orders o 
                             LEFT JOIN users u ON o.user_id = u.id 
                             WHERE o.id = ?");
$order_stmt->bind_param("i", $order_id);
$order_stmt->execute();
$order_result = $order_stmt->get_result();

if ($order_result->num_rows === 0) {
    header("Location: index.php");
    exit();
}

$order = $order_result->fetch_assoc();

// Get order items
$items_stmt = $conn->prepare("SELECT oi.*, p.name, p.image_path 
                             FROM order_items oi 
                             JOIN products p ON oi.product_id = p.id 
                             WHERE oi.order_id = ?");
$items_stmt->bind_param("i", $order_id);
$items_stmt->execute();
$items_result = $items_stmt->get_result();
$order_items = $items_result->fetch_all(MYSQLI_ASSOC);

// Calculate total (in case it's needed for display)
$total_amount = 0;
foreach ($order_items as $item) {
    $total_amount += $item['price'] * $item['quantity'];
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmation - Velvet Vogue</title>
    <style>
    /* =========================
   VELVET VOUGE - THANK YOU PAGE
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
        padding: 28px 0;
    }

    /* MAIN CONTAINER (your existing .container) */
    .container {
        max-width: 980px;
        margin: 40px auto;
        padding: 26px;
        background: rgba(255, 255, 255, 0.88);
        border-radius: var(--radius-lg);
        border: 1px solid rgba(11, 18, 32, 0.10);
        box-shadow: var(--shadow-md);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
    }

    /* TITLE */
    h1 {
        text-align: center;
        font-size: clamp(1.9rem, 3.5vw, 2.6rem);
        font-weight: 950;
        margin-bottom: 14px;
        background: linear-gradient(135deg, var(--blue), var(--green));
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
    }

    /* SUCCESS ICON */
    .success-icon {
        text-align: center;
        font-size: 64px;
        margin: 12px 0 10px;
        font-weight: 950;
        line-height: 1;
        background: linear-gradient(135deg, var(--blue), var(--green));
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
        text-shadow: 0 18px 55px rgba(29, 155, 240, 0.18);
    }

    /* CENTER TEXT PARAGRAPH */
    .container>p {
        text-align: center;
        color: rgba(11, 18, 32, 0.78);
        font-weight: 650;
        margin-top: 8px;
    }

    /* ORDER SUMMARY BOX */
    .order-summary {
        margin: 26px 0 12px;
        padding: 20px;
        border-radius: var(--radius-md);
        border: 1px solid rgba(11, 18, 32, 0.10);
        background:
            linear-gradient(135deg, rgba(29, 155, 240, 0.10), rgba(34, 197, 94, 0.10));
    }

    /* SECTION TITLES */
    .order-summary h2 {
        font-size: 1.55rem;
        font-weight: 950;
        margin-bottom: 14px;
        color: rgba(11, 18, 32, 0.95);
    }

    .order-summary h3 {
        font-size: 1.15rem;
        font-weight: 950;
        margin: 18px 0 12px;
        color: rgba(11, 18, 32, 0.92);
        position: relative;
        padding-left: 12px;
    }

    .order-summary h3::before {
        content: '';
        position: absolute;
        left: 0;
        top: 5px;
        width: 5px;
        height: 16px;
        border-radius: 999px;
        background: linear-gradient(135deg, var(--blue), var(--green));
    }

    /* ORDER DETAILS GRID */
    .order-details {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 18px;
        margin: 10px 0 16px;
    }

    /* DETAIL CARD */
    .detail-group {
        background: rgba(255, 255, 255, 0.85);
        border: 1px solid rgba(11, 18, 32, 0.10);
        border-radius: var(--radius-md);
        padding: 16px;
        box-shadow: var(--shadow-sm);
    }

    .detail-group h3 {
        margin: 0 0 10px;
        padding-left: 0;
    }

    .detail-group h3::before {
        display: none;
    }

    .detail-group p {
        margin: 8px 0;
        color: rgba(11, 18, 32, 0.78);
        font-weight: 650;
    }

    /* STATUS BADGE */
    .order-status {
        padding: 8px 14px;
        border-radius: 999px;
        display: inline-block;
        font-weight: 900;
        font-size: 0.85rem;
        border: 1px solid rgba(255, 255, 255, 0.55);
        box-shadow: 0 12px 28px rgba(0, 0, 0, 0.10);
        text-transform: capitalize;
    }

    /* Match your existing classes */
    .status-pending {
        background: rgba(245, 158, 11, 0.18);
        color: #8a5a00;
        border-color: rgba(245, 158, 11, 0.35);
    }

    .status-processing {
        background: rgba(29, 155, 240, 0.18);
        color: #0b5d91;
        border-color: rgba(29, 155, 240, 0.35);
    }

    .status-shipped {
        background: rgba(99, 102, 241, 0.18);
        color: #2b2f95;
        border-color: rgba(99, 102, 241, 0.35);
    }

    .status-delivered {
        background: rgba(34, 197, 94, 0.18);
        color: #166534;
        border-color: rgba(34, 197, 94, 0.35);
    }

    .status-cancelled {
        background: rgba(239, 68, 68, 0.18);
        color: #991b1b;
        border-color: rgba(239, 68, 68, 0.35);
    }

    /* TABLE */
    table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        overflow: hidden;
        border-radius: var(--radius-md);
        border: 1px solid rgba(11, 18, 32, 0.10);
        background: rgba(255, 255, 255, 0.92);
        box-shadow: var(--shadow-sm);
        margin-top: 10px;
    }

    th,
    td {
        padding: 12px 12px;
        text-align: left;
        border-bottom: 1px solid rgba(11, 18, 32, 0.08);
        vertical-align: middle;
        color: rgba(11, 18, 32, 0.78);
        font-weight: 650;
    }

    th {
        background: linear-gradient(135deg, var(--blue), var(--green));
        color: #fff;
        font-weight: 950;
        border-bottom: none;
    }

    tbody tr:hover {
        background: rgba(29, 155, 240, 0.06);
    }

    .product-image {
        width: 56px;
        height: 56px;
        object-fit: cover;
        border-radius: 12px;
        margin-right: 10px;
        vertical-align: middle;
        box-shadow: 0 10px 24px rgba(0, 0, 0, 0.10);
    }

    /* TOTAL */
    .total {
        font-size: 1.05rem;
        font-weight: 950;
        text-align: right;
        margin-top: 14px;
        color: rgba(11, 18, 32, 0.90);
    }

    .total p {
        display: inline-flex;
        gap: 8px;
        background: rgba(255, 255, 255, 0.82);
        border: 1px solid rgba(11, 18, 32, 0.10);
        padding: 10px 14px;
        border-radius: 999px;
        box-shadow: var(--shadow-sm);
    }

    /* BUTTON */
    .btn {
        display: inline-block;
        padding: 12px 22px;
        border-radius: 999px;
        text-decoration: none;
        font-weight: 950;
        color: #fff;
        background: linear-gradient(135deg, var(--blue), var(--green));
        box-shadow: 0 18px 45px rgba(29, 155, 240, 0.18), 0 18px 45px rgba(34, 197, 94, 0.14);
        transition: transform var(--transition), filter var(--transition);
    }

    .btn:hover {
        transform: translateY(-2px);
        filter: brightness(0.98);
    }

    /* FINAL CENTER AREA */
    .container>div[style*="text-align: center"] {
        margin-top: 18px;
    }

    .container>div[style*="text-align: center"] p {
        color: rgba(11, 18, 32, 0.72);
        font-weight: 700;
    }

    /* RESPONSIVE */
    @media (max-width: 768px) {
        .container {
            padding: 18px;
            margin: 22px auto;
        }

        .order-details {
            grid-template-columns: 1fr;
        }

        th,
        td {
            padding: 10px;
        }

        .product-image {
            width: 48px;
            height: 48px;
        }
    }
    </style>
</head>

<body>
    <div class="container">
        <div class="success-icon">✓</div>
        <h1>Thank You for Your Order!</h1>

        <p style="text-align: center;">Your order has been received and is being processed. We've sent a confirmation
            email to <strong><?= htmlspecialchars($order['email']) ?></strong>.</p>

        <div class="order-summary">
            <h2>Order Summary</h2>

            <div class="order-details">
                <div class="detail-group">
                    <h3>Order Information</h3>
                    <p><strong>Order Number:</strong> #<?= $order['id'] ?></p>
                    <p><strong>Date:</strong> <?= date('F j, Y', strtotime($order['created_at'])) ?></p>
                    <p><strong>Status:</strong> <span
                            class="order-status status-<?= $order['status'] ?>"><?= ucfirst($order['status']) ?></span>
                    </p>
                </div>

                <div class="detail-group">
                    <h3>Customer Information</h3>
                    <p><strong>Name:</strong> <?= htmlspecialchars($order['full_name']) ?></p>
                    <p><strong>Email:</strong> <?= htmlspecialchars($order['email']) ?></p>
                </div>
            </div>

            <h3>Order Items</h3>
            <table>
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($order_items as $item): ?>
                    <tr>
                        <td>
                            <?php if ($item['image_path']): ?>
                            <img src="<?= htmlspecialchars($item['image_path']) ?>"
                                alt="<?= htmlspecialchars($item['name']) ?>" class="product-image">
                            <?php endif; ?>
                            <?= htmlspecialchars($item['name']) ?>
                        </td>
                        <td>$<?= number_format($item['price'], 2) ?></td>
                        <td><?= $item['quantity'] ?></td>
                        <td>$<?= number_format($item['price'] * $item['quantity'], 2) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <div class="total">
                <p><strong>Total:</strong> $<?= number_format($order['total_amount'], 2) ?></p>
            </div>
        </div>

        <div style="text-align: center;">
            <p>We'll send you shipping confirmation when your order is on its way!</p>
            <a href="index.php" class="btn">Continue Shopping</a>
        </div>
    </div>
</body>

</html>

<?php
$conn->close();
?>