<?php
// Include PayPal config constants
include_once '../../config/config.php';

/* ===========================
   PayPal IPN Listener (Server-to-Server Verification)
   Why IPN?
   - Confirms the payment with PayPal directly (prevents tampering with browser return)
   - We only treat an order as "paid" if IPN == VERIFIED and fields match.
   =========================== */

// 1) Read raw POST from PayPal (the notification)
$raw_post_data  = file_get_contents('php://input');
$raw_post_array = explode('&', $raw_post_data);
$myPost = [];
foreach ($raw_post_array as $keyval) {
  $kv = explode('=', $keyval);
  if (count($kv) == 2) $myPost[$kv[0]] = urldecode($kv[1]);
}

// 2) Build the validation payload we send back to PayPal
$req = 'cmd=_notify-validate';
foreach ($myPost as $key => $value) {
  $req .= "&$key=" . urlencode($value);
}

// 3) POST back to PayPal to validate (same endpoint as payments; sandbox/live via config)
$paypalURL = PAYPAL_URL;
$ch = curl_init($paypalURL);
if ($ch === false) exit;
curl_setopt($ch, CURLOPT_HTTP_VERSION, CURL_HTTP_VERSION_1_1);
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, $req);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 1);
curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 2);
curl_setopt($ch, CURLOPT_FORBID_REUSE, 1);
curl_setopt($ch, CURLOPT_HTTPHEADER, array('Connection: Close'));

$res = curl_exec($ch);
if ($res === false) { curl_close($ch); exit; }
curl_close($ch);
$res = trim($res);

// 4) Inspect validation result
if (strcmp($res, "VERIFIED") === 0) {
  // Extract important fields from PayPal's POST.
  $item_name        = $_POST['item_name']      ?? '';
  $item_number      = $_POST['item_number']    ?? '';  // should match our orderRef
  $payment_status   = $_POST['payment_status'] ?? '';
  $payment_amount   = $_POST['mc_gross']       ?? '';
  $payment_currency = $_POST['mc_currency']    ?? '';
  $txn_id           = $_POST['txn_id']         ?? '';
  $receiver_email   = $_POST['receiver_email'] ?? '';
  $payer_email      = $_POST['payer_email']    ?? '';

  /* Basic integrity checks (recommended):
     - receiver_email must be OUR business email (not someone else's)
     - payment_status must be Completed
     - currency must match our config (AUD)
     - (optional) compare amount vs server-side order by $item_number / orderRef
     - (optional) ensure txn_id not processed before (prevent replay/double credit)
  */
  $okReceiver = (strcasecmp($receiver_email, PAYPAL_ID) === 0);
  $okStatus   = ($payment_status === 'Completed');
  $okCurrency = ($payment_currency === PAYPAL_CURRENCY);

  if ($okReceiver && $okStatus && $okCurrency) {
    // For the assignment: echo values so you can screenshot "VERIFIED" + fields.
    // In production: write to DB, mark order paid, send emails, etc.
    echo "VERIFIED<br>";
    foreach ($_POST as $k => $v) {
      echo htmlspecialchars($k) . " = " . htmlspecialchars($v) . "<br>";
    }
  } else {
    // VERIFIED but our checks failed: do not fulfill the order
    echo "VERIFIED but business/status/currency check failed";
  }

} elseif (strcmp($res, "INVALID") === 0) {
  // The IPN did NOT validate with PayPal → treat as suspicious
  echo "The response from IPN was: <b>$res</b>";
}

// Always return 200 OK so PayPal doesn't retry aggressively
http_response_code(200);
