# Configurazione

## `src/config/app.php`

Contiene:

- dati brand/azienda
- `base_url` per canonical assoluti
- `base_path` per deploy in sottocartella (es. `/coreframe-system`)
- menu navbar
- default SEO
- impostazioni sicurezza applicativa
- toggle feature (es. minificazione HTML runtime)

## `src/config/mail.php`

Configura invio con `mail()`:

- destinatario (`to`)
- mittente tecnico (`from_email`)
- prefisso oggetto

In futuro puoi sostituire `send_contact_mail()` con trasporto SMTP mantenendo stessa interfaccia.

## `src/config/recaptcha.php`

- `enabled`: attiva/disattiva controllo
- `version`: `v2` o `v3`
- chiavi `site_key` / `secret_key`
- endpoint verifica server-side Google

## `src/config/routes.php`

Tabella routing minimale: ogni entry definisce metodo, path e template/handler.
