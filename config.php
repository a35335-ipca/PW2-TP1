<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);

session_start();

$timeout = 1800; 
if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > $timeout)) {
    session_unset();
    session_destroy();
    header("Location: login.php?erro=sessao_expirada");
    exit;
}
$_SESSION['last_activity'] = time();

$host = "localhost";
$db   = "mydb";
$user = "root";
$pass = "";

try {
    $conn = new mysqli($host, $user, $pass, $db);
    if ($conn->connect_error) {
        throw new Exception("Erro de conexão: " . $conn->connect_error);
    }
    if (!$conn->set_charset("utf8mb4")) {
        throw new Exception("Erro ao definir charset: " . $conn->error);
    }
} catch (Exception $e) {
    die("Erro fatal: " . $e->getMessage());
}

// FUNÇÃO UTILITÁRIA PARA MENSAGENS
function addMensagem($tipo, $texto) {
    $_SESSION['mensagens'][] = ['tipo' => $tipo, 'texto' => $texto];
}
?>
