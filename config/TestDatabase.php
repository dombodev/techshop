<?php

namespace Config;

use PDO;

class TestDatabase extends Database
{
    private string $host;
    private string $username;
    private string $password;
    private string $database;
    private string $charset;

    public function __construct()
    {
        $this->host = 'localhost';
        $this->username = 'ecommerce_user';
        $this->password = 'P6=Jb8kKQw!wAhX';
        $this->database = 'ecommerce';
        $this->charset = 'utf8';

        parent::__construct($this->host, $this->username, $this->password, $this->database, $this->charset);
    }
}
