<?php
class Carrinho {
    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (!isset($_SESSION['carrinho'])) {
            $_SESSION['carrinho'] = [];
        }
    }

    public function adicionarItem($produtoId, $quantidade = 1) {
        $produtoId = intval($produtoId);
        $quantidade = max(1, min(10, intval($quantidade)));
        
        if (!isset($_SESSION['carrinho'][$produtoId])) {
            $_SESSION['carrinho'][$produtoId] = 0;
        }
        
        $_SESSION['carrinho'][$produtoId] = min(10, $_SESSION['carrinho'][$produtoId] + $quantidade);
        return true;
    }

    public function removerItem($produtoId) {
        $produtoId = intval($produtoId);
        if (isset($_SESSION['carrinho'][$produtoId])) {
            unset($_SESSION['carrinho'][$produtoId]);
            return true;
        }
        return false;
    }

    public function atualizarQuantidade($produtoId, $quantidade) {
        $produtoId = intval($produtoId);
        $quantidade = max(0, min(10, intval($quantidade)));
        
        if ($quantidade <= 0) {
            return $this->removerItem($produtoId);
        }
        
        if (isset($_SESSION['carrinho'][$produtoId])) {
            $_SESSION['carrinho'][$produtoId] = $quantidade;
            return true;
        }
        return false;
    }

    public function getItens() {
        return $_SESSION['carrinho'] ?? [];
    }

    public function getTotalItens() {
        return array_sum($this->getItens());
    }

    public function limpar() {
        $_SESSION['carrinho'] = [];
    }

    public function getProdutosComDetalhes() {
        $itens = $this->getItens();
        $produtos = [];
        
        foreach ($itens as $produtoId => $quantidade) {
            $produto = Produto::getById($produtoId);
            if ($produto) {
                $produtos[] = [
                    'produto' => $produto,
                    'quantidade' => $quantidade,
                    'subtotal' => $produto['preco'] * $quantidade
                ];
            }
        }
        
        return $produtos;
    }

    public function getTotal() {
        $total = 0;
        foreach ($this->getProdutosComDetalhes() as $item) {
            $total += $item['subtotal'];
        }
        return $total;
    }
}
?>
