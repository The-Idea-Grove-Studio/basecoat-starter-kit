<?php

namespace Ideagrovestudio\BasecoatStarter\Tests;

use Ideagrovestudio\BasecoatStarter\BasecoatStarterServiceProvider;
use Illuminate\Filesystem\Filesystem;
use Orchestra\Testbench\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    /** @var list<string> */
    private array $fixtureDirs = [];

    protected function getPackageProviders($app): array
    {
        return [
            BasecoatStarterServiceProvider::class,
        ];
    }

    protected function copyFixture(): string
    {
        $directory = sys_get_temp_dir().'/basecoat-starter-'.bin2hex(random_bytes(8));

        (new Filesystem)->copyDirectory(__DIR__.'/Fixtures/laravel13', $directory);

        $this->fixtureDirs[] = $directory;
        $this->app->setBasePath($directory);

        return $directory;
    }

    protected function tearDown(): void
    {
        $files = new Filesystem;

        foreach ($this->fixtureDirs as $directory) {
            $files->deleteDirectory($directory);
        }

        $this->fixtureDirs = [];

        parent::tearDown();
    }
}
