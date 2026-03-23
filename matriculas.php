<?php
require_once 'config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['perfil'] !== 'Aluno') {
    header("Location: dashboard.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// CRIAR PEDIDO
if (isset($_POST['criar_matricula'])) {
    $curso_id = intval($_POST['curso_id']);

    // Verifica se tem ficha aprovada (para qualquer curso ou para este curso, conforme quiseres)
    $check_ficha = $conn->prepare("
        SELECT id 
        FROM fichas_aluno 
        WHERE user_id = ? 
        AND curso_id = ? 
        AND estado = 'Aprovada'
    ");
    $check_ficha->bind_param("ii", $user_id, $curso_id);
    $check_ficha->execute();
    $result_ficha = $check_ficha->get_result();
    
    if ($result_ficha->num_rows > 0) {
        $ficha = $result_ficha->fetch_assoc();
        
        $stmt = $conn->prepare("INSERT INTO matriculas (user_id, curso_id, ficha_id) VALUES (?, ?, ?)");
        $stmt->bind_param("iii", $user_id, $curso_id, $ficha['id']);
        if ($stmt->execute()) {
            addMensagem('success', 'Pedido de matrícula submetido!');
        } else {
            addMensagem('error', 'Erro ao criar pedido.');
        }
    } else {
        addMensagem('error', 'Precisa de ficha aprovada para este curso!');
    }
    header("Location: matriculas.php");
    exit;
}

$stmt_cursos = $conn->prepare("SELECT Id_cursos, Nome FROM cursos WHERE ativo=1");
$stmt_cursos->execute();
$cursos = $stmt_cursos->get_result();

$mensagens = [];
if (isset($_SESSION['mensagens'])) {
    $mensagens = $_SESSION['mensagens'];
    unset($_SESSION['mensagens']);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Novo Pedido Matrícula</title>
    <style><?php include 'style.css'; ?></style>
</head>
<body>
<div class="container">
    <header class="header">
        <h1>➕ Novo Pedido de Matrícula</h1>
        <a href="dashboard.php" class="btn btn-secondary">← Dashboard</a>
    </header>
    
    <?php foreach ($mensagens as $msg): ?>
        <div class="alert alert-<?= $msg['tipo'] === 'error' ? 'danger' : 'success' ?>">
            <?= htmlspecialchars($msg['texto']) ?>
        </div>
    <?php endforeach; ?>
    
    <div class="card full-width">
        <form method="POST">
            <h2>Nova Matrícula</h2>

            <select name="curso_id">
                <?php while($c = $cursos->fetch_assoc()): ?>
                    <option value="<?= $c['Id_cursos'] ?>"><?= htmlspecialchars($c['Nome']) ?></option>
                <?php endwhile; ?>
            </select>

            <button name="criar_matricula" class="btn btn-success">Submeter</button>
        </form>
    </div>
</div>
</body>
</html>
