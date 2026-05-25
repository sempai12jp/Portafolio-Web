<?php
$pdo = new PDO('sqlite:C:/Users/pedro/Downloads/Portafolio/portfolio.db');
$rows = $pdo->query('SELECT nombre, correo, asunto, mensaje, created_at FROM messages ORDER BY id DESC LIMIT 5')->fetchAll(PDO::FETCH_ASSOC);
foreach ($rows as $row) {
    echo json_encode($row, JSON_UNESCAPED_UNICODE), PHP_EOL;
}
