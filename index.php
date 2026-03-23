<?php
// Verifica se já está logado
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🏛️ IPCA - Sistema Académico</title>
    <style><?php include 'style.css'; ?></style>
</head>
<body>
<div class="container">
    <header class="header" style="text-align:center; padding: 40px 20px;">
        <h1 style="font-size: 3em; margin: 0; color: #2c3e50;">🏛️ IPCA</h1>
        <h2 style="color: #3498db; margin: 10px 0;">Sistema de Gestão Académica</h2>
        <p style="font-size: 1.2em; color: #7f8c8d; max-width: 600px; margin: 20px auto;">Gestão de cursos, fichas de aluno, matrículas e pautas de avaliação</p>
    </header>

    <div class="cards-grid" style="max-width: 800px; margin: 40px auto;">
        
        <!-- CARD BEM-VINDO -->
        <div class="card full-width" style="text-align: center; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
            <div style="padding: 40px;">
                <h2>🎓 Bem-vindo ao Sistema Académico IPCA</h2>
                <p>Plataforma completa para:</p>
                <ul style="text-align: left; display: inline-block; font-size: 1.1em;">
                    <li>📚 Gestão de Cursos e Planos de Estudo</li>
                    <li>📝 Fichas de Inscrição e Validação</li>
                    <li>📋 Pedidos de Matrícula</li>
                    <li>📊 Pautas de Avaliação</li>
                </ul>
                <div style="margin-top: 30px;">
                    <a href="login.php" class="btn btn-light" style="background: white; color: #667eea; padding: 15px 30px; font-size: 1.2em; border-radius: 25px; text-decoration: none;">🔐 Aceder ao Sistema</a>
                </div>
            </div>
        </div>

        <!-- PERFIS -->
        <div class="card">
            <h3>👥 Perfis de Utilizador</h3>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-top: 20px;">
                <div style="text-align: center; padding: 20px; border: 2px solid #3498db; border-radius: 10px;">
                    <h4>👨‍🎓 Aluno</h4>
                    <p>Fichas e matrículas</p>
                </div>
                <div style="text-align: center; padding: 20px; border: 2px solid #e74c3c; border-radius: 10px;">
                    <h4>👨‍💼 Funcionário</h4>
                    <p>Matrículas e pautas</p>
                </div>
                <div style="text-align: center; padding: 20px; border: 2px solid #27ae60; border-radius: 10px;">
                    <h4>👨‍🏫 Gestor</h4>
                    <p>Cursos e validações</p>
                </div>
            </div>
        </div>

        <!-- NOVO UTILIZADOR -->
        <div class="card full-width" style="text-align: center;">
            <h3>👤 Ainda não tem conta?</h3>
            <a href="register.php" class="btn btn-primary" style="font-size: 1.2em; padding: 15px 40px;">📝 Registar-se</a>
        </div>
    </div>

    <footer style="text-align: center; padding: 30px; color: #7f8c8d; margin-top: 50px;">
        <p>💻 Desenvolvido para IPCA - Sistema Académico Completo</p>
        <p>🛡️ Autenticação segura | 📊 Gestão completa | ⚡ Estados automatizados</p>
    </footer>
</div>
</body>
</html>
