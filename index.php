<?php
session_start();
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MeuSound - Ouça e compartilhe música</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header>
        <a href="index.php" class="logo">
            <span>ılılı</span> MEUSOUND
        </a>

        <div class="nav-buttons">
            <?php if (isset($_SESSION['usuario_id'])): ?>
                <span>Olá, <strong><?php echo htmlspecialchars($_SESSION['usuario_nome']); ?></strong></span>
                <a href="logout.php" class="btn btn-outline">Sair</a>
            <?php else: ?>
                <a href="login.php" class="btn btn-outline">Entrar</a>
                <a href="signup.php" class="btn btn-primary">Criar conta</a>
            <?php endif; ?>
        </div>
    </header>

    <main>
        <!-- Seção inspirada na imagem que você enviou -->
        <section class="creators-section">
            <div class="creators-image">
                <!-- Imagem ilustrativa de estúdio/criador -->
                <img src="https://images.unsplash.com/photo-1598488035139-bdbb2231ce04?auto=format&fit=crop&w=800&q=80" alt="Criador no estúdio">
            </div>
            <div class="creators-content">
                <h1>CALLING ALL CREATORS</h1>
                <p>Entre na plataforma para se conectar diretamente com seus fãs, compartilhar seu som com outros artistas e aumentar seu público. O que você está esperando?</p>
                
                <?php if (isset($_SESSION['usuario_id'])): ?>
                    <a href="#" class="btn btn-white">Enviar minha música</a>
                <?php else: ?>
                    <a href="login.php" class="btn btn-white">Saiba mais</a>
                <?php endif; ?>
            </div>
        </section>
    </main>

    <footer>
        <p>Diretório · Sobre nós · Recursos para Artistas · Privacidade · Termos</p>
        <br>
        <p><strong>ılılı MEUSOUND</strong></p>
    </footer>

</body>
</html>