#!/usr/bin/env php
<?php
declare(strict_types=1);

/**
 * Regenerates src/ from contract/openapi.json with sdk-generator, or with --check verifies that src/ is exactly
 * what the contract produces. The generator's own composer.json output is not used: this repository keeps its own.
 */
require __DIR__ . '/../vendor/autoload.php';

use SDKGenerator\Generator\Compiler;
use SDKGenerator\Generator\Compiler\Source;

$root = dirname(__DIR__);
$check = in_array('--check', $argv, true);
$contract = (new Source())->read($root . '/contract/openapi.json', validateFormats: true, repair: true);
$compiler = new Compiler('CasafariSDK', 'sdk-generator/casafari-sdk');
$generated = [];
foreach ($compiler->files($contract) as $path => $content) {
    if (str_starts_with($path, 'src/')) {
        $generated[$path] = str_replace("\r\n", "\n", $content);
    }
}

$existing = [];
$iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root . '/src', FilesystemIterator::SKIP_DOTS));
foreach ($iterator as $file) {
    $relative = substr($file->getPathname(), strlen($root . '/src/'));
    $path = 'src/' . str_replace(DIRECTORY_SEPARATOR, '/', $relative);
    $existing[$path] = str_replace("\r\n", "\n", (string) file_get_contents($file->getPathname()));
}

if ($check) {
    $stale = array_keys(array_diff_assoc($generated, $existing) + array_diff_key($existing, $generated));
    if ($stale !== []) {
        fwrite(STDERR, "src/ does not match contract/openapi.json. Run `composer regenerate`. First differences:\n  " . implode("\n  ", array_slice($stale, 0, 10)) . "\n");
        exit(1);
    }
    echo count($generated), " files match the contract.\n";
    exit(0);
}

foreach (array_diff_assoc($generated, $existing) as $path => $content) {
    @mkdir(dirname($root . '/' . $path), 0777, true);
    if (file_put_contents($root . '/' . $path, $content) !== strlen($content)) {
        throw new RuntimeException("Cannot write $path");
    }
}
foreach (array_diff_key($existing, $generated) as $path => $_) {
    if (str_ends_with($path, '.php')) {
        unlink($root . '/' . $path);
    }
}
echo 'Wrote ', count($generated), " files to src/.\n";
