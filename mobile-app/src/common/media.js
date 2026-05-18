import config from './config';

function trimTrailingSlash(input) {
  return String(input || '').replace(/\/+$/, '');
}

export function resolveImageUrl(imagePath) {
  const raw = String(imagePath || '').trim();
  if (!raw) {
    return '';
  }

  if (/^(https?:)?\/\//i.test(raw) || raw.startsWith('data:') || raw.startsWith('blob:')) {
    return raw;
  }

  const baseUrl = trimTrailingSlash(config.baseUrl);
  if (!baseUrl) {
    return raw;
  }

  if (raw.startsWith('/')) {
    return baseUrl + raw;
  }

  const petAliasMatch = raw.match(/^pet(\d+\.(?:jpg|jpeg|png|webp|gif))$/i);
  if (petAliasMatch) {
    return baseUrl + '/imgs/pets' + petAliasMatch[1];
  }

  if (!raw.includes('/')) {
    return baseUrl + '/imgs/' + raw;
  }

  return baseUrl + '/' + raw;
}
