const USER_KEY = 'pets_mobile_user';
const TOKEN_KEY = 'pets_mobile_token';

export function saveUser(user) {
  uni.setStorageSync(USER_KEY, user || {});
}

export function getUser() {
  return uni.getStorageSync(USER_KEY) || null;
}

export function saveToken(token) {
  uni.setStorageSync(TOKEN_KEY, token || '');
}

export function getToken() {
  return uni.getStorageSync(TOKEN_KEY) || '';
}

export function hasToken() {
  return !!getToken();
}

export function clearSession() {
  uni.removeStorageSync(USER_KEY);
  uni.removeStorageSync(TOKEN_KEY);
}
