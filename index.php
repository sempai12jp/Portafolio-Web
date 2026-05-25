<?php
require_once __DIR__ . '/conexion.php';

$config = load_site_config();
$stats = safe_array($config['stats'] ?? []);
$highlights = safe_array($config['profile_highlights'] ?? []);
$skills = safe_array($config['skills'] ?? []);
$technologies = safe_array($config['technologies'] ?? []);
$projects = safe_array($config['projects'] ?? []);
$logos = safe_array($config['logos'] ?? []);

$heroTitle = is_string($config['hero_title'] ?? null) ? $config['hero_title'] : get_default_config()['hero_title'];
$heroIntro = is_string($config['hero_intro'] ?? null) ? $config['hero_intro'] : get_default_config()['hero_intro'];
$profileName = is_string($config['profile_name'] ?? null) ? $config['profile_name'] : get_default_config()['profile_name'];
$profileDescription = is_string($config['profile_description'] ?? null) ? $config['profile_description'] : get_default_config()['profile_description'];
$contactEmail = is_string($config['contact_email'] ?? null) ? $config['contact_email'] : get_default_config()['contact_email'];
$contactLocation = is_string($config['contact_location'] ?? null) ? $config['contact_location'] : get_default_config()['contact_location'];
$contactHeading = is_string($config['contact_heading'] ?? null) ? $config['contact_heading'] : get_default_config()['contact_heading'];
$contactIntro = is_string($config['contact_intro'] ?? null) ? $config['contact_intro'] : get_default_config()['contact_intro'];
$footerText = is_string($config['footer_text'] ?? null) ? $config['footer_text'] : get_default_config()['footer_text'];

$successMessage = isset($_GET['sent']) ? 'Mensaje enviado correctamente.' : '';
$errorMessage = isset($_GET['error']) ? 'Completa todos los campos y valida el correo.' : '';
?><!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($profileName) ?> | Portafolio</title>
  <meta name="description" content="Portafolio profesional autoadministrable.">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header class="site-header">
    <div class="container nav-shell">
      <a href="#" class="logo"><?= e($profileName) ?></a>
      <nav class="top-nav">
        <a href="#bio">Biografía</a>
        <a href="#skills">Habilidades</a>
        <a href="#tech">Tecnologías</a>
        <a href="#projects">Proyectos</a>
        <a href="#contact">Contacto</a>
      </nav>
      <a href="login.php" class="nav-button">Login</a>
    </div>
  </header>

  <main>
    <?php if ($successMessage !== ''): ?>
      <div class="container"><div class="flash success"><?= e($successMessage) ?></div></div>
    <?php endif; ?>
    <?php if ($errorMessage !== ''): ?>
      <div class="container"><div class="flash error"><?= e($errorMessage) ?></div></div>
    <?php endif; ?>

    <section id="bio" class="hero-section">
      <div class="container hero-grid">
        <div class="hero-copy">
          <p class="eyebrow">Desarrollador web full-stack</p>
          <h1><?= e($heroTitle) ?></h1>
          <p class="hero-intro"><?= nl2br(e($heroIntro)) ?></p>
          <div class="hero-actions">
            <a href="#projects" class="btn btn-primary">Ver proyectos</a>
            <a href="#contact" class="btn btn-secondary">Contactarme</a>
          </div>
          <div class="hero-stats">
            <?php foreach ($stats as $stat): ?>
              <div>
                <strong><?= e((string) ($stat['value'] ?? '')) ?></strong>
                <span><?= e((string) ($stat['label'] ?? '')) ?></span>
              </div>
            <?php endforeach; ?>
          </div>
        </div>

        <aside class="profile-card">
          <div class="avatar">JPM</div>
          <h2><?= e($profileName) ?></h2>
          <p><?= nl2br(e($profileDescription)) ?></p>
          <ul>
            <?php foreach ($highlights as $highlight): ?>
              <li><?= e((string) $highlight) ?></li>
            <?php endforeach; ?>
          </ul>
        </aside>
      </div>
    </section>

    <section id="skills" class="info-section">
      <div class="container section-head">
        <div>
          <p class="eyebrow">Habilidades</p>
          <h2>Lo que puedo ofrecer</h2>
        </div>
        <p class="section-text">Trabajo con una mezcla de tecnología y diseño para entregar proyectos visuales, rápidos y fáciles de usar.</p>
      </div>
      <div class="container skill-grid">
        <?php foreach ($skills as $skill): ?>
          <article class="info-card">
            <h3><?= e((string) ($skill['title'] ?? '')) ?></h3>
            <p><?= nl2br(e((string) ($skill['description'] ?? ''))) ?></p>
          </article>
        <?php endforeach; ?>
      </div>
    </section>

    <section id="tech" class="tech-section">
      <div class="container">
        <div class="section-head compact">
          <div>
            <p class="eyebrow">Tecnologías</p>
            <h2>Tecnologías dominadas</h2>
          </div>
          <p class="section-text">Estas son las tecnologías con las que trabajo y el nivel de dominio en cada una.</p>
        </div>
        <div class="progress-list">
          <?php foreach ($technologies as $technology): ?>
            <div class="progress-item">
              <div class="progress-top">
                <span><?= e((string) ($technology['name'] ?? '')) ?></span>
                <strong><?= e((string) ($technology['percent'] ?? '0')) ?>%</strong>
              </div>
              <div class="bar"><span style="width:<?= e((string) ($technology['percent'] ?? '0')) ?>%"></span></div>
            </div>
          <?php endforeach; ?>
        </div>
        <div class="logo-strip">
          <?php foreach ($logos as $logo): ?>
            <img src="<?= e((string) $logo) ?>" alt="Logo">
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <section id="projects" class="projects-section">
      <div class="container">
        <div class="section-head">
          <div>
            <p class="eyebrow">Proyectos</p>
            <h2>Proyectos destacados</h2>
          </div>
          <p class="section-text">Algunos trabajos enfocados en comercio, landing pages y paneles de administración.</p>
        </div>
        <div class="projects-grid">
          <?php foreach ($projects as $project): ?>
            <article class="project-card">
              <span class="project-tag"><?= e((string) ($project['tag'] ?? '')) ?></span>
              <h3><?= e((string) ($project['title'] ?? '')) ?></h3>
              <p><?= nl2br(e((string) ($project['description'] ?? ''))) ?></p>
              <div class="project-actions">
                <?php if (!empty($project['demo'])): ?><a href="<?= e((string) $project['demo']) ?>" class="btn btn-primary" target="_blank" rel="noreferrer">Demo</a><?php endif; ?>
                <?php if (!empty($project['github'])): ?><a href="<?= e((string) $project['github']) ?>" class="btn btn-secondary" target="_blank" rel="noreferrer">GitHub</a><?php endif; ?>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <section id="contact" class="contact-section">
      <div class="container contact-grid">
        <div>
          <p class="eyebrow">Contacto</p>
          <h2><?= e($contactHeading) ?></h2>
          <p class="section-text"><?= e($contactIntro) ?></p>
          <div class="contact-meta">
            <p><strong>Email:</strong> <?= e($contactEmail) ?></p>
            <p><strong>Ubicación:</strong> <?= e($contactLocation) ?></p>
          </div>
        </div>

        <form class="contact-form" action="send.php" method="POST">
          <label>
            Nombre
            <input type="text" name="nombre" placeholder="Tu nombre" required>
          </label>
          <label>
            Correo
            <input type="email" name="correo" placeholder="correo@ejemplo.com" required>
          </label>
          <label>
            Asunto
            <input type="text" name="asunto" placeholder="Sobre qué quieres hablar" required>
          </label>
          <label>
            Mensaje
            <textarea name="mensaje" rows="5" placeholder="Cuéntame brevemente tu proyecto" required></textarea>
          </label>
          <button type="submit" class="btn btn-primary full-width">Enviar mensaje</button>
        </form>
      </div>
    </section>
  </main>

  <footer class="site-footer">
    <div class="container footer-wrap">
      <p>© 2026 <?= e($profileName) ?>. Todos los derechos reservados.</p>
      <p><?= e($footerText) ?></p>
    </div>
  </footer>
</body>
</html>
