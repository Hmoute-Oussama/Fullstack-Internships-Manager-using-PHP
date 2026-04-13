<?php
require 'auth.php'; requireLogin();
require 'db.php';
$uid = currentUser();

 
$stats = $conn->prepare("
    SELECT
        COUNT(*) as total,
        SUM(status='acceptée')  as accepted,
        SUM(status='refusée')   as refused,
        SUM(status='en attente') as pending,
        SUM(status='envoyée')   as sent
    FROM applications WHERE user_id = ?
");
$stats->execute([$uid]);
$s = $stats->fetch(PDO::FETCH_ASSOC);

 
$reminders = $conn->prepare("
    SELECT * FROM applications
    WHERE user_id = ?
      AND status IN ('envoyée','en attente')
      AND apply_date < DATE_SUB(NOW(), INTERVAL 14 DAY)
    ORDER BY apply_date ASC
");
$reminders->execute([$uid]);
$remind = $reminders->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link rel="stylesheet" href="assets/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
</head>
<body>
<?php include 'includes/nav.php'; ?>
<div class="container">
    <h1>Tableau de bord — Bonjour, <?= htmlspecialchars($_SESSION['user_name']) ?></h1>

 
    <div class="stat-grid">
        <div class="stat-card"><span class="stat-num"><?= $s['total'] ?></span><span>Total</span></div>
        <div class="stat-card sent"><span class="stat-num"><?= $s['sent'] ?></span><span>Envoyées</span></div>
        <div class="stat-card pending"><span class="stat-num"><?= $s['pending'] ?></span><span>En attente</span></div>
        <div class="stat-card accepted"><span class="stat-num"><?= $s['accepted'] ?></span><span>Acceptées</span></div>
        <div class="stat-card refused"><span class="stat-num"><?= $s['refused'] ?></span><span>Refusées</span></div>
    </div>
 
    <div class="chart-box">
        <canvas id="statChart" height="120"></canvas>
    </div>

   
    <?php if (!empty($remind)): ?>
    <div class="reminder-box">
        <h2>⏰ Rappels — sans réponse depuis +14 jours</h2>
        <?php foreach ($remind as $r): ?>
            <div class="reminder-item">
                <strong><?= htmlspecialchars($r['company']) ?></strong> — <?= htmlspecialchars($r['position']) ?>
                <span class="date">(envoyée le <?= date('d/m/Y', strtotime($r['apply_date'])) ?>)</span>
                <a href="view.php?id=<?= $r['id'] ?>">Voir</a>
            </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>

<script>
new Chart(document.getElementById('statChart'), {
    type: 'doughnut',
    data: {
        labels: ['Envoyées', 'En attente', 'Acceptées', 'Refusées'],
        datasets: [{
            data: [<?= $s['sent'] ?>, <?= $s['pending'] ?>, <?= $s['accepted'] ?>, <?= $s['refused'] ?>],
            backgroundColor: ['#74b9ff','#ffeaa7','#55efc4','#ff7675'],
            borderWidth: 2
        }]
    },
    options: { plugins: { legend: { position: 'bottom' } } }
});
</script>
</body>
</html>