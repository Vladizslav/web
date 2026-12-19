<?php
	namespace Core;

	require_once __DIR__ . '/../project/config/SECRETS.php';

	class Model
	{
		private static $link;
		
		public function __construct()
		{
			if (!self::$link && isset($GLOBALS['pdo'])) {
				self::$link = $GLOBALS['pdo'];
			}
		}
		
		protected function findOne($query)
		{
			$result = self::$link->query($query);
			return $result ? ($result->fetch(\PDO::FETCH_ASSOC) ?: null) : null;
		}
		
		protected function findMany($query)
		{
			$result = self::$link->query($query);
			return $result ? $result->fetchAll(\PDO::FETCH_ASSOC) : [];
		}
	}
