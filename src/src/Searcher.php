<?php

namespace Src;

use PDO;

abstract class Searcher
{
    public function __construct(protected PDO $dbh)
    {
    }

    /** @return array<int, array<string, int|string>> */
    abstract public function search(string $input): array;
}
