<?php
require_once 'config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['perfil'] !== 'Funcionário') {
    header("Location: dashboard.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// CRIAR PAUTA
if (isset($_POST['criar_pauta'])) {
    $disciplina_id = intval($_POST['disciplina_id']);
    $ano_letivo = intval($_POST['ano_letivo']);
    $epoca = $_POST['epoca'];
    
    $stmt = $conn->prepare("INSERT INTO pautas (disciplina_id, ano_letivo, epoca, funcionario_id) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("iisi", $disciplina_id, $ano_letivo, $epoca, $user_id);
    $stmt->execute();
    addMensagem('success', 'Pauta criada!');
    header("Location: pautas.php");
    exit;
}

// REGISTAR NOTA
if (isset($_POST['registar_nota'])) {
    $avaliacao_id = intval($_POST['avaliacao_id']);
    $nota = floatval($_POST['nota_final']);
    
    $stmt = $conn->prepare("UPDATE avaliacoes SET nota_final = ? WHERE id = ?");
    $stmt->bind_param("di", $nota, $avaliacao_id);
    $stmt->execute();
    addMensagem('success', 'Nota registada!');
    header("Location: pautas.php");
    exit;
}

// LISTAR PAUTAS
$stmt_pautas = $conn->prepare("
    SELECT p.*, d.nome_disciplina 
    FROM pautas p 
    JOIN disciplinas d ON p.disciplina_id = d.Id_disciplina 
    WHERE p.funcionario_id = ?
    ORDER BY p.data_criacao DESC
");
$stmt_pautas->bind_param("i", $user_id);
$stmt_pautas->execute();
$pautas = $stmt_pautas->get_result();

$stmt_disc = $conn->prepare("SELECT Id_disciplina, nome_disciplina FROM disciplinas WHERE ativo=1");
$stmt_disc->execute();
$disciplinas = $stmt_disc->get_result();
?>

<!DOCTYPE html>
<html>
<head>
<title>Pautas</title>
<style><?php include 'style.css'; ?></style>
</head>
<body>

<div class="container">
    <header class="header">
        <h1>📊 Pautas de Avaliação</h1>
        <a href="dashboard.php" class="btn btn-secondary">← Dashboard</a>
    </header>

    <div class="card">
        <h3>➕ Nova Pauta</h3>
        <form method="POST">
            <select name="disciplina_id">
                <?php while($d = $disciplinas->fetch_assoc()): ?>
                    <option value="<?= $d['Id_disciplina'] ?>"><?= htmlspecialchars($d['nome_disciplina']) ?></option>
                <?php endwhile; ?>
            </select>

            <input type="number" name="ano_letivo" placeholder="Ano Letivo" min="2020" max="2035">

            <select name="epoca">
                <option value="Normal">Normal</option>
                <option value="Recurso">Recurso</option>
                <option value="Especial">Especial</option>
            </select>

            <button name="criar_pauta" class="btn btn-primary">Criar</button>
        </form>
    </div>

    <?php while($p = $pautas->fetch_assoc()): ?>
    <div class="card">
        <h4><?= $p['nome_disciplina'] ?> - <?= $p['ano_letivo'] ?> (<?= $p['epoca'] ?>)</h4>

        <?php
        $stmt_alunos = $conn->prepare("
            SELECT a.*, f.nome AS aluno_nome
            FROM avaliacoes a
            JOIN matriculas m ON a.matricula_id = m.id
            JOIN fichas_aluno f ON m.ficha_id = f.id
            WHERE m.estado='Aprovado'
            AND m.curso_id IN (SELECT cursos FROM plano_estudos WHERE disciplinas = ?)
            AND YEAR(m.data_decisao) = ?
        ");
        $stmt_alunos->bind_param("ii", $p['disciplina_id'], $p['ano_letivo']);
        $stmt_alunos->execute();
        $alunos = $stmt_alunos->get_result();
        ?>

        <table>
            <tr><th>Aluno</th><th>Nota</th><th></th></tr>

            <?php while($a = $alunos->fetch_assoc()): ?>
            <tr>
                <td><?= $a['aluno_nome'] ?></td>
                <td><?= $a['nota_final'] ?? '-' ?></td>
                <td>
                    <form method="POST">
                        <input type="hidden" name="avaliacao_id" value="<?= $a['id'] ?>">
                        <input type="number" name="nota_final" step="0.1" min="0" max="20">
                        <button type="submit" name="registar_nota" class="btn btn-success">OK</button>
                    </form>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>
    <?php endwhile; ?>

</div>
</body>
</html>
