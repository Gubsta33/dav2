<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hamburgueria Digital</title>
    <?php require_once __DIR__ . '/../config/config.php'; ?>
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <header>
        <nav class="navbar">
            <div class="container">
                <div class="logo">
                    <h1>🍔 Hamburgueria Digital</h1>
                </div>
                <ul class="nav-menu">
                    <li><a href="<?= BASE_URL ?>/">Home</a></li>
                    <li><a href="<?= BASE_URL ?>/menu">Cardápio</a></li>
                    <li><a href="<?= BASE_URL ?>/carrinho" class="carrinho-link">
                        <i class="fas fa-shopping-cart"></i>
                        <span class="carrinho-contador">
                            <?= isset($_SESSION['carrinho']) ? count($_SESSION['carrinho']) : 0 ?>
                        </span>
                    </a></li>
                </ul>
            </div>
        </nav>
    </header>
</body>
</html>
