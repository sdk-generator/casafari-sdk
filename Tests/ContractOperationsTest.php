<?php
declare(strict_types=1);

namespace CasafariSDK\Tests;

use \FilesystemIterator;
use \PHPUnit\Framework\TestCase;
use \RecursiveDirectoryIterator;
use \RecursiveIteratorIterator;
use \ReflectionClass;
use \ReflectionMethod;

final class ContractOperationsTest extends TestCase
{
    /** @return array<string, string> "METHOD path" => operationId */
    private static function declared(): array
    {
        $contract = json_decode((string) file_get_contents(__DIR__ . '/../contract/openapi.json'), true, flags: JSON_THROW_ON_ERROR);
        $declared = [];
        foreach ($contract['paths'] as $path => $item) {
            foreach ($item as $method => $operation) {
                if (in_array($method, ['get', 'put', 'post', 'delete', 'patch', 'head', 'options', 'trace'], true)) {
                    $declared[strtoupper($method) . ' ' . $path] = $operation['operationId'];
                }
            }
        }
        ksort($declared);
        return $declared;
    }

    public function testTheContractHas46DistinctOperationIds(): void
    {
        $operations = self::declared();
        self::assertCount(46, $operations);
        self::assertCount(46, array_unique($operations));
    }

    public function testEveryRouteHasExactlyOnePublicStaticMethod(): void
    {
        $routes = [];
        $root = __DIR__ . '/../src/Api/';
        foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS)) as $file) {
            if ($file->getExtension() !== 'php') {
                continue;
            }

            $relative = substr($file->getPathname(), strlen($root), -4);
            $api = new ReflectionClass('CasafariSDK\\Api\\' . str_replace(DIRECTORY_SEPARATOR, '\\', $relative));
            $lines = file($file->getPathname());
            foreach ($api->getMethods(ReflectionMethod::IS_PUBLIC) as $method) {
                if ($method->class !== $api->name) {
                    continue;
                }

                $name = $api->name . '::' . $method->name;
                self::assertTrue($method->isStatic(), $name);
                $start = $method->getStartLine() - 1;
                $source = implode('', array_slice($lines, $start, $method->getEndLine() - $start));
                self::assertSame(1, preg_match("/method: Methods::([A-Z]+),\s+uri: '([^']+)'/", $source, $match), $name);
                $routes[] = $match[1] . ' ' . $match[2];
            }
        }
        sort($routes);
        self::assertSame(array_keys(self::declared()), $routes);
    }
}
