<?php

declare(strict_types=1);

namespace MeidamAr\Examples\Exchange\V0_3_0;

/**
 * MEIDAM-AR Intercambio 0.3.0: discovery, GET /cases/{id}, obligations[5].
 * Clasifica respuestas ya obtenidas. No realiza solicitudes ni concede permisos.
 */
final class TrackSharedCase
{
    /** @param array<string, mixed> $discovery Ficha decodificada del host consultado. */
    public static function readDiscovery(string $host, array $discovery): string
    {
        if ($host === '' || ($discovery['publisher'] ?? null) !== $host) {
            return 'publisher_mismatch';
        }

        $protocol = $discovery['protocol_versions'] ?? null;
        $data = $discovery['meidam_versions'] ?? null;
        if (!is_array($protocol) || !array_is_list($protocol) || !in_array('0.3.0', $protocol, true)
            || !is_array($data) || !array_is_list($data) || !in_array('0.3.0', $data, true)) {
            return 'incompatible';
        }

        return 'compatible';
    }

    /**
     * El cliente ya comprobó que la respuesta corresponde al caso en origen.
     * $caseStatus es el estado del caso del documento MEIDAM, no el de la copia.
     */
    public static function classifyRead(int $httpStatus, ?string $caseStatus = null): string
    {
        return match ($httpStatus) {
            410 => 'withdrawn',
            404 => 'not_found',
            200 => match ($caseStatus) {
                'A' => 'active',
                'T', 'D', 'R', 'E', 'I', 'U' => 'closed',
                default => 'undetermined',
            },
            default => 'undetermined',
        };
    }
}
