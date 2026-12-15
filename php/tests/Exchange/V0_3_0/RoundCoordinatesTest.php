<?php

declare(strict_types=1);

namespace MeidamAr\Examples\Tests\Exchange\V0_3_0;

use MeidamAr\Examples\Exchange\V0_3_0\RoundCoordinates;
use MeidamAr\Examples\Tests\Support\Spec;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class RoundCoordinatesTest extends TestCase
{
    public function test_the_cited_clause_is_in_the_specification(): void
    {
        $this->assertSame(
            'Redondear las coordenadas a tres decimales antes de compartirlas.',
            Spec::exchange('0.3.0')['obligations'][3],
        );
    }

    /**
     * @return iterable<string, array{float|int, float}>
     */
    public static function coordinates(): iterable
    {
        yield 'redondea hacia abajo' => [-24.381234, -24.381];
        yield 'redondea hacia arriba' => [-65.111739, -65.112];
        yield 'deja como está lo que ya tiene menos decimales' => [-34.7, -34.7];
        yield 'convierte un entero en float' => [-34, -34.0];
        yield 'no deja un cero negativo' => [-0.0001, 0.0];
    }

    #[DataProvider('coordinates')]
    public function test_it_rounds_both_axes_to_three_decimals(float|int $given, float $expected): void
    {
        $shared = RoundCoordinates::location(['state' => 'Jujuy', 'lat' => $given, 'lng' => $given]);

        $this->assertSame($expected, $shared['lat']);
        $this->assertSame($expected, $shared['lng']);
        $this->assertStringNotContainsString('-0.0', json_encode($shared, JSON_THROW_ON_ERROR));
    }

    public function test_it_leaves_every_other_field_alone(): void
    {
        $location = ['country' => 'AR', 'state' => 'Jujuy', 'city' => 'Perico', 'zone' => null];

        $this->assertSame($location, RoundCoordinates::location($location));
        $this->assertSame(['state' => 'Jujuy', 'lat' => null, 'lng' => null], RoundCoordinates::location(['state' => 'Jujuy', 'lat' => null, 'lng' => null]));
    }

    public function test_the_rounded_location_is_valid_and_never_has_more_than_three_decimals(): void
    {
        $shared = RoundCoordinates::location(['country' => 'AR', 'state' => 'Jujuy', 'city' => 'Perico', 'lat' => -24.381234, 'lng' => -65.111739]);

        $this->assertSame([], Spec::errors($shared, '0.3.0', '#/$defs/location'));
        $this->assertDoesNotMatchRegularExpression('/\d\.\d{4,}/', json_encode($shared, JSON_THROW_ON_ERROR));
    }

    public function test_it_rounds_the_location_of_the_case_in_a_document(): void
    {
        $document = [
            'meidam_version' => '0.3.0',
            'found_pet' => ['location' => ['state' => 'Jujuy', 'lat' => -24.381234, 'lng' => -65.111739]],
        ];

        $shared = RoundCoordinates::document($document);

        $this->assertSame(['state' => 'Jujuy', 'lat' => -24.381, 'lng' => -65.112], $shared['found_pet']['location']);
        $this->assertSame('0.3.0', $shared['meidam_version']);
    }
}
