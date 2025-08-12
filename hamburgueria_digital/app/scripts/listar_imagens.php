<?php
// Script para listar arquivos na pasta public/img e comparar com nomes do banco

$dir = __DIR__ . '/../../public/img';
$files = scandir($dir);
$images = array_filter($files, function($file) {
    return !in_array($file, ['.', '..']);
});

echo "Imagens na pasta public/img:\n";
foreach ($images as $img) {
    echo "- $img\n";
}

// Incluir arquivo de configuração para definir constantes DB_HOST, DB_NAME, etc.
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../models/Database.php';

try {
    $pdo = Database::connect();
    $stmt = $pdo->query("SELECT imagem FROM produtos");
    $dbImages = $stmt->fetchAll(PDO::FETCH_COLUMN);

    echo "\nImagens no banco de dados:\n";
    foreach ($dbImages as $dbImg) {
        echo "- $dbImg\n";
    }

    // Verificar imagens faltantes na pasta
    $missing = array_diff($dbImages, $images);
    if (count($missing) > 0) {
        echo "\nImagens faltando na pasta public/img:\n";
        foreach ($missing as $miss) {
            echo "- $miss\n";
        }
    } else {
        echo "\nTodas as imagens do banco estão presentes na pasta.\n";
    }
} catch (PDOException $e) {
    echo "Erro ao conectar ao banco: " . $e->getMessage();
}
?>
