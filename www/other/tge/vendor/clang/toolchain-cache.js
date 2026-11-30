const databaseName = 'tge-showcase-toolchain';
const sha256 = async blob => Array.from(new Uint8Array(await crypto.subtle.digest('SHA-256', await blob.arrayBuffer())),
  byte => byte.toString(16).padStart(2, '0')).join('');

// Cache only pinned compiler assets, never guest code or arbitrary requests.
// Entries are committed after the complete body matches the build's checksum.
export function createToolchainFetch(manifest, onEvent = () => {}) {
  let database, warned = false;
  const unavailable = error => {
    if (!warned) { warned = true; onEvent({ type: 'unavailable', message: error?.message || String(error) }); }
  };
  function open() {
    if (!database) database = new Promise((resolve, reject) => {
      const request = indexedDB.open(databaseName, 1);
      request.onupgradeneeded = () => request.result.createObjectStore('files');
      request.onerror = () => reject(request.error);
      request.onsuccess = () => {
        const db = request.result;
        db.onversionchange = () => { db.close(); database = undefined; };
        resolve(db);
      };
    }).catch(error => { unavailable(error); return null; });
    return database;
  }
  async function storage(mode, operation) {
    const db = await open();
    if (!db) return undefined;
    return new Promise((resolve, reject) => {
      const transaction = db.transaction('files', mode);
      const request = operation(transaction.objectStore('files'));
      transaction.oncomplete = () => resolve(request.result);
      transaction.onerror = () => reject(transaction.error || new Error('Cache I/O failed'));
      transaction.onabort = () => reject(transaction.error || new Error('Cache transaction aborted'));
    });
  }
  return async function fetchToolchainAsset(input, options) {
    const url = new URL(input);
    const name = url.pathname.split('/').at(-1), expected = manifest.files[name];
    if (!expected) return fetch(input, options);
    try {
      const cached = await storage('readonly', store => store.get(name));
      if (cached) {
        if (cached.version === manifest.version && cached.hash === expected.hash && cached.body instanceof Blob &&
          cached.body.size === expected.size && await sha256(cached.body) === expected.hash) {
          onEvent({ type: 'hit', name, size: expected.size });
          return new Response(cached.body, { headers: { 'content-type': expected.mime, 'content-length': expected.size } });
        }
        await storage('readwrite', store => store.delete(name));
      }
    } catch (error) { unavailable(error); }
    const response = await fetch(input, options);
    if (!response.ok || !response.body || warned) return response;
    let chunks = [], size = 0;
    // Preserve streaming and progress while collecting a copy for IndexedDB.
    return new Response(response.body.pipeThrough(new TransformStream({
      transform(chunk, controller) {
        size += chunk.length;
        if (size <= expected.size && chunks) chunks.push(chunk);
        else chunks = null;
        controller.enqueue(chunk);
      },
      async flush() {
        if (!chunks || size !== expected.size) return;
        try {
          const body = new Blob(chunks, { type: expected.mime }); chunks = null;
          if (await sha256(body) !== expected.hash) return;
          await storage('readwrite', store => store.put({ version: manifest.version, hash: expected.hash, body }, name));
        } catch (error) { unavailable(error); }
      },
    })), { status: response.status, statusText: response.statusText, headers: response.headers });
  };
}
