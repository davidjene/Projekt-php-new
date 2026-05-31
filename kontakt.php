<?php

declare(strict_types=1);

require_once __DIR__ . '/src/bootstrap.php';

$cart = new Cart();

$success   = false;
$errors    = [];
$old       = [];

// Zpracování kontaktního formuláře
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send_message'])) {
    $old = $_POST;

    $v = new Validator();
    $v->required('name',    $_POST['name']    ?? '', 'Jméno je povinné.')
      ->required('email',   $_POST['email']   ?? '', 'E-mail je povinný.')
      ->email(   'email',   $_POST['email']   ?? '', 'Neplatný formát e-mailu.')
      ->required('subject', $_POST['subject'] ?? '', 'Předmět je povinný.')
      ->required('message', $_POST['message'] ?? '', 'Zpráva je povinná.')
      ->minLength('message', $_POST['message'] ?? '', 10, 'Zpráva musí mít alespoň 10 znaků.');

    if ($v->isValid()) {
        // Zde by bylo odeslání e-mailu – pro školní projekt jen zobrazíme potvrzení
        $success = true;
        $old = [];
    } else {
        $errors = $v->getErrors();
    }
}

$pageTitle     = 'Kontakt – ClimbZone';
$cartItemCount = $cart->getTotalQuantity();
$activeNav     = 'kontakt';
$breadcrumbs   = [
    ['label' => 'Domů',   'url' => 'index.php'],
    ['label' => 'Kontakt'],
];

?>
<?php require __DIR__ . '/partials/header.php'; ?>
<?php require __DIR__ . '/partials/breadcrumb.php'; ?>

<main>
    <section class="contact-hero">
        <div class="container">
            <h1 class="page-title">Kontaktujte nás</h1>
            <p class="page-subtitle">Jsme tu pro vás. Neváhejte se na nás obrátit s jakýmkoliv dotazem.</p>
        </div>
    </section>

    <!-- Kontaktní informace -->
    <section class="contact-info-section">
        <div class="container">
            <div class="contact-grid">
                <div class="contact-cards">
                    <div class="contact-card">
                        <div class="card-icon">📍</div>
                        <h2>Adresa prodejny</h2>
                        <p><strong>ClimbZone Ostrava</strong></p>
                        <p>Jantarová 3344/4</p>
                        <p>70200 Ostrava - Moravská Ostrava</p>
                        <p>Česká republika</p>
                        <a href="https://mapy.com/s/lonelolose" class="contact-link" target="_blank">Zobrazit na mapě →</a>
                    </div>

                    <div class="contact-card">
                        <div class="card-icon">🕒</div>
                        <h3>Otevírací doba</h3>
                        <div class="opening-hours">
                            <div class="hours-row"><span class="day">Pondělí – Pátek:</span><span class="time">9:00 – 18:00</span></div>
                            <div class="hours-row"><span class="day">Sobota:</span><span class="time">9:00 – 14:00</span></div>
                            <div class="hours-row"><span class="day">Neděle:</span><span class="time closed">Zavřeno</span></div>
                        </div>
                    </div>

                    <div class="contact-card">
                        <div class="card-icon">📞</div>
                        <h3>Telefon</h3>
                        <p><a href="tel:+420123456789" class="contact-phone">+420 123 456 789</a></p>
                        <p class="info-text">Po – Pá: 9:00 – 18:00</p>
                    </div>

                    <div class="contact-card">
                        <div class="card-icon">✉️</div>
                        <h3>E-mail</h3>
                        <p><a href="mailto:info@climbzone.cz" class="contact-email">info@climbzone.cz</a></p>
                        <p class="info-text">Odpovídáme do 24 hodin</p>
                        <div class="email-types">
                            <p><strong>Objednávky:</strong> objednavky@climbzone.cz</p>
                            <p><strong>Reklamace:</strong> reklamace@climbzone.cz</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Kontaktní formulář -->
    <section class="contact-form-section">
        <div class="container">
            <div class="form-wrapper">
                <div class="form-header">
                    <h2>Napište nám zprávu</h2>
                    <p>Máte dotaz nebo potřebujete poradit? Vyplňte formulář a my vám co nejdříve odpovíme.</p>
                </div>

                <?php if ($success): ?>
                    <div class="form-success">
                        <p>✓ Vaše zpráva byla úspěšně odeslána. Brzy vás budeme kontaktovat!</p>
                    </div>
                <?php else: ?>
                <form method="post" class="contact-form">
                    <?php if ($errors !== []): ?>
                        <div class="form-errors">
                            <?php foreach ($errors as $err): ?>
                                <p class="error-msg">⚠ <?= htmlspecialchars($err) ?></p>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <div class="form-row">
                        <div class="form-group<?= isset($errors['name']) ? ' has-error' : '' ?>">
                            <label for="name">Jméno a příjmení *</label>
                            <input type="text" id="name" name="name" required
                                placeholder="Jan Novák" value="<?= htmlspecialchars($old['name'] ?? '') ?>">
                        </div>
                        <div class="form-group<?= isset($errors['email']) ? ' has-error' : '' ?>">
                            <label for="email">E-mail *</label>
                            <input type="email" id="email" name="email" required
                                placeholder="jan@email.cz" value="<?= htmlspecialchars($old['email'] ?? '') ?>">
                        </div>
                    </div>

                    <div class="form-group<?= isset($errors['subject']) ? ' has-error' : '' ?>">
                        <label for="subject">Předmět *</label>
                        <select id="subject" name="subject" required>
                            <option value="">Vyberte předmět</option>
                            <option value="Dotaz k produktu" <?= ($old['subject'] ?? '') === 'Dotaz k produktu' ? 'selected' : '' ?>>Dotaz k produktu</option>
                            <option value="Objednávka" <?= ($old['subject'] ?? '') === 'Objednávka' ? 'selected' : '' ?>>Objednávka</option>
                            <option value="Reklamace" <?= ($old['subject'] ?? '') === 'Reklamace' ? 'selected' : '' ?>>Reklamace</option>
                            <option value="Jiné" <?= ($old['subject'] ?? '') === 'Jiné' ? 'selected' : '' ?>>Jiné</option>
                        </select>
                    </div>

                    <div class="form-group<?= isset($errors['message']) ? ' has-error' : '' ?>">
                        <label for="message">Zpráva *</label>
                        <textarea id="message" name="message" rows="6" required
                            placeholder="Napište nám vaši zprávu..."><?= htmlspecialchars($old['message'] ?? '') ?></textarea>
                    </div>

                    <div class="form-checkbox">
                        <input type="checkbox" id="gdpr" name="gdpr" required>
                        <label for="gdpr">Souhlasím se zpracováním osobních údajů *</label>
                    </div>

                    <button type="submit" name="send_message" class="btn-submit-form">Odeslat zprávu</button>
                </form>
                <?php endif; ?>
            </div>
        </div>
    </section>
</main>

<?php require __DIR__ . '/partials/footer.php'; ?>
