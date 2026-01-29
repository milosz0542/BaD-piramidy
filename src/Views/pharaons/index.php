<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Faraonowie</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="/assets/style.css">
</head>
<body>
<div class="container panel">
<h1>Faraonowie</h1>
<p class="header-links">
    <a href="/">Strona główna</a> 
    | <a href="/?page=admin">← Panel administracyjny</a>
    | <a href="/?page=faraonowie&action=logs">Logi modyfikacji</a>
</p>

<h2>Dodaj faraona</h2>
<form method="post" action="/?page=faraonowie&action=create">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
    <label>Imię
        <input type="text" name="imie" required>
    </label>
    <label>Dynastia
        <input type="text" name="dynastia">
    </label>
    <label>Lata panowania
        <input type="text" name="lata_panowania">
    </label>
    <button type="submit">Dodaj</button>
    </form>

<div class="table-wrap">
<table>
    <thead>
    <tr>
        <th>ID</th>
        <th>Imię</th>
        <th>Dynastia</th>
        <th>Lata panowania</th>
        <th>Akcje</th>
    </tr>
    </thead>
    <tbody>
    <?php foreach ($pharaons as $row): ?>
        <tr>
            <td><?= (int)$row['id_far'] ?></td>
            <td><?= htmlspecialchars($row['imie']) ?></td>
            <td><?= htmlspecialchars($row['dynastia'] ?? '') ?></td>
            <td><?= htmlspecialchars($row['lata_panowania'] ?? '') ?></td>
            <td>
                <form method="post" action="/?page=faraonowie&action=delete" onsubmit="return confirm('Usunąć faraona?');">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
                    <input type="hidden" name="id" value="<?= (int)$row['id_far'] ?>">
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
