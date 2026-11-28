<?php

declare(strict_types=1);

namespace Tests\Synolia\SyliusGDPRPlugin\PHPUnit\Fixtures;

class TypedFoo
{
    public $untyped;

    public ?int $nullableInt = null;

    public int|string $union = 0;

    public int|string|null $nullableUnion = null;

    public \DateTimeInterface|string $objectOrString = '';

    public float|int $number = 0;

    public \DateTime $date;

    public ?\DateTimeInterface $nullableDate = null;

    public bool $bool = false;

    public float $float = 0.0;

    public array $array = [];

    /** @var string[] */
    public $docBlockArray;

    public ?string $nullableString = null;

    public array|string $arrayOrString = '';

    public int|bool $intOrBool = 0;

    public float|bool $floatOrBool = 0.0;

    public string|bool $stringOrBool = '';

    public ?array $nullableArray = null;

    public \Countable&\Traversable $intersection;

    /** @var float */
    public $docBlockFloat;

    /** @var int|string|null */
    public $docBlockUnion;

    /** @var \ArrayObject<int, string> */
    public $docBlockGeneric;
}
