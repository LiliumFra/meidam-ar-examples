<?php

declare(strict_types=1);

namespace MeidamAr\Examples\Tests\Exchange\V0_3_0;

use MeidamAr\Examples\Exchange\V0_3_0\TrackSharedCase;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class TrackSharedCaseTest extends TestCase
{
    /** @return iterable<string, array{array<string, mixed>, string}> */
    public static function discoveryCases(): iterable
    {
        yield 'ficha compatible' => [[], 'compatible'];
        yield 'capacidad anunciada no cambia la decisión' => [['capabilities' => ['cases:write']], 'compatible'];
        yield 'otro editor' => [['publisher' => 'otra.example'], 'publisher_mismatch'];
        yield 'falta editor' => [['publisher' => null], 'publisher_mismatch'];
        yield 'solo versión de intercambio coincide' => [['meidam_versions' => ['0.2.0']], 'incompatible'];
        yield 'solo versión de datos coincide' => [['protocol_versions' => ['0.4.0']], 'incompatible'];
        yield 'versión no es una lista' => [['protocol_versions' => '0.3.0'], 'incompatible'];
        yield 'falta versión de datos' => [['meidam_versions' => null], 'incompatible'];
    }

    #[DataProvider('discoveryCases')]
    public function test_discovery(array $changes, string $expected): void
    {
        $fixture = [
            'publisher' => 'origen.example',
            'protocol_versions' => ['0.2.0', '0.3.0'],
            'meidam_versions' => ['0.3.0'],
        ];
        self::assertSame($expected, TrackSharedCase::readDiscovery('origen.example', array_replace($fixture, $changes)));
    }

    /** @return iterable<array{int, ?string, string}> */
    public static function caseReads(): iterable
    {
        yield [200, 'A', 'active'];
        yield [200, 'T', 'closed'];
        yield [200, 'D', 'closed'];
        yield [200, 'R', 'closed'];
        yield [200, 'E', 'closed'];
        yield [200, 'I', 'closed'];
        yield [200, 'U', 'closed'];
        yield [200, null, 'undetermined'];
        yield [200, 'unknown', 'undetermined'];
        yield [410, null, 'withdrawn'];
        yield [404, null, 'not_found'];
        yield [403, 'R', 'undetermined'];
        yield [429, null, 'undetermined'];
        yield [503, 'R', 'undetermined'];
    }

    #[DataProvider('caseReads')]
    public function test_case_read(int $httpStatus, ?string $caseStatus, string $expected): void
    {
        self::assertSame($expected, TrackSharedCase::classifyRead($httpStatus, $caseStatus));
    }
}
