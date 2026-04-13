<?php
require 'auth.php'; requireLogin();
require 'db.php';
$uid = currentUser();

$status  = $_GET['status']  ?? '';
$company = $_GET['company'] ?? '';
$search  = $_GET['search']  ?? '';
$date    = $_GET['date']    ?? '';

$where = ["user_id = ?"];
$params = [$uid];

if ($status)  { $where[] = "status = ?";       $params[] = $status; }
if ($company) { $where[] = "company = ?";      $params[] = $company; }
if ($search)  { $where[] = "(company LIKE ? OR position LIKE ?)"; $params[] = "%$search%"; $params[] = "%$search%"; }
if ($date)    { $where[] = "apply_date = ?";   $params[] = $date; }

$sql = "SELECT * FROM applications WHERE " . implode(' AND ', $where) . " ORDER BY apply_date DESC LIMIT 100";
$stmt = $conn->prepare($sql);
$stmt->execute($params);
$apps = $stmt->fetchAll(PDO::FETCH_ASSOC);

 
$companies = $conn->prepare("SELECT DISTINCT company FROM applications WHERE user_id = ? ORDER BY company");
$companies->execute([$uid]);
$companiesList = $companies->fetchAll(PDO::FETCH_COLUMN);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8"><title>Mes candidatures</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<?php include 'includes/nav.php'; ?>
<div class="container">
    <div class="page-header">
        <h1>Mes candidatures</h1>
        <a href="add.php" class="btn-primary">+ Ajouter</a>
    </div>

     
    <form method="GET" class="filter-bar">
        <input type="text" name="search" placeholder="Rechercher entreprise / poste..." value="<?= htmlspecialchars($search) ?>">
        <select name="status">
            <option value="">Tous les statuts</option>
            <?php foreach (['envoyée','en attente','acceptée','refusée'] as $st): ?>
                <option value="<?= $st ?>" <?= $status===$st ? 'selected' : '' ?>><?= ucfirst($st) ?></option>
            <?php endforeach; ?>
        </select>
        <select name="company">
            <option value="">Toutes les entreprises</option>
            <?php foreach ($companiesList as $c): ?>
                <option value="<?= htmlspecialchars($c) ?>" <?= $company===$c ? 'selected' : '' ?>><?= htmlspecialchars($c) ?></option>
            <?php endforeach; ?>
        </select>
        <input type="date" name="date" value="<?= $date ?>">
        <button type="submit">Filtrer</button>
        <a href="index.php" class="btn-reset">Réinitialiser</a>
    </form>

   
    <?php if (empty($apps)): ?>
        <p class="empty">Aucune candidature trouvée.</p>
    <?php else: ?>
        <div class="cards-grid">
        <?php foreach ($apps as $app): ?>
            <div class="app-card <?= $app['status'] ?>">
                <div class="card-header">
                    <strong><?= htmlspecialchars($app['company']) ?></strong>
                    <span class="badge <?= $app['status'] ?>"><?= $app['status'] ?></span>
                </div>
                <div class="card-pos"><?= htmlspecialchars($app['position']) ?></div>
                <div class="card-date">Envoyée le <?= date('d/m/Y', strtotime($app['apply_date'])) ?></div>
                <?php if ($app['followup_date']): ?>
                    <div class="card-followup">Relance prévue : <?= date('d/m/Y', strtotime($app['followup_date'])) ?></div>
                <?php endif; ?>
                <div class="card-actions">
                    <a href="view.php?id=<?= $app['id'] ?>">Voir</a>
                    <a href="edit.php?id=<?= $app['id'] ?>">Modifier</a>
                    <a href="delete.php?id=<?= $app['id'] ?>" onclick="return confirm('Supprimer ?')" class="danger">Supprimer</a>
                </div>
            </div>
        <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
</body>
</html>