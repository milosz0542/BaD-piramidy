<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Materiały</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="/assets/style.css">
</head>
<body>
<div class="container panel">
<h1>Materiały</h1>
<p class="header-links"><a href="/">Strona główna</a> | <a href="/?page=admin">← Panel administracyjny</a></p>

<h2>Dodaj materiał</h2>
<form method="post" action="/?page=materialy&action=create">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
    <label>Nazwa materiału
        <input type="text" name="nazwa" required>
    </label>
    <label>Twardość (skala Mohsa)
        <input type="number" name="twardosc" min="1" max="10">
    </label>
    <button type="submit" class="btn">Dodaj</button>
</form>

<div class="table-wrap">
<table>
    <thead>
    <tr>
        <th>ID</th>
        <th>Nazwa</th>
        <th>Twardość (Mohs)</th>
        <th>Akcje</th>
    </tr>
    </thead>
    <tbody>
    <?php foreach ($materials as $row): ?>
        <tr>
            <td><?= (int)$row['id_mat'] ?></td>
            <td><?= htmlspecialchars($row['nazwa'] ?? ($row['nazwa_materialu'] ?? '')) ?></td>
            <td><?= htmlspecialchars((string)($row['twardosc_skala_mohsa'] ?? '-')) ?></td>
            <td>
                <form method="post" action="/?page=materialy&action=delete" onsubmit="return confirm('Usunąć materiał?');">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
                    <input type="hidden" name="id" value="<?= (int)$row['id_mat'] ?>">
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
