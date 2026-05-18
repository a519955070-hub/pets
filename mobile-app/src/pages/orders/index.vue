<template>
  <view class="page">
    <view class="top-card">
      <text class="top-title">Order timeline</text>
      <text class="top-desc">This page reads `GET /api/orders/index`.</text>
      <button class="refresh-btn" @click="loadData">Refresh</button>
    </view>

    <view v-if="orders.length" class="order-list">
      <view
        v-for="item in orders"
        :key="item.id"
        class="order-card clickable-card"
        @click="openDetail(item.id)"
      >
        <view class="order-head">
          <text class="order-name">{{ item.goodsName }}</text>
          <text class="order-status" :class="'order-status-' + (item.status || 'pending')">
            {{ item.statusLabel || item.status || 'pending' }}
          </text>
        </view>
        <text class="order-price">CNY {{ item.price }}</text>
        <text class="order-meta">Order ID: {{ item.id }}</text>
        <text class="order-meta">Created: {{ item.createdAt }}</text>
        <text class="order-link">Tap to view order details</text>
      </view>
    </view>

    <view v-else class="empty-card">
      <text>{{ needsLogin ? 'Please login to load your orders.' : 'No order data yet.' }}</text>
      <button class="empty-btn" @click="goLogin">Go Login</button>
    </view>
  </view>
</template>

<script>
import { fetchOrders } from '../../services/orders';

export default {
  data() {
    return {
      orders: [],
      needsLogin: false
    };
  },
  onShow() {
    this.loadData();
  },
  methods: {
    async loadData() {
      try {
        const response = await fetchOrders({
          page: 1,
          pageSize: 10
        });
        this.orders = (response.data && response.data.list) || [];
        this.needsLogin = false;
      } catch (error) {
        this.orders = [];
        this.needsLogin = !!error.isAuthError;

        if (!error.isAuthError) {
          uni.showToast({
            title: error.msg || 'Load failed',
            icon: 'none'
          });
        }
      }
    },
    goLogin() {
      uni.navigateTo({
        url: '/pages/login/index'
      });
    },
    openDetail(orderId) {
      uni.navigateTo({
        url: '/pages/order-detail/index?id=' + orderId
      });
    }
  }
};
</script>

<style lang="scss">
.page {
  padding: 24rpx;
}

.top-card,
.order-card,
.empty-card {
  background: #fffaf6;
  border-radius: 28rpx;
  padding: 24rpx;
  border: 2rpx solid rgba(188, 109, 70, 0.08);
}

.top-card {
  background: linear-gradient(135deg, #f8eadf 0%, #fffaf6 100%);
}

.top-title {
  display: block;
  font-size: 38rpx;
  font-weight: 700;
}

.top-desc {
  display: block;
  margin-top: 10rpx;
  color: #7d6558;
  font-size: 26rpx;
}

.refresh-btn,
.empty-btn {
  margin-top: 20rpx;
  border-radius: 999rpx;
  background: #bc6d46;
  color: #ffffff;
  font-size: 28rpx;
}

.order-list {
  margin-top: 24rpx;
  display: flex;
  flex-direction: column;
  gap: 18rpx;
}

.order-head {
  display: flex;
  justify-content: space-between;
  gap: 16rpx;
}

.order-name {
  font-size: 30rpx;
  font-weight: 700;
}

.order-status {
  padding: 8rpx 16rpx;
  border-radius: 999rpx;
  background: rgba(188, 109, 70, 0.12);
  color: #8c5337;
  font-size: 22rpx;
}

.order-status-paid {
  background: rgba(86, 113, 87, 0.14);
  color: #567157;
}

.order-status-cancelled {
  background: rgba(155, 94, 94, 0.14);
  color: #8a4c4c;
}

.order-price {
  display: block;
  margin-top: 16rpx;
  font-size: 28rpx;
  color: #bc6d46;
}

.order-meta {
  display: block;
  margin-top: 8rpx;
  color: #7d6558;
  font-size: 24rpx;
}

.order-link {
  display: block;
  margin-top: 12rpx;
  color: #8c5337;
  font-size: 24rpx;
}

.clickable-card {
  cursor: pointer;
  transition: transform 0.2s ease;
}

.clickable-card:active {
  transform: scale(0.99);
}

.empty-card {
  margin-top: 24rpx;
  text-align: center;
  color: #7d6558;
}
</style>
