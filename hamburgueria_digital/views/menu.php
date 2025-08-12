<?php require 'header.php'; ?>
<div class="container">
    <h1>Cardápio</h1>
    <div class="produtos">
        <?php foreach ($produtos as $produto): ?>
            <div class="produto-card">
<img src="<?= BASE_URL ?>/hamburgueria_digital/public/img/<?= htmlspecialchars($produto['imagem']) ?>" alt="<?= $produto['nome'] ?>" onerror="this.style.display='none'">
                <h3><?= $produto['nome'] ?></h3>
                <p><?= $produto['descricao'] ?></p>
                <span>R$ <?= number_format($produto['preco'], 2, ',', '.') ?></span>
                <form action="<?= BASE_URL ?>/adicionar" method="POST">
                    <input type="hidden" name="produto_id" value="<?= $produto['id'] ?>">
                    <button type="submit">Adicionar</button>
                </form>
            </div>
        <?php endforeach; ?>
    </div>
</div>
<?php require 'footer.php'; ?>
