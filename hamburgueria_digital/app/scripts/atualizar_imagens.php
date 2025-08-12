<?php
// Script para atualizar os nomes das imagens no banco para os nomes atuais na pasta public/img

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../models/Database.php';

$mapaNomes = [
    'bigburger.jpg' => 'big_burger_new.jpg',
    'chickencrispy.jpg' => 'chicken_crispy_new.jpg',
    'batata.jpg' => 'batata_frita_new.jpg',
    'coca.jpg' => 'coca_cola_new.jpg',
    'sundae.jpg' => 'sundae_chocolate_new.jpg',
];

try {
    $pdo = Database::connect();

    foreach ($mapaNomes as $nomeAntigo => $nomeNovo) {
        $stmt = $pdo->prepare("UPDATE produtos SET imagem = ? WHERE imagem = ?");
        $stmt->execute([$nomeNovo, $nomeAntigo]);
        echo "Atualizado: $nomeAntigo para $nomeNovo\n";
    }

    echo "Atualização concluída.\n";
} catch (PDOException $e) {
    echo "Erro ao atualizar banco: " . $e->getMessage();
}
?>
