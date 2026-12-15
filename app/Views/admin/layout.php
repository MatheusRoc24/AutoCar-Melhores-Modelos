<?php
$title = $title ?? 'Painel';
$content = $content ?? '';
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title) ?> · AutoCar</title>
    <style>
        :root {
            --navy: #10243e;
            --blue: #2563eb;
            --bg: #f2f5f9;
            --text: #1e293b;
            --muted: #64748b;
            --line: #e2e8f0;
            --white: #fff;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--bg);
            color: var(--text);
            font: 15px/1.5 system-ui, -apple-system, "Segoe UI", sans-serif;
        }

        .shell {
            min-height: 100vh;
            display: grid;
            grid-template-columns: 245px 1fr;
        }

        .side {
            display: flex;
            flex-direction: column;
            padding: 25px 16px;
            background: var(--navy);
            color: #dbeafe;
        }

        .brand {
            padding: 0 12px 28px;
            color: #fff;
            font-size: 20px;
            font-weight: 750;
        }

        .brand small {
            display: block;
            color: #94a3b8;
            font-size: 12px;
            font-weight: 400;
        }

        .nav a {
            display: block;
            margin: 3px 0;
            padding: 11px 13px;
            border-radius: 9px;
            color: #cbd5e1;
            text-decoration: none;
        }

        .nav a:hover,
        .nav a.active {
            background: #203a5a;
            color: #fff;
        }

        .sidefoot {
            margin-top: auto;
            padding: 15px 12px;
            color: #94a3b8;
            font-size: 13px;
        }

        .sidefoot form {
            margin-top: 12px;
        }

        .main {
            min-width: 0;
        }

        .top {
            height: 70px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 32px;
            border-bottom: 1px solid var(--line);
            background: #fff;
        }

        .top strong {
            font-size: 17px;
        }

        .top span {
            color: var(--muted);
            font-size: 14px;
        }

        .content {
            max-width: 1380px;
            margin: auto;
            padding: 30px;
        }

        h1 {
            margin: 0 0 6px;
            font-size: 26px;
        }

        h2 {
            margin: 0 0 16px;
            font-size: 18px;
        }

        .sub {
            margin: 0 0 24px;
            color: var(--muted);
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
            margin: 22px 0;
        }

        .card,
        .panel {
            padding: 21px;
            border: 1px solid var(--line);
            border-radius: 13px;
            background: #fff;
            box-shadow: 0 2px 5px #0f172a08;
        }

        .metric {
            margin-top: 8px;
            color: var(--blue);
            font-size: 32px;
            font-weight: 750;
        }

        .muted {
            color: var(--muted);
        }

        .quick {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 9px 14px;
            border: 0;
            border-radius: 8px;
            background: var(--blue);
            color: #fff;
            font: inherit;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
        }

        .btn:hover {
            background: #1d4ed8;
        }

        .btn.secondary {
            background: #eaf0f8;
            color: #1e3a5f;
        }

        .btn.danger {
            background: #fee2e2;
            color: #991b1b;
        }

        .btn.small {
            padding: 6px 10px;
            font-size: 13px;
        }

        .grid {
            display: grid;
            grid-template-columns: minmax(260px, 340px) minmax(0, 1fr);
            align-items: start;
            gap: 18px;
        }

        .field {
            margin-bottom: 14px;
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-size: 13px;
            font-weight: 600;
        }

        input,
        select {
            width: 100%;
            padding: 10px 11px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            background: #fff;
            font: inherit;
        }

        input:focus,
        select:focus {
            outline: 3px solid #bfdbfe;
            border-color: var(--blue);
        }

        .table-wrap {
            overflow: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 12px 10px;
            border-bottom: 1px solid var(--line);
            text-align: left;
            vertical-align: middle;
        }

        th {
            color: var(--muted);
            font-size: 12px;
            letter-spacing: .04em;
            text-transform: uppercase;
        }

        td form {
            display: inline;
        }

        .actions {
            white-space: nowrap;
        }

        .notice {
            margin-bottom: 16px;
            padding: 12px 15px;
            border-radius: 9px;
            background: #dcfce7;
            color: #166534;
        }

        .notice.error {
            background: #fee2e2;
            color: #991b1b;
        }

        .errors {
            margin: 0 0 14px;
            padding-left: 20px;
            color: #b91c1c;
        }

        .login {
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 20px;
        }

        .login .panel {
            width: min(100%, 430px);
        }

        .login h1 {
            margin-bottom: 4px;
        }

        .login .brand {
            padding: 0 0 22px;
            color: var(--navy);
        }

        .login .brand small {
            color: var(--muted);
        }

        @media (max-width: 850px) {
            .shell {
                grid-template-columns: 1fr;
            }

            .side {
                padding: 12px 14px;
            }

            .brand {
                padding: 6px 8px 12px;
            }

            .nav {
                display: flex;
                gap: 4px;
                overflow: auto;
            }

            .nav a {
                white-space: nowrap;
            }

            .sidefoot {
                display: none;
            }

            .top {
                padding: 0 18px;
            }

            .content {
                padding: 22px 16px;
            }

            .grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 520px) {
            .cards {
                grid-template-columns: 1fr;
            }

            .top span {
                display: none;
            }

            .content {
                padding: 18px 12px;
            }
        }
    </style>
</head>
<body>
    <?php if (! empty($public)): ?>
        <div class="login">
            <section class="panel">
                <div class="brand">
                    AutoCar
                    <small>Melhores Modelos · Administração</small>
                </div>
                <?= $content ?>
            </section>
        </div>
    <?php else: ?>
        <div class="shell">
            <aside class="side">
                <div class="brand">
                    AutoCar
                    <small>Melhores Modelos</small>
                </div>

                <nav class="nav">
                    <a href="<?= site_url('admin/dashboard') ?>">Visão geral</a>
                    <a href="<?= site_url('admin/veiculos') ?>">Veículos</a>
                    <a href="<?= site_url('admin/marcas') ?>">Marcas</a>
                    <a href="<?= site_url('admin/modelos') ?>">Modelos</a>
                    <a href="<?= site_url('admin/usuarios') ?>">Usuários</a>
                </nav>

                <div class="sidefoot">
                    Conectado como<br>
                    <strong><?= esc(session()->get('admin_nome')) ?></strong>
                    <form action="<?= site_url('admin/sair') ?>" method="post">
                        <?= csrf_field() ?>
                        <button class="btn secondary small" type="submit">Sair</button>
                    </form>
                </div>
            </aside>

            <div class="main">
                <header class="top">
                    <strong><?= esc($title) ?></strong>
                    <span>AutoCar · Painel administrativo</span>
                </header>
                <main class="content"><?= $content ?></main>
            </div>
        </div>
    <?php endif ?>
</body>
</html>
