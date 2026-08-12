<?php

// gestione dei file statici (CSS, JS, immagini) per il server integrato di PHP
if (php_sapi_name() === 'cli-server') {
    $url = parse_url($_SERVER['REQUEST_URI']);
    $file = __DIR__ . $url['path'];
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

$requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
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

    case '/admin':
        $controller = new Admin\DashboardController();
        break;

    case '/admin/contatti':
        $controller = new Admin\ContactRequestsController();
        break;

    case '/admin/gatti':
        $controller = new Admin\CatsController();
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
