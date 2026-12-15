<?php ob_start(); ?>

<h1>Usuários</h1>
<p class="sub">Gerencie as contas autorizadas a acessar o painel.</p>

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
        <h2><?= $editing ? 'Editar usuário' : 'Novo usuário' ?></h2>

        <form action="<?= site_url('admin/usuarios/salvar') ?>" method="post">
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
                    required
                >
            </div>

            <div class="field">
                <label for="email">E-mail</label>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="<?= esc(old('email', $editing['email'] ?? '')) ?>"
                    required
                >
            </div>

            <div class="field">
                <label for="senha">
                    Senha <?= $editing ? '(deixe em branco para manter)' : '' ?>
                </label>
                <input
                    id="senha"
                    type="password"
                    name="senha"
                    minlength="8"
                    autocomplete="new-password"
                    <?= $editing ? '' : 'required' ?>
                >
            </div>

            <button class="btn" type="submit">Salvar</button>
            <?php if ($editing): ?>
                <a class="btn secondary" href="<?= site_url('admin/usuarios') ?>">Cancelar</a>
            <?php endif ?>
        </form>
    </section>

    <section class="panel table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Nome</th>
                    <th>E-mail</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($usuarios as $usuario): ?>
                    <tr>
                        <td>
                            <?= esc($usuario['nome']) ?>
                            <?= (int) $usuario['id'] === (int) session()->get('admin_id') ? '(você)' : '' ?>
                        </td>
                        <td><?= esc($usuario['email']) ?></td>
                        <td class="actions">
                            <a
                                class="btn secondary small"
                                href="<?= site_url('admin/usuarios?edit=' . $usuario['id']) ?>"
                            >Editar</a>

                            <?php if ((int) $usuario['id'] !== (int) session()->get('admin_id')): ?>
                                <form
                                    action="<?= site_url('admin/usuarios/excluir/' . $usuario['id']) ?>"
                                    method="post"
                                    onsubmit="return confirm('Excluir este usuário?')"
                                >
                                    <?= csrf_field() ?>
                                    <button class="btn danger small" type="submit">Excluir</button>
                                </form>
                            <?php endif ?>
                        </td>
                    </tr>
                <?php endforeach ?>
            </tbody>
        </table>
    </section>
</div>

<?php
$content = ob_get_clean();
echo view('admin/layout', compact('title', 'content'));
?>
