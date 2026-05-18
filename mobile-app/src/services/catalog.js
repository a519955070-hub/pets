import { get } from '../common/request';

export function fetchHome() {
  return get('/api/catalog/home');
}

export function fetchGoods(params) {
  return get('/api/catalog/goods', params);
}

export function fetchPets(params) {
  return get('/api/catalog/pets', params);
}

export function fetchGoodsDetail(id) {
  return get('/api/catalog/goodsDetail', { id });
}

export function fetchPetDetail(id) {
  return get('/api/catalog/petDetail', { id });
}
