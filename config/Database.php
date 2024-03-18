<?php

namespace Config;

use PDOStatement;

class Database
{
    private string $host;
    private string $username;
    private string $password;
    private string $database;
    private string $charset;
    private \PDO $pdo;

    public function __construct(
        string $host,
        string $username,
        string $password,
        string $database,
        string $charset
    ) {
        $this->host = $host;
        $this->username = $username;
        $this->password = $password;
        $this->database = $database;
        $this->charset = $charset;

        $this->connect();
    }

    /**
     * Connect to the database or fail
     */
    private function connect(): void
    {
        $dsn = "mysql:host={$this->host};dbname={$this->database};charset={$this->charset}";

        try {
            $this->pdo = new \PDO($dsn, $this->username, $this->password);
            $this->pdo->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);
        } catch (\PDOException $e) {
            die("Connection failed: " . $e->getMessage());
        }
    }

    /**
     * Performs a sql query
     * @param string $sql query
     * @param array<mixed> $params extra parameters
     */
    public function query(string $sql, array $params = []): PDOStatement
    {
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);

        return $stmt;
    }
}
