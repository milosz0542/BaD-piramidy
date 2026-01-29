<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Piramidy — przeglądanie</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="/assets/style.css">
</head>
<body>
<div class="container panel">
    <h1>Piramidy — przeglądanie</h1>
    <p class="header-links">
        <a href="/">← Strona główna</a>
        | <a href="/?page=admin">Panel administracyjny</a>
        | <a href="/?page=piramidy">Widok administracyjny listy</a>
    </p>

    <?php
    // helper to preserve current GET params while changing sort
    $current = $_GET;
    $filters = $filters ?? [];
    $sel = function($a,$b){ return (string)$a === (string)$b ? 'selected' : ''; };
    $h = function($v){ return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); };
    ?>

    <form method="get" class="filters stack">
        <input type="hidden" name="page" value="piramidy">
        <input type="hidden" name="action" value="browse">

        <label>
            Faraon
            <select name="pharaon">
                <option value="">— wszyscy —</option>
                <?php foreach (($pharaons ?? []) as $ph): ?>
                    <option value="<?= (int)$ph['id_far'] ?>" <?= $sel($filters['pharaon'] ?? '', $ph['id_far']) ?>>
                        <?= $h($ph['imie']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>

        <label>
            Lokalizacja
            <select name="lokalizacja">
                <option value="">— wszystkie —</option>
                <?php foreach (($locations ?? []) as $loc): ?>
                    <option value="<?= (int)$loc['id_lok'] ?>" <?= $sel($filters['lokalizacja'] ?? '', $loc['id_lok']) ?>>
                        <?= $h($loc['nazwa_regionu']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>

        <label>
            Szukaj
            <input type="text" name="q" value="<?= $h($filters['q'] ?? '') ?>" placeholder="nazwa piramidy">
        </label>

        <label>
            Sortuj wg
            <select name="sort">
                <option value="nazwa" <?= $sel($filters['sort'] ?? 'nazwa', 'nazwa') ?>>Nazwa</option>
                <option value="faraon" <?= $sel($filters['sort'] ?? '', 'faraon') ?>>Faraon</option>
                <option value="region" <?= $sel($filters['sort'] ?? '', 'region') ?>>Lokalizacja</option>
                <option value="wysokosc" <?= $sel($filters['sort'] ?? '', 'wysokosc') ?>>Wysokość</option>
            </select>
        </label>

        <label>
            Kierunek
            <select name="dir">
                <option value="asc" <?= $sel(strtolower($filters['dir'] ?? 'asc'), 'asc') ?>>Rosnąco</option>
                <option value="desc" <?= $sel(strtolower($filters['dir'] ?? 'asc'), 'desc') ?>>Malejąco</option>
            </select>
        </label>

        <div class="actions">
            <button type="submit" class="btn">Filtruj</button>
            <a href="/?page=piramidy&action=browse" class="muted">Wyczyść</a>
        </div>
    </form>

    <div class="table-wrap">
    <table>
        <thead>
        <tr>
            <?php
            $makeSortLink = function($key) use ($current, $filters, $h) {
                $params = $current;
                $params['page'] = 'piramidy';
                $params['action'] = 'browse';
                $params['sort'] = $key;
                $params['dir'] = (isset($filters['sort']) && $filters['sort'] === $key && strtolower($filters['dir'] ?? 'asc') === 'asc') ? 'desc' : 'asc';
                return '/?' . http_build_query($params);
            };
            ?>
            <th><a href="<?= $h($makeSortLink('nazwa')) ?>">Nazwa</a></th>
            <th><a href="<?= $h($makeSortLink('faraon')) ?>">Faraon</a></th>
            <th><a href="<?= $h($makeSortLink('region')) ?>">Lokalizacja</a></th>
            <th class="text-right"><a href="<?= $h($makeSortLink('wysokosc')) ?>">Wysokość [m]</a></th>
        </tr>
        </thead>
        <tbody>
        <?php if (!empty($pyramids)): ?>
            <?php foreach ($pyramids as $row): ?>
                <tr>
                    <td>
                        <a href="/?page=piramidy&action=show&id=<?= (int)$row['id_pir'] ?>">
                            <?= $h($row['nazwa']) ?>
                        </a>
                    </td>
                    <td><?= $h($row['faraon'] ?? 'nieznany') ?></td>
                    <td><?= $h($row['region'] ?? 'nieznany') ?></td>
                    <td class="text-right"><?= $h($row['wysokosc_pierwotna_m'] ?? '') ?></td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="4" class="muted">Brak wyników.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
    </div>

    <p class="hint">Wskazówka: kliknij nagłówki, aby sortować kolumny.</p>
</div>
</body>
</html>
