<?php

declare(strict_types=1);

require_once __DIR__ . '/src/bootstrap.php';

$cart = new Cart();

$errors  = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $v = new Validator();
    $v->required('email',    $_POST['email']    ?? '', 'E-mail je povinný.')
      ->email(   'email',    $_POST['email']    ?? '', 'Neplatný formát e-mailu.')
      ->required('password', $_POST['password'] ?? '', 'Heslo je povinné.');

    if ($v->isValid()) {
        // Školní projekt – autentizace není implementována, jen zobrazíme info
        $errors['general'] = 'Přihlašování není v tomto školním projektu implementováno.';
    } else {
        $errors = $v->getErrors();
    }
}

$pageTitle     = 'Přihlášení – ClimbZone';
$cartItemCount = $cart->getTotalQuantity();
$activeNav     = '';
$breadcrumbs   = [
    ['label' => 'Domů',       'url' => 'index.php'],
    ['label' => 'Přihlášení'],
];

?>
<?php require __DIR__ . '/partials/header.php'; ?>
<?php require __DIR__ . '/partials/breadcrumb.php'; ?>

<main>
    <section class="login-section">
        <div class="container">
            <div class="login-grid">
                <div class="login-form-wrapper">
                    <div class="form-card">
                        <h1>Přihlášení</h1>
                        <p class="form-subtitle">Vítejte zpět! Přihlaste se ke svému účtu.</p>

                        <?php if (!empty($errors)): ?>
                            <div class="form-errors">
                                <?php foreach ($errors as $err): ?>
                                    <p class="error-msg">⚠ <?= htmlspecialchars($err) ?></p>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>

                        <form method="post" class="login-form">
                            <div class="form-group">
                                <label for="email">E-mail</label>
                                <input type="email" id="email" name="email" required
                                    placeholder="vas.email@priklad.cz"
                                    value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                            </div>
                            <div class="form-group">
                                <label for="password">Heslo</label>
                                <input type="password" id="password" name="password" required placeholder="••••••••">
                            </div>
                            <div class="form-options">
                                <label class="remember-me">
                                    <input type="checkbox" name="remember">
                                    <span>Zapamatovat si mě</span>
                                </label>
                                <a href="#" class="forgot-password">Zapomenuté heslo?</a>
                            </div>
                            <button type="submit" name="login" class="btn-login">Přihlásit se</button>
                            <div class="signup-link">
                                <p>Ještě nemáte účet? <a href="#">Zaregistrujte se</a></p>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="benefits-wrapper">
                    <div class="benefits-card">
                        <h2>Proč se přihlásit?</h2>
                        <div class="benefits-list">
                            <div class="benefit-item"><div class="benefit-icon">🎯</div><div class="benefit-content"><h3>Rychlejší nákup</h3><p>Uložené dodací údaje</p></div></div>
                            <div class="benefit-item"><div class="benefit-icon">📦</div><div class="benefit-content"><h3>Historie objednávek</h3><p>Přehled všech nákupů</p></div></div>
                            <div class="benefit-item"><div class="benefit-icon">💰</div><div class="benefit-content"><h3>Exkluzivní slevy</h3><p>Jen pro registrované</p></div></div>
                            <div class="benefit-item"><div class="benefit-icon">❤️</div><div class="benefit-content"><h3>Seznam přání</h3><p>Uložte si oblíbené produkty</p></div></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php require __DIR__ . '/partials/footer.php'; ?>
