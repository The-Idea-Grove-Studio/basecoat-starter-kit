<?php

use Illuminate\Support\Facades\Process;
use Illuminate\Support\Facades\Route;

function expectedInstallCommands(string $stack): array
{
    $commands = [
        ['npm', 'install', '--save', 'basecoat-css@^1.4'],
        ['npm', 'install', '--save-dev', 'tailwindcss@^4.3', '@tailwindcss/vite@^4.3'],
    ];

    if ($stack === 'livewire') {
        $commands[] = ['composer', 'require', 'livewire/livewire:^4.0', '--no-interaction'];
    }

    if ($stack === 'inertia-vue') {
        $commands[] = ['composer', 'require', 'inertiajs/inertia-laravel:^3.0', '--no-interaction'];
        $commands[] = ['npm', 'install', '--save', '@inertiajs/vue3@^3.0', 'vue@^3.5'];
        $commands[] = ['npm', 'install', '--save-dev', '@inertiajs/vite@^3.0', '@vitejs/plugin-vue@^6.0'];
    }

    if ($stack === 'inertia-react') {
        $commands[] = ['composer', 'require', 'inertiajs/inertia-laravel:^3.0', '--no-interaction'];
        $commands[] = ['npm', 'install', '--save', '@inertiajs/react@^3.0', 'react@^19.0', 'react-dom@^19.0'];
        $commands[] = ['npm', 'install', '--save-dev', '@inertiajs/vite@^3.0', '@vitejs/plugin-react@^6.0'];
    }

    return $commands;
}

function expectedCommandClosures(string $stack): array
{
    return array_map(
        fn (array $command) => fn ($process) => $process->command === $command,
        expectedInstallCommands($stack),
    );
}

function expectedStarterFiles(string $stack): array
{
    $common = [
        'app/Http/Controllers/Auth/EmailVerificationNotificationController.php',
        'app/Http/Controllers/Auth/LogoutController.php',
        'app/Http/Controllers/Auth/VerifyEmailController.php',
        'routes/auth.php',
    ];

    return match ($stack) {
        'blade' => array_merge($common, [
            'app/Http/Controllers/Auth/AuthenticatedSessionController.php',
            'app/Http/Controllers/Auth/EmailVerificationPromptController.php',
            'app/Http/Controllers/Auth/NewPasswordController.php',
            'app/Http/Controllers/Auth/PasswordResetLinkController.php',
            'app/Http/Controllers/Auth/RegisteredUserController.php',
            'app/Http/Controllers/Settings/PasswordController.php',
            'app/Http/Controllers/Settings/ProfileController.php',
            'resources/views/components/layouts/app.blade.php',
            'resources/views/components/layouts/base.blade.php',
            'resources/views/components/layouts/guest.blade.php',
            'resources/views/components/theme-switcher.blade.php',
            'resources/views/dashboard.blade.php',
            'resources/views/showcase.blade.php',
            'resources/views/auth/forgot-password.blade.php',
            'resources/views/auth/login.blade.php',
            'resources/views/auth/register.blade.php',
            'resources/views/auth/reset-password.blade.php',
            'resources/views/auth/verify-email.blade.php',
            'resources/views/settings/password.blade.php',
            'resources/views/settings/profile.blade.php',
        ]),
        'livewire' => array_merge($common, [
            'app/Livewire/Auth/ForgotPassword.php',
            'app/Livewire/Auth/Login.php',
            'app/Livewire/Auth/Register.php',
            'app/Livewire/Auth/ResetPassword.php',
            'app/Livewire/Auth/VerifyEmailNotice.php',
            'app/Livewire/Settings/Password.php',
            'app/Livewire/Settings/Profile.php',
            'resources/views/livewire/auth/forgot-password.blade.php',
            'resources/views/livewire/auth/login.blade.php',
            'resources/views/livewire/auth/register.blade.php',
            'resources/views/livewire/auth/reset-password.blade.php',
            'resources/views/livewire/auth/verify-email.blade.php',
            'resources/views/livewire/settings/password.blade.php',
            'resources/views/livewire/settings/profile.blade.php',
        ]),
        'inertia-vue' => array_merge($common, [
            'app/Http/Controllers/Auth/AuthenticatedSessionController.php',
            'app/Http/Controllers/Auth/EmailVerificationPromptController.php',
            'app/Http/Controllers/Auth/NewPasswordController.php',
            'app/Http/Controllers/Auth/PasswordResetLinkController.php',
            'app/Http/Controllers/Auth/RegisteredUserController.php',
            'app/Http/Controllers/Settings/PasswordController.php',
            'app/Http/Controllers/Settings/ProfileController.php',
            'app/Http/Middleware/HandleInertiaRequests.php',
            'resources/js/layouts/AppLayout.vue',
            'resources/js/layouts/GuestLayout.vue',
            'resources/js/components/ThemeSwitcher.vue',
            'resources/js/pages/dashboard.vue',
            'resources/js/pages/showcase.vue',
            'resources/js/pages/auth/ForgotPassword.vue',
            'resources/js/pages/auth/Login.vue',
            'resources/js/pages/auth/Register.vue',
            'resources/js/pages/auth/ResetPassword.vue',
            'resources/js/pages/auth/VerifyEmail.vue',
            'resources/js/pages/settings/Password.vue',
            'resources/js/pages/settings/Profile.vue',
            'resources/views/app.blade.php',
        ]),
        'inertia-react' => array_merge($common, [
            'app/Http/Controllers/Auth/AuthenticatedSessionController.php',
            'app/Http/Controllers/Auth/EmailVerificationPromptController.php',
            'app/Http/Controllers/Auth/NewPasswordController.php',
            'app/Http/Controllers/Auth/PasswordResetLinkController.php',
            'app/Http/Controllers/Auth/RegisteredUserController.php',
            'app/Http/Controllers/Settings/PasswordController.php',
            'app/Http/Controllers/Settings/ProfileController.php',
            'app/Http/Middleware/HandleInertiaRequests.php',
            'resources/js/app.jsx',
            'resources/js/layouts/AppLayout.jsx',
            'resources/js/layouts/GuestLayout.jsx',
            'resources/js/components/ThemeSwitcher.jsx',
            'resources/js/pages/dashboard.jsx',
            'resources/js/pages/showcase.jsx',
            'resources/js/pages/auth/ForgotPassword.jsx',
            'resources/js/pages/auth/Login.jsx',
            'resources/js/pages/auth/Register.jsx',
            'resources/js/pages/auth/ResetPassword.jsx',
            'resources/js/pages/auth/VerifyEmail.jsx',
            'resources/js/pages/settings/Password.jsx',
            'resources/js/pages/settings/Profile.jsx',
            'resources/views/app.blade.php',
        ]),
    };
}

it('scaffolds each stack with the selected style and exact dependency commands', function (string $stack) {
    Process::fake();
    $directory = $this->copyFixture();

    $this->artisan('basecoat:install', [
        '--stack' => $stack,
        '--style' => 'maia',
        '--no-interaction' => true,
    ])->assertExitCode(0);

    foreach (expectedStarterFiles($stack) as $file) {
        expect($directory.'/'.$file)->toBeFile();
    }

    $css = file_get_contents($directory.'/resources/css/app.css');
    expect($css)->toContain('basecoat-css/maia')
        ->and($css)->toContain('basecoat-css/typeset')
        ->and($css)->not->toContain('basecoat-css/compat');

    $jsFile = $stack === 'inertia-react' ? 'resources/js/app.jsx' : 'resources/js/app.js';
    $js = file_get_contents($directory.'/'.$jsFile);
    expect(str_starts_with($js, "import 'basecoat-css/all';"))->toBeTrue();

    if ($stack === 'inertia-react') {
        expect(file_get_contents($directory.'/resources/js/app.js'))->toBe("//\n");
    }

    if ($stack === 'blade' || $stack === 'livewire') {
        expect(file_get_contents($directory.'/resources/js/app.js'))
            ->toBe("import 'basecoat-css/all';\n//\n")
            ->not->toContain('createInertiaApp');
    }

    $user = file_get_contents($directory.'/app/Models/User.php');
    expect($user)->toContain('use Illuminate\Contracts\Auth\MustVerifyEmail;')
        ->and($user)->toContain('class User extends Authenticatable implements MustVerifyEmail')
        ->and($user)->not->toContain('// use Illuminate\Contracts\Auth\MustVerifyEmail;');

    $routes = file_get_contents($directory.'/routes/web.php');
    expect($routes)->toContain('// basecoat-starter:web:start')
        ->and($routes)->toContain('// basecoat-starter:web:end')
        ->and($routes)->toContain("require __DIR__.'/auth.php';")
        ->and($routes)->toContain("Route::get('/', fn () => redirect()->route(auth()->check() ? 'dashboard' : 'login'));")
        ->and($routes)->not->toContain("view('welcome')");

    Process::assertRanInOrder(expectedCommandClosures($stack));

    if (in_array($stack, ['livewire', 'inertia-vue', 'inertia-react'], true)) {
        Process::assertRan(function ($process) {
            return $process->command[0] === 'composer'
                && $process->environment === ['COMPOSER_MEMORY_LIMIT' => '-1']
                && $process->timeout === 600
                && $process->path === $this->app->basePath();
        });
    } else {
        Process::assertDidntRun(fn ($process) => $process->command[0] === 'composer');
    }

    $bootstrap = file_get_contents($directory.'/bootstrap/app.php');
    $vite = file_get_contents($directory.'/vite.config.ts');

    if ($stack === 'inertia-vue') {
        expect($bootstrap)->toContain('$middleware->web(append: [\App\Http\Middleware\HandleInertiaRequests::class]);')
            ->and($vite)->toContain("import inertia from '@inertiajs/vite';")
            ->and($vite)->toContain("import vue from '@vitejs/plugin-vue';")
            ->and($vite)->toContain('inertia(),')
            ->and($vite)->toContain('vue(),')
            ->and($vite)->not->toContain('react()')
            ->and($vite)->toContain('resources/js/app.js');
    } elseif ($stack === 'inertia-react') {
        expect($bootstrap)->toContain('$middleware->web(append: [\App\Http\Middleware\HandleInertiaRequests::class]);')
            ->and($vite)->toContain("import inertia from '@inertiajs/vite';")
            ->and($vite)->toContain("import react from '@vitejs/plugin-react';")
            ->and($vite)->toContain('inertia(),')
            ->and($vite)->toContain('react(),')
            ->and($vite)->not->toContain('vue()')
            ->and($vite)->toContain('resources/js/app.jsx')
            ->and($vite)->not->toContain('resources/js/app.js"');
    } else {
        expect($bootstrap)->not->toContain('HandleInertiaRequests')
            ->and($vite)->not->toContain('inertia()')
            ->and($vite)->toBe(file_get_contents(__DIR__.'/../Fixtures/laravel13/vite.config.ts'));
    }

    if ($stack === 'inertia-vue') {
        expect(file_get_contents($directory.'/resources/views/app.blade.php'))
            ->toContain('resources/js/pages/{$page[\'component\']}.vue')
            ->not->toContain('@viteReactRefresh');
    }

    if ($stack === 'inertia-react') {
        expect(file_get_contents($directory.'/resources/views/app.blade.php'))
            ->toContain('@viteReactRefresh')
            ->toContain('resources/js/pages/{$page[\'component\']}.jsx');
    }
})->with(['blade', 'livewire', 'inertia-vue', 'inertia-react']);

it('aborts on a conflicting starter file without writing or running processes', function () {
    Process::fake();
    $directory = $this->copyFixture();
    $conflictPath = $directory.'/resources/views/components/layouts/app.blade.php';
    mkdir(dirname($conflictPath), 0777, true);
    file_put_contents($conflictPath, 'custom layout');

    $this->artisan('basecoat:install', [
        '--stack' => 'blade',
        '--style' => 'maia',
        '--no-interaction' => true,
    ])
        ->expectsOutputToContain('Conflicting starter files already exist: resources/views/components/layouts/app.blade.php')
        ->assertExitCode(1);

    expect(file_get_contents($conflictPath))->toBe('custom layout')
        ->and($directory.'/resources/views/dashboard.blade.php')->not->toBeFile()
        ->and($directory.'/routes/auth.php')->not->toBeFile();

    Process::assertNothingRan();
});

it('overwrites conflicting starter files with --force', function () {
    Process::fake();
    $directory = $this->copyFixture();
    $conflictPath = $directory.'/resources/views/components/layouts/app.blade.php';
    mkdir(dirname($conflictPath), 0777, true);
    file_put_contents($conflictPath, 'custom layout');

    $this->artisan('basecoat:install', [
        '--stack' => 'blade',
        '--style' => 'maia',
        '--force' => true,
        '--no-interaction' => true,
    ])->assertExitCode(0);

    expect(file_get_contents($conflictPath))
        ->toBe(file_get_contents(dirname(__DIR__, 2).'/stubs/common/resources/views/components/layouts/app.blade.php'));
});

it('aborts before writes or processes when a patch anchor is missing', function () {
    Process::fake();
    $directory = $this->copyFixture();
    $cssPath = $directory.'/resources/css/app.css';
    file_put_contents($cssPath, "@theme {\n}\n");

    $this->artisan('basecoat:install', [
        '--stack' => 'blade',
        '--style' => 'maia',
        '--no-interaction' => true,
    ])
        ->expectsOutputToContain('Tailwind CSS import')
        ->assertExitCode(1);

    expect(file_get_contents($cssPath))->toBe("@theme {\n}\n")
        ->and($directory.'/resources/views/dashboard.blade.php')->not->toBeFile()
        ->and($directory.'/routes/auth.php')->not->toBeFile();

    Process::assertNothingRan();
});

it('aborts when the Inertia middleware anchor is missing', function () {
    Process::fake();
    $directory = $this->copyFixture();
    $bootstrapPath = $directory.'/bootstrap/app.php';
    file_put_contents($bootstrapPath, "<?php\n\nreturn null;\n");

    $this->artisan('basecoat:install', [
        '--stack' => 'inertia-vue',
        '--style' => 'maia',
        '--no-interaction' => true,
    ])
        ->expectsOutputToContain('withMiddleware')
        ->assertExitCode(1);

    expect($directory.'/resources/js/pages/dashboard.vue')->not->toBeFile()
        ->and($directory.'/routes/auth.php')->not->toBeFile();

    Process::assertNothingRan();
});

it('aborts when a reserved route name already exists', function () {
    Process::fake();
    $directory = $this->copyFixture();
    Route::get('/custom-login', fn () => 'login')->name('login');

    $this->artisan('basecoat:install', [
        '--stack' => 'blade',
        '--style' => 'maia',
        '--no-interaction' => true,
    ])
        ->expectsOutputToContain('Reserved route names already exist: login')
        ->assertExitCode(1);

    expect($directory.'/routes/auth.php')->not->toBeFile()
        ->and($directory.'/resources/views/dashboard.blade.php')->not->toBeFile();

    Process::assertNothingRan();
});

it('replaces routes when reserved route names exist with --force', function () {
    Process::fake();
    $directory = $this->copyFixture();
    Route::get('/custom-login', fn () => 'login')->name('login');

    $this->artisan('basecoat:install', [
        '--stack' => 'blade',
        '--style' => 'maia',
        '--force' => true,
        '--no-interaction' => true,
    ])
        ->expectsOutputToContain('Existing routes in routes/web.php and routes/auth.php will be replaced.')
        ->assertExitCode(0);

    $routes = file_get_contents($directory.'/routes/web.php');
    expect($routes)->toBe(file_get_contents(dirname(__DIR__, 2).'/stubs/blade/routes/web.stub'))
        ->and(file_get_contents($directory.'/routes/auth.php'))
        ->toBe(file_get_contents(dirname(__DIR__, 2).'/stubs/common/routes/auth.stub'));
});

it('exits 1 for an invalid stack', function () {
    Process::fake();
    $directory = $this->copyFixture();

    $this->artisan('basecoat:install', [
        '--stack' => 'nope',
        '--style' => 'maia',
        '--no-interaction' => true,
    ])
        ->expectsOutputToContain('Allowed stacks: blade, livewire, inertia-vue, inertia-react')
        ->assertExitCode(1);

    expect($directory.'/routes/auth.php')->not->toBeFile();
    Process::assertNothingRan();
});

it('exits 1 for an invalid style', function () {
    Process::fake();
    $directory = $this->copyFixture();

    $this->artisan('basecoat:install', [
        '--stack' => 'blade',
        '--style' => 'nope',
        '--no-interaction' => true,
    ])
        ->expectsOutputToContain('Allowed styles: vega, nova, maia, lyra, mira, luma, sera, rhea')
        ->assertExitCode(1);

    expect($directory.'/routes/auth.php')->not->toBeFile();
    Process::assertNothingRan();
});

it('exits 1 before work when Laravel app prerequisites are missing', function () {
    Process::fake();
    $directory = $this->copyFixture();
    unlink($directory.'/routes/web.php');

    $this->artisan('basecoat:install', [
        '--stack' => 'blade',
        '--style' => 'maia',
        '--no-interaction' => true,
    ])
        ->expectsOutputToContain('Missing required file: routes/web.php')
        ->assertExitCode(1);

    Process::assertNothingRan();
});

it('stops on the first failing dependency command without writing files', function () {
    Process::fake([
        '*' => Process::result(output: 'fake output', exitCode: 1),
    ]);
    $directory = $this->copyFixture();

    $this->artisan('basecoat:install', [
        '--stack' => 'inertia-vue',
        '--style' => 'maia',
        '--no-interaction' => true,
    ])
        ->expectsOutputToContain('Command failed (exit code 1)')
        ->assertExitCode(1);

    Process::assertRanTimes(fn ($process) => $process->command[0] === 'npm', 1);
    expect($directory.'/routes/auth.php')->not->toBeFile()
        ->and($directory.'/resources/js/pages/dashboard.vue')->not->toBeFile();
});

it('aborts Inertia stacks on conflicting Inertia framework packages', function () {
    Process::fake();
    $directory = $this->copyFixture();
    $package = json_decode(file_get_contents($directory.'/package.json'), true);
    $package['dependencies']['@inertiajs/react'] = '^3.0';
    file_put_contents($directory.'/package.json', json_encode($package));

    $this->artisan('basecoat:install', [
        '--stack' => 'inertia-vue',
        '--style' => 'maia',
        '--no-interaction' => true,
    ])
        ->expectsOutputToContain('Inertia React/Vue is already installed; choose the matching Inertia stack.')
        ->assertExitCode(1);

    Process::assertNothingRan();
});

it('switches styles after installation without touching other imports', function () {
    Process::fake();
    $directory = $this->copyFixture();

    $this->artisan('basecoat:install', [
        '--stack' => 'blade',
        '--style' => 'maia',
        '--no-interaction' => true,
    ])->assertExitCode(0);

    $cssPath = $directory.'/resources/css/app.css';
    $installed = file_get_contents($cssPath);
    $expected = str_replace('basecoat-css/maia', 'basecoat-css/sera', $installed);

    $this->artisan('basecoat:style', ['style' => 'sera'])->assertExitCode(0);

    expect(file_get_contents($cssPath))->toBe($expected)
        ->and($installed)->toContain('basecoat-css/typeset');
});

it('prompts for stack and style and writes nothing when dependency installation is declined', function () {
    Process::fake();
    $directory = $this->copyFixture();

    $this->artisan('basecoat:install')
        ->expectsQuestion('Which stack should the starter kit use?', 'blade')
        ->expectsQuestion('Which Basecoat style should the app use?', 'vega')
        ->expectsConfirmation('Install these dependencies now?', 'no')
        ->expectsOutputToContain('Stack: Blade (blade)')
        ->expectsOutputToContain('Style: Vega (vega)')
        ->expectsOutputToContain('Installation cancelled; no files were written.')
        ->assertExitCode(0);

    Process::assertNothingRan();
    expect($directory.'/resources/views/components/layouts/app.blade.php')->not->toBeFile()
        ->and($directory.'/routes/auth.php')->not->toBeFile();
});
