<?php
require_once __DIR__ . '/config/db.php';
session_start();
if (empty($_SESSION['admin_logged'])) {
    die('Unauthorized');
}

if (!isset($_GET['id']) || !is_numeric($_GET['id']) || !isset($_GET['action'])) {
    die('Invalid request');
}
$id = (int)$_GET['id'];
$action = $_GET['action'] === 'approve' ? 'approved' : 'rejected';

$stmt = $pdo->prepare("UPDATE listings SET status = :status WHERE id = :id");
$stmt->execute([':status' => $action, ':id' => $id]);

header('Location: admin/dashboard.php');
exit;

?>