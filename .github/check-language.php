<?php
// Compare the raw catalogues without Moodle's automatic English fallback.
define('MOODLE_INTERNAL', true);

function catalogue(string $file): array {
    $string = [];
    require $file;
    return $string;
}

function placeholders(string $text): array {
    preg_match_all('/\{\$a(?:->\w+)?\}/', $text, $matches);
    sort($matches[0]);
    return $matches[0];
}

foreach (['enrol_mercadopagocpro' => '', 'block_mpaccess' => 'companion/mpaccess/'] as $component => $path) {
    $en = catalogue(__DIR__ . "/../{$path}lang/en/{$component}.php");
    $pt = catalogue(__DIR__ . "/../{$path}lang/pt_br/{$component}.php");
    foreach ($en as $key => $source) {
        if (trim($pt[$key] ?? '') === '' || placeholders($source) !== placeholders($pt[$key])) {
            throw new RuntimeException("Missing translation or incorrect placeholders in {$component}/{$key}");
        }
    }
    echo $component . ' pt_br OK (' . count($en) . ')' . PHP_EOL;
}
