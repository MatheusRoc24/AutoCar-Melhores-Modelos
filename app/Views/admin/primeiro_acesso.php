<?php ob_start(); ?>

<h1>Primeiro acesso</h1>
<p class="sub">Crie a conta inicial de administrador.</p>

<?php if ($errors = session()->getFlashdata('errors')): ?>
    <ul class="errors">
        <?php foreach ($errors as $validationError): ?>
            <li><?= esc($validationError) ?></li>
        <?php endforeach ?>
    </ul>
<?php endif ?>

<form action="<?= site_url('admin/primeiro-acesso') ?>" method="post">
    <?= csrf_field() ?>

    <div class="field">
        <label for="nome">Nome</label>
        <input
            id="nome"
            name="nome"
            value="<?= esc(old('nome')) ?>"
            required
        >
    </div>

    <div class="field">
        <label for="email">E-mail</label>
        <input
            id="email"
            name="email"
            type="email"
            value="<?= esc(old('email')) ?>"
            required
        >
    </div>

    <div class="field">
        <label for="senha">Senha (mínimo de 8 caracteres)</label>
        <input
            id="senha"
            name="senha"
            type="password"
            minlength="8"
            required
            autocomplete="new-password"
        >
    </div>

    <div class="field">
        <label for="confirmar_senha">Confirmar senha</label>
        <input
            id="confirmar_senha"
            name="confirmar_senha"
            type="password"
            minlength="8"
            required
            autocomplete="new-password"
        >
    </div>

    <button class="btn" type="submit">Criar administrador</button>
</form>

<?php
$content = ob_get_clean();
$public = true;
echo view('admin/layout', compact('title', 'content', 'public'));
?>
