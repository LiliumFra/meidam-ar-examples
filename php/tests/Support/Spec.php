<?php

declare(strict_types=1);

namespace MeidamAr\Examples\Tests\Support;

use Composer\InstalledVersions;
use Opis\JsonSchema\Errors\ErrorFormatter;
use Opis\JsonSchema\Validator;
use RuntimeException;

/**
 * Lee la especificación MEIDAM-AR instalada con Composer y valida contra sus esquemas.
 */
final class Spec
{
    public const PACKAGE = 'protocolo-mascotas-argentina/meidam-ar';

    public static function path(string $relative): string
    {
        $root = InstalledVersions::getInstallPath(self::PACKAGE)
            ?? throw new RuntimeException(self::PACKAGE.' no está instalado.');
        $path = rtrim($root, '/').'/'.ltrim($relative, '/');

        if (! is_file($path)) {
            throw new RuntimeException("La especificación instalada no tiene {$relative}.");
        }

        return $path;
    }

    /**
     * Una versión del protocolo de intercambio, tal como está en exchange/{versión}.json.
     *
     * @return array<string, mixed>
     */
    public static function exchange(string $version): array
    {
        return json_decode((string) file_get_contents(self::path("exchange/{$version}.json")), true, flags: JSON_THROW_ON_ERROR);
    }

    /**
     * Valida un valor contra el JSON Schema de una versión de datos. Devuelve los errores, o una lista vacía.
     *
     * @param  string  $pointer  Parte del esquema con la que se valida, por ejemplo "#/$defs/location". Vacío es el documento entero.
     * @return array<string, list<string>>
     */
    public static function errors(mixed $value, string $version, string $pointer = ''): array
    {
        $path = self::path("dist/standard/{$version}/pet.schema.json");
        $schema = json_decode((string) file_get_contents($path), flags: JSON_THROW_ON_ERROR);

        $validator = new Validator();
        $validator->setMaxErrors(10);
        $validator->resolver()->registerFile($schema->{'$id'}, $path);

        $data = json_decode(json_encode($value, JSON_THROW_ON_ERROR | JSON_PRESERVE_ZERO_FRACTION), flags: JSON_THROW_ON_ERROR);
        $result = $validator->validate($data, $schema->{'$id'}.$pointer);

        return $result->isValid() ? [] : (new ErrorFormatter())->format($result->error());
    }
}
