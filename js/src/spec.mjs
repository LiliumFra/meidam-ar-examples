// Lee la especificación MEIDAM-AR de .meidam-ar/ (npm run spec) y valida contra sus esquemas.
// Es el equivalente de php/tests/Support/Spec.php.
import { existsSync, readFileSync } from 'node:fs';
import Ajv2020 from 'ajv/dist/2020.js';
import addFormats from 'ajv-formats';

const root = new URL('../.meidam-ar/', import.meta.url);

export function specPath(relative) {
  const url = new URL(relative, root);
  if (!existsSync(url)) {
    throw new Error(`La especificación no tiene ${relative}. ¿Corriste npm run spec?`);
  }
  return url;
}

const readJson = (relative) => JSON.parse(readFileSync(specPath(relative), 'utf8'));

/** Una versión del protocolo de intercambio, tal como está en exchange/{versión}.json. */
export const exchange = (version) => readJson(`exchange/${version}.json`);

const validators = new Map();

/**
 * Valida un valor contra el JSON Schema de una versión de datos.
 * pointer es la parte del esquema con la que se valida, por ejemplo '#/$defs/location'.
 * Devuelve los errores de ajv, o una lista vacía.
 */
export function errors(value, version, pointer = '') {
  if (!validators.has(version)) {
    const ajv = new Ajv2020({ allErrors: true, strict: false });
    addFormats(ajv);
    const schema = readJson(`dist/standard/${version}/pet.schema.json`);
    ajv.addSchema(schema);
    validators.set(version, { ajv, id: schema.$id });
  }
  const { ajv, id } = validators.get(version);
  const validate = ajv.getSchema(id + pointer);
  return validate(value) ? [] : validate.errors;
}
