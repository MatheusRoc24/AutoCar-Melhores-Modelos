<?php ob_start(); ?>

<h1>Veículos</h1>
<p class="sub">Consulte e mantenha os veículos cadastrados.</p>

<?php if ($message = session()->getFlashdata('message')): ?>
    <div class="notice"><?= esc($message) ?></div>
<?php endif ?>

<?php if ($error = session()->getFlashdata('error')): ?>
    <div class="notice error"><?= esc($error) ?></div>
<?php endif ?>

<p style="margin-bottom: 16px">
    <a class="btn" href="<?= site_url('admin/veiculos/novo') ?>">Cadastrar veículo</a>
</p>

<section class="panel table-wrap">
    <table>
        <thead>
            <tr>
                <th>Marca</th>
                <th>Modelo</th>
                <th>Ano</th>
                <th>Preço</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($veiculos as $veiculo): ?>
                <tr>
                    <td><?= esc($veiculo['marca_nome']) ?></td>
                    <td><?= esc($veiculo['modelo_nome']) ?></td>
                    <td><?= esc($veiculo['ano']) ?></td>
                    <td>
                        R$
                        <?= number_format((float) $veiculo['preco'], 2, ',', '.') ?>
                    </td>
                    <td class="actions">
                        <a
                            class="btn secondary small"
                            href="<?= site_url('admin/veiculos/editar/' . $veiculo['id']) ?>"
                        >Editar</a>

                        <form
                            action="<?= site_url('admin/veiculos/excluir/' . $veiculo['id']) ?>"
                            method="post"
                            onsubmit="return confirm('Excluir este veículo?')"
                        >
                            <?= csrf_field() ?>
                            <button class="btn danger small" type="submit">Excluir</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach ?>

            <?php if (empty($veiculos)): ?>
                <tr>
                    <td colspan="5" class="muted">Nenhum veículo cadastrado.</td>
                </tr>
            <?php endif ?>
        </tbody>
    </table>
</section>

<?php
$content = ob_get_clean();
echo view('admin/layout', compact('title', 'content'));
?>
