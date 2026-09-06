<?php

/**
 * Prefisso di installazione del sito: stringa vuota se il progetto sta nella radice del
 * server, '/cathome' se sta in una sottocartella. SCRIPT_NAME è il path del front
 * controller ('/index.php' oppure '/cathome/index.php'), quindi la sua directory è
 * esattamente il prefisso da anteporre a ogni URL interna (requisito §6.3, link relativi).
 *
 * SCRIPT_NAME lo fornisce il server: se non ha la forma di un path lo si scarta, perché
 * altrimenti finirebbe non filtrato in un centinaio di href e in ogni header('Location:').
 */
$base = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/');
define('BASE_PATH', preg_match('#^(/[A-Za-z0-9._~-]+)*$#', $base) ? $base : '');

/**
 * URL interna: u('/gatti') vale '/gatti' in radice e '/cathome/gatti' in sottocartella.
 * Da usare in ogni href/src/action dei template e in ogni header('Location: ').
 */
function u(string $path = '/'): string
{
    return BASE_PATH . $path;
}

// gestione dei file statici (CSS, JS, immagini) per il server integrato di PHP
if (php_sapi_name() === 'cli-server') {
    $url = parse_url($_SERVER['REQUEST_URI']);
    $file = __DIR__ . substr($url['path'], strlen(BASE_PATH));
    if (is_file($file)) {
        return false;
    }
}

session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_save_path(sys_get_temp_dir());
session_start();

use App\Controller\HomepageController;
use App\Controller\AboutController;
use App\Controller\AdoptionController;
use App\Controller\CatListing;
use App\Controller\Security;
use App\Controller\Admin;
use App\Controller\ContactController;
use App\Controller\LocationController;
use App\Controller\DonateController;

spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    $base_dir = __DIR__ . '/../src/';
    $len = strlen($prefix);
    $relative_class = substr($class, $len);
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';
    if (file_exists($file)) {
        require $file;
    }
});

// via il prefisso di installazione: i case restano quelli della radice
$requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$requestUri = '/' . ltrim(substr($requestUri, strlen(BASE_PATH)), '/');
switch ($requestUri) {

    case '/':
    case '/index.php':
        $controller = new HomepageController();
        break;

    case '/gatti':
        $controller = new CatListing\ListController();
        break;

    case '/chi-siamo':
        $controller = new AboutController();
        break;

    case '/dove-trovarci':
        $controller = new LocationController();
        break;

    case '/dettaglio-gatto':
        $controller = new CatListing\IndexController();
        break;

    case '/adotta':
        $controller = new AdoptionController();
        break;

    case '/contatti':
        $controller = new ContactController();
        break;
    
    case '/dona':
        $controller = new DonateController();
        break;

    case '/login':
        $controller = new Security\LoginController();
        break;

    case '/logout':
        $controller = new Security\LogoutController();
        break;

    case '/registrazione':
        $controller = new Security\RegisterController();
        break;

    case '/profilo':
        $controller = new Security\ProfileController();
        break;

    case '/profilo/modifica':
        $controller = new Security\ProfileEditController();
        break;

    case '/admin':
        $controller = new Admin\DashboardController();
        break;

    case '/admin/contatti':
        $controller = new Admin\ContactRequestsController();
        break;

    case '/admin/gatti':
        $controller = new Admin\CatsController();
        break;

    case '/admin/gatto':
        $controller = new Admin\CatFormController();
        break;

    case '/admin/richieste':
        $controller = new Admin\AdoptionRequestsController();
        break;

    case '/admin/richiesta':
        $controller = new Admin\AdoptionRequestDetailController();
        break;

    default:
        http_response_code(404);
        require __DIR__ . '/../templates/404.php';
        exit;
}

$controller();
