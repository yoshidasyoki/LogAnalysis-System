<?php

namespace SrcTest;

use PHPUnit\Framework\TestCase;
use Src\DataImporter;
use Src\DBConnector;
use PDOException;
use UnexpectedValueException;

class DataImporterTest extends TestCase
{
    public function testImportLogData(): void
    {
        $dbh = new DBConnector()->connectDB('db', 'dev_user', 'pass', 'log');
        $dataImporter = new DataImporter($dbh);

        # データの読み込みに成功したときの挙動はこちらのコードで確認
        $dataImporter->importLogData();
        $recodeNum = count($dbh->query('SELECT * FROM wiki_log LIMIT 1')->fetchAll());
        $this->assertSame(1, $recodeNum);

        # データの読み込み失敗したときの挙動はこちらのコードで確認
        # 設定されているログファイルがない or 2件以上登録されているときのエラー確認
        // $this->expectException(UnexpectedValueException::class);
        // $dataImporter->importLogData();
        # 読み込みによるエラー時の挙動確認(実行時にはコード内のSQL文でエラーが起きるように書き換えるなどして検証する)
        // $this->expectException(PDOException::class);
        // $dataImporter->importLogData();
        # 特殊文字を含んだファイルは読み込まないよう動作するか確認
        # (log_filesディレクトリ下に特殊文字を含むファイルに差し替えて実行する)
        // $this->expectException(UnexpectedValueException::class);
        // $dataImporter->importLogData();
    }
}
