<?php
/* This page displays the "Thanks" screen using PayPal's return (PDT-like) query params.
   IMPORTANT:
   - Data in the browser URL can be tampered with; do not "trust" it for fulfillment.
   - The real integrity check is in ipn.php (server-to-server VERIFIED).
*/
include '../config/config.php';

$txn_id         = $_GET['tx'] ?? '';
$payment_gross  = $_GET['amt'] ?? '';
$currency_code  = $_GET['cc'] ?? '';
$payment_status = $_GET['st'] ?? '';
$order_ref      = $_GET['item_number'] ?? ''; // we send our order ref as item_number in checkout.php
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Payment Info</title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<header class="header"><h1>Payment Result</h1></header>
<main class="container">
  <?php if ($txn_id): ?>
    <div class="card pad">
      <h3>Payment Successful</h3>
      <p><b>Transaction ID:</b> <?php echo htmlspecialchars($txn_id); ?></p>
      <p><b>Paid Amount:</b> <?php echo htmlspecialchars($payment_gross).' '.htmlspecialchars($currency_code); ?></p>
      <p><b>Payment Status:</b> <?php echo htmlspecialchars($payment_status); ?></p>
      <p><b>Order Ref:</b> <?php echo htmlspecialchars($order_ref); ?></p>
      <p class="muted" style="margin-top:10px">
        Note: This page shows PDT data. Final verification happens server-side via IPN.
      </p>
      <p style="margin-top:14px"><a class="btn-primary" href="../index.php">Continue Shopping</a></p>
    </div>
  <?php else: ?>
    <div class="card pad">
      <h3>Payment failed or missing transaction data.</h3>
      <p style="margin-top:14px"><a class="btn-primary" href="index.php">Back to Home</a></p>
    </div>
  <?php endif; ?>
</main>
</body>
</html>
