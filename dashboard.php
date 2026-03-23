<?php
require_once 'config.php';
if (!isset($_SESSION['user_id'])) exit;

$user_perfil = $_SESSION['perfil'];
$username = $_SESSION['username'];
?>

<html>
<head>
<style><?php include 'style.css'; ?></style>
</head>
<body>

<div class="container">

<header class="header">
    <h1>🏛️ Dashboard</h1>
    <div><?= $username ?> | <a href="logout.php">Sair</a></div>
</header>

<div class="cards-grid">

<div class="card">
    <h2><?= $user_perfil ?></h2>

    <?php if($user_perfil === 'Aluno'): ?>
        <a href="ficha_aluno.php" class="btn btn-primary full-width">📝 Ficha de Aluno</a>
        <a href="minhas_matriculas.php" class="btn btn-secondary full-width">📋 Minhas Matrículas</a>
        <a href="matriculas.php" class="btn btn-success full-width">➕ Novo Pedido</a>
    <?php endif; ?>


    <?php if($user_perfil === 'Funcionário'): ?>
        <a href="matriculas_func.php" class="btn btn-primary full-width">📋 Validar Matrículas</a>
        <a href="pautas.php" class="btn btn-secondary full-width">📊 Pautas</a>
    <?php endif; ?>

    <?php if($user_perfil === 'Gestor'): ?>
        <a href="prgcurso.php" class="btn btn-primary full-width">📚 Cursos & Disciplinas</a>
        <a href="ficha_aluno.php" class="btn btn-secondary full-width">📝 Validar Fichas</a>
    <?php endif; ?>

</div>

</div>
</div>

</body>
</html>
