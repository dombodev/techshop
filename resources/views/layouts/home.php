<!-- Page Content -->
    <!-- Banner Starts Here -->
    <div class="banner header-text">
      <div class="owl-banner owl-carousel">
        <div class="banner-item-01">
          <div class="text-content">
            <h4>Great prices</h4>
            <h2>New Arrivals Every Week</h2>
          </div>
        </div>
        <div class="banner-item-02">
          <div class="text-content">
            <h4>Flash Deals</h4>
            <h2>Get your best products</h2>
          </div>
        </div>
        <div class="banner-item-03">
          <div class="text-content">
            <h4>Last Minute</h4>
            <h2>Grab last minute deals</h2>
          </div>
        </div>
      </div>
    </div>
    <!-- Banner Ends -->

    <!-- Products -->
    <div class="latest-products">
      <div class="container">
        <div class="row">
          <?php if (isset($data) && !empty($data)) : ?>
              <?php foreach ($data as $key => $product) : ?>
                <div class="col-md-4">
                  <div class="product-item">
                    <div class="thumb-container">
                      <img src="<?php echo htmlspecialchars($product['image'], ENT_QUOTES, 'UTF-8'); ?>" alt="">
                      <div class="hover-effect">
                        <div class="hover-content">
                          <ul class="social-icons">
                            <li>
                              <a href="#" id="product_<?php
                                echo htmlspecialchars($product['id'], ENT_QUOTES, 'UTF-8');
                                ?>"
                                data-product="<?php
                                  echo htmlspecialchars(json_encode($product), ENT_QUOTES, 'UTF-8');
                                ?>">
                                  <i class="fa fa-solid fa-cart-plus fa-2x"></i>
                                </a>
                            </li>
                          </ul>
                        </div>
                      </div>
                    </div>
                    <div class="down-content">
                      <a href="#"><h4><?php echo htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8'); ?></h4></a>
                      <h6>&euro;
                        <?php echo number_format(
                            (float) htmlspecialchars($product['price'], ENT_QUOTES, 'UTF-8'),
                            2,
                            '.',
                            ','
                        );
                        ?>
                      </h6>
                      <p><?php echo htmlspecialchars($product['description'], ENT_QUOTES, 'UTF-8'); ?> </p>
                      <ul class="stars">
                        <?php $counter = rand(1, 5); for ($i = 1; $i <= $counter; $i++) {
                              echo '<li><i class="fa fa-star"></i></li>';
                        } ?>
                      </ul>
                      <span><?php echo 'Reviews (' . $product['reviews'] . ')'; ?></span>
                    </div>
                  </div>
                </div>
              <?php endforeach; ?>
          <?php endif; ?>
        </div>
      </div>
    </div>

    <!-- Toast popup -->
    <div id="liveToast" class="toast position-fixed bottom-0 end-0 p-1 border-0 bg-success bg-gradient"
     role="alert" aria-live="assertive" aria-atomic="true">
        <div class="toast-body text-success text-white">
          Item added to cart successfully!
        </div>
      </div>

<!-- Products End-->
    <div class="best-features">
      <div class="container">
        <div class="row">
          <div class="col-md-12">
            <div class="section-heading">
              <h2>About The Cool Clothing Project</h2>
            </div>
          </div>
          <div class="col-md-6">
            <div class="left-content">
              <ul class="featured-list">
                <li><a href="#">eCommerce web application with payment processing</a></li>
                <li><a href="#">Vanilla PHP implementation following MVC pattern</a></li>
                <li><a href="#">Using Composer as dependency manager, autoloading, custom ENV configurations</a></li>
                <li><a href="#">Utilizing SESSION, Dependency Injection, SOLID Principles,
                   Routing with single access point,
                   PHPCS, PHPUnit
                </a></li>
                <li><a href="#">Paypal API Payments Integration</a></li>
                <li><a href="#">Stripe API Payments Integration</a></li>
                <li><a href="#"></a></li>
              </ul>
            </div>
          </div>
          <div class="col-md-6">
            <div class="right-image">
              <img src="public/images/summary.jpg" alt="">
            </div>
          </div>
        </div>
      </div>
    </div>

