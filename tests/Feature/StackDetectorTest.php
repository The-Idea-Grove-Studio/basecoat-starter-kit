<?php

use Ideagrovestudio\BasecoatStarter\Stack;
use Ideagrovestudio\BasecoatStarter\StackDetector;

it('reports labels and badges for a fresh app', function () {
    $directory = $this->copyFixture();
    $detector = new StackDetector($directory);

    expect($detector->isLivewireInstalled())->toBeFalse()
        ->and($detector->isInertiaVueInstalled())->toBeFalse()
        ->and($detector->isInertiaReactInstalled())->toBeFalse()
        ->and($detector->badge(Stack::Blade))->toBe('installed')
        ->and($detector->badge(Stack::Livewire))->toBe('not installed')
        ->and($detector->labels())->toBe([
            'blade' => 'Blade — plain controllers',
            'livewire' => 'Livewire — not installed',
            'inertia-vue' => 'Inertia + Vue 3 — not installed',
            'inertia-react' => 'Inertia + React — not installed',
        ]);
});

it('detects installed Livewire', function () {
    $directory = $this->copyFixture();
    file_put_contents($directory.'/composer.json', json_encode([
        'require' => ['livewire/livewire' => '^4.0'],
    ]));

    $detector = new StackDetector($directory);

    expect($detector->isLivewireInstalled())->toBeTrue()
        ->and($detector->badge(Stack::Livewire))->toBe('installed')
        ->and($detector->labels()['livewire'])->toBe('Livewire — installed');
});

it('detects installed Inertia Vue', function () {
    $directory = $this->copyFixture();
    file_put_contents($directory.'/composer.json', json_encode([
        'require' => ['inertiajs/inertia-laravel' => '^3.0'],
    ]));
    file_put_contents($directory.'/package.json', json_encode([
        'dependencies' => ['@inertiajs/vue3' => '^3.0'],
        'devDependencies' => ['vue' => '^3.5'],
    ]));

    $detector = new StackDetector($directory);

    expect($detector->isInertiaVueInstalled())->toBeTrue()
        ->and($detector->isInertiaReactInstalled())->toBeFalse()
        ->and($detector->labels()['inertia-vue'])->toBe('Inertia + Vue 3 — installed')
        ->and($detector->labels()['inertia-react'])->toBe('Inertia + React — not installed');
});

it('detects installed Inertia React', function () {
    $directory = $this->copyFixture();
    file_put_contents($directory.'/composer.json', json_encode([
        'require-dev' => ['inertiajs/inertia-laravel' => '^3.0'],
    ]));
    file_put_contents($directory.'/package.json', json_encode([
        'devDependencies' => [
            '@inertiajs/react' => '^3.0',
            'react' => '^19.0',
            'react-dom' => '^19.0',
        ],
    ]));

    $detector = new StackDetector($directory);

    expect($detector->isInertiaReactInstalled())->toBeTrue()
        ->and($detector->isInertiaVueInstalled())->toBeFalse()
        ->and($detector->labels()['inertia-react'])->toBe('Inertia + React — installed');
});
