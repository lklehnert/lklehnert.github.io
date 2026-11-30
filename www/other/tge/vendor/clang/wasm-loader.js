// Streaming compilation requires application/wasm. Static hosts sometimes
// serve valid .wasm files as application/octet-stream or without a MIME type.
export async function compileWasmResponse(response, assetUrl = response.url || 'Wasm-Asset') {
  const url = String(assetUrl);
  if (!response.ok) throw new Error(`Wasm-Asset konnte nicht geladen werden: ${url} (HTTP ${response.status}).`);
  const mime = response.headers.get('content-type') || '';
  try {
    if (mime === 'application/wasm' && typeof WebAssembly.compileStreaming === 'function') {
      return await WebAssembly.compileStreaming(response);
    }
    const bytes = new Uint8Array(await response.arrayBuffer());
    if (bytes.length < 8 || bytes[0] !== 0 || bytes[1] !== 97 || bytes[2] !== 115 || bytes[3] !== 109) {
      throw new Error(`Keine Wasm-Datei erhalten (Content-Type: ${mime || 'fehlt'}). Prüfe den Asset-Pfad und die Server-Antwort.`);
    }
    return await WebAssembly.compile(bytes);
  } catch (error) {
    throw new Error(`${url}: ${error.message}`, { cause: error });
  }
}
