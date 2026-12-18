<?php

namespace Ideagrovestudio\BasecoatStarter\Console;

use Ideagrovestudio\BasecoatStarter\BasecoatStyle;
use Ideagrovestudio\BasecoatStarter\ScaffoldException;
use Ideagrovestudio\BasecoatStarter\ScaffoldPlan;
use Ideagrovestudio\BasecoatStarter\ScaffoldPlanner;
use Ideagrovestudio\BasecoatStarter\Stack;
use Ideagrovestudio\BasecoatStarter\StackDetector;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Process;
use Illuminate\Support\Facades\Schema;
use InvalidArgumentException;

use function Laravel\Prompts\confirm;
use function Laravel\Prompts\select;

class InstallCommand extends Command
{
    protected $signature = 'basecoat:install
        {--stack= : blade, livewire, inertia-vue, or inertia-react}
        {--style= : vega, nova, maia, lyra, mira, luma, sera, or rhea}
        {--force : Overwrite conflicting starter files}
        {--composer=global : Composer binary path when not using global composer}';

    protected $description = 'Install the Basecoat starter kit (auth, app shell, dashboard, showcase) into a Laravel 13 app';

    public function handle(): int
    {
        $basePath = $this->laravel->basePath();
        $detector = new StackDetector($basePath);

        $problems = $this->prerequisiteProblems($basePath);

        if ($problems !== []) {
            foreach ($problems as $problem) {
                $this->error($problem);
            }

            return self::FAILURE;
        }

        $stackOption = $this->option('stack');
        $styleOption = $this->option('style');

        try {
            $stack = $stackOption !== null
                ? Stack::fromInput((string) $stackOption)
                : ($this->input->isInteractive()
                    ? Stack::fromInput((string) select(
                        label: 'Which stack should the starter kit use?',
                        options: $detector->labels(),
                        default: 'blade',
                    ))
                    : Stack::Blade);
        } catch (InvalidArgumentException $exception) {
            $this->error($exception->getMessage());

            return self::FAILURE;
        }

        try {
            $style = $styleOption !== null
                ? BasecoatStyle::fromInput((string) $styleOption)
                : ($this->input->isInteractive()
                    ? BasecoatStyle::fromInput((string) select(
                        label: 'Which Basecoat style should the app use?',
                        options: BasecoatStyle::options(),
                        default: 'vega',
                    ))
                    : BasecoatStyle::Vega);
        } catch (InvalidArgumentException $exception) {
            $this->error($exception->getMessage());

            return self::FAILURE;
        }

        $this->line("Stack: {$stack->label()} ({$stack->value})");
        $this->line("Style: {$style->label()} ({$style->value})");

        if ($this->hasInertiaConflict($stack, $detector)) {
            $this->error('Inertia React/Vue is already installed; choose the matching Inertia stack.');

            return self::FAILURE;
        }

        [$existingRouteNames, $hasRootGetRoute] = $this->routerState();

        try {
            $plan = (new ScaffoldPlanner(
                stack: $stack,
                style: $style,
                basePath: $basePath,
                force: (bool) $this->option('force'),
                existingRouteNames: $existingRouteNames,
                hasRootGetRoute: $hasRootGetRoute,
                detector: $detector,
            ))->plan();
        } catch (ScaffoldException $exception) {
            foreach ($exception->problems() as $problem) {
                $this->error($problem);
            }

            return self::FAILURE;
        }

        foreach ($plan->warnings as $warning) {
            $this->warn($warning);
        }

        $commands = $this->commandsFor($plan, $basePath);

        $this->line('Dependencies to install:');

        foreach ($commands as $index => $command) {
            $this->line(($index + 1).'. '.$this->displayCommand($command['display']));
        }

        $confirmed = $this->input->isInteractive()
            ? confirm('Install these dependencies now?', default: true)
            : true;

        if (! $confirmed) {
            $this->line('Installation cancelled; no files were written.');

            return self::SUCCESS;
        }

        foreach ($commands as $command) {
            $pending = Process::path($basePath)->timeout(600);

            if ($command['manager'] === 'composer') {
                $pending = $pending->env(['COMPOSER_MEMORY_LIMIT' => '-1']);
            }

            $result = $pending->run(
                $command['argv'],
                fn (string $type, string $output) => $this->output->write($output),
            );

            if (! $result->successful()) {
                $this->error('Command failed (exit code '.$result->exitCode().'): '.$this->displayCommand($command['display']));
                $this->error('Dependency manifests may already have changed; no starter files were written.');

                return self::FAILURE;
            }
        }

        foreach ($plan->files as $relative => $content) {
            $path = $basePath.'/'.$relative;
            File::ensureDirectoryExists(dirname($path));
            File::put($path, $content);
        }

        $this->info('Starter files written:');

        foreach (array_keys($plan->files) as $relative) {
            $this->line('  - '.$relative);
        }

        $this->line('Next steps:');

        if (! $this->authTablesMigrated()) {
            $this->line('  - php artisan migrate to create the auth tables');
        }

        $this->line('  - npm run build');
        $this->line('  - php artisan serve');
        $this->line('  - php artisan basecoat:style <style> to switch styles');

        return self::SUCCESS;
    }

    /**
     * @return list<string>
     */
    private function prerequisiteProblems(string $basePath): array
    {
        $problems = [];
        $required = [
            'artisan',
            'bootstrap/app.php',
            'composer.json',
            'package.json',
            'resources/css/app.css',
            'routes/web.php',
            'app/Models/User.php',
        ];

        foreach ($required as $item) {
            if (! is_file($basePath.'/'.$item)) {
                $problems[] = "Missing required file: {$item}. Run basecoat:install from a Laravel 13 application root.";
            }
        }

        $version = (string) $this->laravel->version();

        if (! str_starts_with($version, '13.')) {
            $problems[] = "Laravel 13 is required; detected Laravel {$version}.";
        }

        return $problems;
    }

    private function hasInertiaConflict(Stack $stack, StackDetector $detector): bool
    {
        if ($stack === Stack::InertiaVue && $detector->packageHas('@inertiajs/react')) {
            return true;
        }

        if ($stack === Stack::InertiaReact && $detector->packageHas('@inertiajs/vue3')) {
            return true;
        }

        return false;
    }

    /**
     * @return array{0: list<string>, 1: bool}
     */
    private function routerState(): array
    {
        $names = [];
        $hasRootGet = false;

        foreach ($this->laravel['router']->getRoutes()->getRoutes() as $route) {
            $name = $route->getName();

            if (is_string($name) && $name !== '') {
                $names[] = $name;
            }

            if (in_array('GET', $route->methods(), true) && trim($route->uri(), '/') === '') {
                $hasRootGet = true;
            }
        }

        return [array_values(array_unique($names)), $hasRootGet];
    }

    /**
     * @return list<array{manager: string, argv: list<string>, display: string}>
     */
    private function commandsFor(ScaffoldPlan $plan, string $basePath): array
    {
        $composerArgv = $this->composerArgv();
        $npmBinary = $this->packageManager($basePath);
        $commands = [];

        foreach ($plan->installSteps as $step) {
            if ($step['manager'] === 'composer') {
                $argv = array_merge($composerArgv, ['require'], $step['packages'], ['--no-interaction']);
            } else {
                $argv = $this->npmArgv($npmBinary, $step['packages'], $step['dev']);
            }

            $commands[] = [
                'manager' => $step['manager'],
                'argv' => $argv,
                'display' => $argv,
            ];
        }

        return $commands;
    }

    /**
     * @return list<string>
     */
    private function composerArgv(): array
    {
        $composer = $this->option('composer');

        if ($composer === null || $composer === '' || $composer === 'global') {
            return ['composer'];
        }

        return ['php', (string) $composer];
    }

    private function packageManager(string $basePath): string
    {
        if (is_file($basePath.'/bun.lock') || is_file($basePath.'/bun.lockb')) {
            return 'bun';
        }

        if (is_file($basePath.'/pnpm-lock.yaml')) {
            return 'pnpm';
        }

        if (is_file($basePath.'/yarn.lock')) {
            return 'yarn';
        }

        return 'npm';
    }

    /**
     * @param  list<string>  $packages
     * @return list<string>
     */
    private function npmArgv(string $manager, array $packages, bool $dev): array
    {
        return match ($manager) {
            'bun' => $dev ? array_merge(['bun', 'add', '-d'], $packages) : array_merge(['bun', 'add'], $packages),
            'pnpm' => $dev ? array_merge(['pnpm', 'add', '-D'], $packages) : array_merge(['pnpm', 'add'], $packages),
            'yarn' => $dev ? array_merge(['yarn', 'add', '-D'], $packages) : array_merge(['yarn', 'add'], $packages),
            default => $dev
                ? array_merge(['npm', 'install', '--save-dev'], $packages)
                : array_merge(['npm', 'install', '--save'], $packages),
        };
    }

    /**
     * @param  list<string>  $argv
     */
    private function displayCommand(array $argv): string
    {
        return implode(' ', $argv);
    }

    private function authTablesMigrated(): bool
    {
        try {
            return Schema::hasTable('users');
        } catch (\Throwable) {
            return false;
        }
    }
}
