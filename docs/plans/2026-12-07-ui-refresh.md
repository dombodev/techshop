# Techshop UI Refresh and Cleanup — Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan slice by slice. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Replace the third-party template skin with a small, mobile-first interface of our own, and tidy the backend and config, while the hand-built PHP core stays plain, visible, and recognisably the original.

**Architecture:** The front controller, `Router`, `Cart`, `Database`, `Product`, and the payment providers stay as framework-free PHP with server-rendered views. The template's CSS and scripts are replaced by one stylesheet on Bootstrap 5 and the existing hand-written jQuery cart code. Payment calls that currently run in the browser move into the existing provider classes.

**Tech Stack:** PHP 8.2, MySQL 8.4, Apache, Docker Compose, Bootstrap 5.3 (CDN), jQuery 3.7, Stripe PHP SDK 13, PayPal Orders v2 over cURL, PHPUnit 11, PHPStan level 6, PHPCS (PSR-12).

**Spec:** This file. The scope was agreed in conversation on 2026-12-07; the section "What was agreed" records it.

## What was agreed

- Refresh the whole interface and make it mobile friendly.
- New placeholder images, drawn as SVG.
- Keep the clothing-store identity ("The Cool Clothing") and the six real products.
- Clean up the backend, `.env.example`, and config where needed.
- No rewrite. Architecture improvements are welcome when they are small.
- The hand-made core must stay as visible as possible.

## Global Constraints

- No framework, no template engine, no Node build step, no new Composer dependency.
- Class names `Router`, `Cart`, `Database`, `Product`, `Paypal`, `Stripe`, `PaymentProviderInterface` and the `public/index.php` single entry point are kept.
- The hand-written cart code in `public/js/custom.js` (lines 171-299 today) is kept and adapted, not replaced.
- Every slice is one branch and one PR; history is never rewritten.
- Money is handled as integer cents in PHP and shown with two decimals; one currency, `EUR`, for both providers.
- Text contrast is at least 4.5:1; touch targets are at least 44 px; every page works at 320 px width.
- Anything that touches `compose.yaml`, `Dockerfile`, `.env`, or the database is explained first and waits for Doychin's yes (`hard-rules.md`). The plan marks these steps **ASK FIRST**.
- `.env` is edited by Doychin only. Sessions change `.env.example` and name the keys.
- A plain `git push` on this clone writes to both GitLab and GitHub, because `origin` has two push URLs.

## Review Focus

Failure modes the slices must cover, most likely first. Each is pinned to a test or a manual check in the slice named.

1. A request posts a product id that does not exist, or a price of its own. Expected: the cart is unchanged and the price always comes from the database. (Slice 4, `CartTest`)
2. The buyer double-clicks pay, or the capture request is retried. Expected: one charge, one confirmation. (Slice 5, idempotency key and session check)
3. The cart changes in another tab between starting payment and returning from the provider. Expected: the server compares the paid amount with the cart total and refuses a mismatch. (Slice 5)
4. An AJAX call fails. Today the `.fail` handlers are empty and nothing happens. Expected: a visible error toast. (Slice 6, manual check with the network blocked)
5. A long product name or a 320 px screen. Expected: no horizontal scroll on any page. (Slice 6, browser check)

## File Structure

Created:

| File | Responsibility |
|---|---|
| `app/Classes/Config.php` | The one place that reads environment values |
| `app/Classes/Money.php` | Cents to display string and back |
| `app/Classes/Csrf.php` | Session token: issue and check |
| `app/Controllers/CartController.php` | Cart page and the three cart AJAX actions |
| `app/Controllers/CheckoutController.php` | Checkout pages, payment endpoints, confirmation |
| `config/routes.php` | Route table: page and action names to controller methods |
| `resources/views/layouts/confirmation.php` | Order confirmation page |
| `resources/views/includes/icons.php` | Inline SVG icons (cart, plus, minus, bin, star) |
| `public/css/app.css` | The whole site's styling |
| `public/js/cart.js` | The hand-written cart code, moved out of `custom.js` |
| `public/js/paypal.js` | PayPal button wiring, moved out of the checkout view |
| `public/images/products/*.svg`, `public/images/hero.svg` | Placeholder artwork |
| `ops/gate.sh` | Local quality gate: PHPCS, PHPStan, PHPUnit in the container |
| `tests/MoneyTest.php`, `tests/ConfigTest.php` | New unit tests |

Renamed: `app/Classes/TestDatabase.php` → `app/Classes/AppDatabase.php` (it is the real connection, not a test double).

Deleted: `public/css/templatemo-sixteen.css`, `owl.css`, `flex-slider.css`, `fontawesome.css`, `stripe.css`; `public/js/owl.js`, `slick.js`, `isotope.js`, `accordions.js`, `custom.js`; all of `public/fonts/`; the template photos in `public/images/` (`slide_0*.jpg`, `*-heading.jpg`, `services-bg.jpg`, `summary.jpg`, `online-shopping.png`); `.gitignore.orig`.

## Slice order

| # | Branch | Delivers |
|---|---|---|
| 1 | `chore/dev-environment` | The stack starts on this machine; a local gate exists |
| 2 | `chore/remove-template-assets` | Unused scripts, styles, and fonts gone; mobile menu fixed |
| 3 | `refactor/config-and-routing` | One config reader, a route table, split controllers |
| 4 | `fix/cart-server-side-prices` | Cart reads prices from the database; real cart tests |
| 5 | `fix/payments-server-side` | PayPal and Stripe verified on the server; confirmation route |
| 6 | `feature/ui-refresh` | The new interface on every page |
| 7 | `docs/readme-and-screenshots` | README and fresh screenshots |

Backend slices come before the interface so the new views are written once, against the final data shapes.

---

## Slice 1: Dev environment

**What:** Make `docker compose up` work here and add the local gate. **Why now:** nothing later can be checked in a browser without it.

**Files:** Modify `compose.yaml`, `.env.example`, `Dockerfile` (comment only). Create `ops/gate.sh`.

- [ ] **Step 1 — ASK FIRST: MySQL host port.** Host port 3307 is taken by another project's container. Proposed change: remove the `ports:` block from the `mysql` service, because the PHP container reaches it over the compose network and nothing on the host needs it. Blast radius: a desktop SQL client can no longer connect on 3307. Undo: restore the two lines.
- [ ] **Step 2 — ASK FIRST: one set of database variables.** Today PHP reads `MYSQL_USER` when present and `DB_USER` otherwise. Proposed: the `mysql` service takes `MYSQL_DATABASE=${DB_DATABASE}`, `MYSQL_USER=${DB_USER}`, `MYSQL_PASSWORD=${DB_PASSWORD}`; the PHP service passes no database variables and reads `.env` through Dotenv. Blast radius: `.env` needs `DB_HOST=mysql`. Undo: revert the file.
- [ ] **Step 3: Rewrite `.env.example`** with exactly these keys, grouped and commented, values as safe placeholders: `APP_NAME`, `APP_ENV`, `APP_URL`, `APP_VIEWS_PATH`, `APP_CURRENCY`, `DB_CONNECTION_DRIVER`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USER`, `DB_PASSWORD`, `MYSQL_ROOT_PASSWORD`, `PAYPAL_CLIENT_ID`, `PAYPAL_CLIENT_SECRET`, `PAYPAL_API_BASE`, `STRIPE_PUBLIC_KEY`, `STRIPE_PRIVATE_KEY`. Also kept until the header stops reading it: `APP_HOME` (`resources/views/includes/header.php` builds its links from it). Dropped because no code reads them: `APP_DEBUG`, `APP_ASSETS_PATH`, `APP_TEMPLATES_PATH`, `DB_CONNECTION`, `MYSQL_DATABASE`, `MYSQL_USER`, `MYSQL_PASSWORD`. Hand Doychin the list of keys to add to and remove from his `.env`.
- [ ] **Step 4: Create `ops/gate.sh`.** It runs, in this order, inside the `techshop_php_apache` container with `docker compose exec -T`: `vendor/bin/phpcs`, `vendor/bin/phpstan analyse`, `vendor/bin/phpunit tests`. It stops at the first failure and prints which step failed. It never connects to the database.
- [ ] **Step 5: Verify.** Doychin runs `docker compose up -d --build`. Expected: `http://localhost:8007` shows the home page with seven products. Then `ops/gate.sh`; record its real result, including existing failures, in the PR.

The Dockerfile comment "Install Laravel dependencies" becomes "Install Composer dependencies".

## Slice 2: Remove template assets

**What:** Delete what the pages do not use and repair what is broken, with no redesign. **Why now:** it shrinks the surface every later slice touches.

**Files:** Modify `resources/views/includes/header.php`, `resources/views/includes/footer.php`. Create `public/js/cart.js`. Delete the scripts, styles, and fonts listed under File Structure except `templatemo-sixteen.css`, `owl.css`, `owl.js`, and `stripe.css`, which the current pages still need until Slice 6.

- [ ] **Step 1:** Move lines 171-299 of `public/js/custom.js` into `public/js/cart.js` unchanged, inside one `jQuery(function ($) { ... })`. Keep the three lines of `custom.js` that start the home carousel; delete the rest of that file's template code (tabs, slick, isotope, accordion, client and testimonial carousels).
- [ ] **Step 2:** In `header.php`, load only: Bootstrap CSS, `templatemo-sixteen.css`, `owl.css`, jQuery, `owl.js`, `custom.js`, `cart.js`. Scripts get `defer`. Remove the preloader markup and the Font Awesome 4.7 link only if every icon still renders; otherwise leave the link for Slice 6.
- [ ] **Step 3:** Fix the menu button: `data-toggle` → `data-bs-toggle`, `data-target` → `data-bs-target`.
- [ ] **Step 4:** In `footer.php`, delete the commented-out script tags and the `clearField` script block.
- [ ] **Step 5: Verify in the browser** at 375, 768, and 1280 px: home, cart, and both checkout pages render as before; the menu opens on the phone width; the console shows no errors. Run `ops/gate.sh`.

## Slice 3: Config and routing

**What:** One config reader, a route table, and controllers split by responsibility. **Why now:** Slices 4 and 5 add routes and config keys; they should land in the new structure.

**Files:** Create `app/Classes/Config.php`, `config/routes.php`, `app/Controllers/CartController.php`, `app/Controllers/CheckoutController.php`, `tests/ConfigTest.php`. Rename `TestDatabase.php` → `AppDatabase.php`. Modify `Router.php`, `ProductsController.php`, `ProductView.php`, `Configuration.php`, `config/bootstrap.php`, `Paypal.php`, `Stripe.php`, `composer.json` (autoload stays PSR-4; only run `composer dump-autoload`).

**Interfaces produced:**

- `Config::get(string $key, ?string $default = null): string` — returns `getenv($key)` when set, else `$_ENV[$key]`, else `$default`; throws `\RuntimeException("Missing config key: $key")` when all three are absent.
- `config/routes.php` returns `['pages' => [name => [Controller::class, 'method']], 'actions' => [name => [Controller::class, 'method']]]`. Pages: `home`, `cart`, `paypal-checkout`, `stripe-checkout`. Actions: `add-product`, `update-cart`, `delete-product`.
- `ProductView::__construct(string $view, array $data = [])` no longer renders. `ProductView::render(): void` includes `header.php`, the layout, then `footer.php`. Layout names are checked against an allow-list constant; an unknown name throws.
- Page methods return `ProductView`. Action methods return a JSON string.

- [ ] **Step 1: Write `tests/ConfigTest.php`:** `testReturnsEnvValue` (`putenv('X_TEST=1')` → `'1'`), `testFallsBackToDefault` (`Config::get('X_MISSING', 'd')` → `'d'`), `testThrowsWhenMissing` (expects `RuntimeException`). Run it; it fails because the class is missing.
- [ ] **Step 2:** Implement `Config`. Replace every `getenv(...) !== false ? ... : $_ENV[...]` in `AppDatabase`, `Paypal`, `Stripe`, and every `$_ENV[...]` in `Router`, `ProductView`, and the views with `Config::get(...)`.
- [ ] **Step 3:** Session start and error reporting each happen twice (`config/bootstrap.php` and `Configuration`). Keep both in `Configuration::setEnv()`, called from `public/index.php` with `Config::get('APP_ENV')` instead of the literal `'DEV'`; `bootstrap.php` keeps only the autoloader and Dotenv.
- [ ] **Step 4:** Rewrite `Router::route()` to look the request up in `config/routes.php`: an AJAX request resolves `?action=`, any other resolves `?page=` with `home` as the default. Unknown action → 404 JSON `{"error":"Unknown action"}`. Unknown page → redirect to `index.php`. The router builds `Cart` and the controller, calls the method, then calls `render()` on a returned view or echoes a returned string. Because no HTML is sent before the controller runs, redirects now work without output buffering.
- [ ] **Step 5:** Move `cart`, `addProduct`, `updateCart`, `deleteProduct` to `CartController`; move `paypalCheckout`, `stripeCheckout`, `paymentCompleted` to `CheckoutController`. `ProductsController` keeps `index`. Delete the commented-out `update` and `delete` methods in `Product.php`.
- [ ] **Step 6: Verify.** `ops/gate.sh` passes. In the browser, every page and all three cart actions behave as in Slice 2.

## Slice 4: Cart reads prices from the database

**What:** The browser sends a product id; everything else comes from the database. **Why now:** the payment slice must be able to trust the cart total.

**Files:** Modify `app/Classes/Cart.php`, `app/Models/Product.php`, `app/Controllers/CartController.php`, `app/Controllers/ProductsController.php`, `resources/views/layouts/home.php`, `cart.php`, `checkout.php`, `public/js/cart.js`. Create `app/Classes/Money.php`, `app/Classes/Csrf.php`, `tests/MoneyTest.php`. Rewrite `tests/CartTest.php`.

**Interfaces produced:**

- `Product::all(): array` and `Product::find(int $id): ?array`. The controller no longer passes SQL strings in.
- `Money::toCents(float|string $amount): int` (rounds half up) and `Money::format(int $cents): string` (`2575` → `'25.75'`).
- `Cart::__construct(Product $products)`.
- `Cart::add(int $productId): bool` — false when the product does not exist.
- `Cart::update(int $productId, string $operand): bool` — `'plus'` caps at 99; `'minus'` stops at 1; any other operand or an id not in the cart returns false.
- `Cart::delete(int $productId): bool`.
- `Cart::totalCents(): int`, `Cart::count(): int`, `Cart::items(): array`, `Cart::isEmpty(): bool`, `Cart::clear(): void`.
- `Cart::toArray(): array` — the JSON shape for the browser: `['cart' => ['cart_quantity_total' => int, 'cart_price_total' => '56.00', 'items' => [id => ['quantity' => int, 'product_total' => '25.75']]]]`. The key names match what `cart.js` reads today.
- `Csrf::token(): string` and `Csrf::check(?string $token): bool`, compared with `hash_equals`.

Session shape: `$_SESSION['cart']['items'][id] = ['id', 'name', 'image', 'price_cents', 'quantity']`. Totals are computed from the items on every read instead of being added and subtracted as floats.

- [ ] **Step 1: Write `tests/MoneyTest.php`:** `toCents(20.45) === 2045`, `toCents('12.5') === 1250`, `format(1250) === '12.50'`, `format(0) === '0.00'`, and `format(3 * toCents(20.45)) === '61.35'`. Run; fails.
- [ ] **Step 2:** Implement `Money`.
- [ ] **Step 3: Rewrite `tests/CartTest.php`.** `setUp` resets `$_SESSION = []` and builds `Cart` with `$this->createStub(Product::class)` whose `find` returns `['id' => 1, 'name' => 'Hat', 'price' => 30.25, 'image' => 'x.svg']` for id 1 and `null` otherwise. No test may construct `Paypal` or open a network or database connection. Tests:
  - `testAddTwiceGivesQuantityTwoAndDoubleTotal` — `totalCents() === 6050`, `count() === 2`.
  - `testAddUnknownProductChangesNothing` — `add(999) === false`, `isEmpty()`.
  - `testMinusStopsAtOne` — add once, `update(1, 'minus') === false`, quantity still 1.
  - `testPlusStopsAtNinetyNine`.
  - `testUnknownOperandIsRejected` — `update(1, 'times') === false`.
  - `testDeleteRemovesItemAndRecalculates`.
  - `testToArrayFormatsMoneyAsStrings` — `cart_price_total === '30.25'`.
  Run; fails.
- [ ] **Step 4:** Implement `Product::all`, `Product::find` (prepared statement, `WHERE id = :id`), and the new `Cart`. Leave `setPaymentProvider`, `cartGetPaymentProvider`, `getPaymentProviderCredentials`, and `paymentCompleted` in place; the checkout view still calls them until Slice 5.
- [ ] **Step 5:** `CartController` actions cast `$_POST['product_id']` to int, call the cart, and return `json_encode($cart->toArray())`; a false result returns status 422 with `{"error": "..."}`. The router rejects any action whose `X-CSRF-Token` header fails `Csrf::check` with status 419.
- [ ] **Step 6:** In `home.php` the add control carries `data-product-id` only; remove the `data-product` JSON blob. In `header.php` add `<meta name="csrf-token">`. In `cart.js` post `product_id`, send the token through `$.ajaxSetup`, print the totals as received (remove `Math.round`), and show the server's error message in a toast inside each `.fail`.
- [ ] **Step 7:** In `cart.php` and `checkout.php` print money with `Money::format` and escape every value with `htmlspecialchars`.
- [ ] **Step 8: Verify.** `ops/gate.sh` passes. In the browser: add, plus, minus, and delete update the totals; three scarves show `61.35`; a hand-edited request with a made-up id returns 422 and changes nothing.

## Slice 5: Payments on the server

**What:** Create, capture, and verify payments in PHP; show a confirmation page. **Why now:** today the PayPal access token is printed into the page, PayPal charges the euro figure as US dollars, and the Stripe return address is a fixed local hostname. Checked against the current PayPal Orders v2 and Stripe Payment Element documentation on 2026-12-07.

**Files:** Modify `app/Payments/Paypal.php`, `app/Payments/Stripe.php`, `app/Payments/Interfaces/PaymentProviderInterface.php`, `app/Controllers/CheckoutController.php`, `config/routes.php`, `resources/views/layouts/checkout.php`, `public/js/stripe.js`. Create `public/js/paypal.js`, `resources/views/layouts/confirmation.php`.

**Interfaces produced:**

- `PaymentProviderInterface`: `name(): string` (`'paypal'` or `'stripe'`) and `publicCredentials(): array` (only values safe to print: PayPal `client_id`, Stripe `public_key`). `getPaymentProvider()` and `getProviderCredentials()` are removed.
- `Paypal::createOrder(int $amountCents, string $currency): string` — returns the order id. `Paypal::captureOrder(string $orderId): array` — returns `['status' => string, 'reference' => string, 'amount_cents' => int, 'currency' => string]`. The access token is fetched on first use, not in the constructor, and never leaves the class. Base address from `Config::get('PAYPAL_API_BASE')`. Each call sends a fresh `PayPal-Request-Id`; a non-2xx response or a cURL error throws `\RuntimeException`.
- `Stripe::createPaymentIntent(int $amountCents, string $currency): array` — `['id', 'client_secret']`. `Stripe::retrievePaymentIntent(string $id): array` — `['status', 'amount_cents', 'currency']`.
- New actions: `paypal-create-order`, `paypal-capture-order`. New pages: `stripe-return`, `order-confirmed`. The `payment-completed` page is removed.
- `$_SESSION['last_order'] = ['provider', 'reference', 'total_cents', 'items']`, written only after the server has verified the payment.

- [ ] **Step 1: PayPal.** `paypal-create-order` returns 422 when the cart is empty; otherwise it calls `createOrder($cart->totalCents(), 'EUR')`, stores the order id in the session, and returns `{"id": "..."}`. `paypal-capture-order` accepts only the order id stored in the session, captures it, and requires `status === 'COMPLETED'`, `currency === 'EUR'`, and `amount_cents === $cart->totalCents()`. On success it writes `last_order`, clears the cart, and returns `{"redirect": "index.php?page=order-confirmed"}`; otherwise 422.
- [ ] **Step 2:** `public/js/paypal.js` wires `paypal.Buttons` so `createOrder` and `onApprove` call those two actions with `fetch`, sending `X-Requested-With: XMLHttpRequest` and the CSRF header. The SDK script tag uses `currency=EUR`. Delete the inline script, the bearer token, and the request id from `checkout.php`.
- [ ] **Step 3: Stripe.** `stripe-checkout` redirects to the cart when it is empty (the "at least 500 cents" fallback is deleted), creates the intent for the cart total, and stores its id in the session. The view prints the client secret, `STRIPE_PUBLIC_KEY`, and the return address `APP_URL . '/index.php?page=stripe-return'` as `data-` attributes. `stripe.js` reads all three from there; the hard-coded key and address are removed, and so is the read of the private field `elements._commonOptions`.
- [ ] **Step 4:** `stripe-return` takes `$_GET['payment_intent']`, requires it to equal the id in the session, and retrieves it on the server. `succeeded` with a matching amount and currency → write `last_order`, clear the cart, redirect to `order-confirmed`. `processing` → the same, with a "payment is processing" flag. Anything else → redirect to `stripe-checkout` with a retry message.
- [ ] **Step 5:** Delete `Cart::setPaymentProvider`, `cartGetPaymentProvider`, `getPaymentProviderCredentials`, and `paymentCompleted`: choosing a provider is the checkout controller's job, and the view now receives the provider's `publicCredentials()` directly.
- [ ] **Step 6:** `order-confirmed` renders `confirmation.php` from `last_order` and redirects home when it is absent. It never clears the session, so a refresh shows the same page.
- [ ] **Step 7: Verify against the real sandboxes** (Doychin's test keys must be in `.env`): one PayPal sandbox payment and one Stripe payment with the published test card `4242 4242 4242 4242`. Expected: the confirmation page shows the provider, the reference, and the euro total; the provider dashboards show the same amount in EUR; the page source contains no bearer token; adding an item in a second tab before approving ends in a refusal, not a charge mismatch. State in the PR which of these ran. `ops/gate.sh` passes.

## Slice 6: Interface refresh

**What:** The new look on every page. **Why now:** the data shapes and routes are final.

**Files:** Create `public/css/app.css`, `resources/views/includes/icons.php`, `public/images/hero.svg`, `public/images/products/{hiking-shoes,furry-hat,warm-scarf,crewneck-sweater,santa-one,santa-two}.svg`. Rewrite `header.php`, `footer.php`, `home.php`, `cart.php`, `checkout.php`, `confirmation.php`. Modify `_mysql/01_ecommerce_05-06-2024_10_57_02.sql`. Delete the remaining template CSS, `owl.js`, `custom.js`, `stripe.css`, `public/fonts/`, and the template photos.

**Design decisions:**

- **Colour tokens** in `:root`, mapped onto Bootstrap's variables: ink `#1f2421`, paper `#faf7f2`, surface `#ffffff`, line `#e4ded3`, muted `#6b6f6a`, accent `#b4472e`, accent-dark `#8f3622`, success `#2f6b4f`. One primary button style (accent), one secondary (outline ink). Check each text and background pair for 4.5:1 before use.
- **Type:** the system font stack, so no font request leaves the page and no visitor IP goes to a font host. Sizes on a scale of 14, 16, 20, 28, 40 px.
- **Icons:** five inline SVG symbols in `icons.php`, used with `<use>`. Font Awesome is removed.
- **Header:** sticky; store name on the left; "Home" and a cart link with a count badge on the right. Two links need no collapsing menu, so the hamburger goes.
- **Home:** a static hero (heading, one sentence, a "Browse the collection" link to the grid, `hero.svg`) replaces the carousel. Product grid: one column under 576 px, two from 576 px, three from 992 px. Each card: 4:3 image with the product name as `alt`, name, one-line description, stars drawn from the stored `rating` rounded to the nearest half with the review count beside them, price, and a full-width "Add to cart" `<button>`. The "About this project" block becomes a short list of what the code demonstrates, with a link to the repository.
- **Cart:** heading "Your cart". Item rows stack on a phone. The quantity control is minus, a read-only number, plus, each 44 px; minus is disabled at 1. One delete dialog, outside the loop, with unique ids. "Order summary" card: items, shipping "Free", total; sticky from 992 px. Primary button "Pay by card", secondary "Pay with PayPal". Empty cart: a message and a "Back to the shop" link; no summary, no pay buttons.
- **Checkout:** order summary first on a phone, beside the form from 768 px. A "Test mode" note names the Stripe test card. Stripe form rules are scoped to `#payment-form`.
- **Confirmation:** a success heading, provider and reference, the item list, the total, and a "Back to the shop" link.
- **Page banners** with stock photos are removed everywhere.
- **Feedback:** the add-to-cart toast uses `aria-live="polite"`; a second toast style shows errors. Visible `:focus-visible` outlines. Motion is switched off under `prefers-reduced-motion`.
- **Head:** a real `<title>` per page and a filled `meta description`.
- **Placeholders:** flat SVG illustrations in the palette, 800×600, one per product, each under 10 KB.

- [ ] **Step 1:** Write `app.css` and `icons.php`; rewrite `header.php` and `footer.php`. Check both at 320 px.
- [ ] **Step 2:** Rewrite `home.php`; draw `hero.svg` and the six product images. Delete `custom.js` and `owl.js`.
- [ ] **Step 3:** Rewrite `cart.php`; adapt the selectors in `cart.js` to classes (`.js-qty-plus`, `.js-qty-minus`, `.js-add-to-cart`, `.js-delete`) so no `id` is repeated.
- [ ] **Step 4:** Rewrite `checkout.php` and `confirmation.php`.
- [ ] **Step 5 — ASK FIRST: seed data.** Edit the seed file: point each `image` at its new SVG, remove the `test` product (id 7), and drop the stray leading quote in the sweater description. The running local database does not re-read the seed, so hand Doychin the matching `UPDATE products SET image = ... WHERE id = ...` statements and `DELETE FROM products WHERE id = 7` to run himself.
- [ ] **Step 6:** Delete the remaining template files listed under File Structure. Search the views and CSS for any leftover reference to a deleted file.
- [ ] **Step 7: Verify in the browser** at 320, 375, 768, and 1280 px on all five pages: no horizontal scroll; every control reachable by keyboard; the add, plus, minus, and delete flows; the empty cart; the error toast with the network blocked; a product renamed to sixty characters does not break a card. Run one sandbox payment with each provider. `ops/gate.sh` passes.

## Slice 7: README and screenshots

**What:** Present the project. **Why now:** the screenshots must show the finished interface.

**Files:** Rewrite `README.md`. Replace `public/images/screenshots/*`. Delete `.gitignore.orig`.

- [ ] **Step 1:** README sections, in order: what the project is in two sentences; a "Hand-built core" list (router, cart, PDO layer, payment integrations, with links to the files); a "2026 refresh" list that says what changed and that it was AI-assisted; the stack; run instructions with the right port (`http://localhost:8007`) and the `.env` keys; how to pay in test mode; how to run `ops/gate.sh`. Remove the placeholder text, the duplicated heading, and the empty Acknowledgments section.
- [ ] **Step 2:** Four screenshots — home, cart, checkout, confirmation — each at phone and desktop width, under 300 KB apiece. No provider dashboards.
- [ ] **Step 3: Verify** the README renders correctly on GitLab and GitHub and every link and image resolves.

---

## Not in this plan

- An `orders` table. Orders live in the session; persisting them is a schema change and a separate decision.
- Stripe or PayPal webhooks. The server-side check on return is enough for a demo; a real shop would add them.
- Changing `products.price` from `float` to an integer column. `Money::toCents` handles the conversion at the boundary.
- CI pipelines. The repository has none today; `ops/gate.sh` is written so a pipeline can call it later.
- `AGENTS.md` and project rule copies. Run the `project-bootstrap` skill if cloud sessions will work on this repository.
