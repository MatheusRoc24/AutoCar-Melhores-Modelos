<?php ob_start(); ?>

<h1><?= esc($acao) ?> veículo</h1>
<p class="sub">Informe os dados do veículo.</p>

<?php if ($errors = session()->getFlashdata("errors")): ?>
    <ul class="errors">
        <?php foreach ($errors as $error): ?>
            <li><?= esc($error) ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<section class="panel" style="max-width: 680px">
    <form
        action="<?= site_url("admin/veiculos/salvar") ?>"
        method="post"
        enctype="multipart/form-data"
    >
        <?= csrf_field() ?>

        <?php if ($veiculo): ?>
            <input type="hidden" name="id" value="<?= esc($veiculo["id"]) ?>">
        <?php endif; ?>

        <div class="field">
            <label for="modelo_id">Marca e modelo</label>
            <select id="modelo_id" name="modelo_id" required>
                <option value="">Selecione</option>
                <?php foreach ($modelos as $modelo): ?>
                    <option
                        value="<?= esc($modelo["id"]) ?>"
                        <?= (string) old(
                            "modelo_id",
                            $veiculo["modelo_id"] ?? "",
                        ) === (string) $modelo["id"]
                            ? "selected"
                            : "" ?>
                    >
                        <?= esc(
                            $modelo["marca_nome"] . " — " . $modelo["nome"],
                        ) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <?php if (empty($modelos)): ?>
                <small class="muted">Cadastre primeiro uma marca e um modelo.</small>
            <?php endif; ?>
        </div>

        <div class="field">
            <label for="ano">Ano</label>
            <input
                id="ano"
                name="ano"
                type="number"
                min="1901"
                max="<?= date("Y") + 1 ?>"
                value="<?= esc(old("ano", $veiculo["ano"] ?? "")) ?>"
                required
            >
        </div>

        <div class="field">
            <label for="preco">Preço (R$)</label>
            <input
                id="preco"
                name="preco"
                type="number"
                min="0.01"
                step="0.01"
                value="<?= esc(old("preco", $veiculo["preco"] ?? "")) ?>"
                required
            >
        </div>

        <div class="field">
            <label for="imagem">Foto do veículo</label>
            <input
                id="imagem"
                name="imagem"
                type="file"
                accept="image/jpeg,image/png,image/webp"
            >
            <small class="muted">
                JPG, PNG ou WebP até 5 MB. A imagem será redimensionada e otimizada.
            </small>

            <?php if (!empty($veiculo["imagem"])): ?>
                <p>
                    <img
                        src="<?= base_url(esc($veiculo["imagem"])) ?>"
                        alt="Foto atual do veículo"
                        style="max-width: 220px; border-radius: 10px; margin-top: 8px"
                    >
                </p>
            <?php endif; ?>
        </div>

        <button class="btn" type="submit">Salvar</button>
        <a class="btn secondary" href="<?= site_url(
            "admin/veiculos",
        ) ?>">Cancelar</a>
    </form>
</section>

<?php
$content = ob_get_clean();
echo view("admin/layout", compact("title", "content"));

?>
