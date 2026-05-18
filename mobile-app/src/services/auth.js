import { get, post } from '../common/request';

export function login(payload) {
  return post('/api/auth/login', payload);
}

export function fetchMe() {
  return get('/api/auth/me');
}

export function logout() {
  return post('/api/auth/logout');
}
