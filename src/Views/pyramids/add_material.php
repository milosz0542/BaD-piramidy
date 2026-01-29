<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Dodaj materiał do piramidy</title>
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
    <h1>Dodaj materiał do piramidy</h1>
    <p class="header-links">
        <a href="/?page=piramidy">← Lista piramid</a> |
        <a href="/?page=admin">Panel administracyjny</a>
    </p>

    <form method="post" action="/?page=piramidy&action=add_material">
        <input type="hidden" name="csrf_token" value="<?= $h($_SESSION['csrf_token'] ?? '') ?>">
        
        <label>Wybierz piramidę
            <select name="id_pir" required>
                <option value="">-- wybierz piramidę --</option>
                <?php foreach ($pyramids as $pyr): ?>
                    <option value="<?= (int)$pyr['id_pir'] ?>" <?= (isset($_GET['id_pir']) && $_GET['id_pir'] == $pyr['id_pir']) ? 'selected' : '' ?>>
                        <?= $h($pyr['nazwa']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>

        <label>Wybierz materiał
            <select name="id_mat" required>
                <option value="">-- wybierz materiał --</option>
                <?php foreach ($materials as $mat): ?>
                    <option value="<?= (int)$mat['id_mat'] ?>">
                        <?= $h($mat['nazwa']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>

        <label>Zastosowanie
            <input type="text" name="zastosowanie" placeholder="np. obudowa zewnętrzna, rdzeń">
        </label>

        <button type="submit" class="btn">Dodaj rekord do bazy</button>
    </form>
</div>
</body>
</html>
