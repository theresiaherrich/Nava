<?php

// Jika yang diminta adalah berkas statis yang ada (css, js, gambar), kirim langsung
$file = __DIR__ . parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
if (is_file($file)) {
    return false;
}

// Selain itu, serahkan ke Laravel
require __DIR__ . '/index.php';
