<?php require 'header.php'; ?>

<div class="container">
    <h1>Finalizar Pedido</h1>
    
    <div class="checkout-container">
        <div class="resumo-pedido">
            <h2>Resumo do Pedido</h2>
            <div class="itens-resumo">
                <?php
                $total = 0;
                if (!empty($_SESSION['carrinho'])):
                    foreach ($_SESSION['carrinho'] as $index => $produtoId):
                        $produto = Produto::getById($produtoId);
                        $total += $produto['preco'];
                ?>
                    <div class="item-resumo">
                        <img src="<?= BASE_URL ?>/public/img/<?= $produto['imagem'] ?>" alt="<?= $produto['nome'] ?>">
                        <div class="item-detalhes">
                            <h4><?= $produto['nome'] ?></h4>
                            <p>R$ <?= number_format($produto['preco'], 2, ',', '.') ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
                <div class="total-resumo">
                    <h3>Total: R$ <?= number_format($total, 2, ',', '.') ?></h3>
                </div>
                <?php else: ?>
                    <p>Carrinho vazio</p>
                <?php endif; ?>
            </div>
        </div>
        
        <div class="formas-pagamento">
            <h2>Forma de Pagamento</h2>
            
            <form action="<?= BASE_URL ?>/processar-pagamento" method="POST">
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
                        <i class="fas fa-credit-card"></i> Cartão de Crédito/Débito
                    </label>
                    <div class="cartao-info">
                        <input type="text" name="nome_cartao" placeholder="Nome no cartão" required>
                        <input type="text" name="numero_cartao" placeholder="Número do cartão" required>
                        <input type="text" name="validade_cartao" placeholder="MM/AA" required>
                        <input type="text" name="cvv_cartao" placeholder="CVV" required>
                    </div>
                </div>
                
                <button type="submit" class="btn-primary">Confirmar Pagamento</button>
            </form>
        </div>
    </div>
</div>

<?php require 'footer.php'; ?>
