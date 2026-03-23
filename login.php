<?php
require_once 'config.php';
$erro = "";
$sucesso = "";

if(isset($_GET['sucesso']) && $_GET['sucesso'] == 1) {
    $sucesso = "Conta criada com sucesso! Pode fazer login.";
}

if(isset($_POST['login'])) {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    
    $stmt = $conn->prepare("SELECT id, password, perfil, username FROM users WHERE username=?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if($user = $result->fetch_assoc()) {
        if(password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['perfil'] = $user['perfil'];
            header("Location: dashboard.php");
            exit;
        } else {
            $erro = "Palavra-passe incorreta";
        }
    } else {
        $erro = "Utilizador não encontrado";
    }
}
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <title>IPCA - Login</title>
    <style><?php include 'style.css'; ?></style>
</head>
<body>
<div class="container">
    <div class="card full-width" style="max-width: 400px; margin: 100px auto;">
        <h2 style="text-align: center;">🔐 Entrar - IPCA Académico</h2>
        <?php if($sucesso) echo "<div class='alert alert-success'>$sucesso</div>"; ?>
        <?php if($erro) echo "<div class='alert alert-danger'>$erro</div>"; ?>
        <form method="POST">
            <input type="text" name="username" placeholder="Utilizador" required>
            <input type="password" name="password" placeholder="Palavra-passe" required>
            <button type="submit" name="login" class="btn btn-primary full-width">Entrar</button>
        </form>
        <p style="text-align: center; margin-top: 20px;">
            <a href="register.php">Não tem conta? Registar</a> | 
            <a href="index.php">Página Inicial</a>
        </p>
    </div>
</div>
</body>
</html>
