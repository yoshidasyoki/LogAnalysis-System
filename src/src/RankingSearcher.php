<?php

namespace Src;

use PDO;

class RankingSearcher extends Searcher
{
    /** @return array<int, array{page_title: string, count_views: int}> */
    public function search(string $input): array
    {
        $inputInfo = $this->getInputInfo($input);

        $sql = <<<SQL
            SELECT page_title, count_views FROM wiki_log
            WHERE domain_code = :domainCode
            ORDER BY count_views DESC
            LIMIT :ranking
        SQL;

        $sth = $this->dbh->prepare($sql);
        $sth->bindValue(':domainCode', $inputInfo['domainCode'], PDO::PARAM_STR);
        $sth->bindValue(':ranking', $inputInfo['ranking'], PDO::PARAM_INT);
        $sth->execute();

        return $sth->fetchAll(PDO::FETCH_ASSOC);
    }

    /** @return array{domainCode: string, ranking: int} */
    private function getInputInfo(string $input): array
    {
        $inputInfo = [];
        $input = explode(" ", trim($input));
        $inputInfo['domainCode'] = $input[0];
        $inputInfo['ranking'] = intval($input[1]);
        return $inputInfo;
    }
}
