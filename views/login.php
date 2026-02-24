<?php include __DIR__ . '/templates/header.php'; ?>

<h2>Login</h2>

<?php if (!empty($message)): ?>
    <p class="message"><?php echo htmlspecialchars((string)$message, ENT_QUOTES, 'UTF-8'); ?></p>
<?php endif; ?>

<form method="POST" action="index.php?action=login">
    <label>Email</label>
    <input type="email" name="email" required />

    <label>Password</label>
    <input type="password" name="password" required />

    <button type="submit">Login</button>
</form>

<p><a href="index.php?action=register">Register</a></p>

<?php include __DIR__ . '/templates/footer.php'; ?>
