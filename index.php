<?php
session_start();
require_once 'conexao.php';

$musicas = [];
$erroMusicas = '';

try {
    $stmt = $pdo->query("
        SELECT m.id, m.titulo, m.artista, m.caminho_audio, m.caminho_capa, m.criado_em, u.nome AS enviado_por
        FROM musicas m
        INNER JOIN usuarios u ON u.id = m.usuario_id
        ORDER BY m.criado_em DESC
    ");
    $musicas = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $erroMusicas = 'Não foi possível carregar as músicas.';
}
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
            <span>ılılı</span> CLOUDsong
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
                    <a href="upload.php" class="btn btn-white">Enviar minha música</a>
                <?php else: ?>
                    <a href="login.php" class="btn btn-white">Saiba mais</a>
                <?php endif; ?>
            </div>
        </section>

        <!-- Secção adicionada no fim do <main> sem alterar o que já tinhas -->
        <section style="max-width: 1100px; margin: 60px auto; padding: 0 20px;">
            <h2 style="font-size: 1.8rem; margin-bottom: 24px;">Faixas recentes</h2>

            <?php if ($erroMusicas !== ''): ?>
                <div class="erro"><?php echo htmlspecialchars($erroMusicas); ?></div>
            <?php elseif (count($musicas) === 0): ?>
                <p style="color: #aaa;">Ainda não há músicas publicadas.</p>
            <?php else: ?>
                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px;">
                    <?php foreach ($musicas as $musica): ?>
                        <article style="background: #1a1a1a; 
                        border: 1px solid #262626; 
                        border-radius: 8px; 
                        padding: 16px;">
                            <?php if (!empty($musica['caminho_capa'])): ?>
                                <img
                                    src="<?php echo htmlspecialchars($musica['caminho_capa']); ?>"
                                    alt="Capa de <?php echo htmlspecialchars($musica['titulo']); ?>"
                                    style="width: 100%; 
                                    height: 180px; 
                                    object-fit: cover; 
                                    border-radius: 4px; 
                                    margin-bottom: 12px;"
                                >
                            <?php endif; ?>

                            <h3 style="font-size: 1.1rem; margin-bottom: 4px;">
                                <?php echo htmlspecialchars($musica['titulo']); ?>
                            </h3>
                            <p style="color: #b3b3b3; 
                            font-size: 0.9rem; 
                            margin-bottom: 12px;">
                                <?php echo htmlspecialchars($musica['artista']); ?>
                                <span style="color: #777;">· por <?php echo htmlspecialchars($musica['enviado_por']); ?></span>
                            </p>

                            <audio controls preload="metadata" style="width: 100%;">
                                <source src="<?php echo htmlspecialchars($musica['caminho_audio']); ?>">
                                O seu navegador não suporta reprodução de áudio.
                            </audio>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
    </main>

    <footer>
        <p>Diretório · Sobre nós · Recursos para Artistas · Privacidade · Termos</p>
        <br>
        <p><strong>ılılı CLOUDsong</strong></p>
    </footer>

</body>
</html>