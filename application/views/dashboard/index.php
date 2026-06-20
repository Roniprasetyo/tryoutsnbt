<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= html_escape($title); ?></title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f5f7fb;
            color: #172033;
        }
        .page {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }
        .panel {
            width: 100%;
            max-width: 760px;
            background: #fff;
            border: 1px solid #e4e8f0;
            border-radius: 8px;
            padding: 32px;
            box-shadow: 0 12px 32px rgba(23, 32, 51, .08);
        }
        .badge {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 999px;
            background: #e8f7ee;
            color: #147a3d;
            font-size: 13px;
            font-weight: 700;
        }
        h1 { margin: 18px 0 8px; font-size: 32px; }
        p { line-height: 1.6; color: #516078; }
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 12px;
            margin-top: 24px;
        }
        .item {
            border: 1px solid #e4e8f0;
            border-radius: 8px;
            padding: 16px;
            background: #fbfcff;
        }
        .item strong { display: block; margin-bottom: 6px; }
    </style>
</head>
<body>
    <main class="page">
        <section class="panel">
            <span class="badge">Local setup OK</span>
            <h1>Tryout UTBK-SNBT</h1>
            <p>Aplikasi CI3 sudah mengarah ke <strong>http://localhost:8080/tryoutsnbt/</strong> dan memakai database <strong>db_tryout</strong>.</p>
            <div class="grid">
                <div class="item">
                    <strong>Database</strong>
                    <?= html_escape($db_status); ?>
                </div>
                <div class="item">
                    <strong>Total Tabel</strong>
                    <?= (int) $table_count; ?> tabel
                </div>
                <div class="item">
                    <strong>Next</strong>
                    Login, Admin, Paket, Ujian
                </div>
            </div>
        </section>
    </main>
</body>
</html>
