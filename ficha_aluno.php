<?php
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$user_perfil = $_SESSION['perfil'];
$username = $_SESSION['username'];

$mensagens = [];
if (isset($_SESSION['mensagens'])) {
    $mensagens = $_SESSION['mensagens'];
    unset($_SESSION['mensagens']);
}

/* ============================
   ALUNO - CRUD FICHA
============================ */
if ($user_perfil === 'Aluno') {

    if (isset($_POST['guardar']) || isset($_POST['submeter'])) {

        $nome = trim($_POST['nome']);
        $email = trim($_POST['email']);
        $telemovel = trim($_POST['telemovel']);
        $morada = trim($_POST['morada']);
        $curso_id = intval($_POST['curso_id']);

        $foto_path = null;

        if (!empty($_FILES['foto']['name']) && $_FILES['foto']['error'] === 0) {
            $ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));

            if (in_array($ext, ['jpg','jpeg','png']) && $_FILES['foto']['size'] <= 2000000) {
                if (!is_dir('uploads')) mkdir('uploads', 0777, true);
                $foto_path = 'uploads/' . uniqid() . '.' . $ext;
                move_uploaded_file($_FILES['foto']['tmp_name'], $foto_path);
            }
        }

        $check = $conn->prepare("SELECT id FROM fichas_aluno WHERE user_id=?");
        $check->bind_param("i", $user_id);
        $check->execute();
        $res = $check->get_result();

        if ($f = $res->fetch_assoc()) {
            $stmt = $conn->prepare("UPDATE fichas_aluno SET nome=?, email=?, telemovel=?, morada=?, curso_id=?, foto_path=? WHERE id=?");
            $stmt->bind_param("ssssssi", $nome, $email, $telemovel, $morada, $curso_id, $foto_path, $f['id']);
            $stmt->execute();
        } else {
            $stmt = $conn->prepare("INSERT INTO fichas_aluno (user_id, nome, email, telemovel, morada, curso_id, foto_path) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("issssis", $user_id, $nome, $email, $telemovel, $morada, $curso_id, $foto_path);
            $stmt->execute();
        }

        if (isset($_POST['submeter'])) {
            $stmt = $conn->prepare("UPDATE fichas_aluno SET estado='Submetida', data_submissao=NOW() WHERE user_id=?");
            $stmt->bind_param("i", $user_id);
            $stmt->execute();
            addMensagem('success', 'Ficha submetida!');
        } else {
            addMensagem('success', 'Rascunho guardado!');
        }

        header("Location: ficha_aluno.php");
        exit;
    }

    $stmt = $conn->prepare("SELECT * FROM fichas_aluno WHERE user_id=? ORDER BY id DESC LIMIT 1");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $ficha = $stmt->get_result()->fetch_assoc();

    $cursos = $conn->query("SELECT Id_cursos, Nome FROM cursos WHERE ativo=1");
}

/* ============================
   GESTOR - VALIDAR FICHAS
============================ */
if ($user_perfil === 'Gestor') {

    if (isset($_POST['acao'])) {

    $ficha_id = intval($_POST['ficha_id']);
    $acao = $_POST['acao'];
    $obs = trim($_POST['observacoes']);

    $estado = ($acao === 'aprovar') ? 'Aprovada' : 'Rejeitada';

    $stmt = $conn->prepare("
        UPDATE fichas_aluno 
        SET estado=?, observacoes_gestor=?, gestor_id=?, data_validacao=NOW() 
        WHERE id=?
    ");
    $stmt->bind_param("ssii", $estado, $obs, $user_id, $ficha_id);
    $stmt->execute();

    addMensagem('success', "Ficha $estado!");
    header("Location: ficha_aluno.php");
    exit;
}

    $fichas_pendentes = $conn->query("
        SELECT f.*, u.username, c.Nome AS curso_nome
        FROM fichas_aluno f
        JOIN users u ON f.user_id = u.id
        JOIN cursos c ON f.curso_id = c.Id_cursos
        WHERE f.estado='Submetida'
        ORDER BY f.data_submissao DESC
    ");
}
?>

<!DOCTYPE html>
<html>
<head>
<style><?php include 'style.css'; ?></style>
</head>
<body>

<div class="container">

<header class="header">
    <h1><?= ($user_perfil === 'Aluno') ? "📝 Minha Ficha" : "📋 Fichas Pendentes" ?></h1>
    <a href="dashboard.php" class="btn btn-secondary">← Dashboard</a>
</header>

<?php foreach($mensagens as $m): ?>
<div class="alert alert-<?= $m['tipo'] ?>"><?= $m['texto'] ?></div>
<?php endforeach; ?>

<?php if($user_perfil === 'Aluno'): ?>

<div class="card full-width">
    <h2>Preencher Ficha</h2>

    <form method="POST" enctype="multipart/form-data">
        <div class="form-grid">
            <input type="text" name="nome" value="<?= $ficha['nome'] ?? '' ?>" placeholder="Nome completo" required>
            <input type="email" name="email" value="<?= $ficha['email'] ?? '' ?>" placeholder="Email" required>
            <input type="text" name="telemovel" value="<?= $ficha['telemovel'] ?? '' ?>" placeholder="Telemóvel">
            <textarea name="morada" placeholder="Morada"><?= $ficha['morada'] ?? '' ?></textarea>

            <select name="curso_id" required>
                <option value="">Selecione o curso</option>
                <?php while($c = $cursos->fetch_assoc()): ?>
                <option value="<?= $c['Id_cursos'] ?>" <?= ($ficha['curso_id'] ?? 0) == $c['Id_cursos'] ? 'selected' : '' ?>>
                    <?= $c['Nome'] ?>
                </option>
                <?php endwhile; ?>
            </select>

            <input type="file" name="foto" accept="image/*">
            <?php if(!empty($ficha['foto_path'])): ?>
                <img src="<?= $ficha['foto_path'] ?>" style="width:100px; border-radius:50%;">
            <?php endif; ?>
        </div>

        <button name="guardar" class="btn btn-secondary">Guardar</button>
        <button name="submeter" class="btn btn-success">Submeter</button>
    </form>
</div>

<?php else: ?>

<div class="card full-width">
    <h2>Fichas Pendentes</h2>

    <?php while($f = $fichas_pendentes->fetch_assoc()): ?>
    <div class="card">
        <h3><?= $f['nome'] ?> (<?= $f['username'] ?>)</h3>
        <p><strong>Curso:</strong> <?= $f['curso_nome'] ?></p>

        <form method="POST">
            <input type="hidden" name="ficha_id" value="<?= $f['id'] ?>">
            <textarea name="observacoes" placeholder="Observações"></textarea>

            <button type="submit" name="acao" value="aprovar" class="btn btn-success">Aprovar</button>
            <button type="submit" name="acao" value="rejeitar" class="btn btn-danger">Rejeitar</button>
        </form>
    </div>
    <?php endwhile; ?>
</div>

<?php endif; ?>

</div>
</body>
</html>
