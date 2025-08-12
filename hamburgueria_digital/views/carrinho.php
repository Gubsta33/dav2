<?php require 'header.php'; ?>

<link rel="stylesheet" href="<?= BASE_URL ?>/public/css/cardapio.css">

<div class="container">
    <h1>Meu Carrinho</h1>
    
    <?php if (isset($_SESSION['mensagem'])): ?>
        <div class="mensagem-sucesso">
            <?= $_SESSION['mensagem'] ?>
        </div>
        <?php unset($_SESSION['mensagem']); ?>
    <?php endif; ?>
    
    <?php if (empty($carrinho->getItens())): ?>
        <div class="carrinho-vazio">
            <i class="fas fa-shopping-cart fa-3x"></i>
            <h2>Seu carrinho está vazio</h2>
            <p>Adicione produtos ao seu carrinho para continuar.</p>
            <a href="<?= BASE_URL ?>/menu" class="btn-primary">Ver Cardápio</a>
        </div>
    <?php else: ?>
        <div class="carrinho-container">
            <div class="carrinho-itens" id="carrinho-itens">
                <?php foreach ($carrinho->getProdutosComDetalhes() as $item): ?>
                    <div class="carrinho-item" data-produto-id="<?= $item['produto']['id'] ?>">
                        <img src="<?= BASE_URL ?>/public/img/<?= $item['produto']['imagem'] ?>" 
                             alt="<?= $item['produto']['nome'] ?>" 
                             style="width: 80px; height: auto;">
                        
                        <div class="item-info">
                            <h3><?= $item['produto']['nome'] ?></h3>
                            <p><?= $item['produto']['descricao'] ?></p>
                            <span>R$ <?= number_format($item['produto']['preco'], 2, ',', '.') ?></span>
                        </div>
                        
                        <div class="item-actions">
                            <div class="quantity-selector">
                                <button type="button" class="quantity-btn minus" 
                                        onclick="updateQuantity(<?= $item['produto']['id'] ?>, -1)">
                                    -
                                </button>
                                <span class="quantity-display" id="qty-<?= $item['produto']['id'] ?>">
                                    <?= $item['quantidade'] ?>
                                </span>
                                <button type="button" class="quantity-btn plus" 
                                        onclick="updateQuantity(<?= $item['produto']['id'] ?>, 1)">
                                    +
                                </button>
                            </div>
                        </div>
                        
                        <div class="item-subtotal" id="subtotal-<?= $item['produto']['id'] ?>">
                            R$ <?= number_format($item['subtotal'], 2, ',', '.') ?>
                        </div>
                        
                        <div class="item-actions">
                            <a href="#" class="btn-remover" 
                               onclick="removeItem(<?= $item['produto']['id'] ?>)">
                                <i class="fas fa-trash"></i> Remover
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <div class="carrinho-resumo">
                <h3>Resumo do Pedido</h3>
                <div class="resumo-item">
                    <span>Total de itens:</span>
                    <span id="total-itens"><?= $carrinho->getTotalItens() ?></span>
                </div>
                <div class="resumo-item">
                    <span>Total:</span>
                    <span class="total-valor" id="total-valor">
                        R$ <?= number_format($carrinho->getTotal(), 2, ',', '.') ?>
                    </span>
                </div>
                
                <button type="button" class="btn-primary" onclick="mostrarCheckout()">
                    Finalizar Pedido
                </button>
                
<button type="button" class="btn-secondary" onclick="clearCart()">
    Limpar Carrinho
</button>
            </div>
        </div>
        
        <!-- Checkout Modal -->
        <div id="checkout-modal" class="modal-checkout" style="display: none;">
            <div class="modal-content">
                <div class="modal-header">
                    <h2>Finalizar Pedido</h2>
                    <button type="button" class="btn-close" onclick="fecharCheckout()">&times;</button>
                </div>
                
                <div class="modal-body">
                    <div class="resumo-pedido">
                        <h3>Resumo do Pedido</h3>
                        <div id="checkout-items">
                            <?php foreach ($carrinho->getProdutosComDetalhes() as $item): ?>
                                <div class="item-resumo" id="checkout-item-<?= $item['produto']['id'] ?>">
                                    <img src="<?= BASE_URL ?>/public/img/<?= $item['produto']['imagem'] ?>" 
                                         alt="<?= $item['produto']['nome'] ?>">
                                    <div class="item-detalhes">
                                        <h4><?= $item['produto']['nome'] ?></h4>
                                        <p>Quantidade: <span class="checkout-qty-<?= $item['produto']['id'] ?>"><?= $item['quantidade'] ?></span></p>
                                        <p>R$ <?= number_format($item['produto']['preco'], 2, ',', '.') ?></p>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        
                        <div class="total-resumo">
                            <h4>Total: R$ <span id="checkout-total"><?= number_format($carrinho->getTotal(), 2, ',', '.') ?></span></h4>
                        </div>
                    </div>
                    
                    <form id="form-checkout" action="<?= BASE_URL ?>/processar-pagamento" method="POST">
                        <div class="form-group">
                            <h3>Forma de Pagamento</h3>
                            
                            <div class="metodo-pagamento">
                                <input type="radio" id="pix" name="metodo_pagamento" value="pix" checked>
                                <label for="pix">
                                    <i class="fas fa-qrcode"></i> PIX
                                </label>
                                <div class="pix-info">
                                    <p>Chave PIX: 12345678900</p>
                                    <p>Após o pagamento, envie o comprovante.</p>
                                </div>
                            </div>
                            
                            <div class="metodo-pagamento">
                                <input type="radio" id="cartao" name="metodo_pagamento" value="cartao">
                                <label for="cartao">
                                    <i class="fas fa-credit-card"></i> Cartão
                                </label>
                                <div class="cartao-info">
                                    <input type="text" name="nome_cartao" placeholder="Nome no cartão" required>
                                    <input type="text" name="numero_cartao" placeholder="Número do cartão" required>
                                    <input type="text" name="validade_cartao" placeholder="MM/AA" required>
                                    <input type="text" name="cvv_cartao" placeholder="CVV" required>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-actions">
                            <button type="submit" class="btn-primary">Confirmar Pagamento</button>
                            <button type="button" class="btn-secondary" onclick="fecharCheckout()">
                                Cancelar
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<style>
.carrinho-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px;
}

.carrinho-itens {
    margin-bottom: 30px;
}

.carrinho-item {
    display: flex;
    align-items: center;
    gap: 20px;
    padding: 20px;
    margin-bottom: 15px;
    background: #fff;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.carrinho-item img {
    border-radius: 8px;
}

.item-info {
    flex: 1;
}

.item-info h3 {
    margin: 0 0 5px 0;
    color: #333;
}

.item-info p {
    margin: 0 0 10px 0;
    color: #666;
    font-size: 14px;
}

.item-actions {
    display: flex;
    flex-direction: column;
    gap: 10px;
    align-items: center;
}

.quantity-selector {
    display: flex;
    align-items: center;
    gap: 10px;
}

.quantity-btn {
    width: 30px;
    height: 30px;
    border: 1px solid #ddd;
    background: #f8f9fa;
    cursor: pointer;
    border-radius: 4px;
    font-size: 16px;
    font-weight: bold;
}

.quantity-btn:hover {
    background: #e9ecef;
}

.quantity-display {
    width: 40px;
    text-align: center;
    font-weight: bold;
    font-size: 16px;
}

.item-subtotal {
    font-weight: bold;
    color: #28a745;
    min-width: 80px;
    text-align: right;
}

.btn-remover {
    color: #dc3545;
    text-decoration: none;
    font-size: 14px;
    cursor: pointer;
}

.carrinho-resumo {
    background: #f8f9fa;
    padding: 20px;
    border-radius: 10px;
    text-align: center;
}

.resumo-item {
    display: flex;
    justify-content: space-between;
    margin-bottom: 10px;
}

.total-valor {
    font-size: 1.5em;
    font-weight: bold;
    color: #28a745;
}

.btn-primary, .btn-secondary {
    padding: 12px 30px;
    margin: 5px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    text-decoration: none;
    display: inline-block;
}

.btn-primary {
    background: #007bff;
    color: white;
}

.btn-secondary {
    background: #6c757d;
    color: white;
}

.modal-checkout {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.8);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 1000;
}

.modal-content {
    background: white;
    padding: 30px;
    border-radius: 10px;
    max-width: 600px;
    width: 90%;
    max-height: 80vh;
    overflow-y: auto;
}

.modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
    padding-bottom: 10px;
    border-bottom: 1px solid #ddd;
}

.btn-close {
    background: none;
    border: none;
    font-size: 24px;
    cursor: pointer;
}

.metodo-pagamento {
    margin: 15px 0;
    padding: 15px;
    border: 1px solid #ddd;
    border-radius: 5px;
}

.pix-info, .cartao-info {
    margin-top: 10px;
    padding: 10px;
    background: #f8f9fa;
    border-radius: 5px;
}

.cartao-info input {
    display: block;
    width: 100%;
    margin: 5px 0;
    padding: 8px;
    border: 1px solid #ddd;
    border-radius: 3px;
}

.loading {
    opacity: 0.6;
    pointer-events: none;
}

@media (max-width: 768px) {
    .carrinho-item {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .item-actions {
        width: 100%;
        flex-direction: row;
        justify-content: space-between;
    }
}
</style>

<script>
// Função para atualizar quantidade via AJAX
function updateQuantity(produtoId, change) {
    const item = document.querySelector(`[data-produto-id="${produtoId}"]`);
    const quantityDisplay = document.getElementById(`qty-${produtoId}`);
    const subtotalDisplay = document.getElementById(`subtotal-${produtoId}`);
    const totalItensDisplay = document.getElementById('total-itens');
    const totalValorDisplay = document.getElementById('total-valor');
    const checkoutTotalDisplay = document.getElementById('checkout-total');
    const checkoutQtyDisplay = document.querySelector(`.checkout-qty-${produtoId}`);
    const checkoutItem = document.getElementById(`checkout-item-${produtoId}`);
    
    // Adicionar classe de loading
    item.classList.add('loading');
    
    fetch('<?= BASE_URL ?>/atualizar-quantidade', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `produto_id=${produtoId}&quantidade=${change}&ajax=1`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Atualizar quantidade na tela
            quantityDisplay.textContent = data.quantidade;
            if (checkoutQtyDisplay) {
                checkoutQtyDisplay.textContent = data.quantidade;
            }
            
            // Atualizar subtotal
            subtotalDisplay.textContent = `R$ ${data.subtotal}`;
            
            // Atualizar totais
            totalItensDisplay.textContent = data.totalItens;
            totalValorDisplay.textContent = `R$ ${data.total}`;
            if (checkoutTotalDisplay) {
                checkoutTotalDisplay.textContent = data.total;
            }
            
            // Se a quantidade for 0, remover o item da tela
            if (data.quantidade === 0) {
                item.remove();
                if (checkoutItem) {
                    checkoutItem.remove();
                }
                
                // Se não houver mais itens, recarregar a página
                if (data.totalItens === 0) {
                    location.reload();
                }
            }
        } else {
            alert(data.message || 'Erro ao atualizar quantidade');
        }
    })
    .catch(error => {
        console.error('Erro:', error);
        alert('Erro ao atualizar quantidade');
    })
    .finally(() => {
        item.classList.remove('loading');
    });
}

// Função para remover item
function removeItem(produtoId) {
    if (confirm('Deseja remover este item do carrinho?')) {
        window.location.href = '<?= BASE_URL ?>/remover?id=' + produtoId;
    }
}

// Função para limpar carrinho
function clearCart() {
    if (confirm('Deseja limpar o carrinho completo?')) {
        fetch('<?= BASE_URL ?>/limpar-carrinho', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            }
        });
    }
}

// Funções do checkout
function mostrarCheckout() {
    document.getElementById('checkout-modal').style.display = 'flex';
    document.body.style.overflow = 'hidden';
}

function fecharCheckout() {
    document.getElementById('checkout-modal').style.display = 'none';
    document.body.style.overflow = 'auto';
}

// Fechar ao clicar fora
document.getElementById('checkout-modal').addEventListener('click', function(e) {
    if (e.target === this) {
        fecharCheckout();
    }
});

// Mostrar/ocultar campos baseado no método de pagamento
document.addEventListener('DOMContentLoaded', function() {
    const pixRadio = document.getElementById('pix');
    const cartaoRadio = document.getElementById('cartao');
    const pixInfo = document.querySelector('.pix-info');
    const cartaoInfo = document.querySelector('.cartao-info');
    
    function togglePaymentFields() {
        if (pixRadio.checked) {
            pixInfo.style.display = 'block';
            cartaoInfo.style.display = 'none';
            cartaoInfo.querySelectorAll('input').forEach(input => input.required = false);
        } else {
            pixInfo.style.display = 'none';
            cartaoInfo.style.display = 'block';
            cartaoInfo.querySelectorAll('input').forEach(input => input.required = true);
        }
    }
    
    pixRadio.addEventListener('change', togglePaymentFields);
    cartaoRadio.addEventListener('change', togglePaymentFields);
    
    togglePaymentFields();
});
</script>

<?php require 'footer.php'; ?>
