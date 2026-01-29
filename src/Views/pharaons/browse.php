<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Faraonowie — przeglądanie</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="/assets/style.css">
</head>
<body>
<div class="container panel">
    <h1>Faraonowie — przeglądanie</h1>
    <p class="header-links">
        <a href="/">← Strona główna</a>
        | <a href="/?page=admin">Panel administracyjny</a>
        | <a href="/?page=faraonowie">Widok administracyjny listy</a>
        | <a href="/?page=faraonowie&action=logs">Logi modyfikacji</a>
    </p>

    <?php
    $h = function($v){ return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); };
    ?>

    <div class="table-wrap">
    <table>
        <thead>
        <tr>
            <th>Imię</th>
            <th>Dynastia</th>
            <th>Lata panowania</th>
        </tr>
        </thead>
        <tbody>
        <?php if (!empty($pharaons)): ?>
            <?php foreach ($pharaons as $row): ?>
                <tr>
                    <td><?= $h($row['imie']) ?></td>
                    <td><?= $h($row['dynastia'] ?? 'brak danych') ?></td>
                    <td><?= $h($row['lata_panowania'] ?? 'brak danych') ?></td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="3" class="muted">Brak danych o faraonach.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
    </div>
</div>
</body>
</html>
