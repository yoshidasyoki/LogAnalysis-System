<?php

namespace SrcTest;

use PHPUnit\Framework\TestCase;
use Src\RankingSearcher;
use Src\DBConnector;

class RankingSearcherTest extends TestCase
{
    // wiki_logテーブルが存在することを確認してからこのテストは実行すること
    public function testSearch(): void
    {
        $dbh = new DBConnector()->connectDB('db', 'dev_user', 'pass', 'log');
        $ranking = new RankingSearcher($dbh);

        $top1 = ['page_title' => 'メインページ', 'count_views' => 10840,];
        $top2 = ['page_title' => '髙橋真梨子', 'count_views' => 5283,];
        $top3 = ['page_title' => '玉置浩二', 'count_views' => 4061,];
        $this->assertSame($top1, $ranking->search('ja 3')[0]);
        $this->assertSame($top2, $ranking->search('ja 3')[1]);
        $this->assertSame($top3, $ranking->search('ja 3')[2]);
    }
}
