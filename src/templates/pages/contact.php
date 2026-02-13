<?php

declare(strict_types=1);

$formErrors = is_array($formErrors ?? null) ? $formErrors : [];
$formOld = is_array($formOld ?? null) ? $formOld : [];
$formSuccess = is_string($formSuccess ?? null) ? $formSuccess : null;
$recaptcha = $recaptchaConfig ?? [];
$recaptchaEnabled = (bool) ($recaptcha['enabled'] ?? false);
$recaptchaSiteKey = (string) ($recaptcha['site_key'] ?? '');
?>
<section class="content-block">
    <h1>Contatti</h1>
    <p>Compila il form per inviare una richiesta informazioni.</p>

    <div id="form-esito" aria-live="polite">
        <?php if ($formSuccess !== null): ?>
            <p class="alert success"><?= e($formSuccess) ?></p>
        <?php endif; ?>

        <?php if (isset($formErrors['general'])): ?>
            <p class="alert error"><?= e((string) $formErrors['general']) ?></p>
        <?php endif; ?>
    </div>

    <form method="post" action="<?= e(app_path($appConfig, '/contatti')) ?>" novalidate data-contact-form>
        <input type="hidden" name="csrf_token" value="<?= e((string) ($csrfToken ?? '')) ?>">

        <div class="field hp-field" aria-hidden="true">
            <label for="company_website">Sito web aziendale</label>
            <input type="text" id="company_website" name="company_website" tabindex="-1" autocomplete="off">
        </div>

        <div class="field">
            <label for="name">Nome</label>
            <input
                type="text"
                id="name"
                name="name"
                required
                maxlength="120"
                value="<?= e((string) ($formOld['name'] ?? '')) ?>"
                <?= isset($formErrors['name']) ? 'aria-invalid="true" aria-describedby="name-error"' : '' ?>
            >
            <?php if (isset($formErrors['name'])): ?>
                <p id="name-error" class="error-text"><?= e((string) $formErrors['name']) ?></p>
            <?php endif; ?>
        </div>

        <div class="field">
            <label for="email">Email</label>
            <input
                type="email"
                id="email"
                name="email"
                required
                maxlength="190"
                value="<?= e((string) ($formOld['email'] ?? '')) ?>"
                <?= isset($formErrors['email']) ? 'aria-invalid="true" aria-describedby="email-error"' : '' ?>
            >
            <?php if (isset($formErrors['email'])): ?>
                <p id="email-error" class="error-text"><?= e((string) $formErrors['email']) ?></p>
            <?php endif; ?>
        </div>

        <div class="field">
            <label for="message">Messaggio</label>
            <textarea
                id="message"
                name="message"
                required
                rows="6"
                maxlength="2000"
                <?= isset($formErrors['message']) ? 'aria-invalid="true" aria-describedby="message-error"' : '' ?>
            ><?= e((string) ($formOld['message'] ?? '')) ?></textarea>
            <?php if (isset($formErrors['message'])): ?>
                <p id="message-error" class="error-text"><?= e((string) $formErrors['message']) ?></p>
            <?php endif; ?>
        </div>

        <div class="field checkbox-row">
            <input
                type="checkbox"
                id="privacy"
                name="privacy"
                value="1"
                <?= (($formOld['privacy'] ?? '') === '1') ? 'checked' : '' ?>
                <?= isset($formErrors['privacy']) ? 'aria-invalid="true" aria-describedby="privacy-error"' : '' ?>
            >
            <label for="privacy">Dichiaro di aver letto e accettato la privacy policy.</label>
        </div>
        <?php if (isset($formErrors['privacy'])): ?>
            <p id="privacy-error" class="error-text"><?= e((string) $formErrors['privacy']) ?></p>
        <?php endif; ?>

        <?php if ($recaptchaEnabled && $recaptchaSiteKey !== ''): ?>
            <div class="field">
                <div class="g-recaptcha" data-sitekey="<?= e($recaptchaSiteKey) ?>"></div>
                <?php if (isset($formErrors['recaptcha'])): ?>
                    <p class="error-text"><?= e((string) $formErrors['recaptcha']) ?></p>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <button type="submit">Invia richiesta</button>
    </form>
</section>
