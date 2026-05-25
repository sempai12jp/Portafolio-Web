<?php
require_once __DIR__ . '/conexion.php';

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

$config = load_site_config();
$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_config'])) {
    $editableFields = [
        'hero_title',
        'hero_intro',
        'profile_name',
        'profile_description',
        'contact_heading',
        'contact_intro',
        'contact_email',
        'contact_location',
        'footer_text'
    ];

    foreach ($editableFields as $field) {
        $config[$field] = trim((string) ($_POST[$field] ?? ''));
    }

    save_site_config($config);
    $message = 'Contenido actualizado correctamente.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_message_id'])) {
    $deleteId = (int) ($_POST['delete_message_id'] ?? 0);

    if ($deleteId > 0) {
        delete_message($deleteId);
        $message = 'Mensaje eliminado correctamente.';
    } else {
        $error = 'No se pudo eliminar el mensaje.';
    }
}

$messages = get_recent_messages();
?><!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Administrativo</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header class="site-header">
    <div class="container nav-shell">
      <div>
        <div class="logo">Dashboard Administrativo</div>
        <small>Sesión activa: <?= e($_SESSION['admin_username'] ?? 'admin') ?></small>
      </div>
      <div class="dashboard-actions">
        <a href="index.php" class="nav-button">Volver al sitio</a>
        <a href="logout.php" class="btn btn-secondary">Cerrar sesión</a>
      </div>
    </div>
  </header>

  <main class="container dashboard-shell">
    <?php if ($message !== ''): ?>
      <div class="flash success"><?= e($message) ?></div>
    <?php endif; ?>
    <?php if ($error !== ''): ?>
      <div class="flash error"><?= e($error) ?></div>
    <?php endif; ?>

    <div class="dashboard-grid">
      <section class="dashboard-card">
        <p class="eyebrow">Editar contenido</p>
        <h2>Contenido del portafolio</h2>
        <p>Este panel está pensado para que cualquier persona pueda actualizar textos importantes sin tocar el código.</p>

        <form method="POST" class="dashboard-form">
          <label>
            Nombre del portafolio
            <input type="text" name="profile_name" value="<?= e((string) ($config['profile_name'] ?? '')) ?>" required>
          </label>

          <label>
            Título principal
            <input type="text" name="hero_title" value="<?= e((string) ($config['hero_title'] ?? '')) ?>" required>
          </label>

          <label>
            Texto de bienvenida
            <textarea name="hero_intro" rows="4" required><?= e((string) ($config['hero_intro'] ?? '')) ?></textarea>
          </label>

          <label>
            Descripción personal
            <textarea name="profile_description" rows="4" required><?= e((string) ($config['profile_description'] ?? '')) ?></textarea>
          </label>

          <label>
            Título del formulario
            <input type="text" name="contact_heading" value="<?= e((string) ($config['contact_heading'] ?? '')) ?>" required>
          </label>

          <label>
            Texto del formulario
            <textarea name="contact_intro" rows="3" required><?= e((string) ($config['contact_intro'] ?? '')) ?></textarea>
          </label>

          <label>
            Correo de contacto
            <input type="email" name="contact_email" value="<?= e((string) ($config['contact_email'] ?? '')) ?>" required>
          </label>

          <label>
            Ubicación
            <input type="text" name="contact_location" value="<?= e((string) ($config['contact_location'] ?? '')) ?>" required>
          </label>

          <label>
            Texto del footer
            <input type="text" name="footer_text" value="<?= e((string) ($config['footer_text'] ?? '')) ?>" required>
          </label>

          <button type="submit" name="save_config" class="btn btn-primary">Guardar cambios</button>
        </form>
      </section>

      <section class="dashboard-card">
        <p class="eyebrow">Mensajes</p>
        <h2>Mensajes recientes</h2>
        <p>Este panel es útil para revisar las consultas del formulario sin tocar el código del sitio.</p>

        <?php if ($messages === []): ?>
          <div class="empty-state">
            <p>No hay mensajes aún.</p>
          </div>
        <?php else: ?>
          <div class="message-list">
            <?php foreach ($messages as $messageRow): ?>
              <article class="message-item">
                <p><strong><?= e((string) ($messageRow['nombre'] ?? '')) ?></strong> · <?= e((string) ($messageRow['correo'] ?? '')) ?></p>
                <p><strong>Asunto:</strong> <?= e((string) ($messageRow['asunto'] ?? '')) ?></p>
                <p><?= nl2br(e((string) ($messageRow['mensaje'] ?? ''))) ?></p>
                <small><?= e((string) ($messageRow['created_at'] ?? '')) ?></small>

                <form method="POST" class="delete-message-form">
                  <input type="hidden" name="delete_message_id" value="<?= e((string) ($messageRow['id'] ?? '0')) ?>">
                  <button type="submit" class="btn btn-danger">Eliminar</button>
                </form>
              </article>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </section>
    </div>
  </main>
</body>
</html>
