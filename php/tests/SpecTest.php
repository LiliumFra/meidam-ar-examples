<?php

declare(strict_types=1);

namespace MeidamAr\Examples\Tests;

use MeidamAr\Examples\Tests\Support\Spec;
use PHPUnit\Framework\TestCase;

final class SpecTest extends TestCase
{
    public function test_the_installed_specification_is_readable(): void
    {
        $this->assertSame('0.3.0', Spec::exchange('0.3.0')['version']);
    }

    public function test_the_schema_validator_accepts_and_rejects(): void
    {
        $this->assertSame([], Spec::errors(['state' => 'Jujuy'], '0.3.0', '#/$defs/location'));
        $this->assertNotSame([], Spec::errors(['state' => 'Narnia'], '0.3.0', '#/$defs/location'));
    }
}
