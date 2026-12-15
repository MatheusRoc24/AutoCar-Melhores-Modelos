<?php ob_start(); ?>

<h1>Entrar</h1>
<p class="sub">Acesse o painel administrativo.</p>

<?php if ($error = session()->getFlashdata('error')): ?>
    <div class="notice error"><?= esc($error) ?></div>
<?php endif ?>

<?php if ($message = session()->getFlashdata('message')): ?>
    <div class="notice"><?= esc($message) ?></div>
<?php endif ?>

<?php if ($errors = session()->getFlashdata('errors')): ?>
    <ul class="errors">
        <?php foreach ($errors as $validationError): ?>
            <li><?= esc($validationError) ?></li>
        <?php endforeach ?>
    </ul>
<?php endif ?>

<form action="<?= site_url('admin/login') ?>" method="post">
    <?= csrf_field() ?>

    <div class="field">
        <label for="email">E-mail</label>
        <input
            id="email"
            name="email"
            type="email"
            value="<?= esc(old('email')) ?>"
            required
            autocomplete="username"
        >
    </div>

    <div class="field">
        <label for="senha">Senha</label>
        <input
            id="senha"
            name="senha"
            type="password"
            required
            autocomplete="current-password"
        >
    </div>

    <button class="btn" type="submit">Entrar</button>
</form>

<?php if ((new \App\Models\UsuariosModel())->countAllResults() === 0): ?>
    <p class="sub" style="margin: 18px 0 0">
        <a href="<?= site_url('admin/primeiro-acesso') ?>">Criar o primeiro administrador</a>
    </p>
<?php endif ?>

<?php
$content = ob_get_clean();
$public = true;
echo view('admin/layout', compact('title', 'content', 'public'));
?>
