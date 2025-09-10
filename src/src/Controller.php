<?php

namespace Src;

class Controller
{
    public function __construct(
        private TableCreator $tableCreator,
        private DataImporter $dataImporter,
        private RankingSearcher $ranking,
        private TotalViewsSearcher $totalViews,
        private Display $display,
    ) {
    }

    public function start(): void
    {
        $this->tableCreator->createTable();
        $this->dataImporter->importLogData();

        while (true) {
            $this->display->menu();
            $inputNum = (int)trim(fgets(STDIN));

            if ($inputNum === 1) {
                $this->display->guide($inputNum);
                $input = trim(fgets(STDIN));
                $results = $this->ranking->search($input);
                $this->display->showRanking($results);
                continue;
            } elseif ($inputNum === 2) {
                $this->display->guide($inputNum);
                $input = trim(fgets(STDIN));
                $results = $this->totalViews->search($input);
                $this->display->showTotalViews($results);
                continue;
            } elseif ($inputNum === 9) {
                $this->display->guide($inputNum);
                return;
            }
            $this->display->guide($inputNum);
        }
    }
}
