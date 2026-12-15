<?php
$imagesByModel = [
    "panamera" => "images/cars/porsche-panamera.jpg",
    "camaro" => "images/cars/chevrolet-camaro.jpg",
    "cr-v" => "images/cars/honda-crv.jpg",
    "crv" => "images/cars/honda-crv.jpg",
]; ?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Encontre seu próximo carro na AutoCar.">
    <title><?= esc($title ?? "AutoCar | Catálogo de veículos") ?></title>
    <style>
        :root {
            color-scheme: dark;
            --ink: #f5f6f7;
            --muted: #a3aab3;
            --accent: #e9b44c;
            --surface: #171a1f;
            --line: #2b3037;
        }

        * { box-sizing: border-box; }
        body {
            margin: 0;
            background: #101215;
            color: var(--ink);
            font: 16px/1.5 Inter, ui-sans-serif, system-ui, -apple-system, "Segoe UI", sans-serif;
        }
        a { color: inherit; text-decoration: none; }
        .wrap { width: min(1160px, calc(100% - 40px)); margin: auto; }
        .topbar {
            height: 76px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid #ffffff18;
        }
        .brand { font-size: 1.35rem; font-weight: 850; letter-spacing: .12em; }
        .brand span, .eyebrow, .tag { color: var(--accent); }
        .nav { display: flex; gap: 28px; align-items: center; color: #c5c9ce; font-size: .92rem; }
        .nav .admin { border: 1px solid #ffffff30; border-radius: 7px; padding: 9px 14px; }
        .hero {
            min-height: 480px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            align-items: center;
            gap: 44px;
            padding: 55px 0;
        }
        .eyebrow { text-transform: uppercase; letter-spacing: .19em; font-size: .76rem; font-weight: 750; }
        .hero h1 { margin: 17px 0; font-size: clamp(2.6rem, 5vw, 4.6rem); line-height: 1.03; letter-spacing: -.045em; }
        .hero p { max-width: 460px; color: var(--muted); font-size: 1.08rem; }
        .cta {
            display: inline-flex;
            margin-top: 20px;
            padding: 13px 20px;
            border-radius: 7px;
            background: var(--accent);
            color: #171717;
            font-weight: 800;
        }
        .hero-image {
            height: 350px;
            border-radius: 14px;
            background: #292d32 url('<?= base_url(
                "images/cars/porsche-panamera.jpg",
            ) ?>') center / cover;
            box-shadow: 0 24px 65px #0008;
        }
        .section-head { display: flex; justify-content: space-between; align-items: end; margin: 5px 0 22px; }
        .section-head h2 { margin: 0; font-size: 1.8rem; }
        .section-head p { margin: 4px 0 0; color: var(--muted); }
        .grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; padding-bottom: 72px; }
        .card { overflow: hidden; border: 1px solid var(--line); border-radius: 11px; background: var(--surface); }
        .car-photo {
            height: 205px;
            display: grid;
            place-items: center;
            background: #24272b center / cover;
            color: var(--muted);
            text-align: center;
            padding: 20px;
        }
        .card-body { padding: 17px; }
        .tag { font-size: .75rem; font-weight: 700; text-transform: uppercase; letter-spacing: .1em; }
        .card h3 { margin: 5px 0 3px; font-size: 1.2rem; }
        .meta { color: var(--muted); font-size: .88rem; }
        .price {
            margin-top: 16px;
            padding-top: 14px;
            border-top: 1px solid var(--line);
            font-size: 1.22rem;
            font-weight: 800;
        }
        .empty {
            grid-column: 1 / -1;
            border: 1px dashed #41464e;
            border-radius: 10px;
            padding: 36px;
            color: var(--muted);
            text-align: center;
        }
        footer { border-top: 1px solid var(--line); padding: 24px 0; color: var(--muted); font-size: .86rem; }

        @media (max-width: 760px) {
            .hero { grid-template-columns: 1fr; padding: 44px 0; }
            .hero-image { height: 260px; grid-row: 1; }
            .grid { grid-template-columns: repeat(2, 1fr); }
            .nav { gap: 12px; }
            .nav a:first-child { display: none; }
        }
        @media (max-width: 520px) {
            .wrap { width: min(calc(100% - 28px), 1160px); }
            .topbar { height: 64px; }
            .grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <header class="wrap topbar">
        <a class="brand" href="<?= site_url("/") ?>">AUTO<span>CAR</span></a>
        <nav class="nav">
            <a href="#catalogo">Veículos</a>
            <a href="#sobre">Sobre</a>
            <a class="admin" href="<?= site_url(
                "admin/login",
            ) ?>">Login do administrador</a>
        </nav>
    </header>

    <main class="wrap">
        <section class="hero">
            <div>
                <div class="eyebrow">Seu próximo capítulo começa aqui</div>
                <h1>Encontre o carro que combina com você.</h1>
                <p>
                    Veículos selecionados, informação clara e atendimento próximo para você escolher com confiança.
                </p>
                <a class="cta" href="#catalogo">Explorar catálogo&nbsp; ↓</a>
            </div>
            <div class="hero-image" role="img" aria-label="Porsche Panamera em uma estrada"></div>
        </section>

        <section id="catalogo">
            <div class="section-head">
                <div>
                    <div class="eyebrow">Seleção AutoCar</div>
                    <h2>Veículos em destaque</h2>
                    <p>Conheça as opções disponíveis no nosso catálogo.</p>
                </div>
            </div>

            <div class="grid">
                <?php if (empty($veiculos)): ?>
                    <div class="empty">
                        Nosso catálogo está sendo atualizado. Volte em breve para conferir os veículos disponíveis.
                    </div>
                <?php else: ?>
                    <?php foreach ($veiculos as $veiculo): ?>
                        <?php
                        $nomeVeiculo = mb_strtolower(
                            $veiculo["marca_nome"] .
                                " " .
                                $veiculo["modelo_nome"],
                        );
                        $imagem = $veiculo["imagem"] ?? null;

                        if (empty($imagem)) {
                            foreach ($imagesByModel as $modelo => $arquivo) {
                                if (str_contains($nomeVeiculo, $modelo)) {
                                    $imagem = $arquivo;
                                    break;
                                }
                            }
                        }
                        ?>
                        <article class="card">
                            <div
                                class="car-photo"
                                <?php if ($imagem): ?>
                                    style="background-image: url('<?= base_url(
                                        esc($imagem, "attr"),
                                    ) ?>')"
                                    role="img"
                                    aria-label="Foto de <?= esc(
                                        $veiculo["marca_nome"] .
                                            " " .
                                            $veiculo["modelo_nome"],
                                    ) ?>"
                                <?php else: ?>
                                    role="img"
                                    aria-label="Foto não cadastrada para <?= esc(
                                        $veiculo["marca_nome"] .
                                            " " .
                                            $veiculo["modelo_nome"],
                                    ) ?>"
                                <?php endif; ?>
                            >
                                <?php if (!$imagem): ?>
                                    <span>Adicione uma foto deste veículo pelo painel</span>
                                <?php endif; ?>
                            </div>
                            <div class="card-body">
                                <div class="tag"><?= esc(
                                    $veiculo["marca_nome"],
                                ) ?></div>
                                <h3><?= esc($veiculo["modelo_nome"]) ?></h3>
                                <div class="meta">Ano <?= esc(
                                    $veiculo["ano"],
                                ) ?></div>
                                <div class="price">R$ <?= number_format(
                                    (float) $veiculo["preco"],
                                    2,
                                    ",",
                                    ".",
                                ) ?></div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </section>

        <section id="sobre" style="padding: 0 0 55px">
            <div class="eyebrow">A escolha certa</div>
            <h2>Transparência em cada detalhe.</h2>
            <p style="max-width: 620px; color: var(--muted)">
                A AutoCar reúne veículos cadastrados pela nossa equipe para facilitar sua busca. Fale com a gente
                para saber mais sobre cada opção.
            </p>
        </section>
    </main>

    <footer><div class="wrap">© <?= date(
        "Y",
    ) ?> AutoCar. Todos os direitos reservados.</div></footer>
</body>
</html>
