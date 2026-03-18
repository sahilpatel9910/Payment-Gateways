// gpay.js


// Creates the Google Payments client (TEST).

// Checks readiness, renders the button.

// Builds the PaymentDataRequest (amount, currency, networks).

// Handles authorization callback and posts the (test) token to the server.

// Redirects to gpay_complete.php for a success page.

// --- API version ---
const baseRequest = { apiVersion: 2, apiVersionMinor: 0 };

// --- Tokenization (TEST/example gateway for demo purposes) ---
const tokenizationSpecification = {
  type: 'PAYMENT_GATEWAY',
  parameters: { gateway: 'example', gatewayMerchantId: 'exampleGatewayMerchantId' }
};

// --- Supported networks + auth methods ---
const allowedCardNetworks = ["AMEX", "DISCOVER", "INTERAC", "JCB", "MASTERCARD", "VISA"];
const allowedCardAuthMethods = ["PAN_ONLY", "CRYPTOGRAM_3DS"];

// --- Allowed payment methods (CARD) ---
const baseCardPaymentMethod = {
  type: 'CARD',
  parameters: { allowedAuthMethods: allowedCardAuthMethods, allowedCardNetworks: allowedCardNetworks }
};
const cardPaymentMethod = Object.assign({}, baseCardPaymentMethod, {
  tokenizationSpecification: tokenizationSpecification
});

// --- PaymentsClient (TEST) + authorized callback ---
let paymentsClient = null;
function getGooglePaymentsClient() {
  if (paymentsClient === null) {
    paymentsClient = new google.payments.api.PaymentsClient({
      environment: 'TEST',
      paymentDataCallbacks: { onPaymentAuthorized }
    });
  }
  return paymentsClient;
}

// --- readiness to pay ---
function getGoogleIsReadyToPayRequest() {
  return Object.assign({}, baseRequest, { allowedPaymentMethods: [baseCardPaymentMethod] });
}
function onGooglePayLoaded() {
  const pc = getGooglePaymentsClient();
  pc.isReadyToPay(getGoogleIsReadyToPayRequest())
    .then(res => { if (res.result) addGooglePayButton(); })
    .catch(console.error);
}

// --- render the GPay button ---
function addGooglePayButton() {
  const pc = getGooglePaymentsClient();
  const button = pc.createButton({ onClick: onGooglePaymentButtonClicked, allowedPaymentMethods: [baseCardPaymentMethod] });
  document.getElementById('gpay-btn-wrap').appendChild(button);
}

// --- PaymentDataRequest (transactionInfo + merchantInfo) ---
function getGoogleTransactionInfo() {
  return {
    totalPriceStatus: 'FINAL',
    totalPrice: window.GPAY_TOTAL,
    currencyCode: window.GPAY_CURRENCY
  };
}
function getGooglePaymentDataRequest() {
  const req = Object.assign({}, baseRequest);
  req.allowedPaymentMethods = [cardPaymentMethod];
  req.transactionInfo = getGoogleTransactionInfo();
  req.merchantInfo = { merchantName: 'Example Merchant' }; // TEST merchant
  req.callbackIntents = ["PAYMENT_AUTHORIZATION"];
  return req;
}

// --- open Google Pay sheet on click ---
function onGooglePaymentButtonClicked() {
  const request = getGooglePaymentDataRequest();
  const pc = getGooglePaymentsClient();
  pc.loadPaymentData(request)
    .then(paymentData => processPayment(paymentData))
    .catch(console.error);
}

// --- authorize + process (test) ---
function onPaymentAuthorized(paymentData) {
  // Return a Promise with SUCCESS | ERROR so the sheet can close or display an error
  return new Promise((resolve) => {
    processPayment(paymentData)
      .then(() => resolve({ transactionState: 'SUCCESS' }))
      .catch(() => resolve({
        transactionState: 'ERROR',
        error: { intent: 'PAYMENT_AUTHORIZATION', message: 'Authorization failed', reason: 'PAYMENT_DATA_INVALID' }
      }));
  });
}


//Simulates sending token + order details to server, then redirects to success page.

function processPayment(paymentData) {
  // In production: send token to your gateway; here we simulate + notify server
  return new Promise((resolve, reject) => {
    try {
      const token = paymentData.paymentMethodData.tokenizationData.token;
      fetch('../../payments/gpay/gpay_complete.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          orderRef: window.GPAY_ORDER_REF,
          amount: window.GPAY_TOTAL,
          currency: window.GPAY_CURRENCY,
          token
        })
      })
      .then(() => { window.location.href = '../../payments/gpay/gpay_complete.php?ok=1'; resolve({}); })
      .catch(reject);
    } catch (e) { reject(e); }
  });
}

// expose loader
window.onGooglePayLoaded = onGooglePayLoaded;
