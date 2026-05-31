<?php

declare(strict_types=1);

require_once __DIR__ . '/src/bootstrap.php';

$cart = new Cart();

if ($cart->isEmpty() || !isset($_SESSION['order_address'], $_SESSION['order_shipping'], $_SESSION['order_payment'])) {
    header('Location: kosik-krok1.php');
    exit;
}

$shippingRepo = new ShippingMethodRepository();
$paymentRepo  = new PaymentMethodRepository();
$customerRepo = new CustomerRepository();
$orderRepo    = new OrderRepository();

$address  = $_SESSION['order_address'];
$shipping = $shippingRepo->getById((int) $_SESSION['order_shipping']);
$payment  = $paymentRepo->getById((int) $_SESSION['order_payment']);

// Odeslání objednávky
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_order'])) {
    if (!isset($_POST['terms'])) {
        $formError = 'Musíte souhlasit s obchodními podmínkami.';
    } else {
        // Vytvoření zákazníka a objednávky
        $customer = $customerRepo->create(
            firstName: $address['firstName'],
            lastName:  $address['lastName'],
            email:     $address['email'],
            phone:     $address['phone'],
            street:    $address['street'],
            city:      $address['city'],
            zip:       $address['zip'],
        );

        $order = $orderRepo->create(
            customerId:       $customer->id,
            shippingMethodId: (int) $_SESSION['order_shipping'],
            paymentMethodId:  (int) $_SESSION['order_payment'],
            note:             $address['note'] ?? '',
            cartItems:        $cart->getItems(),
        );

        // Uložíme číslo objednávky a vyprázdníme košík a session data
        $_SESSION['last_order_id']    = $order->id;
        $_SESSION['last_order_price'] = $order->totalPrice;
        unset($_SESSION['order_address'], $_SESSION['order_shipping'], $_SESSION['order_payment']);
        $cart->clear();

        header('Location: kosik-potvrzeni.php');
        exit;
    }
}

$items         = $cart->getItems();
$totalPrice    = $cart->getTotalPrice();
$cartItemCount = $cart->getTotalQuantity();

$shippingCost     = $shipping?->price ?? 0;
$paymentCost      = $payment?->price  ?? 0;
$totalWithExtra   = $totalPrice + $shippingCost + $paymentCost;

$pageTitle = 'Košík – Krok 3: Shrnutí | ClimbZone';
$activeNav = '';
$breadcrumbs = [
    ['label' => 'Domů',    'url' => 'index.php'],
    ['label' => 'Košík – Krok 3'],
];

?>
<?php require __DIR__ . '/partials/header.php'; ?>
<?php require __DIR__ . '/partials/breadcrumb.php'; ?>

<main>
    <section class="cart-section">
        <div class="container">
            <h1 class="page-title">Nákupní košík</h1>

            <div class="steps-progress">
                <div class="step completed">
                    <div class="step-number">✓</div>
                    <div class="step-label">Adresa</div>
                </div>
                <div class="step-line completed"></div>
                <div class="step completed">
                    <div class="step-number">✓</div>
                    <div class="step-label">Doprava a platba</div>
                </div>
                <div class="step-line completed"></div>
                <div class="step active">
                    <div class="step-number">3</div>
                    <div class="step-label">Shrnutí</div>
                </div>
            </div>

            <div class="cart-content">
                <div class="cart-main">
                    <div class="step-header">
                        <h2>3. Shrnutí objednávky</h2>
                        <p>Zkontrolujte si prosím objednávku před odesláním</p>
                    </div>

                    <?php if (!empty($formError)): ?>
                        <div class="form-errors"><p class="error-msg">⚠ <?= htmlspecialchars($formError) ?></p></div>
                    <?php endif; ?>

                    <!-- Adresa -->
                    <div class="summary-section">
                        <div class="summary-header">
                            <h3>📍 Dodací adresa</h3>
                            <a href="kosik-krok1.php" class="btn-edit">Upravit</a>
                        </div>
                        <div class="summary-content">
                            <p><strong><?= htmlspecialchars($address['firstName'] . ' ' . $address['lastName']) ?></strong></p>
                            <p><?= htmlspecialchars($address['email']) ?></p>
                            <p><?= htmlspecialchars($address['phone']) ?></p>
                            <p><?= htmlspecialchars($address['street']) ?></p>
                            <p><?= htmlspecialchars($address['zip'] . ' ' . $address['city']) ?></p>
                        </div>
                    </div>

                    <!-- Doprava a platba -->
                    <div class="summary-section">
                        <div class="summary-header">
                            <h3>🚚 Doprava a platba</h3>
                            <a href="kosik-krok2.php" class="btn-edit">Upravit</a>
                        </div>
                        <div class="summary-content">
                            <div class="summary-item">
                                <span class="summary-label">Doprava:</span>
                                <span class="summary-value">
                                    <?= htmlspecialchars($shipping?->name ?? '—') ?>
                                    (<?= $shippingCost == 0 ? 'Zdarma' : number_format($shippingCost, 0, ',', ' ') . ' Kč' ?>)
                                </span>
                            </div>
                            <div class="summary-item">
                                <span class="summary-label">Platba:</span>
                                <span class="summary-value"><?= htmlspecialchars($payment?->name ?? '—') ?></span>
                            </div>
                        </div>
                    </div>

                    <!-- Produkty -->
                    <div class="summary-section">
                        <h3>🛒 Objednané produkty</h3>
                        <div class="summary-products">
                            <?php foreach ($items as $item): ?>
                            <div class="summary-product">
                                <img src="<?= htmlspecialchars($item->image) ?>" alt="<?= htmlspecialchars($item->productName) ?>">
                                <div class="summary-product-info">
                                    <strong><?= htmlspecialchars($item->productName) ?></strong>
                                    <?php if ($item->variant !== ''): ?>
                                        <span><?= htmlspecialchars($item->variant) ?></span>
                                    <?php endif; ?>
                                </div>
                                <div class="summary-product-qty">
                                    <?= $item->quantity ?>× <?= number_format($item->unitPrice, 0, ',', ' ') ?> Kč
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Odeslání -->
                    <form method="post">
                        <div class="terms-section">
                            <div class="form-checkbox">
                                <input type="checkbox" id="terms" name="terms" required>
                                <label for="terms">
                                    Souhlasím s <a href="#">obchodními podmínkami</a> a
                                    <a href="#">zásadami ochrany osobních údajů</a> *
                                </label>
                            </div>
                            <div class="form-checkbox">
                                <input type="checkbox" id="newsletter" name="newsletter">
                                <label for="newsletter">Chci dostávat novinky a speciální nabídky e-mailem</label>
                            </div>
                        </div>

                        <div class="step-buttons">
                            <a href="kosik-krok2.php" class="btn-back">← Zpět na dopravu</a>
                            <button type="submit" name="submit_order" class="btn-submit">Objednat a zaplatit</button>
                        </div>
                    </form>
                </div>

                <aside class="cart-sidebar">
                    <div class="cart-summary">
                        <h3>Souhrn objednávky</h3>
                        <div class="summary-line">
                            <span>Produkty (<?= $cartItemCount ?> ks)</span>
                            <span><?= number_format($totalPrice, 0, ',', ' ') ?> Kč</span>
                        </div>
                        <div class="summary-line">
                            <span>Doprava (<?= htmlspecialchars($shipping?->name ?? '') ?>)</span>
                            <span><?= $shippingCost == 0 ? 'Zdarma' : number_format($shippingCost, 0, ',', ' ') . ' Kč' ?></span>
                        </div>
                        <div class="summary-line">
                            <span>Platba</span>
                            <span class="<?= $paymentCost == 0 ? 'free-text' : '' ?>">
                                <?= $paymentCost == 0 ? 'Zdarma' : '+' . number_format($paymentCost, 0, ',', ' ') . ' Kč' ?>
                            </span>
                        </div>
                        <div class="summary-divider"></div>
                        <div class="summary-total">
                            <span>Celkem k úhradě</span>
                            <span class="total-price"><?= number_format($totalWithExtra, 0, ',', ' ') ?> Kč</span>
                        </div>
                        <div class="trust-badges">
                            <div class="trust-item"><span class="trust-icon">✓</span><span>Bezpečná platba</span></div>
                            <div class="trust-item"><span class="trust-icon">✓</span><span>Ověřený e-shop</span></div>
                            <div class="trust-item"><span class="trust-icon">✓</span><span>14denní vrácení</span></div>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </section>
</main>

<?php require __DIR__ . '/partials/footer.php'; ?>
