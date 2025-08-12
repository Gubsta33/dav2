<?php
require_once 'Database.php';

class Produto {
    public static function getAll() {
        $pdo = Database::connect();
        return $pdo->query("
            SELECT p.*, c.nome AS categoria 
            FROM produtos p JOIN categorias c ON p.categoria_id = c.id
        ")->fetchAll();
    }

    public static function getById($id) {
        $pdo = Database::connect();
        $stmt = $pdo->prepare("SELECT * FROM produtos WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public static function getByCategoria($categoriaId) {
        $pdo = Database::connect();
        $stmt = $pdo->prepare("
            SELECT p.*, c.nome AS categoria 
            FROM produtos p JOIN categorias c ON p.categoria_id = c.id
            WHERE p.categoria_id = ?
        ");
        $stmt->execute([$categoriaId]);
        return $stmt->fetchAll();
    }

    public static function getCategorias() {
        $pdo = Database::connect();
        return $pdo->query("SELECT * FROM categorias")->fetchAll();
    }
}
?>
