<?php

namespace Ideagrovestudio\BasecoatStarter;

class ScaffoldPlan
{
    /**
     * @param  array<string, string>  $files  relative path => content
     * @param  list<array{manager: string, packages: list<string>, dev: bool}>  $installSteps
     * @param  list<string>  $warnings
     */
    public function __construct(
        public readonly array $files,
        public readonly array $installSteps,
        public readonly array $warnings = [],
    ) {}
}
