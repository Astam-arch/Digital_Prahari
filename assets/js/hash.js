window.sha256File = async function sha256File(file) {
  if (!window.crypto || !window.crypto.subtle) {
    throw new Error('SHA-256 is unavailable in this browser context. Open the app on localhost or HTTPS.');
  }
  if (!file || typeof file.arrayBuffer !== 'function') {
    throw new Error('A readable file is required.');
  }

  const contents = await file.arrayBuffer();
  const digest = await window.crypto.subtle.digest('SHA-256', contents);
  return Array.from(new Uint8Array(digest), (byte) => byte.toString(16).padStart(2, '0')).join('');
};
