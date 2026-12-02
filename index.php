<?php
$offset = isset($_GET['offset']) ? max(0, (int)$_GET['offset']) : 0;
$limit = 12;
$apiUrl = "https://pokeapi.co/api/v2/pokemon?limit={$limit}&offset={$offset}";

$response = @file_get_contents($apiUrl);
$data = $response ? json_decode($response, true) : ['results' => []];
$pokemonList = $data['results'] ?? [];
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pokédex REST Client - Beranda</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-danger mb-4 shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">Pokédex REST Client</a>
        <div class="navbar-nav">
            <a class="nav-link active" href="index.php">Daftar Pokémon</a>
            <a class="nav-link" href="detail.php">Cari & Detail</a>
            <a class="nav-link" href="compare.php">Bandingkan</a>
        </div>
    </div>
</nav>

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">Daftar Pokémon</h2>
        <div>
            <?php if ($offset > 0): ?>
                <a href="?offset=<?= max(0, $offset - $limit) ?>" class="btn btn-outline-danger btn-sm">Sebelumnya</a>
            <?php endif; ?>
            <a href="?offset=<?= $offset + $limit ?>" class="btn btn-danger btn-sm">Berikutnya</a>
        </div>
    </div>

    <div class="row g-4">
        <?php foreach ($pokemonList as $poke): ?>
            <?php
            $parts = explode('/', rtrim($poke['url'], '/'));
            $id = end($parts);
            $imageUrl = "https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/other/official-artwork/{$id}.png";
            ?>
            <div class="col-6 col-md-3">
                <div class="card h-100 text-center shadow-sm border-0">
                    <div class="card-body">
                        <span class="badge bg-secondary mb-2">#<?= str_pad($id, 3, '0', STR_PAD_LEFT) ?></span>
                        <img src="<?= $imageUrl ?>" alt="<?= htmlspecialchars($poke['name']) ?>" class="img-fluid my-2" style="height: 120px; object-fit: contain;">
                        <h5 class="card-title text-capitalize mt-2"><?= htmlspecialchars($poke['name']) ?></h5>
                        <a href="detail.php?name=<?= urlencode($poke['name']) ?>" class="btn btn-sm btn-outline-danger mt-2">Lihat Detail</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
</body>
</html>