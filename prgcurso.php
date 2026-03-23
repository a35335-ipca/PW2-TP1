<?php  
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?erro=acesso_negado");
    exit;
}

$user_perfil = $_SESSION['perfil'] ?? '';
$username = $_SESSION['username'] ?? 'Utilizador';
$user_id = $_SESSION['user_id'];

$mensagens = $_SESSION['mensagens'] ?? [];
unset($_SESSION['mensagens']);

// ================== AÇÕES ==================
if ($user_perfil === 'Gestor') {

    if (isset($_GET['del_curso'])) {
        $id = intval($_GET['del_curso']);

        $check = $conn->prepare("SELECT COUNT(*) FROM plano_estudos WHERE cursos = ?");
        $check->bind_param("i", $id);
        $check->execute();
        $check->bind_result($count);
        $check->fetch();

        if ($count == 0) {
            $stmt = $conn->prepare("DELETE FROM cursos WHERE Id_cursos = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            addMensagem('success', "Curso eliminado!");
        } else {
            addMensagem('error', "Curso em uso.");
        }

        header("Location: prgcurso.php");
        exit;
    }

    if (isset($_POST['add_curso'])) {
        $nome = trim($_POST['nome']);
        if ($nome) {
            $stmt = $conn->prepare("INSERT INTO cursos (Nome) VALUES (?)");
            $stmt->bind_param("s", $nome);
            $stmt->execute();
            addMensagem('success', "Curso criado!");
        }
        header("Location: prgcurso.php");
        exit;
    }

    if (isset($_POST['add_disciplina'])) {
        $nome = trim($_POST['nome']);
        if ($nome) {
            $stmt = $conn->prepare("INSERT INTO disciplinas (nome_disciplina) VALUES (?)");
            $stmt->bind_param("s", $nome);
            $stmt->execute();
            addMensagem('success', "Disciplina criada!");
        }
        header("Location: prgcurso.php");
        exit;
    }

    if (isset($_POST['add_plano'])) {
        $stmt = $conn->prepare("INSERT INTO plano_estudos (cursos, disciplinas, ano, semestre) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("iiii", $_POST['curso_id'], $_POST['disciplina_id'], $_POST['ano'], $_POST['semestre']);
        $stmt->execute();
        addMensagem('success', "Adicionado ao plano!");
        header("Location: prgcurso.php");
        exit;
    }

    if (isset($_GET['del_plano'])) {
        $stmt = $conn->prepare("DELETE FROM plano_estudos WHERE cursos=? AND disciplinas=?");
        $stmt->bind_param("ii", $_GET['curso_id'], $_GET['disciplina_id']);
        $stmt->execute();
        addMensagem('success', "Removido!");
        header("Location: prgcurso.php");
        exit;
    }
}

// ================== DADOS ==================
$cursos = $conn->query("SELECT * FROM cursos WHERE ativo=1 ORDER BY Nome");
$disciplinas = $conn->query("SELECT * FROM disciplinas WHERE ativo=1 ORDER BY nome_disciplina");

$plano = $conn->query("
SELECT p.*, c.Nome AS nome_curso, d.nome_disciplina
FROM plano_estudos p
JOIN cursos c ON p.cursos=c.Id_cursos
JOIN disciplinas d ON p.disciplinas=d.Id_disciplina
ORDER BY c.Nome
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Gestão Pedagógica</title>
<style><?php include 'style.css'; ?></style>
</head>

<body>
<div class="container">

<header class="header">
    <h1>📚 Gestão Pedagógica</h1>
    <div>
        <?= $username ?> (<?= $user_perfil ?>)
        <a href="dashboard.php" class="btn btn-secondary">←</a>
    </div>
</header>

<?php foreach($mensagens as $m): ?>
<div class="alert alert-success"><?= $m['texto'] ?></div>
<?php endforeach; ?>

<div class="cards-grid">

<div class="card">
<h3>Cursos</h3>

<form method="POST" style="display:flex; gap:10px;">
<input name="nome" placeholder="Novo curso">
<button name="add_curso" class="btn btn-primary">+</button>
</form>

<table>
<tr><th>Nome</th><th></th></tr>
<?php while($c=$cursos->fetch_assoc()): ?>
<tr>
<td><?= $c['Nome'] ?></td>
<td>
<a href="?del_curso=<?= $c['Id_cursos'] ?>" class="btn btn-danger btn-sm">X</a>
</td>
</tr>
<?php endwhile; ?>
</table>
</div>

<div class="card">
<h3>Disciplinas</h3>

<form method="POST">
<input name="nome" placeholder="Nova disciplina">
<button name="add_disciplina" class="btn btn-primary">+</button>
</form>
</div>

<div class="card full-width">
<h3>Plano</h3>

<form method="POST" style="display:grid; grid-template-columns:repeat(4,1fr); gap:10px;">
<select name="curso_id">
<?php $cursos->data_seek(0); while($c=$cursos->fetch_assoc()): ?>
<option value="<?= $c['Id_cursos'] ?>"><?= $c['Nome'] ?></option>
<?php endwhile; ?>
</select>

<select name="disciplina_id">
<?php while($d=$disciplinas->fetch_assoc()): ?>
<option value="<?= $d['Id_disciplina'] ?>"><?= $d['nome_disciplina'] ?></option>
<?php endwhile; ?>
</select>

<input name="ano" type="number" placeholder="Ano">
<input name="semestre" type="number" placeholder="Sem">

<button name="add_plano" class="btn btn-success">Adicionar</button>
</form>

<table>
<tr><th>Curso</th><th>Disciplina</th><th></th></tr>
<?php while($p=$plano->fetch_assoc()): ?>
<tr>
<td><?= $p['nome_curso'] ?></td>
<td><?= $p['nome_disciplina'] ?></td>
<td>
<a href="?del_plano=1&curso_id=<?= $p['cursos'] ?>&disciplina_id=<?= $p['disciplinas'] ?>" class="btn btn-danger">X</a>
</td>
</tr>
<?php endwhile; ?>
</table>

</div>

</div>
</div>
</body>
</html>
