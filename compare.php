<?php
$p1Name = strtolower(trim($_GET['p1'] ?? 'pikachu'));
$p2Name = strtolower(trim($_GET['p2'] ?? 'charmander'));

function getPokemon(string $name): ?array {
    $res = @file_get_contents("https://pokeapi.co/api/v2/pokemon/" . urlencode($name));
    return $res ? json_decode($res, true) : null;
}

$poke1 = getPokemon($p1Name);
$poke2 = getPokemon($p2Name);
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bandingkan Pokémon - Pokédex REST Client</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-danger mb-4 shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">Pokédex REST Client</a>
        <div class="navbar-nav">
            <a class="nav-link" href="index.php">Daftar Pokémon</a>
            <a class="nav-link" href="detail.php">Cari & Detail</a>
            <a class="nav-link active" href="compare.php">Bandingkan</a>
        </div>
    </div>
</nav>

<div class="container">
    <h2 class="mb-3">Bandingkan Statistik Pokémon</h2>
    <form method="GET" class="row g-2 mb-4">
        <div class="col-md-5">
            <input type="text" name="p1" class="form-control" placeholder="Pokémon Pertama" value="<?= htmlspecialchars($p1Name) ?>" required>
        </div>
        <div class="col-md-5">
            <input type="text" name="p2" class="form-control" placeholder="Pokémon Kedua" value="<?= htmlspecialchars($p2Name) ?>" required>
        </div>
        <div class="col-md-2 d-grid">
            <button type="submit" class="btn btn-danger">Bandingkan</button>
        </div>
    </form>

    <?php if (!$poke1 || !$poke2): ?>
        <div class="alert alert-warning">Pastikan kedua nama Pokémon valid dan tersedia di PokéAPI.</div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ([$poke1, $poke2] as $p): ?>
                <div class="col-md-6">
                    <div class="card shadow-sm border-0 text-center h-100">
                        <div class="card-body">
                            <img src="<?= htmlspecialchars($p['sprites']['other']['official-artwork']['front_default'] ?? '') ?>" style="height: 150px;" alt="Artwork">
                            <h4 class="text-capitalize mt-2"><?= htmlspecialchars($p['name']) ?></h4>
                            <table class="table table-sm table-striped mt-3 text-start">
                                <tbody>
                                    <?php foreach ($p['stats'] as $s): ?>
                                        <tr>
                                            <td class="text-uppercase"><?= htmlspecialchars($s['stat']['name']) ?></td>
                                            <td class="fw-bold text-end"><?= $s['base_stat'] ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
</body>
</html>git add compare.php
