<?php
define("BASE_URL", "/sistema-triagem/");
require_once __DIR__ . "/app/controllers/QuestionarioController.php";

$url = $_GET['url'] ?? '';
$url = trim($url, '/');
$url = explode('/', $url);

$rota = $url[0] ?? '';

$controller = new QuestionarioController();

switch ($rota) {

    case '':
        header("Location: questionario");
        exit;

    case 'questionario':
        $controller->index();
        break;

    case 'processar':
        $controller->processar();
        break;

    case 'resultado':
        $controller->resultado();
        break;

    case 'pessoas-identificadas':
        $controller->listar();
        break;

    default:
        echo "Página não encontrada";
}