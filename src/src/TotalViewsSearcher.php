<?php

namespace Src;

use PDO;

class TotalViewsSearcher extends Searcher
{
    /** @return array<int, array{domain_code: string, total_views: int}> */
    public function search(string $input): array
    {
        $domainCodes = $this->getInputInfo($input);
        $placeholders = substr(str_repeat('?,', count($domainCodes)), 0, -1);

        $sql = <<<SQL
            SELECT domain_code, SUM(count_views) AS total_views FROM wiki_log
            WHERE domain_code IN($placeholders)
            GROUP BY domain_code
            ORDER BY total_views DESC
        SQL;

        $sth = $this->dbh->prepare($sql);
        $sth->execute($domainCodes);

        return $sth->fetchAll(PDO::FETCH_ASSOC);
    }

    /** @return array<string> */
    private function getInputInfo(string $input): array
    {
        return explode(" ", trim($input));
    }
}
