<?php
$query = strtolower(trim($_GET['name'] ?? 'pikachu'));
$apiUrl = "https://pokeapi.co/api/v2/pokemon/" . urlencode($query);

$response = @file_get_contents($apiUrl);
$pokemon = $response ? json_decode($response, true) : null;
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Detail Pokémon - Pokédex REST Client</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-danger mb-4 shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">Pokédex REST Client</a>
        <div class="navbar-nav">
            <a class="nav-link" href="index.php">Daftar Pokémon</a>
            <a class="nav-link active" href="detail.php">Cari & Detail</a>
            <a class="nav-link" href="compare.php">Bandingkan</a>
        </div>
    </div>
</nav>

<div class="container">
    <form method="GET" class="row g-2 mb-4">
        <div class="col-md-10">
            <input type="text" name="name" class="form-control" placeholder="Masukkan nama atau nomor Pokémon (misal: charizard, bulbasaur, 25)" value="<?= htmlspecialchars($query) ?>" required>
        </div>
        <div class="col-md-2 d-grid">
            <button type="submit" class="btn btn-danger">Cari Pokémon</button>
        </div>
    </form>

    <?php if (!$pokemon): ?>
        <div class="alert alert-warning">Pokémon <strong><?= htmlspecialchars($query) ?></strong> tidak ditemukan di PokéAPI.</div>
    <?php else: ?>
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <div class="row align-items-center">
                    <div class="col-md-4 text-center">
                        <img src="<?= htmlspecialchars($pokemon['sprites']['other']['official-artwork']['front_default'] ?? '') ?>" class="img-fluid" style="max-height: 240px;" alt="Artwork">
                        <h3 class="text-capitalize mt-3">#<?= $pokemon['id'] ?> <?= htmlspecialchars($pokemon['name']) ?></h3>
                        <div class="mt-2">
                            <?php foreach ($pokemon['types'] as $t): ?>
                                <span class="badge bg-dark text-uppercase me-1"><?= htmlspecialchars($t['type']['name']) ?></span>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <div class="col-md-8">
                        <h5>Statistik Dasar</h5>
                        <?php foreach ($pokemon['stats'] as $stat): ?>
                            <div class="mb-2">
                                <div class="d-flex justify-content-between">
                                    <span class="text-uppercase small fw-semibold"><?= htmlspecialchars($stat['stat']['name']) ?></span>
                                    <span class="small fw-bold"><?= $stat['base_stat'] ?></span>
                                </div>
                                <div class="progress" style="height: 10px;">
                                    <div class="progress-bar bg-danger" style="width: <?= min(100, ($stat['base_stat'] / 150) * 100) ?>%"></div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                        <p class="mt-3 mb-0 text-muted">Tinggi: <strong><?= $pokemon['height'] / 10 ?> m</strong> | Berat: <strong><?= $pokemon['weight'] / 10 ?> kg</strong></p>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>
</body>
</html>