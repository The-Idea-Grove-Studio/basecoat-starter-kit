<?php

namespace Ideagrovestudio\BasecoatStarter;

use RuntimeException;

class ScaffoldException extends RuntimeException
{
    /**
     * @param  list<string>  $problems
     */
    public function __construct(private readonly array $problems)
    {
        parent::__construct(implode("\n", $problems));
    }

    /**
     * @return list<string>
     */
    public function problems(): array
    {
        return $this->problems;
    }
}
