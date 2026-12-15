<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Veículos - AutoCar</title>
</head>
<body>
    <main>
        <h1>Veículos</h1>

        <?php if (empty($veiculos)): ?>
            <p>Nenhum veículo cadastrado.</p>
        <?php else: ?>
            <ul>
                <?php foreach ($veiculos as $veiculo): ?>
                    <li>
                        Veículo #<?= esc($veiculo["id"]) ?> —
                        Modelo: <?= esc($veiculo["modelo_id"]) ?> —
                        Ano: <?= esc($veiculo["ano"]) ?> —
                        Preço: R$ <?= esc($veiculo["preco"]) ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </main>
</body>
</html>
