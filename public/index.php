<?php

declare(strict_types=1);

const COREFRAME_ROOT = __DIR__ . '/..';

require COREFRAME_ROOT . '/src/core/helpers.php';
require COREFRAME_ROOT . '/src/core/router.php';
require COREFRAME_ROOT . '/src/core/response.php';
require COREFRAME_ROOT . '/src/core/security.php';
require COREFRAME_ROOT . '/src/core/seo.php';
require COREFRAME_ROOT . '/src/core/mailer.php';

$appConfig = require COREFRAME_ROOT . '/src/config/app.php';
$routes = require COREFRAME_ROOT . '/src/config/routes.php';
$mailConfig = require COREFRAME_ROOT . '/src/config/mail.php';
$recaptchaConfig = require COREFRAME_ROOT . '/src/config/recaptcha.php';

date_default_timezone_set((string) ($appConfig['timezone'] ?? 'UTC'));
start_secure_session($appConfig['security'] ?? []);

if (($appConfig['features']['html_minify'] ?? false) === true) {
    ob_start('minify_html_output');
}

$router = new Router(app_base_path($appConfig));
foreach ($routes as $route) {
    $router->add($route);
}

$requestMethod = (string) ($_SERVER['REQUEST_METHOD'] ?? 'GET');
$requestUri = (string) ($_SERVER['REQUEST_URI'] ?? '/');
$currentRoute = $router->match($requestMethod, $requestUri);

if ($currentRoute === null) {
    render_not_found($appConfig);
}

$handler = (string) ($currentRoute['handler'] ?? '');

if ($handler === 'contact_alias_redirect') {
    redirect(app_path($appConfig, '/contatti'), 301);
}

if ($handler === 'contact_submit') {
    $validation = validate_contact_payload($_POST, $appConfig, $recaptchaConfig);

    $old = [
        'name' => sanitize_text((string) ($_POST['name'] ?? ''), 120),
        'email' => sanitize_text((string) ($_POST['email'] ?? ''), 190),
        'message' => sanitize_message((string) ($_POST['message'] ?? ''), 2000),
        'privacy' => isset($_POST['privacy']) ? '1' : '0',
    ];

    if (!($validation['ok'] ?? false)) {
        set_flash('form_errors', $validation['errors']);
        set_flash('form_old', $old);
        redirect(app_path($appConfig, '/contatti#form-esito'), 303);
    }

    mark_rate_limit_hit('contact_form');

    if (!send_contact_mail($validation['clean'], $appConfig, $mailConfig)) {
        set_flash('form_errors', ['general' => 'Invio non riuscito. Riprova tra qualche minuto.']);
        set_flash('form_old', $old);
        redirect(app_path($appConfig, '/contatti#form-esito'), 303);
    }

    clear_flash_namespace('form_');
    set_flash('form_success', 'Messaggio inviato correttamente. Ti risponderemo il prima possibile.');
    redirect(app_path($appConfig, '/contatti#form-esito'), 303);
}

$templateName = (string) ($currentRoute['template'] ?? 'home');
$routePath = (string) ($currentRoute['path'] ?? '/');
$pageSeo = build_seo($appConfig, (array) ($currentRoute['seo'] ?? []), $routePath);

$viewData = [
    'appConfig' => $appConfig,
    'recaptchaConfig' => $recaptchaConfig,
    'seo' => $pageSeo,
    'currentPath' => $routePath,
    'routePath' => $routePath,
    'csrfToken' => '',
    'formErrors' => [],
    'formOld' => [],
    'formSuccess' => null,
];

if ($templateName === 'contact') {
    $viewData['formErrors'] = get_flash('form_errors', []);
    $viewData['formOld'] = get_flash('form_old', []);
    $viewData['formSuccess'] = get_flash('form_success');
    $viewData['csrfToken'] = csrf_token('contact_form', (int) ($appConfig['security']['csrf_ttl'] ?? 3600));
}

render_page($templateName, $viewData);
