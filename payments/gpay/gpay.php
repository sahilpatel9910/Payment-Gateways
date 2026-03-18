<?php
require_once '../../bootstrap.php';
if (!cart_items()) { header('Location: ../../pages/cart.php'); exit; }

$total      = number_format(cart_total(), 2, '.', '');
$currency   = PAYPAL_CURRENCY;               // reuse AUD
$orderRef   = $_SESSION['order_ref'] ?? ('ORD'.date('YmdHis'));
$_SESSION['order_ref'] = $orderRef;
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Google Pay — Alice E-Bikes</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>
<header class="header">
  <h1>Google Pay</h1>
  <nav><a class="btn-pill" href="checkout.php">← Back to Checkout</a></nav>
</header>

<main class="container">
  <div class="card pad">
    <h3>Order Total</h3>
    <p style="font-weight:800">$<?php echo $total.' '.$currency; ?></p>
    <p class="muted">Order Ref: <?php echo htmlspecialchars($orderRef); ?></p>
    <div id="gpay-btn-wrap" style="margin-top:14px"></div>
  </div>
</main>

<script>
  // Expose values to gpay.js
  window.GPAY_TOTAL     = "<?php echo $total; ?>";
  window.GPAY_CURRENCY  = "<?php echo $currency; ?>";
  window.GPAY_ORDER_REF = "<?php echo htmlspecialchars($orderRef); ?>";
</script>

<script src="../../assets/js/gpay.js"></script>
<script async src="https://pay.google.com/gp/p/js/pay.js" onload="onGooglePayLoaded()"></script>
</body>
</html>
