import assert from 'node:assert/strict';
import test from 'node:test';
import { errors, exchange } from '../src/spec.mjs';

test('la especificación instalada se puede leer', () => {
  assert.equal(exchange('0.3.0').version, '0.3.0');
});

test('el validador de esquemas acepta y rechaza', () => {
  assert.deepEqual(errors({ state: 'Jujuy' }, '0.3.0', '#/$defs/location'), []);
  assert.notDeepEqual(errors({ state: 'Narnia' }, '0.3.0', '#/$defs/location'), []);
});
