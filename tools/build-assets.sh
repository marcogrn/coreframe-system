#!/usr/bin/env sh
set -eu

# Build minimale: compila SCSS/JS in output minificato in /public/assets.

if command -v sass >/dev/null 2>&1; then
  sass --style=compressed src/assets/scss/app.scss public/assets/css/app.min.css
else
  echo "[warn] sass non trovato: mantengo il CSS gia presente in public/assets/css/app.min.css"
fi

if command -v terser >/dev/null 2>&1; then
  terser src/assets/js/app.js --compress --mangle --output public/assets/js/app.min.js
else
  cp src/assets/js/app.js public/assets/js/app.min.js
  echo "[warn] terser non trovato: JS copiato senza ulteriore minificazione"
fi

echo "Build completata."
