<?php
require 'auth.php'; requireLogin();
require 'db.php';

$id = (int) ($_GET['id'] ?? 0);
$stmt = $conn->prepare("SELECT * FROM applications WHERE id = ? AND user_id = ?");
$stmt->execute([$id, currentUser()]);
$app = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$app) { header("Location: index.php"); exit; }

$docs = $conn->prepare("SELECT * FROM documents WHERE application_id = ?");
$docs->execute([$id]);
$docList = $docs->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>Détail candidature</title><link rel="stylesheet" href="assets/style.css"></head>
<body>
<?php include 'includes/nav.php'; ?>
<div class="container">
    <div class="app-detail <?= $app['status'] ?>">
        <h1><?= htmlspecialchars($app['company']) ?> — <?= htmlspecialchars($app['position']) ?></h1>
        <span class="badge <?= $app['status'] ?>"><?= $app['status'] ?></span>
        <p>Candidature envoyée le <strong><?= date('d/m/Y', strtotime($app['apply_date'])) ?></strong></p>
        <?php if ($app['followup_date']): ?>
            <p>Relance prévue le <strong><?= date('d/m/Y', strtotime($app['followup_date'])) ?></strong></p>
        <?php endif; ?>
        <?php if ($app['notes']): ?>
            <div class="notes-box"><h3>Notes</h3><p><?= nl2br(htmlspecialchars($app['notes'])) ?></p></div>
        <?php endif; ?>
    </div>

    <div class="section">
        <h2>Documents</h2>
        <?php
        $error = $_GET['error'] ?? '';
        if ($error === 'invalid_type') echo '<p class="error">Type de fichier non autorisé. Seuls PDF, DOC et DOCX sont acceptés.</p>';
        if ($error === 'file_too_large') echo '<p class="error">Fichier trop volumineux. Taille maximale : 5MB.</p>';
        if ($error === 'upload_failed') echo '<p class="error">Échec de l\'upload du fichier.</p>';
        ?>
        <?php foreach ($docList as $doc): ?>
            <div class="doc-item">
                <?= $doc['type'] === 'cv' ? 'CV' : 'Lettre de motivation' ?> :
                <a href="uploads/<?= htmlspecialchars($doc['filename']) ?>" target="_blank"><?= htmlspecialchars($doc['filename']) ?></a>
                <a href="delete_document.php?id=<?= $doc['id'] ?>" onclick="return confirm('Supprimer ce document ?')" class="danger" style="margin-left: 10px;">Supprimer</a>
            </div>
        <?php endforeach; ?>

        <form method="POST" action="upload.php" enctype="multipart/form-data" class="upload-form">
            <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">
            <input type="hidden" name="application_id" value="<?= $id ?>">
            <select name="type">
                <option value="cv">CV</option>
                <option value="lettre">Lettre de motivation</option>
            </select>
            <input type="file" name="document" accept=".pdf,.doc,.docx" required>
            <button type="submit">Uploader</button>
        </form>
    </div>

    <div class="card-actions">
        <a href="edit.php?id=<?= $id ?>" class="btn-primary">Modifier</a>
        <a href="index.php">Retour</a>
    </div>
</div>
</body>
</html>