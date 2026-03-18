<?php // Simple cancel page for Stripe flow ?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Stripe Payment Cancelled</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>
<header class="header"><h1>Payment Cancelled</h1></header>
<main class="container">
  <div class="card pad">
    <p>No charges were made. You can try again or choose another method.</p>
    <p style="margin-top:14px">
      <a class="btn-primary" href="checkout.php">Back to Checkout</a>
      <a href="../../index.php" class="btn btn-primary">Continue Shopping</a>
      <a href="../../pages/cart.php" class="btn btn-secondary">Back to Cart</a>
    </p>
  </div>
</main>
</body>
</html>
