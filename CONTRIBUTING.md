# Contribuir

## Antes de escribir código

- **Solo se muestra lo que la especificación ya dice.** Cada ejemplo indica la versión y la cláusula que implementa: un campo del esquema, una regla del OpenAPI o una entrada de `obligations`. Si querés una regla nueva o un comportamiento distinto, abrí un issue en [MEIDAM-AR](https://github.com/protocolo-mascotas-argentina/MEIDAM-AR/issues): primero se cambia el estándar.
- **Si alcanza con un ejemplo de datos, va en el estándar.** Para mostrar un documento válido, una solicitud o una respuesta no hace falta código: se propone como `examples` en MEIDAM-AR.
- **Primero PHP, después JS.** Un ejemplo nuevo se escribe en `php/`. La versión en `js/` es una traducción del ejemplo PHP: misma versión, misma cláusula y los mismos casos de prueba.

## Organización

```
php/src/{Standard|Exchange}/V{x_y_z}/NombreDelEjemplo.php
php/tests/{Standard|Exchange}/V{x_y_z}/NombreDelEjemploTest.php
js/src/{standard|exchange}/{x.y.z}/nombre-del-ejemplo.mjs
js/test/{standard|exchange}/{x.y.z}/nombre-del-ejemplo.test.mjs
```

- `Standard` se usa para el modelo de datos y `Exchange` para el protocolo. La carpeta lleva la versión de la especificación que implementa el ejemplo.
- El docblock (PHP) o el comentario inicial (JS) dice qué hace el ejemplo y cita la cláusula: `MEIDAM-AR Intercambio 0.3.0, obligations[3]`.
- Cuando sale una versión nueva, los ejemplos de versiones anteriores no se cambian. Si la regla cambió, se suma un ejemplo en la carpeta de la versión nueva.
- Cada ejemplo nuevo agrega su fila a la tabla del [README](README.md).

## Pruebas

- Cada ejemplo tiene pruebas, y la CI corre las de los dos lenguajes.
- Si un ejemplo produce un documento o un fragmento de uno, la prueba lo valida contra el esquema de su versión (`Spec` en PHP, `src/spec.mjs` en JS).
- Los datos de prueba son inventados: nada de personas, teléfonos, direcciones reales ni fotos de casos verdaderos.

## Estilo

- PHP: `declare(strict_types=1)`, clases `final`, sin dependencias en tiempo de ejecución salvo que el ejemplo trate justo de esa dependencia.
- JS: módulos ES (`.mjs`), sin dependencias en tiempo de ejecución, `node:test` para las pruebas.
- Los nombres en el código van en inglés, como los campos del estándar. La documentación va en español.
