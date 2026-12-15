<?php ob_start(); ?>

<h1>Marcas</h1>
<p class="sub">Cadastre e mantenha as marcas disponíveis.</p>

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
        <h2><?= $editing ? 'Editar marca' : 'Nova marca' ?></h2>

        <form action="<?= site_url('admin/marcas/salvar') ?>" method="post">
            <?= csrf_field() ?>

            <?php if ($editing): ?>
                <input type="hidden" name="id" value="<?= esc($editing['id']) ?>">
            <?php endif ?>

            <div class="field">
                <label for="nome">Nome</label>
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
                <a class="btn secondary" href="<?= site_url('admin/marcas') ?>">Cancelar</a>
            <?php endif ?>
        </form>
    </section>

    <section class="panel table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Marca</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($marcas as $marca): ?>
                    <tr>
                        <td><?= esc($marca['nome']) ?></td>
                        <td class="actions">
                            <a
                                class="btn secondary small"
                                href="<?= site_url('admin/marcas?edit=' . $marca['id']) ?>"
                            >Editar</a>
                            <form
                                action="<?= site_url('admin/marcas/excluir/' . $marca['id']) ?>"
                                method="post"
                                onsubmit="return confirm('Excluir esta marca?')"
                            >
                                <?= csrf_field() ?>
                                <button class="btn danger small" type="submit">Excluir</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach ?>

                <?php if (empty($marcas)): ?>
                    <tr>
                        <td colspan="2" class="muted">Nenhuma marca cadastrada.</td>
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
