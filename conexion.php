<?php
session_start();

define('DB_PATH', __DIR__ . '/portfolio.db');

function get_pdo(): PDO
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $pdo = new PDO('sqlite:' . DB_PATH);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

    $pdo->exec('PRAGMA journal_mode = WAL;');
    $pdo->exec('PRAGMA foreign_keys = ON;');

    $pdo->exec(
        'CREATE TABLE IF NOT EXISTS admins (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            username TEXT NOT NULL UNIQUE,
            password_hash TEXT NOT NULL,
            role TEXT NOT NULL DEFAULT "admin"
        )'
    );

    $pdo->exec(
        'CREATE TABLE IF NOT EXISTS site_config (
            config_key TEXT PRIMARY KEY,
            config_value TEXT NOT NULL
        )'
    );

    $pdo->exec(
        'CREATE TABLE IF NOT EXISTS messages (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            nombre TEXT NOT NULL,
            correo TEXT NOT NULL,
            asunto TEXT NOT NULL,
            mensaje TEXT NOT NULL,
            created_at TEXT NOT NULL
        )'
    );

    ensure_defaults($pdo);

    return $pdo;
}

function ensure_defaults(PDO $pdo): void
{
    $adminCount = (int) $pdo->query('SELECT COUNT(*) FROM admins')->fetchColumn();

    if ($adminCount === 0) {
        $stmt = $pdo->prepare('INSERT INTO admins (username, password_hash, role) VALUES (:username, :password_hash, :role)');
        $stmt->execute([
            ':username' => 'admin',
            ':password_hash' => password_hash('admin123', PASSWORD_BCRYPT),
            ':role' => 'admin'
        ]);
    }

    $existingKeys = array_map('strval', $pdo->query('SELECT config_key FROM site_config')->fetchAll(PDO::FETCH_COLUMN));
    $defaults = get_default_config();

    foreach ($defaults as $key => $value) {
        if (!in_array($key, $existingKeys, true)) {
            $stmt = $pdo->prepare('INSERT INTO site_config (config_key, config_value) VALUES (:config_key, :config_value)');
            $stmt->execute([
                ':config_key' => $key,
                ':config_value' => json_encode($value, JSON_UNESCAPED_UNICODE)
            ]);
        }
    }
}

function get_default_config(): array
{
    return [
        'hero_title' => 'Diseño experiencias web modernas, limpias y funcionales.',
        'hero_intro' => "Creo sitios y aplicaciones que combinan tecnología, diseño y una buena experiencia de usuario. Mi enfoque es convertir ideas en soluciones digitales claras y profesionales.",
        'stats' => [
            ['label' => 'Años de experiencia', 'value' => '3+'],
            ['label' => 'Proyectos realizados', 'value' => '12'],
            ['label' => 'Enfoque en calidad', 'value' => '100%']
        ],
        'profile_name' => 'Jean Pierre Mayer Silva',
        'profile_description' => 'Frontend y backend con estilo visual cuidada, creatividad y soluciones prácticas para cada proyecto.',
        'profile_highlights' => [
            'HTML5, CSS3 y JavaScript',
            'PHP y MySQL',
            'Diseño responsive y accesible',
            'Optimización y mantenimiento'
        ],
        'skills' => [
            ['title' => 'Desarrollo web', 'description' => 'Maquetación, interactividad y una experiencia visual clara con buenas prácticas modernas.'],
            ['title' => 'Diseño UI/UX', 'description' => 'Interfaces legibles, coherentes y enfocadas en el usuario final.'],
            ['title' => 'Backend y bases de datos', 'description' => 'Arquitectura básica, formularios, conexión y manejo de datos para soluciones funcionales.']
        ],
        'technologies' => [
            ['name' => 'HTML5', 'percent' => 95],
            ['name' => 'CSS3', 'percent' => 86],
            ['name' => 'JavaScript', 'percent' => 86],
            ['name' => 'PHP', 'percent' => 81],
            ['name' => 'MySQL', 'percent' => 80]
        ],
        'logos' => [
            'img/HTML5_logo_and_wordmark.svg.png',
            'img/CSS3_logo_and_wordmark.svg.png',
            'img/JavaScript-Symbol.png',
            'img/PHP-logo.svg.png',
            'img/bootstrap-5-logo-png_seeklogo-386607.png',
            'img/canva-ai-chip-icon-MAHGckm6hSQ.png'
        ],
        'projects' => [
            [
                'tag' => 'E-Commerce',
                'title' => 'Plataforma de ventas',
                'description' => 'Plataforma de comercio electrónico con carrito, catálogo y administración para gestionar productos y pedidos.',
                'demo' => '#',
                'github' => '#'
            ],
            [
                'tag' => 'Landing Page',
                'title' => 'Campaña promocional',
                'description' => 'Diseño visual centrado en captación, conversión y una navegación clara para campañas digitales.',
                'demo' => '#',
                'github' => '#'
            ],
            [
                'tag' => 'Panel administrativo',
                'title' => 'Gestión de contenido',
                'description' => 'Herramienta interna para administrar usuarios, datos y reportes de forma ordenada y eficiente.',
                'demo' => '#',
                'github' => '#'
            ]
        ],
        'contact_email' => 'jmayer2024@alu.uct.cl',
        'contact_location' => 'Disponible para remoto o presencial',
        'footer_text' => 'Hecho con limpieza, orden y código.',
        'contact_heading' => '¿Tienes un proyecto en mente?',
        'contact_intro' => 'Si quieres una web moderna, funcional y bien organizada, podemos conversar sobre tu siguiente proyecto.'
    ];
}

function load_site_config(): array
{
    $pdo = get_pdo();
    $rows = $pdo->query('SELECT config_key, config_value FROM site_config')->fetchAll();
    $config = get_default_config();

    foreach ($rows as $row) {
        $decoded = json_decode($row['config_value'], true);

        if (json_last_error() === JSON_ERROR_NONE) {
            if (is_string($decoded)) {
                $decoded = stripcslashes($decoded);

                if (strlen($decoded) >= 2 && $decoded[0] === '"' && substr($decoded, -1) === '"') {
                    $decoded = substr($decoded, 1, -1);
                }
            }

            $config[$row['config_key']] = $decoded;
            continue;
        }

        $config[$row['config_key']] = $row['config_value'];
    }

    return $config;
}

function save_site_config(array $config): void
{
    $pdo = get_pdo();
    $stmt = $pdo->prepare('INSERT INTO site_config (config_key, config_value) VALUES (:config_key, :config_value) ON CONFLICT(config_key) DO UPDATE SET config_value = excluded.config_value');

    foreach ($config as $key => $value) {
        $stmt->execute([
            ':config_key' => $key,
            ':config_value' => json_encode($value, JSON_UNESCAPED_UNICODE)
        ]);
    }
}

function get_recent_messages(): array
{
    $pdo = get_pdo();
    return $pdo->query('SELECT id, nombre, correo, asunto, mensaje, created_at FROM messages ORDER BY created_at DESC LIMIT 10')->fetchAll();
}

function delete_message(int $id): void
{
    $pdo = get_pdo();
    $stmt = $pdo->prepare('DELETE FROM messages WHERE id = :id');
    $stmt->execute([':id' => $id]);
}

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function safe_array(array|string|null $value): array
{
    if (is_array($value)) {
        return $value;
    }

    if (is_string($value) && $value !== '') {
        $decoded = json_decode($value, true);
        return is_array($decoded) ? $decoded : [];
    }

    return [];
}

function send_message(PDO $pdo, string $nombre, string $correo, string $asunto, string $mensaje): void
{
    $stmt = $pdo->prepare('INSERT INTO messages (nombre, correo, asunto, mensaje, created_at) VALUES (:nombre, :correo, :asunto, :mensaje, :created_at)');
    $stmt->execute([
        ':nombre' => $nombre,
        ':correo' => $correo,
        ':asunto' => $asunto,
        ':mensaje' => $mensaje,
        ':created_at' => date('Y-m-d H:i:s')
    ]);
}
