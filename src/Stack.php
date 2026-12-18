<?php

namespace Ideagrovestudio\BasecoatStarter;

use InvalidArgumentException;

enum Stack: string
{
    case Blade = 'blade';
    case Livewire = 'livewire';
    case InertiaVue = 'inertia-vue';
    case InertiaReact = 'inertia-react';

    public function label(): string
    {
        return match ($this) {
            self::Blade => 'Blade',
            self::Livewire => 'Livewire',
            self::InertiaVue => 'Inertia + Vue 3',
            self::InertiaReact => 'Inertia + React',
        };
    }

    public function usesInertia(): bool
    {
        return in_array($this, [self::InertiaVue, self::InertiaReact], true);
    }

    public function usesLivewire(): bool
    {
        return $this === self::Livewire;
    }

    /**
     * @return list<string>
     */
    public function composerPackages(): array
    {
        return match ($this) {
            self::Livewire => ['livewire/livewire:^4.0'],
            self::InertiaVue, self::InertiaReact => ['inertiajs/inertia-laravel:^3.0'],
            self::Blade => [],
        };
    }

    /**
     * @return list<string>
     */
    public function npmPackages(): array
    {
        return match ($this) {
            self::InertiaVue => ['@inertiajs/vue3@^3.0', 'vue@^3.5'],
            self::InertiaReact => ['@inertiajs/react@^3.0', 'react@^19.0', 'react-dom@^19.0'],
            default => [],
        };
    }

    /**
     * @return list<string>
     */
    public function npmDevPackages(): array
    {
        return match ($this) {
            self::InertiaVue => ['@inertiajs/vite@^3.0', '@vitejs/plugin-vue@^6.0'],
            self::InertiaReact => ['@inertiajs/vite@^3.0', '@vitejs/plugin-react@^6.0'],
            default => [],
        };
    }

    /**
     * Stub directories under stubs/, applied in order.
     *
     * @return list<string>
     */
    public function stubDirectories(): array
    {
        return match ($this) {
            self::Blade => ['common', 'blade'],
            self::Livewire => ['common', 'livewire'],
            self::InertiaVue => ['common', 'inertia', 'inertia-vue'],
            self::InertiaReact => ['common', 'inertia', 'inertia-react'],
        };
    }

    public static function fromInput(string $value): self
    {
        $normalized = strtolower(trim($value));

        foreach (self::cases() as $case) {
            if ($case->value === $normalized) {
                return $case;
            }
        }

        throw new InvalidArgumentException(sprintf(
            'Invalid stack "%s". Allowed stacks: %s.',
            $value,
            implode(', ', array_map(fn (self $stack) => $stack->value, self::cases())),
        ));
    }
}
