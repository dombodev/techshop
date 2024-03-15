<?php

namespace App\Models;

use Config\Database;
use DateTime;

class Product
{
    protected int $id;
    protected string $name;
    protected float $price;
    protected string $description;
    protected string $image;
    protected int $reviews;
    protected float $rating;
    protected DateTime $createTime;

    private Database $database;
    public function __construct(Database $database)
    {
        $this->database = $database;
    }


    public function select($sql, $params = []): array
    {
        $stmt = $this->database->query($sql, $params);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function insert($table, $data)
    {
        $columns = implode(", ", array_keys($data));
        $values = ":" . implode(", :", array_keys($data));

        $sql = "INSERT INTO $table ($columns) VALUES ($values)";
        $this->database->query($sql, $data);
    }

    // public function update($table, $data, $where) {
    //     $set = [];
    //     foreach ($data as $key => $value) {
    //         $set[] = "$key = :$key";
    //     }

    //     $set = implode(", ", $set);
    //     $sql = "UPDATE $table SET $set WHERE $where";
    //     $this->query($sql, $data);
    // }

    // public function delete($table, $where, $params = []) {
    //     $sql = "DELETE FROM $table WHERE $where";
    //     $this->query($sql, $params);
    // }
}
