<?php

namespace App\Classes;

class Database
{
    private string $driver;
    private string $host;
    private string $username;
    private string $password;
    private string $database;
    private string $port;
    private string $charset;
    private \PDO $pdo;

    public function __construct(
        string $driver,
        string $host,
        string $username,
        string $password,
        string $database,
        string $port,
        string $charset = 'utf8'
    ) {
        $this->driver = $driver;
        $this->host = $host;
        $this->username = $username;
        $this->password = $password;
        $this->database = $database;
        $this->port = $port;
        $this->charset = $charset;

        $this->connect();
    }

    /**
     * Connect to the database or fail
     */
    private function connect(): void
    {
        $dsn = "{$this->driver}:host={$this->host};
            dbname={$this->database};
            port={$this->port};
            charset={$this->charset}";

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
    public function query(string $sql, array $params = []): \PDOStatement
    {
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);

        return $stmt;
    }
}
