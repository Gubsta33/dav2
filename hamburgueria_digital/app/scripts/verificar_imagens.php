<?php
// Script para verificar imagens faltantes na pasta public/img

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../models/Database.php';

$dir = __DIR__ . '/../../public/img';
$files = array_diff(scandir($dir), array('.', '..'));

try {
    $pdo = Database::connect();
    $stmt = $pdo->query('SELECT nome, imagem FROM produtos');
    $produtos = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die('Erro ao conectar ao banco de dados: ' . $e->getMessage());
}

$missing_files = [];

foreach ($produtos as $produto) {
    if (!in_array($produto['imagem'], $files)) {
        $missing_files[] = $produto['nome'] . ' -> ' . $produto['imagem'];
    }
}

?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Verificação de Imagens</title>
</head>
<body>
    <h1>Verificação de Imagens na pasta public/img</h1>
    <?php if (count($missing_files) > 0): ?>
        <h2>Produtos com imagens faltando:</h2>
        <ul>
            <?php foreach ($missing_files as $missing): ?>
                <li><?= htmlspecialchars($missing) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php else: ?>
        <p>Todas as imagens dos produtos estão presentes na pasta public/img.</p>
    <?php endif; ?>
</body>
</html>
