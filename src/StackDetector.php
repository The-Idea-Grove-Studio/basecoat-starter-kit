<?php

namespace Ideagrovestudio\BasecoatStarter;

class StackDetector
{
    private ?array $composer = null;

    private ?array $package = null;

    public function __construct(private readonly string $basePath) {}

    public function isLivewireInstalled(): bool
    {
        return $this->composerHas('livewire/livewire');
    }

    public function isInertiaVueInstalled(): bool
    {
        return $this->composerHas('inertiajs/inertia-laravel')
            && $this->packageHas('@inertiajs/vue3')
            && $this->packageHas('vue');
    }

    public function isInertiaReactInstalled(): bool
    {
        return $this->composerHas('inertiajs/inertia-laravel')
            && $this->packageHas('@inertiajs/react')
            && $this->packageHas('react')
            && $this->packageHas('react-dom');
    }

    public function composerHas(string $package): bool
    {
        $composer = $this->composer();

        return isset($composer['require'][$package]) || isset($composer['require-dev'][$package]);
    }

    public function packageHas(string $packageName): bool
    {
        $package = $this->package();

        return isset($package['dependencies'][$packageName]) || isset($package['devDependencies'][$packageName]);
    }

    public function isInstalled(Stack $stack): bool
    {
        return match ($stack) {
            Stack::Blade => true,
            Stack::Livewire => $this->isLivewireInstalled(),
            Stack::InertiaVue => $this->isInertiaVueInstalled(),
            Stack::InertiaReact => $this->isInertiaReactInstalled(),
        };
    }

    public function badge(Stack $stack): string
    {
        return $this->isInstalled($stack) ? 'installed' : 'not installed';
    }

    /**
     * @return array<string, string>
     */
    public function labels(): array
    {
        $labels = [];

        foreach (Stack::cases() as $stack) {
            if ($stack === Stack::Blade) {
                $labels[$stack->value] = $stack->label().' — plain controllers';

                continue;
            }

            $labels[$stack->value] = $stack->label().' — '.$this->badge($stack);
        }

        return $labels;
    }

    /**
     * @return array<string, mixed>
     */
    private function composer(): array
    {
        if ($this->composer === null) {
            $this->composer = $this->readJson('composer.json');
        }

        return $this->composer;
    }

    /**
     * @return array<string, mixed>
     */
    private function package(): array
    {
        if ($this->package === null) {
            $this->package = $this->readJson('package.json');
        }

        return $this->package;
    }

    /**
     * @return array<string, mixed>
     */
    private function readJson(string $file): array
    {
        $path = rtrim($this->basePath, '/').'/'.$file;

        if (! is_file($path)) {
            return [];
        }

        $decoded = json_decode((string) file_get_contents($path), true);

        return is_array($decoded) ? $decoded : [];
    }
}
