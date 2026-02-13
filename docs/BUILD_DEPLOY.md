# Build asset, deploy e permessi

## Build asset

Script:

```bash
./tools/build-assets.sh
```

Richiede opzionalmente:

- `sass` per SCSS compresso
- `terser` per minificazione JS

Se non presenti, lo script mantiene/copia output minimi gia forniti.

## Deploy

- Web root consigliata: root progetto con rewrite verso `/public`.
- Alternativa: docroot diretto `/public` con regole adattate.
- Verifica che `src/`, `docs/`, `tools/` non siano servite pubblicamente.

## Permessi

- File: `644`
- Directory: `755`
- Nessuna necessita di cartelle scrivibili lato applicazione nella versione iniziale.

## Hardening Apache

`.htaccess` include:

- deny su file/cartelle sensibili
- security headers base
- gzip/deflate
- cache static asset
- blocco listing directory
- opzione force HTTPS e canonical host (configurabile)
