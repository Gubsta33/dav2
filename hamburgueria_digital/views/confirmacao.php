<?php require 'header.php'; ?>

<div class="container">
    <h1>Pedido Confirmado!</h1>
    
    <div class="confirmacao-container">
        <div class="sucesso-icon">
            <i class="fas fa-check-circle fa-5x" style="color: #28a745;"></i>
        </div>
        
        <h2>Obrigado pelo seu pedido!</h2>
        <p>Seu pedido foi recebido e está sendo processado.</p>
        
        <?php if (isset($_SESSION['pedido'])): ?>
            <div class="detalhes-pedido">
                <h3>Detalhes do Pedido</h3>
                <p><strong>Número do Pedido:</strong> #<?= rand(1000, 9999) ?></p>
                <p><strong>Data:</strong> <?= date('d/m/Y H:i') ?></p>
                <p><strong>Forma de Pagamento:</strong> 
                    <?= $_SESSION['pedido']['metodo_pagamento'] == 'pix' ? 'PIX' : 'Cartão de Crédito/Débito' ?>
                </p>
                <p><strong>Total:</strong> R$ <?= number_format($_SESSION['pedido']['total'], 2, ',', '.') ?></p>
                
                <div class="itens-confirmacao">
                    <h4>Itens do Pedido:</h4>
                    <?php
                    foreach ($_SESSION['pedido']['itens'] as $produtoId) {
                        $produto = Produto::getById($produtoId);
                        echo "<p>• {$produto['nome']} - R$ " . number_format($produto['preco'], 2, ',', '.') . "</p>";
                    }
                    ?>
                </div>
            </div>
            
            <?php if ($_SESSION['pedido']['metodo_pagamento'] == 'pix'): ?>
                <div class="pix-instrucoes">
                    <h3>Instruções para Pagamento via PIX</h3>
                    <p>Chave PIX: <strong>12345678900</strong></p>
                    <p>Valor: <strong>R$ <?= number_format($_SESSION['pedido']['total'], 2, ',', '.') ?></strong></p>
                    <p>Após o pagamento, envie o comprovante para nosso WhatsApp.</p>
                </div>
            <?php endif; ?>
            
            <div class="acoes-confirmacao">
                <a href="<?= BASE_URL ?>/" class="btn-primary">Voltar ao Início</a>
                <a href="<?= BASE_URL ?>/menu" class="btn-secondary">Fazer Novo Pedido</a>
            </div>
        <?php else: ?>
            <p>Nenhum pedido encontrado.</p>
            <a href="<?= BASE_URL ?>/" class="btn-primary">Voltar ao Início</a>
        <?php endif; ?>
    </div>
</div>

<?php require 'footer.php'; ?>
