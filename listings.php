<?php
require_once __DIR__ . '/config/db.php';

$township = isset($_GET['township']) ? trim($_GET['township']) : '';
$min_price = isset($_GET['min_price']) && $_GET['min_price'] !== '' ? (float)$_GET['min_price'] : null;
$max_price = isset($_GET['max_price']) && $_GET['max_price'] !== '' ? (float)$_GET['max_price'] : null;

$sql = "SELECT l.id, l.price, l.township, l.room_type, li.image_path
    FROM listings l
    LEFT JOIN listing_images li ON li.listing_id = l.id
    WHERE l.status = 'approved'";
$params = [];
if ($township !== '') {
    $sql .= " AND l.township LIKE :township";
    $params[':township'] = "%$township%";
}
if (!is_null($min_price)) {
    $sql .= " AND l.price >= :min_price";
    $params[':min_price'] = $min_price;
}
if (!is_null($max_price)) {
    $sql .= " AND l.price <= :max_price";
    $params[':max_price'] = $max_price;
}
$sql .= " GROUP BY l.id ORDER BY l.created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$listings = $stmt->fetchAll();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Listings - RoomFinders</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style> .card-img-top{height:180px;object-fit:cover;} </style>
</head>
<body>
<div class="container my-3">
  <a href="/" class="btn btn-link">← Back</a>
  <h1 class="h4 mb-3">Listings</h1>

  <div class="row">
    <?php if (count($listings) === 0): ?>
      <div class="col-12">No listings match your search.</div>
    <?php endif; ?>
    <?php foreach ($listings as $l): ?>
      <div class="col-12 col-md-4 mb-3">
        <div class="card">
          <?php if ($l['image_path']): ?>
            <img src="<?= htmlspecialchars($l['image_path']) ?>" class="card-img-top" alt="">
          <?php else: ?>
            <img src="https://via.placeholder.com/400x200?text=No+Image" class="card-img-top" alt="">
          <?php endif; ?>
          <div class="card-body">
            <h5 class="card-title">R<?= number_format($l['price'], 2) ?></h5>
            <p class="card-text mb-1"><?= htmlspecialchars($l['township']) ?> · <?= htmlspecialchars($l['room_type']) ?></p>
            <a href="listing.php?id=<?= $l['id'] ?>" class="btn btn-sm btn-primary">View Details</a>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
