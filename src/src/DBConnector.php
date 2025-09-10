<?php

namespace Src;

use PDOException;
use PDO;

class DBConnector
{
    public function connectDB(string $hostname, string $user, string $pass, string $database): PDO
    {
        try {
            $dbh = new PDO("mysql:host=$hostname;dbname=$database", $user, $pass);
            echo 'データベースに接続しました。' . PHP_EOL;
            return $dbh;
        } catch (PDOException $e) {
            throw new PDOException('データベースに接続できませんでした。' . PHP_EOL . "error : {$e->getMessage()}");
        }
    }
}
