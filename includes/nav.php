<nav class="navbar">
    <a href="dashboard.php" class="nav-logo">Stage Manager</a>
    <div class="nav-links">
        <a href="dashboard.php">Dashboard</a>
        <a href="index.php">Candidatures</a>
        <a href="add.php">+ Nouvelle</a>
        <span class="nav-user">Bonjour, <?= htmlspecialchars($_SESSION['user_name'] ?? 'Utilisateur') ?></span>
        <a href="logout.php" class="btn-logout">Déconnexion</a>
    </div>
</nav>