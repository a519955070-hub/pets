import { get } from '../common/request';

export function fetchProfile() {
  return get('/api/profile/index');
}
