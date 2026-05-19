<?php
require_once __DIR__ . '/../config/config.php';

use Controllers\HomeController;

// Router simples
$action = $_GET['action'] ?? 'index';
$controller = new HomeController();

switch ($action) {
    case 'index':
        $controller->index();
        break;
    case 'checkin':
        header('Content-Type: application/json');
        echo $controller->checkIn();
        break;
    case 'checkout':
        header('Content-Type: application/json');
        echo $controller->checkOut();
        break;
    case 'historico':
        header('Content-Type: application/json');
        echo $controller->getHistorico();
        break;
    case 'buscarFuncionario':
        header('Content-Type: application/json');
        echo $controller->buscarFuncionario();
        break;
    case 'validateEquipment':
        header('Content-Type: application/json');
        echo $controller->validateEquipment();
        break;
    case 'estatisticas':
        header('Content-Type: application/json');
        echo $controller->getEstatisticas();
        break;
    case 'relatorios':
        $controller->relatorios();
        break;
    default:
        $controller->index();
}
