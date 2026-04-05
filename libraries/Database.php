<?php
class Database
{
    private string $host = DB_HOST;
    private string $db = DB_NAME;
    private string $user = DB_USER;
    private string $pass = DB_PASS;
    public function pdo(): PDO
    {
        static $pdo = null;
        if ($pdo) return $pdo;
        $dsn = "mysql:host={$this->host};dbname={$this->db};charset=utf8mb4";
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ];
        $pdo = new PDO($dsn, $this->user, $this->pass, $options);
        return $pdo;
    }
}
