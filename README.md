# MEIDAM-AR · Ejemplos

Ejemplos de código para implementar [MEIDAM-AR](https://github.com/protocolo-mascotas-argentina/MEIDAM-AR), el modelo de datos de mascotas, y **MEIDAM-AR Intercambio**, el protocolo para que dos plataformas compartan casos.

> **No normativo.** Lo que manda es la especificación. Si un ejemplo y la especificación no coinciden, se corrige el ejemplo.

## Lenguajes

| Lenguaje | Carpeta | Estado |
|---|---|---|
| PHP 8.2+ | [`php/`](php/) | primero: cada ejemplo nace acá |
| JavaScript (Node 22+) | [`js/`](js/) | traducciones de los ejemplos PHP |

## Ejemplos

| Ejemplo | Versión | Cláusula | PHP | JS |
|---|---|---|---|---|
| Redondear coordenadas antes de compartir | Intercambio 0.3.0 | `obligations[3]` | [RoundCoordinates](php/src/Exchange/V0_3_0/RoundCoordinates.php) | — |
| Interpretar descubrimiento y seguimiento desde el origen | Intercambio 0.3.0 | `discovery`, `GET /cases/{id}`, `obligations[5]` | [TrackSharedCase](php/src/Exchange/V0_3_0/TrackSharedCase.php) | [track-shared-case](js/src/exchange/0.3.0/track-shared-case.mjs) |

### Descubrimiento y seguimiento desde el origen

El ejemplo recibe una ficha ya leída del host conocido en `/.well-known/meidam.json` y comprueba el editor y la compatibilidad de ambas versiones. No busca otras plataformas, no hace solicitudes, no solicita claves ni autoriza escritura. El directorio federado queda fuera de 0.3.0 y no se implementa acá.

Para seguir una copia, el ejemplo distingue un caso activo o cerrado en una respuesta válida de `GET /cases/{id}`, un retiro (`410`) y un caso no encontrado (`404`). `withdrawn` indica que la copia debe borrarse dentro de 24 horas; el ejemplo no programa ni ejecuta la eliminación. Una falla de red, un límite de solicitudes o falta de respuesta no cambian el estado del caso de origen. `closed` no significa necesariamente `R` (reunido): conserva el estado original para informar el motivo.

## Cómo se usa la especificación

Las pruebas validan lo que produce cada ejemplo contra el JSON Schema y el OpenAPI publicados, en la versión que indica el ejemplo:

- **PHP**: el paquete Composer `protocolo-mascotas-argentina/meidam-ar`, que se instala desde el repositorio en GitHub;
- **JS**: `npm run spec` clona el tag de MEIDAM-AR indicado en `js/package.json` (`meidam.tag`) en `js/.meidam-ar/`.

```bash
cd php && composer install && composer test
cd js && npm install && npm run spec && npm test
```

Para sumar un ejemplo, mirá [CONTRIBUTING.md](CONTRIBUTING.md).

## Licencia

El código está bajo [MIT](LICENSE). La especificación MEIDAM-AR tiene su propia licencia (CC-BY-4.0).
