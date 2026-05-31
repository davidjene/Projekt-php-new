<?php

declare(strict_types=1);

require_once __DIR__ . '/src/bootstrap.php';

$cart = new Cart();

// Přesměrování na košík, pokud je prázdný
if ($cart->isEmpty()) {
    header('Location: nakupni-kosik.php');
    exit;
}

// Zpracování formuláře – uložení adresy do session a přechod na krok 2
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['next_step'])) {
    $v = new Validator();
    $v->required('firstName', $_POST['firstName'] ?? '', 'Jméno je povinné.')
      ->required('lastName',  $_POST['lastName']  ?? '', 'Příjmení je povinné.')
      ->required('email',     $_POST['email']     ?? '', 'E-mail je povinný.')
      ->email(   'email',     $_POST['email']     ?? '', 'Neplatný formát e-mailu.')
      ->required('phone',     $_POST['phone']     ?? '', 'Telefon je povinný.')
      ->required('street',    $_POST['street']    ?? '', 'Ulice je povinná.')
      ->required('city',      $_POST['city']      ?? '', 'Město je povinné.')
      ->required('zip',       $_POST['zip']       ?? '', 'PSČ je povinné.');

    if ($v->isValid()) {
        $_SESSION['order_address'] = [
            'firstName' => trim($_POST['firstName']),
            'lastName'  => trim($_POST['lastName']),
            'email'     => trim($_POST['email']),
            'phone'     => trim($_POST['phone']),
            'street'    => trim($_POST['street']),
            'city'      => trim($_POST['city']),
            'zip'       => trim($_POST['zip']),
            'country'   => trim($_POST['country'] ?? 'cz'),
            'note'      => trim($_POST['note'] ?? ''),
        ];
        header('Location: kosik-krok2.php');
        exit;
    }

    $errors = $v->getErrors();
}

$errors ??= [];
$old = $_POST; // Pro předvyplnění formuláře po chybě

$items         = $cart->getItems();
$totalPrice    = $cart->getTotalPrice();
$pageTitle     = 'Košík – Krok 1: Adresa | ClimbZone';
$cartItemCount = $cart->getTotalQuantity();
$activeNav     = '';
$breadcrumbs   = [
    ['label' => 'Domů',    'url' => 'index.php'],
    ['label' => 'Košík – Krok 1'],
];

?>
<?php require __DIR__ . '/partials/header.php'; ?>
<?php require __DIR__ . '/partials/breadcrumb.php'; ?>

<main>
    <section class="cart-section">
        <div class="container">
            <h1 class="page-title">Nákupní košík</h1>

            <!-- Progressbar kroků -->
            <div class="steps-progress">
                <div class="step active">
                    <div class="step-number">1</div>
                    <div class="step-label">Adresa</div>
                </div>
                <div class="step-line"></div>
                <div class="step">
                    <div class="step-number">2</div>
                    <div class="step-label">Doprava a platba</div>
                </div>
                <div class="step-line"></div>
                <div class="step">
                    <div class="step-number">3</div>
                    <div class="step-label">Shrnutí</div>
                </div>
            </div>

            <div class="cart-content">
                <!-- Levá strana – formulář -->
                <div class="cart-main">
                    <div class="step-header">
                        <h2>1. Dodací adresa</h2>
                        <p>Vyplňte prosím dodací údaje</p>
                    </div>

                    <form method="post" class="address-form">
                        <?php if ($errors !== []): ?>
                            <div class="form-errors">
                                <?php foreach ($errors as $err): ?>
                                    <p class="error-msg">⚠ <?= htmlspecialchars($err) ?></p>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>

                        <div class="form-row">
                            <div class="form-group<?= isset($errors['firstName']) ? ' has-error' : '' ?>">
                                <label for="firstName">Jméno *</label>
                                <input type="text" id="firstName" name="firstName" required
                                    placeholder="Jan" value="<?= htmlspecialchars($old['firstName'] ?? '') ?>">
                            </div>
                            <div class="form-group<?= isset($errors['lastName']) ? ' has-error' : '' ?>">
                                <label for="lastName">Příjmení *</label>
                                <input type="text" id="lastName" name="lastName" required
                                    placeholder="Novák" value="<?= htmlspecialchars($old['lastName'] ?? '') ?>">
                            </div>
                        </div>

                        <div class="form-group<?= isset($errors['email']) ? ' has-error' : '' ?>">
                            <label for="email">Email *</label>
                            <input type="email" id="email" name="email" required
                                placeholder="jan.novak@email.cz" value="<?= htmlspecialchars($old['email'] ?? '') ?>">
                        </div>

                        <div class="form-group<?= isset($errors['phone']) ? ' has-error' : '' ?>">
                            <label for="phone">Telefon *</label>
                            <input type="tel" id="phone" name="phone" required
                                placeholder="+420 123 456 789" value="<?= htmlspecialchars($old['phone'] ?? '') ?>">
                        </div>

                        <div class="form-group<?= isset($errors['street']) ? ' has-error' : '' ?>">
                            <label for="street">Ulice a č.p. *</label>
                            <input type="text" id="street" name="street" required
                                placeholder="Hlavní 123" value="<?= htmlspecialchars($old['street'] ?? '') ?>">
                        </div>

                        <div class="form-row">
                            <div class="form-group<?= isset($errors['city']) ? ' has-error' : '' ?>">
                                <label for="city">Město *</label>
                                <input type="text" id="city" name="city" required
                                    placeholder="Praha" value="<?= htmlspecialchars($old['city'] ?? '') ?>">
                            </div>
                            <div class="form-group<?= isset($errors['zip']) ? ' has-error' : '' ?>">
                                <label for="zip">PSČ *</label>
                                <input type="text" id="zip" name="zip" required
                                    placeholder="110 00" value="<?= htmlspecialchars($old['zip'] ?? '') ?>">
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="country">Země *</label>
                            <select id="country" name="country" required>
                                <option value="cz" <?= ($old['country'] ?? 'cz') === 'cz' ? 'selected' : '' ?>>Česká republika</option>
                                <option value="sk" <?= ($old['country'] ?? '') === 'sk' ? 'selected' : '' ?>>Slovensko</option>
                                <option value="pl" <?= ($old['country'] ?? '') === 'pl' ? 'selected' : '' ?>>Polsko</option>
                                <option value="de" <?= ($old['country'] ?? '') === 'de' ? 'selected' : '' ?>>Německo</option>
                                <option value="at" <?= ($old['country'] ?? '') === 'at' ? 'selected' : '' ?>>Rakousko</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="note">Poznámka k objednávce (volitelné)</label>
                            <textarea id="note" name="note" rows="4"
                                placeholder="Zde můžete uvést dodatečné informace k doručení..."><?= htmlspecialchars($old['note'] ?? '') ?></textarea>
                        </div>

                        <button type="submit" name="next_step" class="btn-next">Pokračovat na dopravu</button>
                    </form>
                </div>

                <!-- Pravá strana – souhrn -->
                <aside class="cart-sidebar">
                    <div class="cart-summary">
                        <h3>Souhrn objednávky</h3>
                        <div class="summary-line">
                            <span>Produkty (<?= $cartItemCount ?> ks)</span>
                            <span><?= number_format($totalPrice, 0, ',', ' ') ?> Kč</span>
                        </div>
                        <div class="summary-line">
                            <span>Doprava</span>
                            <span class="gray-text">Vyberte v kroku 2</span>
                        </div>
                        <div class="summary-line">
                            <span>Platba</span>
                            <span class="gray-text">Vyberte v kroku 2</span>
                        </div>
                        <div class="summary-divider"></div>
                        <div class="summary-total">
                            <span>Mezisoučet</span>
                            <span><?= number_format($totalPrice, 0, ',', ' ') ?> Kč</span>
                        </div>
                        <div class="trust-badges">
                            <div class="trust-item"><span class="trust-icon">✓</span><span>Bezpečná platba</span></div>
                            <div class="trust-item"><span class="trust-icon">✓</span><span>Ověřený e-shop</span></div>
                            <div class="trust-item"><span class="trust-icon">✓</span><span>14denní vrácení</span></div>
                        </div>
                    </div>

                    <div class="cart-items-preview">
                        <h4>Produkty v košíku</h4>
                        <?php foreach ($items as $item): ?>
                        <div class="cart-item-mini">
                            <img src="<?= htmlspecialchars($item->image) ?>" alt="<?= htmlspecialchars($item->productName) ?>">
                            <div class="item-mini-info">
                                <span class="item-mini-name"><?= htmlspecialchars($item->productName) ?></span>
                                <span class="item-mini-price"><?= $item->quantity ?>× <?= number_format($item->unitPrice, 0, ',', ' ') ?> Kč</span>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </aside>
            </div>
        </div>
    </section>
</main>

<?php require __DIR__ . '/partials/footer.php'; ?>
