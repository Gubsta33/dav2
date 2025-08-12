<?php
/**
 * Controller para gerenciamento de produtos
 */
class ProdutoController
{
    private $produtoModel;

    public function __construct()
    {
        require_once __DIR__ . '/../models/Produto.php';
        $this->produtoModel = new Produto();
    }

    /**
     * Exibe todos os produtos
     */
    public function index()
    {
        try {
            $produtos = $this->produtoModel->getAll();
            require __DIR__ . '/../../views/menu.php';
        } catch (PDOException $e) {
            error_log('Erro no ProdutoController: ' . $e->getMessage());
            require __DIR__ . '/../../views/erro.php';
        }
    }

    /**
     * Filtra produtos por categoria
     */
    public function filtrar($categoriaId)
    {
        try {
            $produtos = $this->produtoModel->getByCategoria($categoriaId);
            require __DIR__ . '/../../views/menu.php';
        } catch (Exception $e) {
            error_log('Erro ao filtrar: ' . $e->getMessage());
            require __DIR__ . '/../../views/erro.php';
        }
    }
}
