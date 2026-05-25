<?php
require_once __DIR__ . '/conexion.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim((string) ($_POST['usuario'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    $pdo = get_pdo();
    $stmt = $pdo->prepare('SELECT password_hash FROM admins WHERE username = :username');
    $stmt->execute([':username' => $username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, (string) $user['password_hash'])) {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_username'] = $username;
        header('Location: dashboard.php');
        exit;
    }

    $error = 'Usuario o contraseña incorrectos.';
}
?><!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login administrativo</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <main class="container login-shell">
    <section class="dashboard-card auth-card">
      <p class="eyebrow">Acceso administrativo</p>
      <h1>Inicia sesión</h1>
      <p>Usuario por defecto: <strong>admin</strong> · Contraseña: <strong>admin123</strong></p>
      <?php if ($error !== ''): ?>
        <div class="flash error"><?= e($error) ?></div>
      <?php endif; ?>
      <form method="POST" class="contact-form">
        <label>
          Usuario
          <input type="text" name="usuario" required>
        </label>
        <label>
          Contraseña
          <input type="password" name="password" required>
        </label>
        <button type="submit" class="btn btn-primary full-width">Entrar</button>
      </form>
      <p><a href="index.php">Volver al portafolio</a></p>
    </section>
  </main>
</body>
</html>
