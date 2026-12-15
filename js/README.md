# Ejemplos en JavaScript

Traducciones de los ejemplos de [`../php`](../php). Cada ejemplo nace en PHP y acá se traduce con la misma versión, la misma cláusula y los mismos casos de prueba.

```bash
npm install
npm run spec   # clona en .meidam-ar/ el tag de MEIDAM-AR que indica package.json (meidam.tag)
npm test
```

- Módulos ES (`.mjs`), sin dependencias en tiempo de ejecución. `ajv` solo se usa en las pruebas, para validar contra el esquema.
- `src/spec.mjs` cumple el papel de `php/tests/Support/Spec.php`: lee la especificación y valida contra sus esquemas.
- Organización: `src/{standard|exchange}/{x.y.z}/nombre.mjs` y `test/{standard|exchange}/{x.y.z}/nombre.test.mjs`.
