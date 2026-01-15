<?php
require_once __DIR__ . '/config/db.php';
// Show recent approved listings
$stmt = $pdo->prepare("SELECT l.id, l.price, l.township, l.room_type, li.image_path
    FROM listings l
    LEFT JOIN listing_images li ON li.listing_id = l.id
    WHERE l.status = 'approved'
    GROUP BY l.id
    ORDER BY l.created_at DESC
    LIMIT 6");
$stmt->execute();
$recent = $stmt->fetchAll();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Room24 - Home</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style> .card-img-top{height:200px;object-fit:cover;} </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-light mb-3">
  <div class="container">
    <a class="navbar-brand" href="/">
      <img src="70077773-be87-4386-afa6-512f2b3499fb.png" alt="Room24 logo" style="height:56px;" class="d-inline-block align-text-top">
    </a>
    <div>
      <a class="btn btn-sm btn-outline-primary" href="add-listing.php">List a Room</a>
      <a class="btn btn-sm btn-outline-secondary" href="admin/login.php">Admin</a>
    </div>
  </div>
</nav>

<main class="container">
  <h1 class="h4 mb-3">Find rooms and backyard rentals in your township</h1>

  <form class="row g-2 mb-4" method="get" action="listings.php">
    <div class="col-12 col-md-4">
      <input name="township" class="form-control" placeholder="Township (e.g. Soweto)">
    </div>
    <div class="col-6 col-md-3">
      <input name="min_price" type="number" min="0" class="form-control" placeholder="Min price">
    </div>
    <div class="col-6 col-md-3">
      <input name="max_price" type="number" min="0" class="form-control" placeholder="Max price">
    </div>
    <div class="col-12 col-md-2">
      <button class="btn btn-primary w-100">Search</button>
    </div>
  </form>

  <h2 class="h5">Recent listings</h2>
  <div class="row">
    <?php if (count($recent) === 0): ?>
      <div class="col-12">No listings yet.</div>
    <?php endif; ?>
    <?php foreach ($recent as $r): ?>
      <div class="col-12 col-md-4 mb-3">
        <div class="card">
          <?php if ($r['image_path']): ?>
            <img src="<?= htmlspecialchars($r['image_path']) ?>" class="card-img-top" alt="">
          <?php else: ?>
            <img src="https://via.placeholder.com/400x200?text=No+Image" class="card-img-top" alt="">
          <?php endif; ?>
          <div class="card-body">
            <h5 class="card-title">R<?= number_format($r['price'], 2) ?></h5>
            <p class="card-text mb-1"><?= htmlspecialchars($r['township']) ?> · <?= htmlspecialchars($r['room_type']) ?></p>
            <a href="listing.php?id=<?= $r['id'] ?>" class="btn btn-sm btn-primary">View Details</a>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>

</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
