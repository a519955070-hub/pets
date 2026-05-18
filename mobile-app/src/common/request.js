import config from './config';
import { clearSession, getToken } from '../store/session';

function markAuthFailure(payload) {
  const error = payload || {};
  error.isAuthError = true;
  error.errCode = error.errCode || 'AUTH_REQUIRED';
  clearSession();
  return error;
}

function markNetworkFailure(payload) {
  const error = payload || {};
  error.isNetworkError = true;
  error.errCode = error.errCode || 'NETWORK_ERROR';
  error.msg = error.msg || error.errMsg || 'Network request failed';
  return error;
}

function isAuthFailure(payload) {
  if (!payload || payload.code !== 0) {
    return false;
  }
  return payload.errCode === 'AUTH_REQUIRED' || payload.msg === 'Please login first';
}

function request(url, method, data) {
  return new Promise((resolve, reject) => {
    uni.request({
      url: config.baseUrl + url,
      method,
      data: data || {},
      timeout: config.timeout,
      withCredentials: false,
      header: {
        'content-type': method === 'GET'
          ? 'application/json'
          : 'application/x-www-form-urlencoded',
        Authorization: getToken() ? 'Bearer ' + getToken() : ''
      },
      success: (response) => {
        const payload = response.data || {};

        if (response.statusCode >= 400) {
          if (response.statusCode === 401) {
            reject(markAuthFailure(payload));
            return;
          }
          reject(payload);
          return;
        }

        if (payload.code === 0) {
          if (isAuthFailure(payload)) {
            reject(markAuthFailure(payload));
            return;
          }
          reject(payload);
          return;
        }

        resolve(payload);
      },
      fail: (error) => {
        reject(markNetworkFailure(error));
      }
    });
  });
}

export function get(url, data) {
  return request(url, 'GET', data);
}

export function post(url, data) {
  return request(url, 'POST', data);
}
