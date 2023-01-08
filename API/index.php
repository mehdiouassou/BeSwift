<?php

declare(strict_types=1);


if ( !isset($_SERVER [ 'PHP_AUTH_USER' ])) {
    header ("WWW-Authenticate: Basic realm=\"Private Area\"");
    header ("HTTP/1.0 401 Unauthorized"); 
    echo "Credenziali mancanti."; 
    exit;
} else { 
    if (! ($_SERVER['PHP_AUTH_USER'] == 'YOUR_API_USER' && ($_SERVER['PHP_AUTH_PW'] == 'YOUR_API_PASSWORD'))) {
        header ("WWW-Authenticate: Basic realm=\"Private Area\"");
        header ("HTTP/1.0 401 Unauthorized"); 
        echo "Credenziali errate."; 
        exit;
    }
}

$classesDir = array (
    "./src/Controllers",
    "./src/Gateways",
    "./src"
);

foreach ($classesDir as $currentDir) {
    $classes = glob( $currentDir . "/*.php");
    foreach ($classes as $file) {
        require_once($file);   
    }
}

set_error_handler("ErrorHandler::handleError");
set_exception_handler("ErrorHandler::handleException");

header("Content-type: application/json; charset=UTF-8");

$url_parts =  explode("/", $_SERVER["REQUEST_URI"]);
$url_parts = array_filter($url_parts, function($value) { return !is_null($value) && $value !== ''; });
$database = new Database("localhost", "YOUR_DB_USER", "YOUR_DB_PASSWORD", "be_swift_db");
$controller = null;

switch($url_parts[1] ?? null) {
    case "anagrafiche":
        $id = $url_parts[2] ?? null;
        $gateway = new AnagraficheGateway($database);
        $controller = new AnagraficheController($gateway);
        $controller->processRequest($_SERVER["REQUEST_METHOD"], $id);
        break;
    case "contatti":
        $id = $url_parts[2] ?? null;
        $gateway = new ContattiGateway($database);
        $controller = new ContattiController($gateway);
        $controller->processRequest($_SERVER["REQUEST_METHOD"], $id);
        break;
    case "contratti":
        $id = $url_parts[2] ?? null;
        $gateway = new ContrattiGateway($database);
        $controller = new ContrattiController($gateway);
        $controller->processRequest($_SERVER["REQUEST_METHOD"], $id);
        break;
    case "sedi":
        $id = $url_parts[2] ?? null;
        $gateway = new SediGateway($database);
        $controller = new SediController($gateway);
        $controller->processRequest($_SERVER["REQUEST_METHOD"], $id);
        break;
    default:
        http_response_code(404);
        exit;
}
