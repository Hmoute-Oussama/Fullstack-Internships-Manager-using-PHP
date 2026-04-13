<?php
require 'auth.php'; requireLogin();
require 'db.php';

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
            INSERT INTO applications (user_id, company, position, status, apply_date, followup_date, notes)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([
            currentUser(),
            $company,
            $position,
            $status,
            $apply_date,
            $followup_date ?: null,
            $notes
        ]);
        header("Location: index.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>Ajouter</title><link rel="stylesheet" href="assets/style.css"></head>
<body>
<?php include 'includes/nav.php'; ?>
<div class="container">
    <h1>Nouvelle candidature</h1>
    <?php if ($error): ?><p class="error"><?= $error ?></p><?php endif; ?>
    <form method="POST" class="form-card">
        <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">
        <label>Entreprise</label>
        <input type="text" name="company" value="<?= htmlspecialchars($_POST['company'] ?? '') ?>" required>

        <label>Poste</label>
        <input type="text" name="position" value="<?= htmlspecialchars($_POST['position'] ?? '') ?>" required>

        <label>Statut</label>
        <select name="status">
            <?php $selectedStatus = $_POST['status'] ?? 'envoyée'; ?>
            <option value="envoyée" <?= $selectedStatus === 'envoyée' ? 'selected' : '' ?>>Envoyée</option>
            <option value="en attente" <?= $selectedStatus === 'en attente' ? 'selected' : '' ?>>En attente</option>
            <option value="acceptée" <?= $selectedStatus === 'acceptée' ? 'selected' : '' ?>>Acceptée</option>
            <option value="refusée" <?= $selectedStatus === 'refusée' ? 'selected' : '' ?>>Refusée</option>
        </select>

        <label>Date de candidature</label>
        <input type="date" name="apply_date" value="<?= htmlspecialchars($_POST['apply_date'] ?? date('Y-m-d')) ?>" required>

        <label>Date de relance prévue</label>
        <input type="date" name="followup_date" value="<?= htmlspecialchars($_POST['followup_date'] ?? '') ?>">

        <label>Notes personnelles</label>
        <textarea name="notes" rows="4" placeholder="Exemple : entretien prévu lundi..."><?= htmlspecialchars($_POST['notes'] ?? '') ?></textarea>

        <button type="submit" class="btn-primary">Ajouter</button>
        <a href="index.php">Annuler</a>
    </form>
</div>
</body>
</html>