<?php

use Ideagrovestudio\BasecoatStarter\BasecoatStyle;

it('replaces the Basecoat style import with every supported style', function (BasecoatStyle $style) {
    $directory = $this->copyFixture();
    $cssPath = $directory.'/resources/css/app.css';
    $css = "@import 'tailwindcss';\n@import 'basecoat-css/mira';\n@import 'basecoat-css/typeset';\n";
    file_put_contents($cssPath, $css);

    $this->artisan('basecoat:style', ['style' => $style->value])
        ->assertExitCode(0);

    $updated = file_get_contents($cssPath);

    expect($updated)->toContain("@import 'basecoat-css/{$style->value}';")
        ->and(substr_count($updated, 'basecoat-css/'))->toBe(2)
        ->and($updated)->toContain("@import 'basecoat-css/typeset';");
})->with(BasecoatStyle::cases());

it('exits 1 without changing the file for an invalid style', function () {
    $directory = $this->copyFixture();
    $cssPath = $directory.'/resources/css/app.css';
    $css = "@import 'tailwindcss';\n@import 'basecoat-css/vega';\n";
    file_put_contents($cssPath, $css);

    $this->artisan('basecoat:style', ['style' => 'nope'])
        ->expectsOutputToContain('Allowed styles: vega, nova, maia, lyra, mira, luma, sera, rhea')
        ->assertExitCode(1);

    expect(file_get_contents($cssPath))->toBe($css);
});

it('exits 1 when no style is supplied non-interactively', function () {
    $directory = $this->copyFixture();
    $cssPath = $directory.'/resources/css/app.css';
    $css = "@import 'tailwindcss';\n@import 'basecoat-css/vega';\n";
    file_put_contents($cssPath, $css);

    $this->artisan('basecoat:style', ['--no-interaction' => true])
        ->expectsOutputToContain('Allowed styles: vega, nova, maia, lyra, mira, luma, sera, rhea')
        ->assertExitCode(1);

    expect(file_get_contents($cssPath))->toBe($css);
});

it('exits 1 when the Basecoat import is missing', function () {
    $directory = $this->copyFixture();
    $cssPath = $directory.'/resources/css/app.css';
    $css = "@import 'tailwindcss';\n";
    file_put_contents($cssPath, $css);

    $this->artisan('basecoat:style', ['style' => 'sera'])
        ->expectsOutputToContain('Basecoat CSS import not found in resources/css/app.css')
        ->assertExitCode(1);

    expect(file_get_contents($cssPath))->toBe($css);
});

it('prompts for a style interactively and applies the choice', function () {
    $directory = $this->copyFixture();
    $cssPath = $directory.'/resources/css/app.css';
    file_put_contents($cssPath, "@import 'tailwindcss';\n@import 'basecoat-css/vega';\n");

    $this->artisan('basecoat:style')
        ->expectsQuestion('Which Basecoat style should the app use?', 'nova')
        ->assertExitCode(0);

    expect(file_get_contents($cssPath))->toContain("@import 'basecoat-css/nova';");
});
