<?php
/**
 * Script de Inicialização do Banco de Dados MySQL
 * Execute este arquivo em: http://localhost/active/public/init-db.php
 */

require_once __DIR__ . '/../config/config.php';

try {
    $dsn = sprintf('mysql:host=%s;port=%s;charset=%s', DB_HOST, DB_PORT, DB_CHARSET);
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);

    $schemaSQL = file_get_contents(__DIR__ . '/../database/schema.sql');
    $statements = array_filter(array_map('trim', preg_split('/;\s*\n/', $schemaSQL)));

    foreach ($statements as $statement) {
        if (empty($statement)) {
            continue;
        }
        try {
            $pdo->exec($statement);
        } catch (PDOException $e) {
            // Ignorar erros de índice duplicado e de inserção repetida em reruns
            if ((($e->getCode() === '42000' && strpos($e->getMessage(), 'Duplicate key name') !== false))
                || ($e->getCode() === '23000' && strpos($e->getMessage(), 'Duplicate entry') !== false)) {
                continue;
            }
            throw $e;
        }
    }

    echo "✅ Banco de dados MySQL inicializado com sucesso!<br>";
    echo "✅ Schema e dados de teste aplicados em: <strong>" . DB_NAME . "</strong><br>";
    echo "🔑 Matrículas de teste:<br>";
    echo "<ul>";
    echo "<li>001 - João Silva</li>";
    echo "<li>002 - Maria Santos</li>";
    echo "<li>003 - Pedro Oliveira</li>";
    echo "</ul>";
    echo "<br><strong>Equipamentos de teste:</strong><br>";
    echo "<ul>";
    echo "<li>EQP-001 - Notebook Dell (SN12345)</li>";
    echo "<li>EQP-002 - Monitor LG (SN23456)</li>";
    echo "<li>EQP-003 - Teclado Logitech (SN34567)</li>";
    echo "</ul>";
    echo "<br><a href='./'>Voltar à Dashboard</a>";

} catch (PDOException $e) {
    die("❌ Erro ao inicializar banco de dados MySQL: " . $e->getMessage());
}
