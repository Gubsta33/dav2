<?php require 'header.php'; ?>

<link rel="stylesheet" href="<?= BASE_URL ?>/public/css/cardapio.css">

<!-- Hero Section -->
<section class="hero-section">
    <div class="hero-overlay"></div>
    <div class="container">
        <div class="hero-content">
            <h1 class="hero-title">Hamburgueria Digital</h1>
            <p class="hero-subtitle">Experiência gastronômica premium com os melhores hambúrgueres artesanais</p>
            <a href="/menu" class="cta-button">
                <span>Ver Cardápio</span>
                <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </div>
</section>

<!-- Cardápio -->
<section class="menu-section">
    <div class="container">
        <div class="menu-grid">
            <?php
            require_once __DIR__ . '/../app/models/Produto.php';
            $produtos = Produto::getAll();
            foreach ($produtos as $produto):
                $imagem = !empty($produto['imagem']) ? $produto['imagem'] : null;
                if (!$imagem) {
                    $placeholders = [
                        1 => 'placeholder_lanche.jpg',
                        2 => 'placeholder_acompanhamento.jpg',
                        3 => 'placeholder_bebida.jpg',
                        4 => 'placeholder_sobremesa.jpg',
                    ];
                    $categoria_id = $produto['categoria_id'] ?? 1;
                    $imagem = $placeholders[$categoria_id] ?? 'placeholder_default.jpg';
                }
            ?>
            <div class="menu-item">
                <div class="menu-item-image">
                    <img src="<?= BASE_URL ?>/public/img/<?= $imagem ?>" 
                         alt="<?= $produto['nome'] ?>" 
                         loading="lazy">
                </div>
                <div class="menu-item-content">
                    <h3 class="menu-item-title"><?= $produto['nome'] ?></h3>
                    <span class="menu-item-price">R$ <?= number_format($produto['preco'], 2, ',', '.') ?></span>
                    <form action="<?= BASE_URL ?>/adicionar" method="POST" class="add-to-cart-form">
                        <input type="hidden" name="produto_id" value="<?= $produto['id'] ?>">
                        <button type="submit" class="add-to-cart-btn">
                            Adicionar
                        </button>
                    </form>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Navegação Inferior -->
<nav class="bottom-nav">
    <a href="/home" class="active">
        <i class="fas fa-home"></i>
        Home
    </a>
    <a href="/cupons">
        <i class="fas fa-tag"></i>
        Cupons
    </a>
    <a href="/meum">
        <i class="fas fa-user-circle"></i>
        MeuM
    </a>
    <a href="/minha-conta">
        <i class="fas fa-user"></i>
        Minha conta
    </a>
</nav>

<script>
document.querySelectorAll('.quantity-selector').forEach(function(selector) {
    const minusBtn = selector.querySelector('.minus');
    const plusBtn = selector.querySelector('.plus');
    const input = selector.querySelector('input[name="quantidade"]');

    minusBtn.addEventListener('click', function() {
        let currentValue = parseInt(input.value);
        if (currentValue > 1) {
            input.value = currentValue - 1;
        }
    });

    plusBtn.addEventListener('click', function() {
        let currentValue = parseInt(input.value);
        if (currentValue < 10) {
            input.value = currentValue + 1;
        }
    });
});
</script>

<!-- Hero Section -->
<section class="hero-section">
    <div class="hero-overlay"></div>
    <div class="container">
        <div class="hero-content">
            <h1 class="hero-title">Hamburgueria Digital</h1>
            <p class="hero-subtitle">Experiência gastronômica premium com os melhores hambúrgueres artesanais</p>
            <a href="/menu" class="cta-button">
                <span>Ver Cardápio</span>
                <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </div>
</section>

<!-- Destaques Premium -->
<section class="features-section">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Por que somos diferentes</h2>
            <p class="section-subtitle">Qualidade premium em cada detalhe</p>
        </div>
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-award"></i>
                </div>
                <h3>Ingredientes Premium</h3>
                <p>Selecionados cuidadosamente para garantir sabor e qualidade excepcionais</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-fire"></i>
                </div>
                <h3>Preparo Artesanal</h3>
                <p>Cada hambúrguer é preparado com técnica e paixão pela gastronomia</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-shipping-fast"></i>
                </div>
                <h3>Entrega Express</h3>
                <p>Receba seu pedido em até 30 minutos, sempre quente e perfeito</p>
            </div>
        </div>
    </div>
</section>

<!-- Categorias Elegantes -->
<section class="categories-section">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Nossas Categorias</h2>
            <p class="section-subtitle">Explore nosso cardápio completo</p>
        </div>
        <div class="categories-grid">
            <a href="/menu?categoria=1" class="category-card">
                <div class="category-icon">
                    <i class="fas fa-hamburger"></i>
                </div>
                <h3>Lanches Premium</h3>
                <p>Hambúrgueres artesanais irresistíveis</p>
            </a>
            <a href="/menu?categoria=2" class="category-card">
                <div class="category-icon">
                    <i class="fas fa-french-fries"></i>
                </div>
                <h3>Acompanhamentos</h3>
                <p>Complementos perfeitos para seu lanche</p>
            </a>
            <a href="/menu?categoria=3" class="category-card">
                <div class="category-icon">
                    <i class="fas fa-cocktail"></i>
                </div>
                <h3>Bebidas</h3>
                <p>Refrescos e drinks especiais</p>
            </a>
            <a href="/menu?categoria=4" class="category-card">
                <div class="category-icon">
                    <i class="fas fa-ice-cream"></i>
                </div>
                <h3>Sobremesas</h3>
                <p>Finalize sua refeição com doçura</p>
            </a>
        </div>
    </div>
</section>

<!-- Cardápio Premium -->
<section class="menu-section">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Nosso Cardápio</h2>
            <p class="section-subtitle">Cada item é uma obra-prima</p>
        </div>
        <div class="menu-grid">
            <?php
            require_once __DIR__ . '/../app/models/Produto.php';
            $produtos = Produto::getAll();
            foreach ($produtos as $produto):
                $imagem = !empty($produto['imagem']) ? $produto['imagem'] : null;
                if (!$imagem) {
                    $placeholders = [
                        1 => 'placeholder_lanche.jpg',
                        2 => 'placeholder_acompanhamento.jpg',
                        3 => 'placeholder_bebida.jpg',
                        4 => 'placeholder_sobremesa.jpg',
                    ];
                    $categoria_id = $produto['categoria_id'] ?? 1;
                    $imagem = $placeholders[$categoria_id] ?? 'placeholder_default.jpg';
                }
            ?>
            <div class="menu-item">
                <div class="menu-item-image">
                    <img src="<?= BASE_URL ?>/public/img/<?= $imagem ?>" 
                         alt="<?= $produto['nome'] ?>" 
                         loading="lazy">
                    <div class="menu-item-overlay">
                        <span class="menu-item-badge">Premium</span>
                    </div>
                </div>
                <div class="menu-item-content">
                    <h3 class="menu-item-title"><?= $produto['nome'] ?></h3>
                    <p class="menu-item-description"><?= $produto['descricao'] ?></p>
                    <div class="menu-item-footer">
                        <span class="menu-item-price">R$ <?= number_format($produto['preco'], 2, ',', '.') ?></span>
                        <form action="<?= BASE_URL ?>/adicionar" method="POST" class="add-to-cart-form">
                            <input type="hidden" name="produto_id" value="<?= $produto['id'] ?>">
                            <div class="quantity-selector">
                                <button type="button" class="quantity-btn minus">-</button>
                                <input type="number" name="quantidade" value="1" min="1" max="10" readonly>
                                <button type="button" class="quantity-btn plus">+</button>
                            </div>
                            <button type="submit" class="add-to-cart-btn">
                                <i class="fas fa-plus"></i>
                                Adicionar
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Call to Action Final -->
<section class="cta-section">
    <div class="container">
        <div class="cta-content">
            <h2>Pronto para saborear?</h2>
            <p>Faça seu pedido agora e experimente a diferença</p>
            <a href="/menu" class="cta-button-large">
                <span>Fazer Pedido</span>
                <i class="fas fa-shopping-cart"></i>
            </a>
        </div>
    </div>
</section>

<script>
document.querySelectorAll('.quantity-selector').forEach(function(selector) {
    const minusBtn = selector.querySelector('.minus');
    const plusBtn = selector.querySelector('.plus');
    const input = selector.querySelector('input[name="quantidade"]');

    minusBtn.addEventListener('click', function() {
        let currentValue = parseInt(input.value);
        if (currentValue > 1) {
            input.value = currentValue - 1;
        }
    });

    plusBtn.addEventListener('click', function() {
        let currentValue = parseInt(input.value);
        if (currentValue < 10) {
            input.value = currentValue + 1;
        }
    });
});
</script>
<style>
/* Responsividade para mobile */
@media (max-width: 768px) {
    .hero-title {
        font-size: 2rem;
    }
    .hero-subtitle {
        font-size: 1rem;
    }
    .features-grid, .categories-grid, .menu-grid {
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
    }
    .menu-item {
        flex-direction: column;
    }
    .menu-item-image img {
        height: auto;
        width: 100%;
    }
    .menu-item-content {
        padding: 1rem 0;
    }
    .quantity-selector {
        margin-bottom: 1rem;
    }
    .cta-button, .add-to-cart-btn, .cta-button-large {
        width: 100%;
        text-align: center;
    }
}
</style>

<script>
document.querySelectorAll('.quantity-selector').forEach(function(selector) {
    const minusBtn = selector.querySelector('.minus');
    const plusBtn = selector.querySelector('.plus');
    const input = selector.querySelector('input[name="quantidade"]');

    minusBtn.addEventListener('click', function() {
        let currentValue = parseInt(input.value);
        if (currentValue > 1) {
            input.value = currentValue - 1;
        }
    });

    plusBtn.addEventListener('click', function() {
        let currentValue = parseInt(input.value);
        if (currentValue < 10) {
            input.value = currentValue + 1;
        }
    });
});
</script>
