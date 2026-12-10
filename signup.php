<?php
session_start();
require 'conexao.php';

if (isset($_SESSION['usuario_id'])) {
    header("Location: index.php");
    exit;
}

$erro = '';
$sucesso = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome  = trim($_POST['nome']);
    $email = trim($_POST['email']);
    $senha = $_POST['senha'];

    if (empty($nome) || empty($email) || empty($senha)) {
        $erro = "Preencha todos os campos.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erro = "Digite um e-mail válido.";
    } elseif (strlen($senha) < 6) {
        $erro = "A senha deve ter pelo menos 6 caracteres.";
    } else {
        // Verifica se o e-mail já existe
        $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE email = :email");
        $stmt->bindValue(':email', $email);
        $stmt->execute();

        if ($stmt->fetch()) {
            $erro = "Esse e-mail já está cadastrado.";
        } else {
            // Gera o hash seguro da senha
            $senhaHash = password_hash($senha, PASSWORD_DEFAULT);

            $insert = $pdo->prepare("INSERT INTO usuarios (nome, email, senha) VALUES (:nome, :email, :senha)");
            $insert->bindValue(':nome', $nome);
            $insert->bindValue(':email', $email);
            $insert->bindValue(':senha', $senhaHash);

            if ($insert->execute()) {
                $sucesso = "Conta criada com sucesso! Você já pode fazer login.";
            } else {
                $erro = "Erro ao criar conta. Tente novamente.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Criar conta - MeuSound</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header>
        <a href="index.php" class="logo"><span>ılılı</span> CLOUDsong</a>
    </header>

    <div class="login-container">
        <h2>Criar conta</h2>

        <?php if ($erro): ?>
            <div class="erro"><?php echo htmlspecialchars($erro); ?></div>
        <?php endif; ?>

        <?php if ($sucesso): ?>
            <div style="background: #22aa5522; color: #66ff99; padding: 10px; border-radius: 4px; margin-bottom: 15px; font-size: 0.9rem;">
                <?php echo htmlspecialchars($sucesso); ?>
                <br><a href="login.php" style="color: #fff; font-weight: bold;">Ir para o login</a>
            </div>
        <?php endif; ?>

        <form method="POST" action="signup.php">
            <div class="form-group">
                <input type="text" name="nome" placeholder="Nome artístico ou seu nome" required>
            </div>
            <div class="form-group">
                <input type="email" name="email" placeholder="Seu e-mail" required>
            </div>
            <div class="form-group">
                <input type="password" name="senha" placeholder="Crie uma senha (mín. 6 caracteres)" required>
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 12px;">Cadastrar</button>
        </form>

        <p style="margin-top: 20px; font-size: 0.85rem; color: #888;">
            Já tem conta? <a href="login.php" style="color: #fff;">Entrar</a>
        </p>
    </div>

</body>
</html>