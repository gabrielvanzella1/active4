<?php
/**
 * Configuração Principal do Sistema
 * Sistema de Gestão de Ativos - Check-in/Check-out
 */

// Configurações do Banco de Dados - MySQL
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'sistema_ativos');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_PORT', 3306);
define('DB_CHARSET', 'utf8mb4');

// Configurações da Aplicação
define('APP_NAME', 'SistemaAtivos');
define('APP_VERSION', '1.0.0');
define('APP_URL', 'http://localhost/active');
define('APP_DEBUG', true);

// Configurações de Timezone
date_default_timezone_set('America/Sao_Paulo');

// Configurações de Sessão
session_start();

// Autoload simples
spl_autoload_register(function ($class) {
    $path = __DIR__ . '/../app/' . $class . '.php';
    $path = str_replace('\\', '/', $path);
    if (file_exists($path)) {
        require_once $path;
    }
});
