<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Logi Faraonowie</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="/assets/style.css">
</head>
<body>
<div class="container panel">
    <h1>Logi Faraonowie</h1>
    <p class="header-links">
        <a href="/">← Strona główna</a>
        | <a href="/?page=admin">Panel administracyjny</a>
        | <a href="/?page=faraonowie">Widok administracyjny listy</a>
    </p>

    <?php
    $h = function($v){ return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); };
    ?>

    <div class="table-wrap">
    <table>
        <thead>
        <tr>
            <th>ID</th>
            <th>Opis</th>
            <th>Data modyfikacji</th>
        </tr>
        </thead>
        <tbody>
        <?php if (!empty($logs)): ?>
            <?php foreach ($logs as $row): ?>
                <tr>
                    <td><?= $h($row['id']) ?></td>
                    <td><?= $h($row['opis']) ?></td>
                    <td><?= $h($row['data_modyfikacji']) ?></td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="3" class="muted">Brak logów.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
    </div>
</div>
</body>
</html>
