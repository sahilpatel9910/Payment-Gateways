<?php
require_once '../../bootstrap.php';

$order_ref = $_GET['order_ref'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Cancelled - Square</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>
    <header class="header"><h1>Payment Cancelled (Square)</h1></header>
    <main class="container">
        <div class="card pad">
            <h3>Payment Cancelled</h3>
            <?php if ($order_ref): ?>
                <p><b>Order Reference:</b> <?php echo htmlspecialchars($order_ref); ?></p>
            <?php endif; ?>
            <p>Your payment was cancelled. No charges have been made to your account.</p>
            <p class="muted" style="margin-top:10px">
                You can return to your cart to try again or continue shopping.
            </p>
            <p style="margin-top:14px">
                <a class="btn-primary" href="../../pages/cart.php">Back to Cart</a>
                <a class="btn-secondary" href="../../index.php" style="margin-left:10px">Continue Shopping</a>
            </p>
        </div>
    </main>
</body>
</html>