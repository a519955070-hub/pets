function extractMessage(error) {
  return String(
    (error && (error.msg || error.errMsg || error.message)) || ''
  ).trim();
}

function isNetworkIssue(error, message) {
  const text = String(message || '').toLowerCase();
  return !!(
    (error && error.isNetworkError) ||
    text.includes('request:fail') ||
    text.includes('timeout') ||
    text.includes('network') ||
    text.includes('socket')
  );
}

function isParamIssue(message) {
  const text = String(message || '').toLowerCase();
  return (
    text.includes('required') ||
    text.includes('missing') ||
    text.includes('invalid') ||
    text.includes('not found')
  );
}

export function resolveOrderErrorFeedback(error) {
  const message = extractMessage(error);
  const errCode = String((error && error.errCode) || '').trim().toUpperCase();

  if (error && (error.isAuthError || errCode === 'AUTH_REQUIRED')) {
    return {
      kind: 'auth',
      title: 'Login required',
      content: 'Please login first, then continue placing this order.',
      toast: ''
    };
  }

  if (isNetworkIssue(error, message)) {
    return {
      kind: 'network',
      title: 'Network issue',
      content: 'Network is unavailable or timed out. Please check your connection and retry.',
      toast: 'Network issue, please retry'
    };
  }

  if (
    errCode === 'INVALID_PARAMS' ||
    errCode === 'GOODS_NOT_FOUND' ||
    errCode === 'PETS_NOT_FOUND' ||
    errCode === 'ORDER_NOT_FOUND' ||
    isParamIssue(message)
  ) {
    return {
      kind: 'params',
      title: 'Order data issue',
      content: message || 'Current order data is invalid. Please refresh and try again.',
      toast: message || 'Order data issue'
    };
  }

  return {
    kind: 'generic',
    title: 'Order failed',
    content: message || 'Order failed, please try again later.',
    toast: message || 'Order failed'
  };
}
