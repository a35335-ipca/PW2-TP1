<?php
require_once 'config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['perfil'] !== 'Aluno') {
    header("Location: dashboard.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

// BUSCAR MATRÍCULAS DO ALUNO
$stmt = $conn->prepare("
    SELECT m.*, c.Nome as curso_nome, m.estado, m.data_pedido, m.data_decisao, u.username as funcionario
    FROM matriculas m 
    JOIN cursos c ON m.curso_id = c.Id_cursos
    LEFT JOIN users u ON m.funcionario_id = u.id
    WHERE m.user_id = ?
    ORDER BY m.data_pedido DESC
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$matriculas = $stmt->get_result();

$mensagens = [];
if (isset($_SESSION['mensagens'])) {
    $mensagens = $_SESSION['mensagens'];
    unset($_SESSION['mensagens']);
}
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Minhas Matrículas - IPCA</title>
    <style><?php include 'style.css'; ?></style>
</head>
<body>
<div class="container">
    <header class="header">
        <h1>📋 Minhas Matrículas</h1>
        <div class="user-info">
            <span>👤 <?= htmlspecialchars($username) ?></span>
            <a href="dashboard.php" class="btn btn-secondary">← Dashboard</a>
            <a href="matriculas.php" class="btn btn-primary">➕ Novo Pedido</a>
        </div>
    </header>

    <?php foreach ($mensagens as $msg): ?>
        <div class="alert alert-<?= $msg['tipo'] === 'error' ? 'danger' : 'success' ?>">
            <?= htmlspecialchars($msg['texto']) ?>
        </div>
    <?php endforeach; ?>

    <div class="card full-width">
        <?php if($matriculas->num_rows == 0): ?>
            <div style="text-align: center; padding: 40px; color: #7f8c8d;">
                <h3>📭 Nenhum pedido de matrícula</h3>
                <p>Faça o seu primeiro pedido de matrícula!</p>
                <a href="matriculas.php" class="btn btn-success">➕ Pedir Matrícula</a>
            </div>
        <?php else: ?>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Curso</th>
                            <th>Data Pedido</th>
                            <th>Estado</th>
                            <th>Decisão</th>
                            <th>Responsável</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($m = $matriculas->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($m['curso_nome']) ?></td>
                            <td><?= date('d/m/Y', strtotime($m['data_pedido'])) ?></td>
                            <td>
                                <span class="badge badge-<?= $m['estado'] === 'Aprovado' ? 'success' : ($m['estado'] === 'Rejeitado' ? 'danger' : 'warning') ?>">
                                    <?= ucfirst($m['estado']) ?>
                                </span>
                            </td>
                            <td><?= $m['data_decisao'] ? date('d/m/Y H:i', strtotime($m['data_decisao'])) : '-' ?></td>
                            <td><?= $m['funcionario'] ?? '-' ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>
</body>
</html>
