<?php

namespace Config;

class TestDatabase extends Database
{
    private $host;
    private $username;
    private $password;
    private $database;
    private $charset;
    private $pdo;

    public function __construct()
    {
        $this->host = 'localhost';
        $this->username = 'ecommerce_user';
        $this->password = 'P6=Jb8kKQw!wAhX';
        $this->database = 'ecommerce';

        parent::__construct($this->host, $this->username, $this->password, $this->database);
    }
}
