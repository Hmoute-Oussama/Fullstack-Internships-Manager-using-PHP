<?php
require 'auth.php'; requireLogin();
require 'db.php';

$id = (int) ($_GET['id'] ?? 0);

// Get document info and verify ownership
$stmt = $conn->prepare("
    SELECT d.filename, d.application_id, a.user_id
    FROM documents d
    JOIN applications a ON d.application_id = a.id
    WHERE d.id = ?
");
$stmt->execute([$id]);
$doc = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$doc || $doc['user_id'] != currentUser()) {
    header("Location: index.php");
    exit;
}

// Delete file from filesystem
$filePath = "uploads/" . $doc['filename'];
if (file_exists($filePath)) {
    unlink($filePath);
}

// Delete from database
$stmt = $conn->prepare("DELETE FROM documents WHERE id = ?");
$stmt->execute([$id]);

header("Location: view.php?id=" . $doc['application_id']);
exit;
?>