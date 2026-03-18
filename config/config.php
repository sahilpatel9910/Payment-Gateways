<?php
/* ===========================
   PayPal configuration (Sandbox)
   - PAYPAL_ID: seller account (Business) that receives funds
   - PAYPAL_SANDBOX: use TRUE for testing; FALSE for going live
   - RETURN/CANCEL/NOTIFY:
       * RETURN  → browser redirect after user pays (PDT-like)
       * CANCEL  → browser redirect if user cancels at PayPal
       * NOTIFY  → server-to-server IPN callback (integrity)
   =========================== */

define('PAYPAL_ID', 'sb-wbg3s46259388@business.example.com'); // Sandbox Business email
define('PAYPAL_SANDBOX', true);

// IMPORTANT: PayPal's IPN service cannot call "localhost". Use 127.0.0.1 for local dev.
define('PAYPAL_RETURN_URL', 'http://localhost/Assign-02/Q1/pages/success.php');
define('PAYPAL_CANCEL_URL', 'http://localhost/Assign-02/Q1/pages/cancel.php');
define('PAYPAL_NOTIFY_URL', 'http://localhost/Assign-02/Q1/payments/paypal/ipn.php');

define('PAYPAL_CURRENCY', 'AUD');

// Auto-select the correct PayPal endpoint
define('PAYPAL_URL', (PAYPAL_SANDBOX === true)
  ? 'https://www.sandbox.paypal.com/cgi-bin/webscr'
  : 'https://www.paypal.com/cgi-bin/webscr');






/* ===========================
   Stripe configuration (TEST)
   - Use your Stripe Test API keys.
   - We use Stripe Checkout (hosted), so no card fields on our site.
   =========================== */
define('STRIPE_USE_TEST', true);
define('STRIPE_TEST_SECRET', '');        // <-- put your Test Secret key here
define('STRIPE_TEST_PUBLISHABLE', '');   // <-- not used in this flow, but kept for completeness
define('STRIPE_API_BASE', 'https://api.stripe.com/v1');
define('STRIPE_SUCCESS_URL', 'http://localhost/Assign-02/Q1/payments/stripe/stripe_success.php');
define('STRIPE_CANCEL_URL',  'http://localhost/Assign-02/Q1/payments/stripe/stripe_cancel.php');

/* ===========================
   SQUARE PAYMENT CONFIGURATION
   - We use Square Checkout API (hosted), so no card fields on our site.
   =========================== */
define('SQUARE_USE_SANDBOX', true);
define('SQUARE_SANDBOX_ACCESS_TOKEN', ''); // <-- put your Test Access Token here
define('SQUARE_SANDBOX_APPLICATION_ID', ''); // <-- put your Test Application ID here
define('SQUARE_SANDBOX_APPLICATION_SECRET', ''); // <-- put your Test Application Secret here
define('SQUARE_LOCATION_ID', 'LPDQTRHJ84Z2V');
define('SQUARE_API_BASE', 'https://connect.squareupsandbox.com/v2');
// Use Apache (XAMPP) default localhost path for redirects.
// If you prefer the built-in PHP server on port 8080, switch back to that URL.
define('SQUARE_SUCCESS_URL', 'http://localhost/Assign-02/Q1/payments/square/square_success.php');
define('SQUARE_CANCEL_URL', 'http://localhost/Assign-02/Q1/payments/square/square_cancel.php');








