function trimSlash(value) {
  return String(value || '').trim().replace(/\/+$/, '');
}

function toNumber(value, fallback) {
  const parsed = Number(value);
  return Number.isFinite(parsed) && parsed > 0 ? parsed : fallback;
}

function resolveBaseUrl() {
  const env = (import.meta && import.meta.env) || {};
  const platform = typeof __UNI_PLATFORM__ === 'string' ? __UNI_PLATFORM__ : 'h5';

  const common = trimSlash(env.VITE_API_BASE_URL);
  if (common) {
    return common;
  }

  if (platform === 'h5') {
    return trimSlash(env.VITE_API_BASE_URL_H5) || 'http://pets.local';
  }

  if (platform === 'app') {
    return trimSlash(env.VITE_API_BASE_URL_APP) || 'http://192.168.1.20/pets/public';
  }

  return trimSlash(env.VITE_API_BASE_URL_H5) || 'http://pets.local';
}

const config = {
  baseUrl: resolveBaseUrl(),
  timeout: toNumber((import.meta && import.meta.env && import.meta.env.VITE_API_TIMEOUT) || 10000, 10000)
};

export default config;
