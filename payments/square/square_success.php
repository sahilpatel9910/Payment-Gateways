<?php
require_once '../../bootstrap.php';

$order_ref = $_GET['order_ref'] ?? '';
if ($order_ref === '') {
    header('Location: ../../pages/cart.php?error=missing_order_ref');
    exit;
}

// Get total from URL parameter first, then fallback to session
$display_total = $_GET['total'] ?? ($_SESSION['total'] ?? 0);
$cart_items = $_SESSION['cart'] ?? [];

// Clear cart and order reference on success page (demo)
$_SESSION['cart'] = [];
unset($_SESSION['total']);
unset($_SESSION['order_ref']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Success - Square</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <script>
        // Auto-redirect after 5 seconds if coming from Square testing panel
        document.addEventListener('DOMContentLoaded', function() {
            const urlParams = new URLSearchParams(window.location.search);
            const orderRef = urlParams.get('order_ref');
            
            if (orderRef) {
                // Show a countdown for better UX
                let countdown = 5;
                const countdownElement = document.getElementById('countdown');
                
                const timer = setInterval(function() {
                    countdown--;
                    if (countdownElement) {
                        countdownElement.textContent = countdown;
                    }
                    
                    if (countdown <= 0) {
                        clearInterval(timer);
                        // Optional: redirect to main page after showing success
                        // window.location.href = '../../index.php';
                    }
                }, 1000);
            }
        });
    </script>
</head>
<body>
    <header class="header"><h1>Payment Successful (Square — Test)</h1></header>
    <main class="container">
        <div class="card pad">
            <h3>Payment Successful!</h3>
            <p><b>Order Reference:</b> <?php echo htmlspecialchars($order_ref); ?></p>
            <p><b>Total Amount:</b> $<?php echo number_format($display_total, 2); ?></p>
            <p><b>Payment Method:</b> Square</p>
            <p class="muted" style="margin-top:10px">
                Thank you for your payment! Your order has been processed successfully.
            </p>
            <div style="margin-top:14px; text-align: center;">
                <p class="muted">
                    <small>Note: In Square's sandbox testing environment, you may need to manually click the redirect link. 
                    In production, customers will be automatically redirected.</small>
                </p>
                <p><a class="btn-primary" href="../../index.php">Continue Shopping</a></p>
            </div>
        </div>
    </main>
</body>
</html>