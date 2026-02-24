<?php include __DIR__ . '/templates/header.php'; ?>

<h2>Home</h2>

<p>Welcome, <?php echo htmlspecialchars((string)($_SESSION['user'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></p>

<p><a href="index.php?action=logout">Logout</a></p>

<?php include __DIR__ . '/templates/footer.php'; ?>
