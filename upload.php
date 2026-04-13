<?php
require 'auth.php'; requireLogin();
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
        die('Token CSRF invalide');
    }
    $appId = (int) $_POST['application_id'];

    $check = $conn->prepare("SELECT id FROM applications WHERE id = ? AND user_id = ?");
    $check->execute([$appId, currentUser()]);
    if (!$check->fetch()) { header("Location: index.php"); exit; }

    if (isset($_FILES['document']) && $_FILES['document']['error'] === 0) {
        $file = $_FILES['document'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowed = ['pdf', 'doc', 'docx'];
        $maxSize = 5 * 1024 * 1024; // 5MB

        if (!in_array($ext, $allowed)) {
            // Handle error - invalid file type
            header("Location: view.php?id=$appId&error=invalid_type");
            exit;
        }

        if ($file['size'] > $maxSize) {
            // Handle error - file too large
            header("Location: view.php?id=$appId&error=file_too_large");
            exit;
        }

        // Ensure uploads directory exists
        if (!is_dir('uploads')) {
            mkdir('uploads', 0755, true);
        }

        $newName = uniqid('doc_') . '.' . $ext;
        if (move_uploaded_file($file['tmp_name'], "uploads/$newName")) {
            $stmt = $conn->prepare("INSERT INTO documents (application_id, type, filename) VALUES (?, ?, ?)");
            $stmt->execute([$appId, $_POST['type'], $newName]);
        } else {
            // Handle error - upload failed
            header("Location: view.php?id=$appId&error=upload_failed");
            exit;
        }
    }
    header("Location: view.php?id=$appId");
    exit;
}
?>