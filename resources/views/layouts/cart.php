  <!-- Page Content -->
  <div class="page-heading about-heading header-text">
    <div class="container">
      <div class="row">
        <div class="col-md-12">
          <div class="text-content">
            <h2>Confirm choices</h2>
          </div>
        </div>
      </div>
    </div>
  </div>

<!-- Cart -->
<section class="h-100 gradient-custom">
  <div class="container py-5">
    <div class="row d-flex justify-content-center my-4">
      <div class="col-md-8">
        <div class="card mb-4">
          <div class="card-header py-3">
            <h5 class="mb-0">Cart total items:
              <strong class="counter">
                <?php echo htmlspecialchars($_SESSION['cart']['cart_quantity_total'], ENT_QUOTES); ?>
              </strong></h5>
          </div>
          <div class="card-body">
            <?php if (isset($_SESSION['cart']['items']) && !empty($_SESSION['cart']['items'])) : ?>
                <?php foreach ($_SESSION['cart']['items'] as $item) : ?>
                <!-- Single item -->
                <div class="row" id="product_<?php echo htmlspecialchars($item['id'], ENT_QUOTES); ?>">
                  <div class="col-lg-3 col-md-12 mb-4 mb-lg-0">
                    <!-- Image -->
                    <div class="bg-image hover-overlay hover-zoom ripple rounded" data-mdb-ripple-color="light">
                      <img src="<?php echo htmlspecialchars($item['image'], ENT_QUOTES); ?>"
                        class="w-100" alt="cart-item" />
                      <a href="#!">
                        <div class="mask" style="background-color: rgba(251, 251, 251, 0.2)"></div>
                      </a>
                    </div>
                    <!-- Image -->
                  </div>

                  <div class="col-lg-5 col-md-6 mb-4 mb-lg-0">
                    <!-- Data -->
                    <h5><strong class="text-muted">
                      <?php echo htmlspecialchars($item['name'], ENT_QUOTES); ?>
                    </strong></h5>
                    <!-- <p>Color: blue</p>
                    <p>Size: M</p> -->
                    <button type="button" class="btn btn-primary btn-sm me-1 mt-2 delete"
                      title="Remove item"
                      data-bs-target="#exampleModal"
                      data-bs-toggle="modal"
                      data-bs-id="<?php echo htmlspecialchars($item['id'], ENT_QUOTES); ?>"
                      data-bs-name="<?php echo htmlspecialchars($item['name'], ENT_QUOTES); ?>"
                      data-bs-href="index.php?action=delete-product"
                      >
                      <!-- <i class="fas fa-trash"></i> -->
                      <i class="fa fa-trash"></i>
                    </button>

                    <!-- Modal -->
                    <div class="modal fade" id="exampleModal" tabindex="-1"
                      aria-labelledby="exampleModalLabel" aria-hidden="true">
                      <div class="modal-dialog">
                        <div class="modal-content">
                          <div class="modal-header">
                            <h1 class="modal-title fs-5" id="exampleModalLabel">Delete Item ?</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                          </div>
                          <div class="modal-body">
                            Are you sure you want to remove this item from your cart?
                          </div>
                          <div class="modal-footer">
                            <button type="button" class="btn btn-danger" id="delete-item">Delete</button>
                          </div>
                        </div>
                      </div>
                    </div>
                    <!-- Data -->
                  </div>

                  <div class="col-lg-4 col-md-6 mb-4 mb-lg-0">
                    <!-- Quantity -->
                    <div class="d-flex mb-4" style="max-width: 300px">
                      <button class="btn btn-primary px-3 me-2" id="minus"
                        data-product-id="<?php echo htmlspecialchars($item['id'], ENT_QUOTES); ?>"
                        onclick="this.parentNode.querySelector('input[type=number]').stepDown()">
                        <i class="fa fa-minus"></i>
                      </button>

                      <div class="form-outline text-center">
                        <label class="form-label" for="form1">Quantity</label>
                        <input id="form1" min="0" name="quantity"
                          value="<?php echo htmlspecialchars($item['quantity'], ENT_QUOTES); ?>"
                          type="number" class="form-control" />
                      </div>

                      <button class="btn btn-primary px-3 ms-2" id="plus"
                        onclick="this.parentNode.querySelector('input[type=number]').stepUp()"
                        data-product-id="<?php echo htmlspecialchars($item['id'], ENT_QUOTES); ?>">
                        <i class="fa fa-plus"></i>
                      </button>
                    </div>
                    <!-- Quantity -->

                    <!-- Price -->
                    <p class="text-start text-md-center"
                      id="product_total_<?php echo htmlspecialchars($item['id'], ENT_QUOTES); ?>">
                      <strong>&euro;
                        <?php echo number_format(htmlspecialchars($item['product_total'], ENT_QUOTES), 2, '.', ',') ; ?>
                      </strong>
                    </p>
                    <!-- Price -->
                  </div>
                <hr class="my-4" />
                </div>
                <!-- Single item -->
                <?php endforeach; ?>
            <?php endif; ?>
          </div>
        </div>
        <div class="card mb-4 mb-lg-0">
          <div class="card-body">
            <p><strong>We accept</strong></p>
              <!-- PayPal Logo -->
              <table border="0" cellpadding="5" cellspacing="0" align="left">
                <tr>
                  <td align="center"></td>
                </tr>
                <tr><td align="center">
                  <a href="#" title="PayPal Verified">
                    <img src="https://www.paypalobjects.com/webstatic/mktg/logo/AM_mc_vs_dc_ae.jpg"
                      border="0" alt="PayPal Acceptance Mark">
                  </a>
                </td>
              </tr>
            </table>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card mb-4">
          <div class="card-header py-3">
            <h5 class="mb-0">Summary</h5>
          </div>
          <div class="card-body">
            <ul class="list-group list-group-flush">
              <li
                class="list-group-item d-flex justify-content-between align-items-center border-0 px-0 pb-0">
                Products
                <span id="cart_quantity_total">
                  <strong class="counter">
                    <?php echo htmlspecialchars($_SESSION['cart']['cart_quantity_total'], ENT_QUOTES); ?>
                  </strong></span>
              </li>
              <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                Shipping
                <span>Gratis</span>
              </li>
              <li
                class="list-group-item d-flex justify-content-between align-items-center border-0 px-0 mb-3">
                <div>
                  <strong>Total amount</strong>
                  <strong>
                    <p class="mb-0">(including VAT)</p>
                  </strong>
                </div>
                <span class="cart_price_total">
                  <strong>&euro;
                    <?php echo number_format(
                        htmlspecialchars($_SESSION['cart']['cart_price_total'], ENT_QUOTES),
                        2,
                        '.',
                        ','
                    ); ?>
                </strong>
              </span>
              </li>
            </ul>
            <div class="container">
              <div class="row mb-3">
                <div class="col-md">
                  <a type="button" class="btn btn-primary btn-lg btn-block" href="index.php?page=paypal-checkout">
                    Checkout with Paypal
                  </a>
                </div>
                <div class="col-md">
                  <a type="button" class="btn btn-success btn-lg btn-block" href="index.php?page=stripe-checkout">
                    Checkout with Stripe
                  </a>
                </div>
              </div>
            </div>

          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- Cart -->
