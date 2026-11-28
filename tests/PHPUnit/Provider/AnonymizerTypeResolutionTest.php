<?php

declare(strict_types=1);

namespace Tests\Synolia\SyliusGDPRPlugin\PHPUnit\Provider;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Synolia\SyliusGDPRPlugin\Provider\Anonymizer;
use Tests\Synolia\SyliusGDPRPlugin\PHPUnit\Fixtures\TypedFoo;

final class AnonymizerTypeResolutionTest extends TestCase
{
    #[DataProvider('propertyTypesProvider')]
    public function testGetBuiltinType(string $property, string $expectedType): void
    {
        $reflection = new \ReflectionClass(Anonymizer::class);
        $anonymizer = $reflection->newInstanceWithoutConstructor();
        $method = $reflection->getMethod('getBuiltinType');

        $this->assertSame($expectedType, $method->invoke($anonymizer, TypedFoo::class, $property));
    }

    /**
     * @return iterable<string, array{string, string}>
     */
    public static function propertyTypesProvider(): iterable
    {
        yield 'untyped' => ['untyped', 'string'];
        yield 'nullable int' => ['nullableInt', 'int'];
        yield 'union' => ['union', 'string'];
        yield 'nullable union' => ['nullableUnion', 'string'];
        yield 'object or string union' => ['objectOrString', 'object'];
        yield 'numeric union' => ['number', 'float'];
        yield 'object' => ['date', 'object'];
        yield 'nullable object' => ['nullableDate', 'object'];
        yield 'bool' => ['bool', 'bool'];
        yield 'float' => ['float', 'float'];
        yield 'array' => ['array', 'array'];
        yield 'docblock array' => ['docBlockArray', 'array'];
        yield 'nullable string' => ['nullableString', 'string'];
        yield 'array or string union' => ['arrayOrString', 'array'];
        yield 'int or bool union' => ['intOrBool', 'int'];
        yield 'float or bool union' => ['floatOrBool', 'float'];
        yield 'string or bool union' => ['stringOrBool', 'string'];
        yield 'nullable array' => ['nullableArray', 'array'];
        yield 'intersection' => ['intersection', 'object'];
        yield 'docblock float' => ['docBlockFloat', 'float'];
        yield 'docblock nullable union' => ['docBlockUnion', 'string'];
        yield 'docblock generic object' => ['docBlockGeneric', 'object'];
    }
}
