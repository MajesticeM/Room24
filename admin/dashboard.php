<?php
session_start();
require_once __DIR__ . '/../config/db.php';
if (empty($_SESSION['admin_logged'])) {
    header('Location: login.php');
    exit;
}

$stmt = $pdo->query("SELECT * FROM listings ORDER BY created_at DESC");
$listings = $stmt->fetchAll();

function get_images($pdo, $id) {
    $s = $pdo->prepare('SELECT image_path FROM listing_images WHERE listing_id = :id');
    $s->execute([':id' => $id]);
    return $s->fetchAll();
}

if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: login.php');
    exit;
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>.thumb{width:120px;height:80px;object-fit:cover}</style>
</head>
<body>
<div class="container my-3">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Admin Dashboard</h3>
    <div>
      <a class="btn btn-sm btn-outline-secondary" href="?logout=1">Logout</a>
      <a class="btn btn-sm btn-outline-primary" href="/">View site</a>
    </div>
  </div>

  <table class="table table-striped">
    <thead>
      <tr>
        <th>ID</th>
        <th>Landlord</th>
        <th>Township</th>
        <th>Price</th>
        <th>Images</th>
        <th>Status</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($listings as $l): ?>
        <tr>
          <td><?= $l['id'] ?></td>
          <td><?= htmlspecialchars($l['landlord_name']) ?><br><small><?= htmlspecialchars($l['phone']) ?></small></td>
          <td><?= htmlspecialchars($l['township']) ?> / <?= htmlspecialchars($l['section']) ?></td>
          <td>R<?= number_format($l['price'], 2) ?></td>
          <td>
            <?php $imgs = get_images($pdo, $l['id']); foreach ($imgs as $img): ?>
              <img src="<?= htmlspecialchars($img['image_path']) ?>" class="thumb me-1 mb-1" alt="">
            <?php endforeach; ?>
          </td>
          <td><?= htmlspecialchars($l['status']) ?></td>
          <td>
            <?php if ($l['status'] !== 'approved'): ?>
              <a class="btn btn-sm btn-success" href="../approve-listing.php?id=<?= $l['id'] ?>&action=approve">Approve</a>
            <?php endif; ?>
            <?php if ($l['status'] !== 'rejected'): ?>
              <a class="btn btn-sm btn-danger" href="../approve-listing.php?id=<?= $l['id'] ?>&action=reject">Reject</a>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
