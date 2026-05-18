<template>
  <view class="page">
    <view v-if="item.id" class="detail-card">
      <image
        v-if="resolveImage(item.image)"
        class="detail-image"
        :src="resolveImage(item.image)"
        mode="aspectFit"
      />
      <text class="detail-tag pet-tag">Pet Detail</text>
      <text class="detail-title">{{ item.name }}</text>
      <text class="detail-price">CNY {{ item.price }}</text>
      <text class="detail-meta">{{ item.breed }} | {{ item.sex }} | {{ item.age }}</text>
      <text class="detail-copy">
        This is the first pet detail page for the mobile app. You can place an order directly here.
      </text>

      <button class="primary-btn" :loading="submitting" @click="submitOrder">
        Order This Pet
      </button>
    </view>

    <view v-else class="empty-card">
      <text>Loading pet detail...</text>
    </view>
  </view>
</template>

<script>
import { fetchPetDetail } from '../../services/catalog';
import { createOrder } from '../../services/orders';
import { resolveImageUrl } from '../../common/media';
import { resolveOrderErrorFeedback } from '../../common/order-feedback';

export default {
  data() {
    return {
      itemId: 0,
      item: {},
      submitting: false
    };
  },
  onLoad(options) {
    this.itemId = Number(options.id || 0);
    this.loadData();
  },
  methods: {
    async loadData() {
      if (!this.itemId) {
        uni.showToast({
          title: 'Missing pet id',
          icon: 'none'
        });
        return;
      }

      try {
        const response = await fetchPetDetail(this.itemId);
        this.item = (response.data && response.data.item) || {};
      } catch (error) {
        uni.showToast({
          title: error.msg || 'Load failed',
          icon: 'none'
        });
      }
    },
    async submitOrder() {
      if (!this.item.id) {
        return;
      }
      if (this.submitting) {
        return;
      }

      this.submitting = true;
      try {
        const response = await createOrder({
          type: 'pets',
          itemId: this.item.id
        });
        const orderId = response.data && response.data.orderId;
        const isIdempotent = !!(response.data && response.data.idempotent);

        uni.showToast({
          title: isIdempotent
            ? (orderId ? 'Reused order #' + orderId : 'Reused recent order')
            : (orderId ? 'Order #' + orderId + ' created' : 'Order created'),
          icon: 'success'
        });

        setTimeout(() => {
          uni.switchTab({
            url: '/pages/orders/index'
          });
        }, 300);
      } catch (error) {
        const feedback = resolveOrderErrorFeedback(error);
        if (feedback.kind === 'auth') {
          uni.showModal({
            title: feedback.title,
            content: feedback.content,
            confirmText: 'Go Login',
            success: ({ confirm }) => {
              if (confirm) {
                const currentUrl = '/pages/pet-detail/index?id=' + this.itemId;
                uni.navigateTo({
                  url: '/pages/login/index?redirect=' + encodeURIComponent(currentUrl)
                });
              }
            }
          });
          return;
        }

        if (feedback.kind === 'network') {
          uni.showModal({
            title: feedback.title,
            content: feedback.content,
            confirmText: 'Retry',
            cancelText: 'Later',
            success: ({ confirm }) => {
              if (confirm) {
                this.submitOrder();
              }
            }
          });
          return;
        }

        if (feedback.kind === 'params') {
          uni.showModal({
            title: feedback.title,
            content: feedback.content,
            showCancel: false
          });
          return;
        }

        uni.showToast({
          title: feedback.toast,
          icon: 'none'
        });
      } finally {
        this.submitting = false;
      }
    },
    resolveImage(image) {
      return resolveImageUrl(image);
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
  border-radius: 32rpx;
  padding: 30rpx;
  border: 2rpx solid rgba(188, 109, 70, 0.08);
}

.detail-image {
  width: 100%;
  height: 460rpx;
  border-radius: 22rpx;
  margin-bottom: 16rpx;
  background: #f4e8dd;
}

.detail-tag {
  display: inline-block;
  padding: 8rpx 18rpx;
  border-radius: 999rpx;
  background: rgba(188, 109, 70, 0.12);
  color: #8c5337;
  font-size: 22rpx;
}

.pet-tag {
  background: rgba(99, 132, 102, 0.16);
  color: #567157;
}

.detail-title {
  display: block;
  margin-top: 20rpx;
  font-size: 40rpx;
  font-weight: 700;
  color: #2f241f;
}

.detail-price {
  display: block;
  margin-top: 18rpx;
  font-size: 30rpx;
  color: #bc6d46;
}

.detail-meta,
.detail-copy {
  display: block;
  margin-top: 14rpx;
  font-size: 26rpx;
  color: #7f685c;
  line-height: 1.7;
}

.primary-btn {
  margin-top: 30rpx;
  border-radius: 999rpx;
  background: linear-gradient(135deg, #bc6d46 0%, #8c5337 100%);
  color: #ffffff;
  font-size: 28rpx;
}

.empty-card {
  text-align: center;
  color: #7f685c;
}
</style>
