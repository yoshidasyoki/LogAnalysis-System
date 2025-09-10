<?php

namespace Src;

use PDO;
use PDOException;

class TableCreator
{
    public function __construct(private PDO $dbh)
    {
    }

    // データを格納するwiki_logテーブルが存在するか確認する
    public function hasTable(): bool
    {
        $tableNames = array_values($this->dbh->query('SHOW TABLES')->fetchAll(PDO::FETCH_ASSOC));
        foreach ($tableNames as $tableName) {
            if (array_values($tableName)[0] === 'wiki_log') {
                return true;
            }
        }
        return false;
    }

    // wiki_logテーブルが存在しない場合にはテーブルを新規作成する
    public function createTable(): void
    {
        if (!$this->hasTable()) {
            try {
                echo 'テーブルを作成しています...' . PHP_EOL;

                $sql = <<<SQL
                    CREATE TABLE wiki_log
                    (domain_code    VARCHAR(50),
                    page_title    VARCHAR(300)    CHARACTER SET binary    NOT NULL,
                    count_views    INTEGER    NOT NULL,
                    total_response_size    INTEGER,
                    PRIMARY KEY (domain_code, page_title))
                SQL;
                $this->dbh->exec($sql);

                echo '作成が完了しました。' . PHP_EOL;
            } catch (PDOException $e) {
                throw new PDOException('テーブルの作成に失敗しました。' . PHP_EOL . "error : {$e->getMessage()}");
            }
        }
        return;
    }
}
