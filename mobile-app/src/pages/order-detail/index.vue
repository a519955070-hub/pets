<template>
  <view class="page">
    <view v-if="item.id" class="detail-card">
      <image
        v-if="resolveImage(item.sourceItem && item.sourceItem.image)"
        class="detail-image"
        :src="resolveImage(item.sourceItem && item.sourceItem.image)"
        mode="aspectFit"
      />

      <view class="title-row">
        <text class="title">{{ item.goodsName }}</text>
        <text class="status" :class="'status-' + (item.status || 'pending')">{{ statusText }}</text>
      </view>

      <text class="price">CNY {{ item.price }}</text>
      <text class="meta">Order ID: {{ item.id }}</text>
      <text class="meta">Created: {{ item.createdAt }}</text>
      <text class="meta">Type: {{ typeLabel }}</text>

      <view v-if="actionButtons.length" class="actions">
        <button
          v-for="btn in actionButtons"
          :key="btn.action"
          class="action-btn"
          :class="btn.action === 'pay' ? 'action-pay' : 'action-cancel'"
          :loading="updatingAction === btn.action"
          @click="onAction(btn.action)"
        >
          {{ btn.label }}
        </button>
      </view>

      <view v-if="item.sourceType === 'pets'" class="pet-meta">
        <text class="meta">Breed: {{ item.sourceItem.breed || '-' }}</text>
        <text class="meta">Sex: {{ item.sourceItem.sex || '-' }}</text>
        <text class="meta">Age: {{ item.sourceItem.age || '-' }}</text>
      </view>
    </view>

    <view v-else class="empty-card">
      <text>{{ loading ? 'Loading order detail...' : emptyText }}</text>
      <button v-if="needsLogin" class="action-btn action-pay" @click="goLogin">Go Login</button>
      <button v-else class="action-btn action-pay" @click="loadData">Retry</button>
    </view>
  </view>
</template>

<script>
import { fetchOrderDetail, updateOrderStatus } from '../../services/orders';
import { resolveImageUrl } from '../../common/media';

export default {
  data() {
    return {
      orderId: 0,
      item: {},
      loading: false,
      updatingAction: '',
      needsLogin: false,
      emptyText: 'Order detail not available.'
    };
  },
  computed: {
    statusText() {
      return this.item.statusLabel || this.item.status || 'pending';
    },
    typeLabel() {
      if (this.item.sourceType === 'goods') {
        return 'Goods';
      }
      if (this.item.sourceType === 'pets') {
        return 'Pet';
      }
      return 'Unknown';
    },
    actionButtons() {
      const actions = Array.isArray(this.item.availableActions) ? this.item.availableActions : [];
      return actions.map((action) => {
        if (action === 'pay') {
          return { action: 'pay', label: 'Mark as Paid' };
        }
        if (action === 'cancel') {
          return { action: 'cancel', label: 'Cancel Order' };
        }
        return { action, label: action };
      });
    }
  },
  onLoad(options) {
    this.orderId = Number(options.id || 0);
    this.loadData();
  },
  methods: {
    async loadData() {
      if (!this.orderId) {
        this.emptyText = 'Missing order id.';
        return;
      }

      this.loading = true;
      try {
        const response = await fetchOrderDetail(this.orderId);
        this.item = (response.data && response.data.item) || {};
        this.needsLogin = false;
      } catch (error) {
        this.item = {};
        this.needsLogin = !!error.isAuthError;
        this.emptyText = error.msg || (this.needsLogin ? 'Please login first.' : 'Load failed.');
      } finally {
        this.loading = false;
      }
    },
    resolveImage(image) {
      return resolveImageUrl(image);
    },
    async onAction(action) {
      if (!this.item.id || this.updatingAction) {
        return;
      }

      const isCancel = action === 'cancel';
      if (isCancel) {
        const confirmResult = await new Promise((resolve) => {
          uni.showModal({
            title: 'Cancel order',
            content: 'Do you want to cancel this order?',
            confirmText: 'Confirm',
            success: ({ confirm }) => resolve(!!confirm)
          });
        });
        if (!confirmResult) {
          return;
        }
      }

      this.updatingAction = action;
      try {
        const response = await updateOrderStatus({
          orderId: this.item.id,
          action
        });
        this.item = (response.data && response.data.item) || this.item;
        uni.showToast({
          title: action === 'pay' ? 'Order marked as paid' : 'Order cancelled',
          icon: 'success'
        });
      } catch (error) {
        if (error.isAuthError) {
          this.goLogin();
          return;
        }

        uni.showToast({
          title: error.msg || 'Status update failed',
          icon: 'none'
        });
      } finally {
        this.updatingAction = '';
      }
    },
    goLogin() {
      uni.navigateTo({
        url: '/pages/login/index?redirect=' + encodeURIComponent('/pages/order-detail/index?id=' + this.orderId)
      });
    }
  }
};
</script>

<style lang="scss">
.page {
  padding: 24rpx;
}

.detail-card,
.empty-card {
  background: #fffaf6;
  border-radius: 28rpx;
  padding: 24rpx;
  border: 2rpx solid rgba(188, 109, 70, 0.08);
}

.detail-image {
  width: 100%;
  height: 420rpx;
  border-radius: 20rpx;
  background: #f4e8dd;
  margin-bottom: 16rpx;
}

.title-row {
  display: flex;
  justify-content: space-between;
  align-items: flex-start;
  gap: 16rpx;
}

.title {
  font-size: 34rpx;
  font-weight: 700;
  color: #2f241f;
}

.status {
  padding: 8rpx 16rpx;
  border-radius: 999rpx;
  background: rgba(188, 109, 70, 0.12);
  color: #8c5337;
  font-size: 22rpx;
}

.status-paid {
  background: rgba(86, 113, 87, 0.14);
  color: #567157;
}

.status-cancelled {
  background: rgba(155, 94, 94, 0.14);
  color: #8a4c4c;
}

.price {
  display: block;
  margin-top: 16rpx;
  font-size: 30rpx;
  color: #bc6d46;
}

.meta {
  display: block;
  margin-top: 10rpx;
  font-size: 25rpx;
  color: #7d6558;
}

.pet-meta {
  margin-top: 8rpx;
}

.actions {
  margin-top: 18rpx;
  display: flex;
  gap: 16rpx;
}

.empty-card {
  text-align: center;
  color: #7d6558;
}

.action-btn {
  border-radius: 999rpx;
  font-size: 26rpx;
}

.action-pay {
  background: #bc6d46;
  color: #ffffff;
}

.action-cancel {
  background: rgba(155, 94, 94, 0.16);
  color: #8a4c4c;
  border: 2rpx solid rgba(155, 94, 94, 0.24);
}

.empty-card .action-btn {
  margin-top: 20rpx;
  color: #ffffff;
}
</style>
