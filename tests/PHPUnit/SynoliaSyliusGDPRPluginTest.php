<?php

declare(strict_types=1);

namespace Tests\Synolia\SyliusGDPRPlugin\PHPUnit;

use PHPUnit\Framework\TestCase;
use Synolia\SyliusGDPRPlugin\SynoliaSyliusGDPRPlugin;

final class SynoliaSyliusGDPRPluginTest extends TestCase
{
    public function testBundlePathIsTheRepositoryRoot(): void
    {
        self::assertSame(\dirname(__DIR__, 2), (new SynoliaSyliusGDPRPlugin())->getPath());
    }
}
