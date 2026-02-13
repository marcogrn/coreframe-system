# Routing e template

## Come funziona

- `public/index.php` carica config + core.
- `Router` fa match statico su `method + path`.
- In caso di match template: render layout + pagina.
- In caso di handler (es. POST contatti): esegue logica server-side e redirect PRG.

## Route iniziali

- `GET /` -> `home.php`
- `GET /about` -> `about.php`
- `GET /contatti` -> `contact.php`
- `POST /contatti` -> handler invio form
- `GET /contact` -> redirect `301` verso `/contatti`

## Nuova pagina

1. Crea file pagina in `src/templates/pages/nome-pagina.php`.
2. Aggiungi route in `src/config/routes.php`.
3. Aggiungi item menu in `src/config/app.php` se necessario.
4. Definisci SEO route-level nella route.
