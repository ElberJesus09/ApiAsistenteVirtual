<?php

use Smalot\PdfParser\Parser;

require __DIR__.'/../vendor/autoload.php';

$input = $argv[1] ?? null;
$output = $argv[2] ?? null;
$title = $argv[3] ?? 'Documento convertido';

if (! $input || ! $output) {
    fwrite(STDERR, "Usage: php scripts/convert_pdf_to_md.php input.pdf output.md [title]\n");
    exit(1);
}

if (! is_file($input)) {
    fwrite(STDERR, "Input file does not exist: {$input}\n");
    exit(1);
}

$text = trim((new Parser())->parseFile($input)->getText());

if ($text === '') {
    fwrite(STDERR, "No text could be extracted. The PDF may need OCR first.\n");
    exit(1);
}

$decoded = iconv('UTF-8', 'Windows-1252//IGNORE', $text);

if ($decoded !== false && str_contains($text, 'Ã')) {
    $text = mb_convert_encoding($decoded, 'UTF-8', 'Windows-1252');
}

$text = preg_replace("/[ \t]+/", ' ', $text);
$text = preg_replace("/(\r?\n){3,}/", "\n\n", (string) $text);
$text = strtr($text, [
    'Ã¡' => 'á',
    'Ã©' => 'é',
    'Ã­' => 'í',
    'Ã³' => 'ó',
    'Ãº' => 'ú',
    'Ã±' => 'ñ',
    'Ã' => 'Á',
    'Ã‰' => 'É',
    'Ã' => 'Í',
    'Ã“' => 'Ó',
    'Ãš' => 'Ú',
    'Ã‘' => 'Ñ',
    'Â°' => '°',
    'N*' => 'N°',
    'N?' => 'N°',
    'â€œ' => '"',
    'â€' => '"',
    'â€™' => "'",
    'â€' => '"',
]);
$text = preg_replace('/^[^\pL\pN#]+$/mu', '', (string) $text);
$text = preg_replace("/(\r?\n){3,}/", "\n\n", (string) $text);

$markdown = "# {$title}\n\n".$text."\n";

if (! is_dir(dirname($output))) {
    mkdir(dirname($output), 0775, true);
}

file_put_contents($output, $markdown);

echo $output.PHP_EOL;
