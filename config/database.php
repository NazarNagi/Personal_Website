<?php
class dbConfig
{
    public function __construct() {}

    public function createPDO()
    {
        $env = $this->loadEnv();
        $host = $env['DB_HOST'] ?? '127.0.0.1';
        $dbname = $env['DB_NAME'] ?? 'pw_db';
        $username = $env['DB_USER'] ?? 'root';
        $password = $env['DB_PASSWORD'] ?? '';

        $dsn = "mysql:host={$host};dbname={$dbname};charset=utf8mb4";

        $pdo = new PDO($dsn, $username, $password, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);

        return $pdo;
    }

    public function loadEnv()
    {
        $envPath = dirname(__DIR__) . '/.env';
        $env = file_exists($envPath) ? parse_ini_file($envPath) : [];
        return $env;
    }
}
