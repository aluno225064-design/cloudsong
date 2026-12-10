<?php
session_start();
require_once 'conexao.php';

if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}

$erro = '';
$sucesso = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo  = trim($_POST['titulo'] ?? '');
    $artista = trim($_POST['artista'] ?? '');

    if ($titulo === '' || $artista === '') {
        $erro = 'Preencha o título e o artista.';
    } elseif (!isset($_FILES['audio']) || $_FILES['audio']['error'] !== UPLOAD_ERR_OK) {
        $erro = 'Escolha um ficheiro de áudio.';
    } else {
        $extAudio = strtolower(pathinfo($_FILES['audio']['name'], PATHINFO_EXTENSION));
        $permitidosAudio = ['mp3', 'wav', 'ogg'];

        if (!in_array($extAudio, $permitidosAudio, true)) {
            $erro = 'Formato de áudio inválido (use mp3, wav ou ogg).';
        } else {
            $pastaAudio = 'uploads/audio/';
            if (!is_dir($pastaAudio)) {
                mkdir($pastaAudio, 0775, true);
            }

            $nomeAudio = uniqid('faixa_', true) . '.' . $extAudio;
            $caminhoAudio = $pastaAudio . $nomeAudio;
            $caminhoCapa = null;

            if (isset($_FILES['capa']) && $_FILES['capa']['error'] === UPLOAD_ERR_OK) {
                $extCapa = strtolower(pathinfo($_FILES['capa']['name'], PATHINFO_EXTENSION));
                $permitidosCapa = ['jpg', 'jpeg', 'png', 'webp'];

                if (in_array($extCapa, $permitidosCapa, true)) {
                    $pastaCapa = 'uploads/covers/';
                    if (!is_dir($pastaCapa)) {
                        mkdir($pastaCapa, 0775, true);
                    }
                    $nomeCapa = uniqid('capa_', true) . '.' . $extCapa;
                    if (move_uploaded_file($_FILES['capa']['tmp_name'], $pastaCapa . $nomeCapa)) {
                        $caminhoCapa = $pastaCapa . $nomeCapa;
                    }
                }
            }

            if (move_uploaded_file($_FILES['audio']['tmp_name'], $caminhoAudio)) {
                $stmt = $pdo->prepare(
                    'INSERT INTO musicas (usuario_id, titulo, artista, caminho_audio, caminho_capa)
                     VALUES (:usuario_id, :titulo, :artista, :caminho_audio, :caminho_capa)'
                );
                $stmt->execute([
                    ':usuario_id'    => $_SESSION['usuario_id'],
                    ':titulo'        => $titulo,
                    ':artista'       => $artista,
                    ':caminho_audio' => $caminhoAudio,
                    ':caminho_capa'  => $caminhoCapa,
                ]);
                $sucesso = 'Música enviada com sucesso.';
            } else {
                $erro = 'Falha ao guardar o ficheiro de áudio.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Enviar música</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="login-container">
        <h2>Enviar música</h2>

        <?php if ($erro !== ''): ?>
            <div class="erro"><?php echo htmlspecialchars($erro); ?></div>
        <?php endif; ?>

        <?php if ($sucesso !== ''): ?>
            <p><?php echo htmlspecialchars($sucesso); ?> <a href="index.php">Voltar ao início</a></p>
        <?php endif; ?>

        <form method="POST" action="upload.php" enctype="multipart/form-data">
            <div class="form-group">
                <input type="text" name="titulo" placeholder="Título da música" required>
            </div>
            <div class="form-group">
                <input type="text" name="artista" placeholder="Artista" required>
            </div>
            <div class="form-group">
                <input type="file" name="audio" accept=".mp3,.wav,.ogg,audio/*" required>
            </div>
            <div class="form-group">
                <input type="file" name="capa" accept=".jpg,.jpeg,.png,.webp,image/*">
            </div>
            <button type="submit" class="btn btn-primary">Enviar</button>
        </form>
    </main>
</body>
</html>