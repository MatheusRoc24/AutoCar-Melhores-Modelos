<?php ob_start(); ?>

<h1>Visão geral</h1>
<p class="sub">Resumo do catálogo e atalhos para administrar o AutoCar.</p>

<section class="cards">
    <div class="card">
        <span class="muted">Veículos cadastrados</span>
        <div class="metric"><?= esc($totalVeiculos) ?></div>
    </div>

    <div class="card">
        <span class="muted">Marcas</span>
        <div class="metric"><?= esc($totalMarcas) ?></div>
    </div>

    <div class="card">
        <span class="muted">Modelos</span>
        <div class="metric"><?= esc($totalModelos) ?></div>
    </div>
</section>

<section class="panel">
    <h2>Acesso rápido</h2>
    <div class="quick">
        <a class="btn" href="<?= site_url('admin/veiculos/novo') ?>">Cadastrar veículo</a>
        <a class="btn secondary" href="<?= site_url('admin/marcas') ?>">Gerenciar marcas</a>
        <a class="btn secondary" href="<?= site_url('admin/modelos') ?>">Gerenciar modelos</a>
        <a class="btn secondary" href="<?= site_url('admin/usuarios') ?>">Gerenciar usuários</a>
    </div>
</section>

<?php
$content = ob_get_clean();
echo view('admin/layout', compact('title', 'content'));
?>
