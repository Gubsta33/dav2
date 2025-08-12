<?php
require 'config/config.php';
require 'app/models/Carrinho.php';
require 'app/models/Produto.php';
require 'app/controllers/ProdutoController.php';

// Inicializar carrinho
$carrinho = new Carrinho();

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

$controller = new ProdutoController();

// Função para retornar resposta JSON
function jsonResponse($data) {
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

// Rotas principais
switch ($uri) {
    case '/hamburgueria_digital/':
        $controller->index();
        break;
        
    case '/hamburgueria_digital/menu':
        $controller->index();
        break;
        
    case '/hamburgueria_digital/carrinho':
        require __DIR__ . '/views/carrinho.php';
        break;
        
    case '/hamburgueria_digital/adicionar':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $produtoId = intval($_POST['produto_id'] ?? 0);
            $quantidade = max(1, min(10, intval($_POST['quantidade'] ?? 1)));
            
            if ($produtoId > 0) {
                $carrinho->adicionarItem($produtoId, $quantidade);
                $_SESSION['mensagem'] = 'Produto adicionado ao carrinho!';
            }
            header('Location: /hamburgueria_digital/menu');
            exit;
        }
        break;
        
    case '/hamburgueria_digital/atualizar-quantidade':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $produtoId = intval($_POST['produto_id'] ?? 0);
            $change = intval($_POST['quantidade'] ?? 0);
            $isAjax = isset($_POST['ajax']) && $_POST['ajax'] == '1';
            
            if ($produtoId > 0) {
                $itens = $carrinho->getItens();
                $currentQuantity = $itens[$produtoId] ?? 0;
                $newQuantity = max(0, min(10, $currentQuantity + $change));
                
                if ($newQuantity === 0) {
                    $carrinho->removerItem($produtoId);
                } else {
                    $carrinho->atualizarQuantidade($produtoId, $newQuantity);
                }
                
                if ($isAjax) {
                    $produto = Produto::getById($produtoId);
                    $subtotal = $produto['preco'] * $newQuantity;
                    
                    jsonResponse([
                        'success' => true,
                        'quantidade' => $newQuantity,
                        'subtotal' => number_format($subtotal, 2, ',', '.'),
                        'total' => number_format($carrinho->getTotal(), 2, ',', '.'),
                        'totalItens' => $carrinho->getTotalItens()
                    ]);
                } else {
                    $_SESSION['mensagem'] = 'Quantidade atualizada!';
                    header('Location: /hamburgueria_digital/carrinho');
                    exit;
                }
            }
            
            if ($isAjax) {
                jsonResponse(['success' => false, 'message' => 'Produto inválido']);
            }
        }
        break;
        
    case '/hamburgueria_digital/remover':
        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            $produtoId = intval($_GET['id'] ?? 0);
            if ($produtoId > 0) {
                $carrinho->removerItem($produtoId);
                $_SESSION['mensagem'] = 'Item removido do carrinho!';
            }
            header('Location: /hamburgueria_digital/carrinho');
            exit;
        }
        break;
        
    case '/hamburgueria_digital/limpar-carrinho':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $isAjax = isset($_POST['ajax']) && $_POST['ajax'] == '1';
            
            $carrinho->limpar();
            
            if ($isAjax) {
                jsonResponse(['success' => true]);
            } else {
                $_SESSION['mensagem'] = 'Carrinho limpo com sucesso!';
                header('Location: /hamburgueria_digital/carrinho');
                exit;
            }
        }
        break;
        
    case '/hamburgueria_digital/finalizar':
        require __DIR__ . '/views/checkout.php';
        break;
        
    case '/hamburgueria_digital/processar-pagamento':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $metodo_pagamento = $_POST['metodo_pagamento'] ?? '';
            $total = $carrinho->getTotal();
            
            if ($total > 0) {
                // Processar pagamento (simulação)
                $pedido = [
                    'itens' => $carrinho->getProdutosComDetalhes(),
                    'total' => $total,
                    'metodo_pagamento' => $metodo_pagamento,
                    'data' => date('Y-m-d H:i:s')
                ];
                
                // Salvar pedido (simulação)
                $_SESSION['pedido'] = $pedido;
                $carrinho->limpar();
                
                header('Location: /hamburgueria_digital/confirmacao');
                exit;
            } else {
                $_SESSION['mensagem'] = 'Carrinho vazio!';
                header('Location: /hamburgueria_digital/carrinho');
                exit;
            }
        }
        break;
        
    case '/hamburgueria_digital/confirmacao':
        require __DIR__ . '/views/confirmacao.php';
        break;
        
    default:
        // Verificar se é uma rota dinâmica
        if (preg_match('/^\/hamburgueria_digital\/remover\/(\d+)$/', $uri, $matches)) {
            $produtoId = intval($matches[1]);
            $carrinho->removerItem($produtoId);
            $_SESSION['mensagem'] = 'Item removido do carrinho!';
            header('Location: /hamburgueria_digital/carrinho');
            exit;
        }
        
        http_response_code(404);
        echo "Página não encontrada";
        break;
}
?>
