<?php 
require_once 'config.php';
$erro = "";

if(isset($_POST['register'])) {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $confirm  = trim($_POST['confirm_password']);
    $perfil   = $_POST['perfil'];

    if(empty($username) || empty($password) || empty($perfil)) {
        $erro = "Todos os campos são obrigatórios";
    } elseif($password !== $confirm) {
        $erro = "As palavras-passe não coincidem";
    } elseif(strlen($password) < 6) {
        $erro = "A palavra-passe deve ter pelo menos 6 caracteres";
    } else {
        $stmt = $conn->prepare("SELECT id FROM users WHERE username=?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();
        
        if($stmt->num_rows > 0) {
            $erro = "Utilizador já existe";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (username, password, perfil) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $username, $hash, $perfil);
            
            if($stmt->execute()) {
                header("Location: login.php?sucesso=1");
                exit;
            } else {
                $erro = "Erro ao criar conta.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt">
<head>
<meta charset="UTF-8">
<title>Registo</title>
<style><?php include 'style.css'; ?></style>
</head>

<body>

<div class="container">

<div class="card" style="max-width:400px; margin:auto;">
    <h2>📝 Criar Conta</h2>

    <?php if($erro): ?>
        <div class="alert alert-danger"><?= $erro ?></div>
    <?php endif; ?>

    <form method="POST">

        <input type="text" name="username" placeholder="Utilizador" required>

        <select name="perfil" required>
            <option value="">Selecionar Perfil</option>
            <option value="Aluno">Aluno</option>
            <option value="Funcionário">Funcionário</option>
            <option value="Gestor">Gestor</option>
        </select>

        <input type="password" name="password" placeholder="Palavra-passe" required>
        <input type="password" name="confirm_password" placeholder="Confirmar Palavra-passe" required>

        <button type="submit" name="register" class="btn btn-primary">
            ➕ Registar
        </button>

    </form>

    <a href="login.php" class="btn btn-secondary" style="margin-top:10px;">
        ← Já tenho conta
    </a>
</div>

</div>

</body>
</html>
