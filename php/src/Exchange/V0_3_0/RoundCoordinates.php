<?php

declare(strict_types=1);

namespace MeidamAr\Examples\Exchange\V0_3_0;

/**
 * Redondea lat y lng a tres decimales (unos 110 m) antes de compartir un caso.
 *
 * MEIDAM-AR Intercambio 0.3.0, obligations[3]:
 *   "Redondear las coordenadas a tres decimales antes de compartirlas."
 * MEIDAM-AR 0.3.0, $defs.location.lat y $defs.location.lng:
 *   "Hasta tres decimales (unos 110 m) al intercambiar, para no señalar un domicilio."
 *
 * Solo cambia lat y lng. Los demás campos de la ubicación quedan como llegaron:
 * qué más se comparte lo decide cada plataforma, no este ejemplo.
 * Un -0.0 que queda después de redondear pasa a 0.0, para que el JSON no muestre "-0.0".
 */
final class RoundCoordinates
{
    public const DECIMALS = 3;

    /** Las claves de un documento MEIDAM-AR que tienen una ubicación. */
    public const CASE_KEYS = ['lost_pet', 'found_pet', 'seen_pet'];

    /**
     * @param  array<string, mixed>  $location  Un objeto location de MEIDAM-AR.
     * @return array<string, mixed>
     */
    public static function location(array $location): array
    {
        foreach (['lat', 'lng'] as $axis) {
            $value = $location[$axis] ?? null;

            if (is_int($value) || is_float($value)) {
                $location[$axis] = round($value, self::DECIMALS) + 0.0;
            }
        }

        return $location;
    }

    /**
     * Redondea la ubicación del caso que trae un documento MEIDAM-AR completo.
     *
     * @param  array<string, mixed>  $document
     * @return array<string, mixed>
     */
    public static function document(array $document): array
    {
        foreach (self::CASE_KEYS as $key) {
            if (is_array($document[$key]['location'] ?? null)) {
                $document[$key]['location'] = self::location($document[$key]['location']);
            }
        }

        return $document;
    }
}
