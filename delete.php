<?php
require 'auth.php'; requireLogin();
require 'db.php';

$id = (int) ($_GET['id'] ?? 0);

// First, get all documents for this application
$docs = $conn->prepare("SELECT filename FROM documents WHERE application_id = ?");
$docs->execute([$id]);
$docFiles = $docs->fetchAll(PDO::FETCH_COLUMN);

// Delete files from filesystem
foreach ($docFiles as $file) {
    $filePath = "uploads/$file";
    if (file_exists($filePath)) {
        unlink($filePath);
    }
}

// Delete from database (documents will be deleted via foreign key cascade, but application won't)
$stmt = $conn->prepare("DELETE FROM applications WHERE id = ? AND user_id = ?");
$stmt->execute([$id, currentUser()]);
header("Location: index.php");
exit;
?>