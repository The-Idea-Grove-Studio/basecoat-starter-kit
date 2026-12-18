<?php

namespace Ideagrovestudio\BasecoatStarter\Console;

use Ideagrovestudio\BasecoatStarter\BasecoatStyle;
use Illuminate\Console\Command;
use InvalidArgumentException;

use function Laravel\Prompts\select;

class StyleCommand extends Command
{
    protected $signature = 'basecoat:style
        {style? : vega, nova, maia, lyra, mira, luma, sera, or rhea}';

    protected $description = 'Switch the Basecoat style imported by resources/css/app.css';

    public function handle(): int
    {
        $input = $this->argument('style');

        if ($input === null) {
            if (! $this->input->isInteractive()) {
                $this->error('A style is required in non-interactive mode. Allowed styles: '.implode(', ', BasecoatStyle::values()).'.');

                return self::FAILURE;
            }

            $input = select(
                label: 'Which Basecoat style should the app use?',
                options: BasecoatStyle::options(),
                default: 'vega',
            );
        }

        try {
            $style = BasecoatStyle::fromInput((string) $input);
        } catch (InvalidArgumentException $exception) {
            $this->error($exception->getMessage());

            return self::FAILURE;
        }

        $path = $this->laravel->basePath('resources/css/app.css');

        if (! is_file($path)) {
            $this->error('Basecoat CSS import not found in resources/css/app.css. Run php artisan basecoat:install first.');

            return self::FAILURE;
        }

        $css = (string) file_get_contents($path);
        $pattern = '/@import\s+([\'"])basecoat-css\/(?:vega|nova|maia|lyra|mira|luma|sera|rhea)(?:\.css)?\1\s*;/';

        $replaced = preg_replace_callback(
            $pattern,
            fn (array $matches) => '@import '.$matches[1].$style->import().$matches[1].';',
            $css,
            1,
            $count,
        );

        if ($count === 0 || $replaced === null) {
            $this->error('Basecoat CSS import not found in resources/css/app.css. Run php artisan basecoat:install first.');

            return self::FAILURE;
        }

        file_put_contents($path, $replaced);

        $this->info("Basecoat style set to {$style->label()} ({$style->value}).");
        $this->line('Run npm run build (or your dev server) to rebuild assets.');

        return self::SUCCESS;
    }
}
