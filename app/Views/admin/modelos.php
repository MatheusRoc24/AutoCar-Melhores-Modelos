<?php ob_start(); ?>

<h1>Modelos</h1>
<p class="sub">Associe cada modelo à sua marca.</p>

<?php if ($message = session()->getFlashdata('message')): ?>
    <div class="notice"><?= esc($message) ?></div>
<?php endif ?>

<?php if ($error = session()->getFlashdata('error')): ?>
    <div class="notice error"><?= esc($error) ?></div>
<?php endif ?>

<?php if ($errors = session()->getFlashdata('errors')): ?>
    <ul class="errors">
        <?php foreach ($errors as $validationError): ?>
            <li><?= esc($validationError) ?></li>
        <?php endforeach ?>
    </ul>
<?php endif ?>

<div class="grid">
    <section class="panel">
        <h2><?= $editing ? 'Editar modelo' : 'Novo modelo' ?></h2>

        <form action="<?= site_url('admin/modelos/salvar') ?>" method="post">
            <?= csrf_field() ?>

            <?php if ($editing): ?>
                <input type="hidden" name="id" value="<?= esc($editing['id']) ?>">
            <?php endif ?>

            <div class="field">
                <label for="marca_id">Marca</label>
                <select id="marca_id" name="marca_id" required>
                    <option value="">Selecione</option>
                    <?php foreach ($marcas as $marca): ?>
                        <option
                            value="<?= esc($marca['id']) ?>"
                            <?= (string) old('marca_id', $editing['marca_id'] ?? '') === (string) $marca['id'] ? 'selected' : '' ?>
                        >
                            <?= esc($marca['nome']) ?>
                        </option>
                    <?php endforeach ?>
                </select>
            </div>

            <div class="field">
                <label for="nome">Nome do modelo</label>
                <input
                    id="nome"
                    name="nome"
                    value="<?= esc(old('nome', $editing['nome'] ?? '')) ?>"
                    maxlength="120"
                    required
                >
            </div>

            <button class="btn" type="submit">Salvar</button>
            <?php if ($editing): ?>
                <a class="btn secondary" href="<?= site_url('admin/modelos') ?>">Cancelar</a>
            <?php endif ?>
        </form>
    </section>

    <section class="panel table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Modelo</th>
                    <th>Marca</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($modelos as $modelo): ?>
                    <tr>
                        <td><?= esc($modelo['nome']) ?></td>
                        <td><?= esc($modelo['marca_nome']) ?></td>
                        <td class="actions">
                            <a
                                class="btn secondary small"
                                href="<?= site_url('admin/modelos?edit=' . $modelo['id']) ?>"
                            >Editar</a>
                            <form
                                action="<?= site_url('admin/modelos/excluir/' . $modelo['id']) ?>"
                                method="post"
                                onsubmit="return confirm('Excluir este modelo?')"
                            >
                                <?= csrf_field() ?>
                                <button class="btn danger small" type="submit">Excluir</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach ?>

                <?php if (empty($modelos)): ?>
                    <tr>
                        <td colspan="3" class="muted">Nenhum modelo cadastrado.</td>
                    </tr>
                <?php endif ?>
            </tbody>
        </table>
    </section>
</div>

<?php
$content = ob_get_clean();
echo view('admin/layout', compact('title', 'content'));
?>
