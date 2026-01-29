<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Regiony</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="/assets/style.css">
</head>
<body>
<div class="container panel">
<h1>Regiony</h1>
<p class="header-links"><a href="/">Strona główna</a> | <a href="/?page=admin">← Panel administracyjny</a></p>

<h2>Dodaj region</h2>
<form method="post" action="/?page=regiony&action=create">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
    <label>Nazwa regionu
        <input type="text" name="nazwa_regionu" required>
    </label>
    <button type="submit" class="btn">Dodaj</button>
</form>

<div class="table-wrap">
<table>
    <thead>
    <tr>
            <th>ID</th>
            <th>Nazwa</th>
            <th>Akcje</th>
    </tr>
    </thead>
    <tbody>
    <?php foreach ($locations as $row): ?>
        <tr>
            <td><?= (int)$row['id_lok'] ?></td>
            <td><?= htmlspecialchars($row['nazwa_regionu']) ?></td>
            <td>
                <form method="post" action="/?page=regiony&action=delete" onsubmit="return confirm('Usunąć region?');">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
                    <input type="hidden" name="id" value="<?= (int)$row['id_lok'] ?>">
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
