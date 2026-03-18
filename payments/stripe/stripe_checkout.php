<?php
require_once '../../bootstrap.php';

/* Guard: must have items and a positive total */
if (!cart_items()) { header('Location: cart.php'); exit; }

$totalFloat = cart_total();
if ($totalFloat <= 0) { header('Location: cart.php'); exit; }

$orderRef = $_SESSION['order_ref'] ?? ('ORD'.date('YmdHis'));
$_SESSION['order_ref'] = $orderRef;

$amountCents = (int) round($totalFloat * 100);
$currency = strtolower(PAYPAL_CURRENCY); // "aud"
$customerEmail = $_SESSION['customer']['email'] ?? null;

/* Build form-encoded POST fields for Stripe Checkout session */
$post = [
  'mode' => 'payment',
  'payment_method_types[]' => 'card',

  // Single consolidated line item for the cart total (assignment-friendly)
  'line_items[0][price_data][currency]' => $currency,
  'line_items[0][price_data][unit_amount]' => $amountCents, // in cents
  'line_items[0][price_data][product_data][name]' => "Alice E-Bikes Order $orderRef",
  'line_items[0][quantity]' => 1,

  'success_url' => STRIPE_SUCCESS_URL . '?session_id={CHECKOUT_SESSION_ID}',
  'cancel_url'  => STRIPE_CANCEL_URL,

  // Optional niceties
  'billing_address_collection' => 'auto',
  'metadata[order_ref]' => $orderRef,
];

if ($customerEmail) {
  $post['customer_email'] = $customerEmail; // prefill email on Checkout
}

/* Call Stripe API using cURL (no SDK needed) */
$ch = curl_init(STRIPE_API_BASE . '/checkout/sessions');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($post));
curl_setopt($ch, CURLOPT_HTTPHEADER, [
  'Authorization: Bearer ' . STRIPE_TEST_SECRET,
  'Content-Type: application/x-www-form-urlencoded'
]);
$response = curl_exec($ch);
if ($response === false) {
  $err = curl_error($ch);
  curl_close($ch);
  die('Stripe connection error: ' . htmlspecialchars($err));
}
$code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

$data = json_decode($response, true);
if ($code >= 400 || empty($data['url'])) {
  echo "<pre>Stripe error ($code):\n" . htmlspecialchars($response) . "</pre>";
  exit;
}

/* Redirect user to Stripe-hosted Checkout */
header('Location: ' . $data['url']);
exit;
