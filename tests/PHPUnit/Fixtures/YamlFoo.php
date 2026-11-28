<?php

declare(strict_types=1);

namespace Tests\Synolia\SyliusGDPRPlugin\PHPUnit\Fixtures;

class YamlFoo
{
    public $email = '';

    public $value;

    public $prefix;

    public $prefixValue;

    public $nullValue;

    public $bar;

    public $dynamicValue;

    private int $id;

    public function getId(): int
    {
        return $this->id;
    }

    public function setId(int $id): self
    {
        $this->id = $id;

        return $this;
    }
}
