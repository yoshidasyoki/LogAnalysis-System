<?php

namespace Src;

use Dotenv\Dotenv;
use PDOException;
use UnexpectedValueException;

class Main
{
    private string $hostname;
    private string $user;
    private string $pass;
    private string $database;

    public function __construct()
    {
        $dotenv = Dotenv::createImmutable(__DIR__);
        $dotenv->load();

        $this->hostname = 'db';
        $this->user = $_ENV['MYSQL_USER'];
        $this->pass = $_ENV['MYSQL_PASSWORD'];
        $this->database = $_ENV['MYSQL_DATABASE'];
    }

    public function start(): void
    {
        try {
            // データベースへ接続
            $dbConnector = new DBConnector();
            $dbh = $dbConnector->connectDB($this->hostname, $this->user, $this->pass, $this->database);

            // Controllerクラスに渡す各インスタンスを初期化(依存性注入を行う)
            $tableCreator = new TableCreator($dbh);
            $dataImporter = new DataImporter($dbh);
            $ranking = new RankingSearcher($dbh);
            $totalViews = new TotalViewsSearcher($dbh);
            $display = new Display();

            $controller = new Controller(
                $tableCreator,
                $dataImporter,
                $ranking,
                $totalViews,
                $display,
            );

            $controller->start();
        } catch (PDOException $e) {
            echo "DB関連のエラー：{$e->getMessage()}" . PHP_EOL;
        } catch (UnexpectedValueException $e) {
            echo "その他のエラー：{$e->getMessage()}" . PHP_EOL;
        }
    }
}
