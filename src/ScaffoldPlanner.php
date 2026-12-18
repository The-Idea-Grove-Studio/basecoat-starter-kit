<?php

namespace Ideagrovestudio\BasecoatStarter;

use FilesystemIterator;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use SplFileInfo;

class ScaffoldPlanner
{
    /**
     * @var list<string>
     */
    public const RESERVED_ROUTE_NAMES = [
        'login',
        'login.store',
        'logout',
        'register',
        'register.store',
        'password.request',
        'password.email',
        'password.reset',
        'password.store',
        'verification.notice',
        'verification.verify',
        'verification.send',
        'dashboard',
        'showcase',
        'settings.profile',
        'settings.profile.update',
        'settings.password',
        'settings.password.update',
    ];

    private string $basePath;

    /**
     * @param  list<string>  $existingRouteNames
     */
    public function __construct(
        private readonly Stack $stack,
        private readonly BasecoatStyle $style,
        string $basePath,
        private readonly bool $force = false,
        private readonly array $existingRouteNames = [],
        private readonly bool $hasRootGetRoute = false,
        private readonly ?StackDetector $detector = null,
    ) {
        $this->basePath = rtrim($basePath, '/');
        $this->detector ??= new StackDetector($this->basePath);
    }

    public function plan(): ScaffoldPlan
    {
        $files = [];
        $problems = [];
        $warnings = [];

        $this->collectStarterFiles($files, $problems);
        $this->patchJsEntry($files, $problems);
        $this->patchCss($files, $problems);
        $this->patchUserModel($files, $problems);
        $this->patchRoutes($files, $problems, $warnings);

        if ($this->stack->usesInertia()) {
            $this->patchBootstrapMiddleware($files, $problems);
            $this->patchViteConfig($files, $problems);
        }

        if ($problems !== []) {
            throw new ScaffoldException(array_values(array_unique($problems)));
        }

        return new ScaffoldPlan(
            files: $files,
            installSteps: $this->installSteps(),
            warnings: $warnings,
        );
    }

    /**
     * @param  array<string, string>  $files
     * @param  list<string>  $problems
     */
    private function collectStarterFiles(array &$files, array &$problems): void
    {
        $conflicts = [];

        foreach ($this->stack->stubDirectories() as $directory) {
            $root = $this->stubPath($directory);

            if (! is_dir($root)) {
                continue;
            }

            $iterator = new RecursiveIteratorIterator(
                new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS),
            );

            /** @var SplFileInfo $file */
            foreach ($iterator as $file) {
                if (! $file->isFile()) {
                    continue;
                }

                $relative = ltrim(str_replace('\\', '/', substr($file->getPathname(), strlen($root) + 1)), '/');

                if (str_starts_with($relative, 'routes/')) {
                    continue;
                }

                if ($directory === 'common' && $this->stack->usesInertia() && str_starts_with($relative, 'resources/views/')) {
                    continue;
                }

                if ($this->stack === Stack::InertiaVue && $relative === 'resources/js/app.js') {
                    continue;
                }

                $content = (string) file_get_contents($file->getPathname());
                $destination = $this->basePath.'/'.$relative;

                if (is_file($destination)) {
                    $existing = (string) file_get_contents($destination);

                    if ($existing === $content) {
                        continue;
                    }

                    if (! $this->force) {
                        $conflicts[] = $relative;

                        continue;
                    }
                }

                $files[$relative] = $content;
            }
        }

        if ($conflicts !== []) {
            $problems[] = 'Conflicting starter files already exist: '.implode(', ', $conflicts).'. Use --force to overwrite them.';
        }
    }

    /**
     * @param  array<string, string>  $files
     * @param  list<string>  $problems
     */
    private function patchJsEntry(array &$files, array &$problems): void
    {
        if ($this->stack === Stack::InertiaReact) {
            return;
        }

        $relative = 'resources/js/app.js';
        $path = $this->basePath.'/'.$relative;

        if ($this->stack === Stack::InertiaVue) {
            $starter = (string) file_get_contents($this->stubPath('inertia-vue/'.$relative));

            if (! is_file($path)) {
                $files[$relative] = $starter;

                return;
            }

            $existing = (string) file_get_contents($path);

            if ($existing === $starter) {
                return;
            }

            $trimmed = trim($existing);

            if ($trimmed === '' || $trimmed === '//') {
                $files[$relative] = $starter;

                return;
            }

            if ($this->force) {
                $files[$relative] = $starter;

                return;
            }

            $problems[] = "Conflicting starter file already exists: {$relative}. Use --force to overwrite it.";

            return;
        }

        $existing = is_file($path) ? (string) file_get_contents($path) : '';

        if (str_contains($existing, 'basecoat-css/all')) {
            return;
        }

        $content = $existing === ''
            ? "import 'basecoat-css/all';\n"
            : "import 'basecoat-css/all';\n".$existing;

        $files[$relative] = $content;
    }

    /**
     * @param  array<string, string>  $files
     * @param  list<string>  $problems
     */
    private function patchCss(array &$files, array &$problems): void
    {
        $relative = 'resources/css/app.css';
        $path = $this->basePath.'/'.$relative;
        $css = is_file($path) ? (string) file_get_contents($path) : '';
        $original = $css;

        $tailwindPattern = '/@import\s+([\'"])tailwindcss\1\s*;/';

        if (! preg_match($tailwindPattern, $css, $tailwindMatch)) {
            $problems[] = "Could not find a Tailwind CSS import in {$relative}. Add @import 'tailwindcss'; and rerun.";

            return;
        }

        $quote = $tailwindMatch[1];
        $basecoatImport = '@import '.$quote.$this->style->import().$quote.';';
        $typesetImport = '@import '.$quote.'basecoat-css/typeset'.$quote.';';
        $stylePattern = '/@import\s+([\'"])basecoat-css\/(?:vega|nova|maia|lyra|mira|luma|sera|rhea)(?:\.css)?\1\s*;/';

        if (preg_match($stylePattern, $css)) {
            $css = preg_replace($stylePattern, $basecoatImport, $css, 1);

            if (! str_contains($css, 'basecoat-css/typeset')) {
                $css = preg_replace(
                    '/'.preg_quote($basecoatImport, '/').'/',
                    $basecoatImport."\n".$typesetImport,
                    $css,
                    1,
                );
            }
        } else {
            $insertion = $basecoatImport."\n".$typesetImport;

            if (str_contains($css, 'basecoat-css/typeset')) {
                $insertion = $basecoatImport;
            }

            $css = preg_replace($tailwindPattern, '$0'."\n".$insertion, $css, 1);
        }

        if ($css !== $original) {
            $files[$relative] = $css;
        }
    }

    /**
     * @param  array<string, string>  $files
     * @param  list<string>  $problems
     */
    private function patchUserModel(array &$files, array &$problems): void
    {
        $relative = 'app/Models/User.php';
        $path = $this->basePath.'/'.$relative;
        $content = is_file($path) ? (string) file_get_contents($path) : '';
        $original = $content;
        $manual = 'Add Illuminate\Contracts\Auth\MustVerifyEmail to app/Models/User.php manually and rerun.';

        if ($content !== '' && preg_match('/^class\s+User\b[^{]*\bimplements\b[^{]*\bMustVerifyEmail\b[^{]*\{/m', $content)) {
            return;
        }

        $import = 'use Illuminate\Contracts\Auth\MustVerifyEmail;';
        $commentedImport = '// use Illuminate\Contracts\Auth\MustVerifyEmail;';

        if (! preg_match('/^use\s+Illuminate\\\\Contracts\\\\Auth\\\\MustVerifyEmail;/m', $content)) {
            if (str_contains($content, $commentedImport)) {
                $content = str_replace($commentedImport, $import, $content);
            } elseif (preg_match('/^namespace\s+[^;]+;/m', $content, $namespaceMatch)) {
                $content = preg_replace(
                    '/^namespace\s+[^;]+;/m',
                    $namespaceMatch[0]."\n\n".$import,
                    $content,
                    1,
                );
            } else {
                $problems[] = $manual;

                return;
            }
        }

        $replaced = false;

        $content = preg_replace_callback(
            '/^class\s+User\b[^{]*?(\s+implements\s+[^{]+?)?(\s*\{)/m',
            function (array $matches) use (&$replaced, $manual, &$problems): string {
                $header = rtrim($matches[0]);
                $bracePosition = strrpos($header, '{');

                if ($bracePosition === false) {
                    $problems[] = $manual;

                    return $matches[0];
                }

                $beforeBrace = rtrim(substr($header, 0, $bracePosition));

                if (preg_match('/\bimplements\s+/i', $beforeBrace)) {
                    $beforeBrace .= ', MustVerifyEmail';
                } else {
                    $beforeBrace .= ' implements MustVerifyEmail';
                }

                $replaced = true;

                return $beforeBrace.' '.ltrim(substr($matches[0], $bracePosition));
            },
            $content,
            1,
        );

        if (! $replaced) {
            $problems[] = $manual;

            return;
        }

        if ($content !== $original) {
            $files[$relative] = $content;
        }
    }

    /**
     * @param  array<string, string>  $files
     * @param  list<string>  $problems
     * @param  list<string>  $warnings
     */
    private function patchRoutes(array &$files, array &$problems, array &$warnings): void
    {
        $webStub = $this->routeStub('routes/web.stub');
        $authStub = $this->routeStub('routes/auth.stub');
        $webPath = $this->basePath.'/routes/web.php';
        $authPath = $this->basePath.'/routes/auth.php';

        $collisions = array_values(array_intersect(self::RESERVED_ROUTE_NAMES, $this->existingRouteNames));
        $replaceRoutes = false;

        if ($collisions !== []) {
            if ($this->force) {
                $replaceRoutes = true;
            } else {
                $problems[] = 'Reserved route names already exist: '.implode(', ', $collisions).'. Use --force to replace routes/web.php and routes/auth.php.';
            }
        }

        if (! $replaceRoutes && is_file($authPath)) {
            $authExisting = (string) file_get_contents($authPath);

            if ($authExisting !== $authStub) {
                if ($this->force) {
                    $replaceRoutes = true;
                } else {
                    $problems[] = 'Conflicting starter file already exists: routes/auth.php. Use --force to overwrite it.';
                }
            }
        }

        if ($replaceRoutes) {
            $files['routes/web.php'] = $webStub;
            $files['routes/auth.php'] = $authStub;
            $warnings[] = 'Existing routes in routes/web.php and routes/auth.php will be replaced.';

            return;
        }

        if (! is_file($authPath)) {
            $files['routes/auth.php'] = $authStub;
        }

        $webExisting = is_file($webPath) ? (string) file_get_contents($webPath) : '';
        $content = $this->patchWebRoutes($webExisting, $webStub);

        if ($content !== $webExisting) {
            $files['routes/web.php'] = $content;
        }
    }

    private function patchWebRoutes(string $content, string $webStub): string
    {
        $rootRedirect = "Route::get('/', fn () => redirect()->route(auth()->check() ? 'dashboard' : 'login'));";
        $defaultRoot = '/Route::get\(\s*[\'"]\/[\'"]\s*,\s*function\s*\(\)\s*\{\s*return\s+view\(\s*[\'"]welcome[\'"]\s*\)\s*;\s*\}\s*\)\s*;/';

        if (preg_match($defaultRoot, $content)) {
            $content = preg_replace($defaultRoot, $rootRedirect, $content, 1);
        } elseif (! $this->hasRootGetRoute) {
            $content = rtrim($content)."\n\n".$rootRedirect."\n";
        }

        if (! preg_match('/require\s+__DIR__\s*\.\s*[\'"]\/auth\.php[\'"]\s*;/', $content)) {
            $content = rtrim($content)."\n\nrequire __DIR__.'/auth.php';\n";
        }

        $fragment = trim($webStub);
        $block = "// basecoat-starter:web:start\n".$fragment."\n// basecoat-starter:web:end";
        $markerPattern = '/\n?\/\/ basecoat-starter:web:start.*?\/\/ basecoat-starter:web:end\n?/s';

        if (preg_match($markerPattern, $content)) {
            $content = preg_replace($markerPattern, "\n\n".$block."\n", $content, 1);
        } else {
            $content = rtrim($content)."\n\n".$block."\n";
        }

        return $content;
    }

    /**
     * @param  array<string, string>  $files
     * @param  list<string>  $problems
     */
    private function patchBootstrapMiddleware(array &$files, array &$problems): void
    {
        $relative = 'bootstrap/app.php';
        $path = $this->basePath.'/'.$relative;

        if (! is_file($path)) {
            $problems[] = "Missing {$relative}. Create it and rerun.";

            return;
        }

        $content = (string) file_get_contents($path);
        $original = $content;

        if (str_contains($content, 'HandleInertiaRequests')) {
            return;
        }

        $pattern = '/withMiddleware\s*\(\s*function\s*\([^)]*Middleware\s+\$middleware[^)]*\)[^{]*\{/';

        if (! preg_match($pattern, $content)) {
            $problems[] = "Could not find the withMiddleware closure in {$relative} to register HandleInertiaRequests.";

            return;
        }

        $content = preg_replace_callback(
            $pattern,
            fn (array $matches) => $matches[0]."\n        \$middleware->web(append: [\\App\\Http\\Middleware\\HandleInertiaRequests::class]);",
            $content,
            1,
        );

        if ($content !== $original) {
            $files[$relative] = $content;
        }
    }

    /**
     * @param  array<string, string>  $files
     * @param  list<string>  $problems
     */
    private function patchViteConfig(array &$files, array &$problems): void
    {
        $relative = is_file($this->basePath.'/vite.config.ts') ? 'vite.config.ts' : (is_file($this->basePath.'/vite.config.js') ? 'vite.config.js' : null);

        if ($relative === null) {
            $problems[] = 'Could not find vite.config.ts or vite.config.js.';

            return;
        }

        $path = $this->basePath.'/'.$relative;
        $original = (string) file_get_contents($path);
        $content = $original;
        $isVue = $this->stack === Stack::InertiaVue;

        $imports = $isVue
            ? ["import inertia from '@inertiajs/vite';", "import vue from '@vitejs/plugin-vue';"]
            : ["import inertia from '@inertiajs/vite';", "import react from '@vitejs/plugin-react';"];

        if (preg_match_all('/^import\s+[^;]+;/m', $content, $importMatches, PREG_OFFSET_CAPTURE)) {
            $last = end($importMatches[0]);
            $offset = $last[1] + strlen($last[0]);
            $content = substr($content, 0, $offset)."\n".implode("\n", $imports).substr($content, $offset);
        } else {
            $content = implode("\n", $imports)."\n".$content;
        }

        $pluginsAnchor = null;
        $pluginsOffset = null;

        if (preg_match('/lazyPlugins\s*\(\s*\(\)\s*=>\s*\[/', $content, $match, PREG_OFFSET_CAPTURE)) {
            $pluginsAnchor = $match[0][0];
            $pluginsOffset = $match[0][1];
        } elseif (preg_match('/plugins\s*:\s*\[/', $content, $match, PREG_OFFSET_CAPTURE)) {
            $pluginsAnchor = $match[0][0];
            $pluginsOffset = $match[0][1];
        }

        if ($pluginsAnchor === null || $pluginsOffset === null) {
            $problems[] = "Could not find the plugins array in {$relative}. Add inertia() and ".($isVue ? 'vue()' : 'react()').' to its plugins and rerun.';

            return;
        }

        $insertAt = $pluginsOffset + strlen($pluginsAnchor);
        $lineStart = strrpos(substr($content, 0, $pluginsOffset), "\n");
        $lineStart = $lineStart === false ? 0 : $lineStart + 1;
        $lineIndent = substr($content, $lineStart, $pluginsOffset - $lineStart);
        $lineIndent = preg_match('/^[ \t]*/', $lineIndent, $indentMatch) ? $indentMatch[0] : '';
        $innerIndent = $lineIndent.'    ';
        $pluginLines = 'inertia(),'."\n".$innerIndent.($isVue ? 'vue(),' : 'react(),');
        $content = substr($content, 0, $insertAt)."\n".$innerIndent.$pluginLines.substr($content, $insertAt);

        if (! $isVue) {
            if (str_contains($content, 'resources/js/app.js')) {
                $content = preg_replace('/resources\/js\/app\.js(?=[\'"])/', 'resources/js/app.jsx', $content, 1);
            } else {
                $problems[] = "Could not find the resources/js/app.js input in {$relative}. Update the laravel() plugin input to resources/js/app.jsx and rerun.";
            }
        }

        if ($content !== $original) {
            $files[$relative] = $content;
        }
    }

    /**
     * @return list<array{manager: string, packages: list<string>, dev: bool}>
     */
    private function installSteps(): array
    {
        $steps = [
            ['manager' => 'npm', 'packages' => ['basecoat-css@^1.4'], 'dev' => false],
            ['manager' => 'npm', 'packages' => ['tailwindcss@^4.3', '@tailwindcss/vite@^4.3'], 'dev' => true],
        ];

        if ($this->stack->usesLivewire() && ! $this->detector->composerHas('livewire/livewire')) {
            $steps[] = ['manager' => 'composer', 'packages' => $this->stack->composerPackages(), 'dev' => false];
        }

        if ($this->stack->usesInertia()) {
            $alreadyInstalled = $this->stack === Stack::InertiaVue
                ? $this->detector->isInertiaVueInstalled()
                : $this->detector->isInertiaReactInstalled();

            if (! $this->detector->composerHas('inertiajs/inertia-laravel') || ! $alreadyInstalled) {
                $steps[] = ['manager' => 'composer', 'packages' => $this->stack->composerPackages(), 'dev' => false];
            }

            $steps[] = ['manager' => 'npm', 'packages' => $this->stack->npmPackages(), 'dev' => false];
            $steps[] = ['manager' => 'npm', 'packages' => $this->stack->npmDevPackages(), 'dev' => true];
        }

        return $steps;
    }

    private function routeStub(string $relative): string
    {
        foreach (array_reverse($this->stack->stubDirectories()) as $directory) {
            $path = $this->stubPath($directory.'/'.$relative);

            if (is_file($path)) {
                return (string) file_get_contents($path);
            }
        }

        throw new \RuntimeException("Missing route stub: {$relative}");
    }

    private function stubPath(string $relative): string
    {
        return dirname(__DIR__).'/stubs/'.ltrim($relative, '/');
    }
}
