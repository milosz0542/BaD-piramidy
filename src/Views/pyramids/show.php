<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Szczegóły piramidy</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="/assets/style.css">
    <?php
    $h = function($v) {
        return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
    };
    ?>
    </head>
<body>
<div class="container panel">
    <p class="header-links">
        <a href="/?page=piramidy&action=browse">← Powrót do listy</a>
        | <a href="/">Strona główna</a>
        | <a href="/?page=admin">Panel administracyjny</a>
    </p>

    <?php if (!empty($pyramid)): ?>
        <h1><?= $h($pyramid['nazwa']) ?></h1>
        <div class="table-wrap">
        <table>
            <tr>
                <th>Faraon</th>
                <td><?= $h($pyramid['faraon'] ?? 'nieznany') ?></td>
            </tr>
            <tr>
                <th>Lokalizacja</th>
                <td><?= $h($pyramid['region'] ?? 'nieznana') ?></td>
            </tr>
            <tr>
                <th>Wysokość pierwotna [m]</th>
                <td><?= $h($pyramid['wysokosc_pierwotna_m'] ?? '') ?></td>
            </tr>
            <tr>
                <th>ID</th>
                <td><?= (int)$pyramid['id_pir'] ?></td>
            </tr>
        </table>
        </div>

        <h2>Materiały (opcjonalnie)</h2>
        <?php if (!empty($materials)): ?>
            <div class="table-wrap">
            <table>
                <thead>
                <tr>
                    <th>Nazwa materiału</th>
                    <th>Twardość (Mohs)</th>
                    <th>Zastosowanie</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($materials as $m): ?>
                    <tr>
                        <td><?= $h($m['nazwa'] ?? '') ?></td>
                        <td><?= $h($m['twardosc_skala_mohsa'] ?? '-') ?></td>
                        <td><?= $h($m['zastosowanie'] ?? '') ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            </div>
        <?php else: ?>
            <p class="muted">Brak danych o materiałach.</p>
        <?php endif; ?>

        <h3>Dodaj materiał do tej piramidy</h3>
        <p><a href="/?page=piramidy&action=add_material&id_pir=<?= (int)$pyramid['id_pir'] ?>" class="btn">Przejdź do formularza dodawania materiału</a></p>
    <?php else: ?>
        <p>Nie znaleziono piramidy.</p>
    <?php endif; ?>
</div>
</body>
</html>
