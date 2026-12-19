<?php
/**
 * Файл подключения к базе данных
 * Задание I.4
 * 
 * Этот файл создает PDO соединение с базой данных MySQL
 * и возвращает объект $pdo для использования в моделях
 */

$options = [
    // Режим обработки ошибок: выбрасывать исключения
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    
    // Режим выборки по умолчанию: ассоциативный массив
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    
    // Отключить эмуляцию prepared statements (для безопасности)
    PDO::ATTR_EMULATE_PREPARES   => false,
];


try {
    $secrets = __DIR__ . '/SECRETS.php';
    if (is_file($secrets)) {
        require_once $secrets;
        $dsn = "mysql:host=" . BD_HOST . ";dbname=" . BD_NAME . ";charset=utf8mb4";
        $pdo = new PDO($dsn, BD_USER, BD_PASS, $options);
    } else {
        // Public fallback: keep the coursework runnable without publishing credentials.
        $dataDir = dirname(__DIR__, 2) . '/data';
        if (!is_dir($dataDir)) {
            mkdir($dataDir, 0775, true);
        }
        $pdo = new PDO('sqlite:' . $dataDir . '/lab8.sqlite', null, null, $options);
        $pdo->exec('CREATE TABLE IF NOT EXISTS pages (id INTEGER PRIMARY KEY, title TEXT NOT NULL, text TEXT NOT NULL)');
        $pdo->exec('CREATE TABLE IF NOT EXISTS products (id INTEGER PRIMARY KEY, name TEXT NOT NULL, price REAL NOT NULL, quantity INTEGER NOT NULL, description TEXT NOT NULL)');
        if ((int)$pdo->query('SELECT COUNT(*) FROM pages')->fetchColumn() === 0) {
            $pages = $pdo->prepare('INSERT INTO pages (id, title, text) VALUES (?, ?, ?)');
            foreach ([
                [1, 'Главная страница', 'Демонстрационная страница лабораторной №8.'],
                [2, 'О фреймворке', 'Маршрутизация, контроллеры, модели и представления.'],
                [3, 'Контакты', 'Учебный пример работы с MVC.'],
            ] as $page) { $pages->execute($page); }
        }
        if ((int)$pdo->query('SELECT COUNT(*) FROM products')->fetchColumn() === 0) {
            $products = $pdo->prepare('INSERT INTO products (id, name, price, quantity, description) VALUES (?, ?, ?, ?, ?)');
            foreach ([
                [1, 'product1', 100, 5, 'Демонстрационный продукт 1'],
                [2, 'product2', 200, 6, 'Демонстрационный продукт 2'],
                [3, 'product3', 300, 7, 'Демонстрационный продукт 3'],
            ] as $product) { $products->execute($product); }
        }
    }
} catch (PDOException $e) {
    http_response_code(503);
    die('<h1>База лаборатории временно недоступна</h1><p>Не удалось открыть локальное хранилище данных.</p>');
}

return $pdo;
