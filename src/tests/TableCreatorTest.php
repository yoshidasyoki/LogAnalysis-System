<?php

namespace SrcTest;

use PHPUnit\Framework\TestCase;
use Src\TableCreator;
use Src\DBConnector;
use PDOException;

class TableCreatorTest extends TestCase
{
    // wiki_logテーブルが存在するか否かで以下コメント部分のテストを使い分けること
    public function testHasTable(): void
    {
        $dbh = new DBConnector()->connectDB('db', 'dev_user', 'pass', 'log');
        $tableManager = new TableCreator($dbh);

        # wiki_logテーブルがまだ存在しないときにはこちらのコードで動作確認する
        // $this->assertFalse($tableManager->hasTable());

        # wiki_logテーブルが既に存在するときにはこちらのコードで動作確認する
        $this->assertTrue($tableManager->hasTable());
    }

    public function testCreateTable(): void
    {
        $dbh = new DBConnector()->connectDB('db', 'dev_user', 'pass', 'log');
        $tableManager = new TableCreator($dbh);

        # テーブルの作成に成功したときの挙動はこちらのコードで確認
        $tableManager->createTable();
        $this->assertTrue($tableManager->hasTable());

        # テーブルの作成に失敗したときの挙動はこちらのコードで確認
        # (実行時にはコード内のSQL文でエラーが起きるように書き換えるなどして検証する)
        // $this->expectException(PDOException::class);
        // $tableManager->createTable();
    }
}
