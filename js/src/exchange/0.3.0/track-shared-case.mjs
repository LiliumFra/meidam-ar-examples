// MEIDAM-AR Intercambio 0.3.0: discovery, GET /cases/{id}, obligations[5].
// Clasifica respuestas ya obtenidas. No realiza solicitudes ni concede permisos.
export function readDiscovery(host, discovery) {
  if (typeof host !== 'string' || host === '' || discovery?.publisher !== host) {
    return 'publisher_mismatch';
  }
  const { protocol_versions: protocol, meidam_versions: data } = discovery;
  if (!Array.isArray(protocol) || !protocol.includes('0.3.0') ||
      !Array.isArray(data) || !data.includes('0.3.0')) {
    return 'incompatible';
  }
  return 'compatible';
}

// El cliente ya comprobó que la respuesta corresponde al caso en origen.
// caseStatus es el estado del caso del documento MEIDAM, no el de la copia.
export function classifyRead(httpStatus, caseStatus = null) {
  if (httpStatus === 410) return 'withdrawn';
  if (httpStatus === 404) return 'not_found';
  if (httpStatus !== 200) return 'undetermined';
  if (caseStatus === 'A') return 'active';
  return ['T', 'D', 'R', 'E', 'I', 'U'].includes(caseStatus) ? 'closed' : 'undetermined';
}
