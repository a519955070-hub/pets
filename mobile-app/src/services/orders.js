import { get, post } from '../common/request';

export function fetchOrders(params) {
  return get('/api/orders/index', params);
}

export function fetchOrderDetail(id) {
  return get('/api/orders/detail', { id });
}

export function updateOrderStatus(payload) {
  return post('/api/orders/updateStatus', payload);
}

export function createOrder(payload) {
  return post('/api/orders/create', payload);
}
