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

/*
 * Potrei integrare i study_plan_tag dentro study_plans creando costruttori diversi
 * ad esempio: GET /study_plans/[ID]/tag, DELETE /study_plans/tag/[ID]/provatag, POST /study_plans/[ID]/tag content="Nuovo Tag"
 * per il momento funzionano richieste del genere: GET /study_plan_tags/[study_planID]/, DELETE /study_plan_tags/[study_planID]/provatag 
 */

switch($url_parts[1] ?? null) {
    case "study_plans":
        $id = $url_parts[2] ?? null; //se url_parts non esiste allora metto null
        $gateway = new Study_PlansGateway($database);
        $controller = new Study_PlansController($gateway);
        $controller->processRequest($_SERVER["REQUEST_METHOD"], $id);
        break;
    case "users":
        $id = $url_parts[2] ?? null;
        $gateway = new UsersGateway($database);
        $controller = new UsersController($gateway);
        $controller->processRequest($_SERVER["REQUEST_METHOD"], $id);
        break;
    case "study_plan_tags":
        $study_planID = $url_parts[2] ?? null;
        $content = $url_parts[3] ?? null;
        $gateway = new Study_Plan_TagsGateway($database);
        $controller = new Study_Plan_TagsController($gateway);
        $controller->processRequest($_SERVER["REQUEST_METHOD"], $study_planID, $content);
        break;
    default:
        http_response_code(404);
        exit;
}
