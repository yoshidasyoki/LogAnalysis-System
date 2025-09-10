<?php

namespace Src;

class Display
{
    public function menu(): void
    {
        echo PHP_EOL . '以下の機能を実行できます' . PHP_EOL;
        echo '1. 指定したドメインコードの人気記事を検索する' . PHP_EOL;
        echo '2. 指定したドメインコードの合計ページ閲覧数を表示する' . PHP_EOL;
        echo '9. 終了する' . PHP_EOL;
        echo PHP_EOL . '番号を入力してください：';
    }

    public function guide(int $inputNum): void
    {
        switch ($inputNum) {
            case 1:
                echo '検索したいドメインコードとランキングを入力してください（例：ja 3）' . PHP_EOL;
                break;
            case 2:
                echo '検索したいドメインコードを入力してください（例：ja en）' . PHP_EOL;
                break;
            case 9:
                echo '終了します。' . PHP_EOL;
                break;
            default:
                echo '無効な選択です。' . PHP_EOL;
                break;
        }
    }

    /** @param array<int, array{page_title: string, count_views: int}> $results */
    public function showRanking(array $results): void
    {
        foreach ($results as $result) {
            echo "{$result['page_title']}, {$result['count_views']}" . PHP_EOL;
        }
    }

    /** @param array<int, array{domain_code: string, total_views: int}> $results */
    public function showTotalViews(array $results): void
    {
        foreach ($results as $result) {
            echo "{$result['domain_code']}, {$result['total_views']}" . PHP_EOL;
        }
    }
}
