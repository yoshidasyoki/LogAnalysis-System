<?php

namespace SrcTest;

use PHPUnit\Framework\TestCase;
use Src\TotalViewsSearcher;
use Src\DBConnector;

class TotalViewsSearcherTest extends TestCase
{
    // wiki_logテーブルが存在することを確認してからこのテストは実行すること
    public function testSearch(): void
    {
        $dbh = new DBConnector()->connectDB('db', 'dev_user', 'pass', 'log');
        $totalViews = new TotalViewsSearcher($dbh);

        $en = ['domain_code' => 'en', 'total_views' => '3488792',];
        $ja = ['domain_code' => 'ja', 'total_views' => '435600',];
        $this->assertSame([$en, $ja], $totalViews->search('ja en'));
    }
}
