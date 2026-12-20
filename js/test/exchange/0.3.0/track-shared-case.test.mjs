import assert from 'node:assert/strict';
import test from 'node:test';
import { classifyRead, readDiscovery } from '../../../src/exchange/0.3.0/track-shared-case.mjs';

const discovery = {
  publisher: 'origen.example',
  protocol_versions: ['0.2.0', '0.3.0'],
  meidam_versions: ['0.3.0'],
};

const discoveryCases = [
  ["ficha compatible",{},"compatible"],
  ["capacidad anunciada no cambia la decisión",{"capabilities":["cases:write"]},"compatible"],
  ["otro editor",{"publisher":"otra.example"},"publisher_mismatch"],
  ["falta editor",{"publisher":null},"publisher_mismatch"],
  ["solo versión de intercambio coincide",{"meidam_versions":["0.2.0"]},"incompatible"],
  ["solo versión de datos coincide",{"protocol_versions":["0.4.0"]},"incompatible"],
  ["versión no es una lista",{"protocol_versions":"0.3.0"},"incompatible"],
  ["falta versión de datos",{"meidam_versions":null},"incompatible"],
];
for (const [name, changes, expected] of discoveryCases) {
  test(name, () => assert.equal(readDiscovery('origen.example', { ...discovery, ...changes }), expected));
}

const caseReads = [
  [200,"A","active"],
  [200,"T","closed"],
  [200,"D","closed"],
  [200,"R","closed"],
  [200,"E","closed"],
  [200,"I","closed"],
  [200,"U","closed"],
  [200,null,"undetermined"],
  [200,"unknown","undetermined"],
  [410,null,"withdrawn"],
  [404,null,"not_found"],
  [403,"R","undetermined"],
  [429,null,"undetermined"],
  [503,"R","undetermined"],
];
for (const [httpStatus, caseStatus, expected] of caseReads) {
  test(`GET /cases/{id}: ${httpStatus}, ${caseStatus} → ${expected}`, () => {
    assert.equal(classifyRead(httpStatus, caseStatus), expected);
  });
}
