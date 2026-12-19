<?php
declare(strict_types=1);

$allowed = [
    'singleton.puml' => 'Singleton',
    'factory.puml' => 'Factory Method',
    'mvc.puml' => 'Model-View-Controller',
];

$file = (string)($_GET['file'] ?? '');
if (!isset($allowed[$file])) {
    http_response_code(404);
    $title = 'Исходник не найден';
    $content = 'Запрошенный файл отсутствует или не разрешён для просмотра.';
} else {
    $title = 'Код диаграммы: ' . $allowed[$file];
    $path = __DIR__ . '/diagrams/' . $file;
    $content = is_readable($path) ? (string)file_get_contents($path) : 'Файл недоступен.';
}
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></title>
    <link rel="stylesheet" href="../lab-style.css">
    <style>
        .source-view { max-width: 1000px; margin: 24px auto; padding: 0 16px; }
        pre { white-space: pre-wrap; overflow-wrap: anywhere; padding: 20px; border-radius: 12px; }
        .back-link { margin-top: 20px; }
    </style>
</head>
<body>
    <main class="source-view">
        <h1><?= htmlspecialchars($title, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></h1>
        <pre><?= htmlspecialchars($content, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></pre>
        <p class="back-link"><a href="diagrams.html">Назад к диаграммам</a></p>
    </main>
</body>
</html>
