<?php
/* ===========================
   SQUARE CHECKOUT INTEGRATION
   
   This file handles the Square payment checkout process using Square's hosted Checkout API.
   It creates a payment link that redirects users to Square's secure payment page.
   
   Flow:
   1. Validate cart and total amount
   2. Generate unique order reference
   3. Initialize Square client with sandbox credentials
   4. Create payment link with order details
   5. Redirect user to Square's hosted checkout page
   
   Security Features:
   - No sensitive card data handled on our server
   - Square handles PCI compliance
   - Idempotency keys prevent duplicate payments
   - Session-based cart validation
   =========================== */

// Start session to access cart data and store order reference
session_start();

// Load application bootstrap (contains cart functions and configuration)
require_once '../../bootstrap.php';

// Load Square SDK via Composer autoloader
require_once '../../vendor/autoload.php';

// Import required Square SDK classes for payment processing
use Square\SquareClient;                                          // Main Square API client
use Square\Environments;                                          // Environment constants (Sandbox/Production)
use Square\Checkout\PaymentLinks\Requests\CreatePaymentLinkRequest; // Payment link creation request
use Square\Types\QuickPay;                                        // Quick payment configuration
use Square\Types\Money;                                           // Money amount and currency handling
use Square\Types\CheckoutOptions;                                 // Checkout behavior options

/* ===========================
   VALIDATION & SECURITY CHECKS
   =========================== */

// Guard clause: Ensure cart has items before proceeding
if (!cart_items()) {
    // Redirect to cart page with error message if cart is empty
    header('Location: ../../pages/cart.php?error=empty_cart');
    exit;
}

// Calculate total amount from cart items
$totalFloat = cart_total();

// Guard clause: Ensure total is positive (prevents $0 or negative payments)
if ($totalFloat <= 0) {
    // Redirect to cart page with error message if total is invalid
    header('Location: ../../pages/cart.php?error=invalid_total');
    exit;
}

/* ===========================
   ORDER REFERENCE GENERATION
   =========================== */

// Generate unique order reference for tracking and identification
// Format: ORDER_[timestamp]_[random_number] (e.g., ORDER_1703123456_7892)
$order_ref = 'ORDER_' . time() . '_' . rand(1000, 9999);

// Store order reference in session for later use in success/cancel pages
$_SESSION['order_ref'] = $order_ref;

/* ===========================
   SQUARE CLIENT INITIALIZATION
   =========================== */

// Initialize Square API client with sandbox credentials
// This client handles all communication with Square's payment APIs
$client = new SquareClient(
    SQUARE_SANDBOX_ACCESS_TOKEN,              // Authentication token from config.php
    null,                                     // No additional authentication needed
    ['baseUrl' => Environments::Sandbox->value] // Use sandbox environment for testing
);


try {
    /* Step 1: Create Money object with amount and currency */
    $money = new Money([
        'amount' => $totalFloat * 100,        // Convert dollars to cents (Square requires cents)
        'currency' => PAYPAL_CURRENCY         // Use AUD currency from config (reusing PayPal config)
    ]);
    
    /* Step 2: Configure QuickPay object with payment details */
    $quickPay = new QuickPay([
        'name' => 'Order Payment - ' . $order_ref,  // Display name on Square checkout page
        'priceMoney' => $money,                      // Amount and currency object
        'locationId' => SQUARE_LOCATION_ID           // Square location ID from config
    ]);
    
    /* Step 3: Set checkout options including redirect URLs */
    $checkoutOptions = new CheckoutOptions([
        // Success redirect URL with order reference and total amount as parameters
        // This ensures we can display correct info even if session is cleared
        'redirectUrl' => SQUARE_SUCCESS_URL . '?order_ref=' . $order_ref . '&total=' . $totalFloat
    ]);
    
    /* Step 4: Build the complete payment link request */
    $request = new CreatePaymentLinkRequest([
        'idempotencyKey' => uniqid('square_', true), // Unique key prevents duplicate payments
        'quickPay' => $quickPay,                     // Payment configuration
        'checkoutOptions' => $checkoutOptions        // Redirect and behavior options
    ]);
    
    /* Step 5: Send request to Square API to create payment link */
    $response = $client->checkout->paymentLinks->create($request);
    
    /* ===========================
       RESPONSE HANDLING & REDIRECT
       =========================== */
    
    // Check if Square API returned any errors
    $errors = $response->getErrors();
    
    if (empty($errors)) {
        /* SUCCESS PATH: Payment link created successfully */
        
        // Extract the payment link object from response
        $paymentLink = $response->getPaymentLink();
        
        // Verify we received a valid payment URL
        if ($paymentLink && $paymentLink->getUrl()) {
            // Redirect user to Square's hosted checkout page
            // User will complete payment on Square's secure servers
            header('Location: ' . $paymentLink->getUrl());
            exit;
        } else {
            // Edge case: Response successful but no URL provided
            echo "Error: Payment link URL not found in response.";
        }
    } else {
        /* ERROR PATH: Square API returned validation errors */
        
        echo "Error creating payment link: ";
        // Display all error details returned by Square API
        foreach ($errors as $error) {
            echo $error->getDetail() . " ";
        }
    }
    
} catch (Exception $e) {
    /* ===========================
       EXCEPTION HANDLING & DEBUGGING
       =========================== */
    
    // Display comprehensive error information for debugging
    echo "<h3>Square API Error Details:</h3>";
    echo "<p><strong>Exception Message:</strong> " . $e->getMessage() . "</p>";
    
    // Show current configuration for troubleshooting
    echo "<p><strong>Current Configuration:</strong></p>";
    echo "<ul>";
    echo "<li>Access Token: " . substr(SQUARE_SANDBOX_ACCESS_TOKEN, 0, 10) . "...</li>";  // Partial token for security
    echo "<li>Application ID: " . SQUARE_SANDBOX_APPLICATION_ID . "</li>";
    echo "<li>Location ID: " . SQUARE_LOCATION_ID . "</li>";
    echo "<li>Environment: " . (SQUARE_USE_SANDBOX ? 'Sandbox' : 'Production') . "</li>";
    echo "<li>Success URL: " . SQUARE_SUCCESS_URL . "</li>";
    echo "<li>Cancel URL: " . SQUARE_CANCEL_URL . "</li>";
     echo "</ul>";
}

/* ===========================
   END OF SQUARE CHECKOUT PROCESSING
   
   Summary of what happens after this file:
   1. User is redirected to Square's hosted checkout page
   2. User enters payment details on Square's secure servers
   3. Square processes the payment
   4. User is redirected back to our success page with order reference
   5. Success page displays payment confirmation and clears cart
   
   Key Benefits of this approach:
   - PCI compliance handled by Square
   - No sensitive card data on our servers
   - Reduced security risks
   - Professional checkout experience
   - Mobile-optimized payment flow
   =========================== */
?>