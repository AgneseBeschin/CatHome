<?php
// class Config contiene tutte le configurazioni globali del sito.

namespace App\Core;
class Config
{

    // CONFIGURAZIONE DATABASE
    const DB_HOST = 'localhost';
    const DB_USER = 'nicolaziliani';
    const DB_PASS = '';
    const DB_NAME = 'cathome';

    // CONFIGURAZIONE APPLICAZIONE
    // Modalità Debug: true mostra gli errori a video, false li nasconde
    const DEBUG_MODE = true;

    // Titolo di default del sito
    const SITE_NAME = 'CatHome';
}