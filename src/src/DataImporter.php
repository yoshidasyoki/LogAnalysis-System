<?php

namespace Src;

use PDO;
use PDOException;
use UnexpectedValueException;

class DataImporter
{
    public function __construct(private PDO $dbh)
    {
    }

    // wiki_logテーブルにログファイルのデータが登録されていなければ読み込みを行う
    public function importLogData(): void
    {
        $logFileName = $this->getFileName();

        if (!$this->hasRecode()) {
            try {
                echo 'ログファイルのデータを読み込んでいます（処理に時間がかかる場合があります）' . PHP_EOL;

                $sql = <<<SQL
                    LOAD DATA INFILE '/var/lib/mysql-files/{$logFileName}'
                    INTO TABLE wiki_log
                    FIELDS TERMINATED BY ' ' ESCAPED BY ''
                SQL;
                $this->dbh->exec($sql);

                echo 'データの読み込みが完了しました。' . PHP_EOL;
            } catch (PDOException $e) {
                throw new PDOException('データの読み込みに失敗しました。' . PHP_EOL . "error : {$e->getMessage()}");
            }
        }
        return;
    }

    // テーブルにデータが登録されているかを調べる
    private function hasRecode(): bool
    {
        $RecodeNum = count($this->dbh->query('SELECT * FROM wiki_log LIMIT 1')->fetchAll());
        return $RecodeNum === 1;
    }

    // 条件が満たされた場合にlog_filesディレクトリ内のファイル名を取得する
    // 条件が満たされない場合は例外処理として扱う
    private function getFileName(): string
    {
        if (!$this->hasOnly1file()) {
            throw new UnexpectedValueException('ログファイルは1件のみ格納してください');
        }
        $logFileName = basename(glob("log_files/*")[0]);
        if ($this->hasNotSpecialChar($logFileName)) {
            throw new UnexpectedValueException('ログデータのファイル名に使用できる文字は英数字、_(アンダーバー)、-(ハイフン)のみです。');
        }
        return $logFileName;
    }

    // ログファイルが1件のみのときに処理を実行させるよう格納件数を調べる
    private function hasOnly1file(): bool
    {
        return count(glob("log_files/*")) === 1;
    }

    // ファイル名に特殊文字がないことを確認する（SQLインジェクションやディレクトリトラバーサル攻撃防止のため）
    private function hasNotSpecialChar(string $logFileName): bool
    {
        return !preg_match('/^[a-zA-Z0-9._-]+$/', $logFileName);
    }
}
