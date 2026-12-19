<?php
	namespace Core;
	
	error_reporting(E_ALL);
	ini_set('display_errors', 'on');

	define('BASE_PATH', '/web/lab8');

	// The original coursework expects a local, private SECRETS.php file for
	// MySQL credentials. It is intentionally not committed or deployed. Keep
	// the public demo page usable instead of exposing a PHP warning/fatal error.
	if (!is_file(__DIR__ . '/project/config/SECRETS.php')) {
		header('Content-Type: text/html; charset=UTF-8');
		echo '<!doctype html><html lang="ru"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Лабораторная №8</title><link rel="stylesheet" href="project/webroot/css/styles.css"></head><body><main class="container"><h1>MVC-фреймворк</h1><p>Демонстрация временно недоступна: локальный файл конфигурации базы данных <code>SECRETS.php</code> не был опубликован вместе с сайтом.</p><p>Код лабораторной и маршрутизация сохранены; для запуска подключите собственный файл конфигурации на сервере.</p><p><a href="../index.html">Вернуться на главную</a></p></main></body></html>';
		exit;
	}

	require_once __DIR__ . '/project/config/connection.php';
	
	spl_autoload_register(function($class) {
		preg_match('#(.+)\\\\(.+?)$#', $class, $match);
		
		$nameSpace = str_replace('\\', DIRECTORY_SEPARATOR, strtolower($match[1]));
		$className = $match[2];
		
		$path = __DIR__ . DIRECTORY_SEPARATOR . $nameSpace . DIRECTORY_SEPARATOR . $className . '.php';
		
		if (file_exists($path)) {
			require_once $path;
			
			if (class_exists($class, false)) {
				return true;
			} else {
				throw new \Exception("Класс $class не найден в файле $path. Проверьте правильность написания имени класса внутри указанного файла.");
			}
		} else {
			throw new \Exception("Для класса $class не найден файл $path. Проверьте наличие файла по указанному пути. Убедитесь, что пространство имен вашего класса совпадает с тем, которое пытается найти фреймворк для данного класса. Например, вы создаете класса модели, но забыли заюзать ее через use. В этом случае вы пытаетесь вызвать класс модели в пространстве имен контроллера, а такого файла нет.");
		}
	});
	
	$routes = require __DIR__ . '/project/config/routes.php';

	// Очистка URI от BASE_PATH, index.php и параметров
	$uri = $_SERVER['REQUEST_URI'];
	$uri = parse_url($uri, PHP_URL_PATH);  // убираем query string (?param=value)
	$uri = str_replace(BASE_PATH, '', $uri);  // убираем /lab8
	$uri = str_replace('/index.php', '', $uri);  // убираем /index.php
	if (empty($uri) || $uri === '') {
		$uri = '/';
	}

	$track = ( new Router )      -> getTrack($routes, $uri);
	$page  = ( new Dispatcher )  -> getPage($track);
	
	echo (new View) -> render($page);
