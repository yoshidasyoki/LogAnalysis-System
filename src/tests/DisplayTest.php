<?php

namespace SrcTest;

use PHPUnit\Framework\TestCase;
use Src\Display;

class DisplayTest extends TestCase
{
    public function testMenu(): void
    {
        $display = new Display();
        $display->menu();

        $expected  = PHP_EOL . '以下の機能を実行できます' . PHP_EOL;
        $expected .= '1. 指定したドメインコードの人気記事を検索する' . PHP_EOL;
        $expected .= '2. 指定したドメインコードの合計ページ閲覧数を表示する' . PHP_EOL;
        $expected .= '9. 終了する' . PHP_EOL;
        $expected .= PHP_EOL . '番号を入力してください：';
        $this->expectOutputString($expected);
    }

    public function testGuideInputNum1(): void
    {
        $display = new Display();

        $inputNum = 1;
        $display->guide($inputNum);
        $expected  = '検索したいドメインコードとランキングを入力してください（例：ja 3）' . PHP_EOL;
        $this->expectOutputString($expected);
    }

    public function testGuideInputNum2(): void
    {
        $display = new Display();

        $inputNum = 2;
        $display->guide($inputNum);
        $expected  = '検索したいドメインコードを入力してください（例：ja en）' . PHP_EOL;
        $this->expectOutputString($expected);
    }

    public function testGuideInputNum9(): void
    {
        $display = new Display();

        $inputNum = 9;
        $display->guide($inputNum);
        $expected  = '終了します。' . PHP_EOL;
        $this->expectOutputString($expected);
    }

    public function testGuideInputNumOther(): void
    {
        $display = new Display();

        $inputNum = 3;
        $display->guide($inputNum);
        $expected  = '無効な選択です。' . PHP_EOL;
        $this->expectOutputString($expected);
    }

    public function testShowRanking(): void
    {
        $display = new Display();

        $top1 = ['page_title' => 'メインページ', 'count_views' => 10840,];
        $top2 = ['page_title' => '髙橋真梨子', 'count_views' => 5283,];
        $top3 = ['page_title' => '玉置浩二', 'count_views' => 4061,];
        $search = [$top1, $top2, $top3];
        $display->showRanking($search);

        $expected  = 'メインページ, 10840' . PHP_EOL;
        $expected .= '髙橋真梨子, 5283' . PHP_EOL;
        $expected .= '玉置浩二, 4061' . PHP_EOL;
        $this->expectOutputString($expected);
    }

    public function testShowTotalViews(): void
    {
        $display = new Display();

        $enResult = ['domain_code' => 'en', 'total_views' => 3488792,];
        $jaResult = ['domain_code' => 'ja', 'total_views' => 435600,];
        $search = [$enResult, $jaResult];
        $display->showTotalViews($search);

        $expected  = 'en, 3488792' . PHP_EOL;
        $expected .= 'ja, 435600' . PHP_EOL;
        $this->expectOutputString($expected);
    }
}
