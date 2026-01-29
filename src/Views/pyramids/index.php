<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Lista piramid</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="/assets/style.css">
</head>
<body>
    <div class="container panel">
        <h1>Wielkie piramidy Egiptu</h1>

        <p class="header-links"><a href="/">Strona główna</a> | <a href="/?page=admin">Panel administracyjny</a> | <a href="/?page=piramidy&action=browse">Widok użytkownika</a></p>

        <h2>Dodaj piramidę</h2>
        <form method="post" action="/?page=piramidy&action=create">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
            <label>Nazwa
                <input type="text" name="nazwa" required>
            </label>
            <label>Wysokość [m]
                <input type="number" step="0.01" name="wysokosc_pierwotna">
            </label>
            <label>Faraon (id)
                <input type="number" name="id_far">
            </label>
            <label>Region (id)
                <input type="number" name="id_lok">
            </label>
            <button type="submit" class="btn">Dodaj</button>
        </form>

        <div class="table-wrap">
        <table>
            <thead>
            <tr>
                <th>Nazwa Piramidy</th>
                <th>Faraon</th>
                <th>Lokalizacja</th>
                <th>Wysokość [m]</th>
                <th>Akcje</th>
            </tr>
            </thead>
            <tbody>
                <?php foreach ($pyramids as $row): ?>
                <tr>
                    <td><?= htmlspecialchars($row['nazwa']) ?></td>
                    <td><?= htmlspecialchars($row['faraon'] ?? 'nieznany') ?></td>
                    <td><?= htmlspecialchars($row['region'] ?? 'nieznany') ?></td>
                    <td class="text-right"><?= htmlspecialchars($row['wysokosc_pierwotna_m'] ?? '') ?></td>
                    <td>
                        <form method="post" action="/?page=piramidy&action=delete" onsubmit="return confirm('Na pewno usunąć?');">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
                            <input type="hidden" name="id" value="<?= (int)$row['id_pir'] ?>">
                            <button type="submit" class="btn btn-danger">Usuń</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        </div>
    </div>
</body>
</html>
