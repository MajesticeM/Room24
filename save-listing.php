<?php
require_once __DIR__ . '/config/db.php';

// Basic validation
function bad($msg) {
    echo '<p>' . htmlspecialchars($msg) . '</p>';
    echo '<p><a href="add-listing.php">Go back</a></p>';
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    bad('Invalid request');
}

$required = ['landlord_name', 'phone', 'township', 'room_type', 'price'];
foreach ($required as $r) {
    if (empty($_POST[$r]) && $_POST[$r] !== '0') bad('Please fill all required fields.');
}

$landlord_name = trim($_POST['landlord_name']);
$phone = trim($_POST['phone']);
$township = trim($_POST['township']);
$section = trim($_POST['section'] ?? '');
$room_type = trim($_POST['room_type']);
$price = (float)$_POST['price'];
$description = trim($_POST['description'] ?? '');

// Insert listing with status pending
$pdo->beginTransaction();
try {
    $stmt = $pdo->prepare("INSERT INTO listings (landlord_name, phone, township, section, room_type, price, description, status, created_at)
        VALUES (:landlord_name, :phone, :township, :section, :room_type, :price, :description, 'pending', NOW())");
    $stmt->execute([
        ':landlord_name' => $landlord_name,
        ':phone' => $phone,
        ':township' => $township,
        ':section' => $section,
        ':room_type' => $room_type,
        ':price' => $price,
        ':description' => $description,
    ]);
    $listing_id = $pdo->lastInsertId();

    // Handle file uploads
    $uploadDir = __DIR__ . '/uploads';
    if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

    $insertImg = $pdo->prepare("INSERT INTO listing_images (listing_id, image_path) VALUES (:listing_id, :image_path)");

    if (!empty($_FILES['photos']) && is_array($_FILES['photos']['tmp_name'])) {
        $count = count($_FILES['photos']['tmp_name']);
        $accepted = 0;
        for ($i = 0; $i < $count && $accepted < 5; $i++) {
            if (!is_uploaded_file($_FILES['photos']['tmp_name'][$i])) continue;
            $tmp = $_FILES['photos']['tmp_name'][$i];
            $name = $_FILES['photos']['name'][$i];
            $size = $_FILES['photos']['size'][$i];
            $type = $_FILES['photos']['type'][$i];
            // Basic checks
            if ($size > 5 * 1024 * 1024) continue; // skip >5MB
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime = finfo_file($finfo, $tmp);
            finfo_close($finfo);
            if (!in_array($mime, ['image/jpeg', 'image/png', 'image/gif'])) continue;

            $ext = pathinfo($name, PATHINFO_EXTENSION);
            $newName = 'uploads/' . uniqid('img_') . '.' . $ext;
            $dest = __DIR__ . '/' . $newName;
            if (move_uploaded_file($tmp, $dest)) {
                // store relative path
                $insertImg->execute([':listing_id' => $listing_id, ':image_path' => $newName]);
                $accepted++;
            }
        }
    }

    $pdo->commit();

    echo '<div class="container mt-4">';
    echo '<h3>Listing submitted</h3>';
    echo '<p>Your listing has been saved and is pending admin approval.</p>';
    echo '<p><a href="/">Back to home</a></p>';
    echo '</div>';

} catch (Exception $e) {
    $pdo->rollBack();
    bad('Failed to save listing: ' . $e->getMessage());
}

?>