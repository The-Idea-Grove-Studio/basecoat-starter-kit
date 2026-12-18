<?php

namespace Ideagrovestudio\BasecoatStarter;

use InvalidArgumentException;

enum BasecoatStyle: string
{
    case Vega = 'vega';
    case Nova = 'nova';
    case Maia = 'maia';
    case Lyra = 'lyra';
    case Mira = 'mira';
    case Luma = 'luma';
    case Sera = 'sera';
    case Rhea = 'rhea';

    public function import(): string
    {
        return 'basecoat-css/'.$this->value;
    }

    public function label(): string
    {
        return ucfirst($this->value);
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
            'Invalid Basecoat style "%s". Allowed styles: %s.',
            $value,
            implode(', ', self::values()),
        ));
    }

    /**
     * @return list<string>
     */
    public static function values(): array
    {
        return array_map(fn (self $style) => $style->value, self::cases());
    }

    /**
     * @return array<string, string>
     */
    public static function options(): array
    {
        $options = [];

        foreach (self::cases() as $case) {
            $options[$case->value] = $case->label();
        }

        return $options;
    }
}
