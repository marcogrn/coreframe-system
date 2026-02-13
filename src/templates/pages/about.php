<?php

declare(strict_types=1);

$title = (string) ($pageTitle ?? (($is404 ?? false) ? 'Pagina non trovata' : 'About'));
$text = (string) ($pageText ?? (($is404 ?? false)
    ? 'La risorsa richiesta non e disponibile. Controlla l\'URL o torna alla home page.'
    : 'Questa blueprint separa configurazioni, core e template per mantenere il codice chiaro, veloce e pronto al riuso.'));
?>
<section class="content-block">
    <h1><?= e($title) ?></h1>
    <p><?= e($text) ?></p>
</section>
