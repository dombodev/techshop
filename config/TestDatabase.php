<?php

namespace Config;

use PDO;

class TestDatabase extends Database
{
    private string $driver;
    private string $host;
    private string $username;
    private string $password;
    private string $database;
    private string $port;
    private string $charset;

    public function __construct()
    {
        $this->driver = getenv('DB_CONNECTION_DRIVER') !== false ?
             getenv('DB_CONNECTION_DRIVER') : $_ENV['DB_CONNECTION_DRIVER'];
        $this->host = getenv('DB_HOST') !== false ? getenv('DB_HOST') : $_ENV['DB_HOST'];
        $this->username = getenv('MYSQL_USER') !== false  ? getenv('MYSQL_USER') : $_ENV['MYSQL_USER'];
        $this->password = getenv('MYSQL_PASSWORD') !== false ? getenv('MYSQL_PASSWORD') : $_ENV['MYSQL_PASSWORD'];
        $this->database = getenv('MYSQL_DATABASE') !== false ? getenv('MYSQL_DATABASE') : $_ENV['MYSQL_DATABASE'];
        $this->port = getenv('DB_PORT') !== false ? getenv('DB_PORT') : $_ENV['DB_PORT'];
        // $this->charset = 'utf8';
        // var_dump($this->username);
        parent::__construct($this->driver, $this->host, $this->username, $this->password, $this->database, $this->port);
    }
}
