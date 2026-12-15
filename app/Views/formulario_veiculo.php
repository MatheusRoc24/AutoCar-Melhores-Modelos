
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastrar veículo - AutoCar</title>
</head>
<body>

    <h1>Cadastrar veículo</h1>

    <form action="<?= base_url("veiculos/salvar") ?>" method="post">

        <label>Modelo ID:</label>
        <input type="number" name="modelo_id" required>

        <label>Ano:</label>
        <input type="number" name="ano" required>

        <label>Preço:</label>
        <input type="number" name="preco" step="0.01" required>

        <button type="submit">Salvar</button>

    </form>

</body>
</html>

