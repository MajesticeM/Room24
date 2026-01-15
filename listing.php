<?php
require_once __DIR__ . '/config/db.php';
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die('Invalid listing id');
}
$id = (int)$_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM listings WHERE id = :id AND status = 'approved'");
$stmt->execute([':id' => $id]);
$listing = $stmt->fetch();
if (!$listing) {
    die('Listing not found or not approved.');
}

$imgStmt = $pdo->prepare("SELECT image_path FROM listing_images WHERE listing_id = :id ORDER BY id ASC LIMIT 5");
$imgStmt->execute([':id' => $id]);
$images = $imgStmt->fetchAll();

function whatsapp_link($phone, $text = '') {
    $digits = preg_replace('/[^0-9]/', '', $phone);
    $textEncoded = rawurlencode($text);
    return "https://wa.me/" . $digits . ($text ? "?text=$textEncoded" : "");
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Listing Details - <?= htmlspecialchars($listing['township']) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>.gallery-img{height:220px;object-fit:cover}</style>
</head>
<body>
<div class="container my-3">
  <a href="/" class="btn btn-link">← Back</a>
  <div class="row">
    <div class="col-12 col-md-7">
      <h2>R<?= number_format($listing['price'], 2) ?> <small class="text-muted">/ month</small></h2>
      <p class="mb-1"><?= htmlspecialchars($listing['township']) ?> · <?= htmlspecialchars($listing['section']) ?></p>
      <p class="mb-3"><strong>Type:</strong> <?= htmlspecialchars($listing['room_type']) ?></p>

      <div class="row g-2 mb-3">
        <?php if (count($images) === 0): ?>
          <div class="col-12"><img src="https://via.placeholder.com/800x400?text=No+Images" class="img-fluid" alt=""></div>
        <?php endif; ?>
        <?php foreach ($images as $img): ?>
          <div class="col-6">
            <img src="<?= htmlspecialchars($img['image_path']) ?>" class="img-fluid gallery-img" alt="">
          </div>
        <?php endforeach; ?>
      </div>

      <h5>Description</h5>
      <p><?= nl2br(htmlspecialchars($listing['description'])) ?></p>
    </div>
    <div class="col-12 col-md-5">
      <div class="card">
        <div class="card-body">
          <h5 class="card-title">Contact Landlord</h5>
          <p class="card-text mb-1"><strong><?= htmlspecialchars($listing['landlord_name']) ?></strong></p>
          <p class="card-text">Phone: <?= htmlspecialchars($listing['phone']) ?></p>
          <a class="btn btn-success btn-block" target="_blank" href="<?= whatsapp_link($listing['phone'], 'Hello, I am interested in your listing ID ' . $listing['id']) ?>">Contact via WhatsApp</a>
        </div>
      </div>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
