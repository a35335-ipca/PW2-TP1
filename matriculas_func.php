<?php
require_once 'config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['perfil'] !== 'Funcionário') {
    header("Location: dashboard.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// VALIDAR MATRÍCULA
if (isset($_POST['acao'])) {
    $matricula_id = intval($_POST['matricula_id']);
    $acao = $_POST['acao'];
    $observacoes = trim($_POST['observacoes']);
    
    $novo_estado = $acao === 'aprovar' ? 'Aprovado' : 'Rejeitado';
    
    $stmt = $conn->prepare("
        UPDATE matriculas 
        SET estado = ?, funcionario_id = ?, observacoes = ?, data_decisao = NOW() 
        WHERE id = ?
    ");
    $stmt->bind_param("sisi", $novo_estado, $user_id, $observacoes, $matricula_id);
    $stmt->execute();

    // Se aprovado, criar avaliação se ainda não existir
    if ($novo_estado === 'Aprovado') {
        $check = $conn->prepare("SELECT id FROM avaliacoes WHERE matricula_id = ?");
        $check->bind_param("i", $matricula_id);
        $check->execute();
        $res = $check->get_result();

        if ($res->num_rows == 0) {
            $insert = $conn->prepare("INSERT INTO avaliacoes (matricula_id) VALUES (?)");
            $insert->bind_param("i", $matricula_id);
            $insert->execute();
        }
    }

    addMensagem('success', "Matrícula $novo_estado!");
    header("Location: matriculas_func.php");
    exit;
}

// PENDENTES
$stmt = $conn->prepare("
    SELECT m.*, u.username, c.Nome as curso_nome, f.nome as aluno_nome
    FROM matriculas m 
    JOIN users u ON m.user_id = u.id
    JOIN cursos c ON m.curso_id = c.Id_cursos
    JOIN fichas_aluno f ON m.ficha_id = f.id
    WHERE m.estado = 'Pendente'
    ORDER BY m.data_pedido DESC
");
$stmt->execute();
$pendentes = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Pedidos Matrícula</title>
    <style><?php include 'style.css'; ?></style>
</head>
<body>
<div class="container">
    <header class="header">
        <h1>📋 Pedidos de Matrícula (<?= $pendentes->num_rows ?>)</h1>
        <a href="dashboard.php" class="btn btn-secondary">← Dashboard</a>
    </header>
    
    <?php if($pendentes->num_rows > 0): ?>
        <?php while($m = $pendentes->fetch_assoc()): ?>
        <div class="card">
            <h4><?= htmlspecialchars($m['aluno_nome']) ?> → <?= htmlspecialchars($m['curso_nome']) ?></h4>
            <p>Data: <?= date('d/m/Y H:i', strtotime($m['data_pedido'])) ?></p>
            
            <form method="POST">
                <input type="hidden" name="matricula_id" value="<?= $m['id'] ?>">

                <textarea name="observacoes" placeholder="Observações"></textarea>

                <button type="submit" name="acao" value="aprovar" class="btn btn-success">Aprovar</button>
                <button type="submit" name="acao" value="rejeitar" class="btn btn-danger">Rejeitar</button>
            </form>
        </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div class="card">Nenhum pedido pendente.</div>
    <?php endif; ?>
</div>
</body>
</html>
