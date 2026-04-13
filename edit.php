<?php
require 'auth.php'; requireLogin();
require 'db.php';

$id = (int) ($_GET['id'] ?? 0);
$stmt = $conn->prepare("SELECT * FROM applications WHERE id = ? AND user_id = ?");
$stmt->execute([$id, currentUser()]);
$app = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$app) { header("Location: index.php"); exit; }

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
        die('Token CSRF invalide');
    }

    $company = trim($_POST['company']);
    $position = trim($_POST['position']);
    $status = $_POST['status'];
    $apply_date = $_POST['apply_date'];
    $followup_date = trim($_POST['followup_date']);
    $notes = trim($_POST['notes']);

    // Basic validation
    if (empty($company) || empty($position) || !in_array($status, ['envoyée', 'en attente', 'acceptée', 'refusée'])) {
        $error = "Données invalides.";
    } elseif (!strtotime($apply_date)) {
        $error = "Date de candidature invalide.";
    } elseif ($followup_date && !strtotime($followup_date)) {
        $error = "Date de relance invalide.";
    } else {
        $stmt = $conn->prepare("
            UPDATE applications
            SET company=?, position=?, status=?, apply_date=?, followup_date=?, notes=?
            WHERE id=? AND user_id=?
        ");
        $stmt->execute([
            $company,
            $position,
            $status,
            $apply_date,
            $followup_date ?: null,
            $notes,
            $id, currentUser()
        ]);
        header("Location: index.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>Modifier</title><link rel="stylesheet" href="assets/style.css"></head>
<body>
<?php include 'includes/nav.php'; ?>
<div class="container">
    <h1>Modifier la candidature</h1>
    <?php if ($error): ?><p class="error"><?= $error ?></p><?php endif; ?>
    <form method="POST" class="form-card">
        <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">
        <label>Entreprise</label>
        <input type="text" name="company" value="<?= htmlspecialchars($app['company']) ?>" required>

        <label>Poste</label>
        <input type="text" name="position" value="<?= htmlspecialchars($app['position']) ?>" required>

        <label>Statut</label>
        <select name="status">
            <?php foreach (['envoyée','en attente','acceptée','refusée'] as $st): ?>
                <option value="<?= $st ?>" <?= $app['status']===$st ? 'selected' : '' ?>><?= ucfirst($st) ?></option>
            <?php endforeach; ?>
        </select>

        <label>Date de candidature</label>
        <input type="date" name="apply_date" value="<?= $app['apply_date'] ?>" required>

        <label>Date de relance prévue</label>
        <input type="date" name="followup_date" value="<?= $app['followup_date'] ?>">

        <label>Notes</label>
        <textarea name="notes" rows="4"><?= htmlspecialchars($app['notes']) ?></textarea>

        <button type="submit" class="btn-primary">Enregistrer</button>
        <a href="index.php">Annuler</a>
    </form>
</div>
</body>
</html>