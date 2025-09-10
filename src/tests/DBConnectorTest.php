<?php

namespace SrcTest;

use PHPUnit\Framework\TestCase;
use Src\DBConnector;
use PDO;
use PDOException;

class DBConnectorTest extends TestCase
{
    public function testConnectDB(): void
    {
        $dbConnector = new DBConnector();
        // データベースに正常に接続できるときの挙動はこちらのコードで確認
        $dbh = $dbConnector->connectDB('db', 'dev_user', 'pass', 'log');
        $this->assertInstanceOf(PDO::class, $dbh);
        // データベースに接続できないときの挙動はこちらのコードで確認
        // $this->expectException(PDOException::class);
        // $dbConnector->connectDB('db_error', 'dev_user', 'pass', 'log');
    }
}
