<div class="page-heading contact-heading header-text">
  <div class="container">
    <div class="row">
      <div class="col-md-12">
        <div class="text-content">
          <h2>Complete Purchase</h2>
        </div>
      </div>
    </div>
  </div>
</div>

<section class="h-100 gradient-custom-checkout">
  <div class="container py-5">
    <div class="row d-flex justify-content-center my-4">

      <div class="col-md-4">
        <ol class="list-group list-group-flush">
        <?php if (isset($_SESSION['cart']['items']) && !empty($_SESSION['cart']['items'])) : ?>
            <?php foreach ($_SESSION['cart']['items'] as $product) : ?>
              <li class="list-group-item d-flex justify-content-between align-items-start">
                <div class="ms-2 me-auto">
                  <div class="fw-bold"><?php echo $product['name']; ?></div>
                  Quantity: <strong><?php echo $product['quantity']; ?></strong>
                </div>
                <span class="badge text-bg-primary rounded-pill"><?php echo $product['product_total'];?> &euro;</span>
              </li>
            <?php endforeach; ?>
        <?php endif; ?>
          <li class="list-group-item d-flex justify-content-between align-items-start">
            <div class="ms-2 me-auto">
              <div class="fw">Items : <?php echo $_SESSION['cart']['cart_quantity_total'] ?? 0; ?></div>
            </div>
            <span class="badge text-bg-primary rounded-pill">Total:
                <?php echo $_SESSION['cart']['cart_price_total'] ?? 0; ?> &euro;
            </span>
          </li>
        </ol>
      </div>

      <div class="col-md-4">
        <!-- Set up a container element for the button -->
        <div id="paypal-button-container"></div>
        
        <!-- Paypal -->
        <?php if ($data['cartObj']->getPaymentProvider() instanceof \Config\Payment\Paypal ): ?>
          <?php if (isset($_SESSION['cart']['items']) && !empty($_SESSION['cart']['items'])): ?>

        <!-- Paypal -->
        <?php if ($data['cartObj']->getPaymentProvider() instanceof \Config\Payment\Paypal) : ?>
            <?php if (isset($_SESSION['cart']['items']) && !empty($_SESSION['cart']['items'])) : ?>
              <!-- Include the PayPal JavaScript SDK -->
              <script src="https://www.paypal.com/sdk/js?client-id=
                  <?php echo $data['cartObj']->getPaymentProviderCredentials()['client_id'];?>&currency=USD">
              </script>
              <script>
                let total_amount = <?php echo $_SESSION['cart']['cart_price_total']; ?>;
                  // Render the PayPal button into #paypal-button-container
                  paypal.Buttons({
                    // Call your server to set up the transaction
                    createOrder: function(data, actions) {
                        return fetch('https://api-m.sandbox.paypal.com/v2/checkout/orders', {
                          method: "POST",
                          headers: {
                            "Content-Type": "application/json",
                            'PayPal-Request-Id':
                              '<?php echo $data['cartObj']->getPaymentProviderCredentials()['request_id']; ?>',
                            'Authorization':
                              'Bearer <?php echo $data['cartObj']->getPaymentProviderCredentials()['access_token']; ?>',
                          },
                          body: JSON.stringify({ "intent": "CAPTURE",
                            "purchase_units": [ { "reference_id": "d9f80740-38f0-11e8-b467-0ed5f89f718b",
                            "amount": { "currency_code": "USD", "value": total_amount } } ],
                            "payment_source": {
                              "paypal": {
                                "experience_context": {
                                  "payment_method_preference": "IMMEDIATE_PAYMENT_REQUIRED",
                                  "brand_name": "EXAMPLE INC",
                                  "locale": "en-US",
                                  "landing_page": "LOGIN",
                                  "user_action": "PAY_NOW",
                                  "return_url": "https://example.com/returnUrl",
                                  "cancel_url": "https://example.com/cancelUrl"
                                }
                              }
                            }
                          })
                        })
                        .then(function(res) {
                            return res.json();
                        }).then(function(orderData) {
                            return orderData.id;
                        });
                    },
                    onApprove(data) {
                        return fetch('https://api-m.sandbox.paypal.com/v2/checkout/orders/'+data.orderID+'/capture', {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json",
                            'PayPal-Request-Id':
                              '<?php echo $data['cartObj']->getPaymentProviderCredentials()['request_id']; ?>',
                            'Authorization':
                              'Bearer <?php echo $data['cartObj']->getPaymentProviderCredentials()['access_token']; ?>'
                        },
                        // body: JSON.stringify({
                        //   orderID: data.orderID
                        // })
                      })
                      .then((response) => response.json())
                      .then((orderData) => {
                        // Successful capture!
                        console.log('Capture result', orderData, JSON.stringify(orderData, null, 2));
                        const transaction = orderData.purchase_units[0].payments.captures[0];

                        const element = document.getElementById('paypal-button-container');
                        element.innerHTML =
                        '<h3>Thank you for your payment! Transaction '+
                          transaction.status +' : '+transaction.id+
                        '</h3>';

                        // Timeout and http redirect
                        setTimeout(function () {
                            window.location.href = 'index.php?page=payment-completed';
                        }, 3000);
                      });
                    }
                  }).render('#paypal-button-container');
              </script>
            <?php endif; ?>
        <?php endif; ?>

      <!-- Stripe -->
      <?php if ($data['cartObj']->getPaymentProvider() instanceof \Config\Payment\Stripe) : ?>
            <?php if (isset($_SESSION['cart']['items']) && !empty($_SESSION['cart']['items'])) : ?>
              <script src="https://js.stripe.com/v3/"></script>
              <script src="public/js/stripe.js" defer></script>
              <link rel="stylesheet" href="public/css/stripe.css" />
              <!-- Display a payment form -->
              <form id="payment-form">
                <div id="payment-element">
                  <!--Stripe.js injects the Payment Element-->
                </div>
                <button id="submit">
                  <div class="spinner hidden" id="spinner"></div>
                  <span id="button-text">Pay now</span>
                </button>
                <!-- <div id="payment-message" class="hidden"></div> -->
              </form>
            <?php endif; ?>
      <?php endif; ?>
      <div id="payment-message" class="hidden"></div>
      <div id="client-secret" class="hidden" data-client-secret=
        "<?php echo htmlspecialchars($data['cartObj']->getPaymentProvider()->getPaymentIntentSecretKey()); ?>">
      </div>
    </div>

    </div>
  </div>
</section>
