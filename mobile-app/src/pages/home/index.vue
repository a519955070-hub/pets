<template>
  <view class="page">
    <view class="hero-card">
      <view class="hero-copy">
        <text class="hero-kicker">Pets App MVP</text>
        <text class="hero-title">Warm care, goods, and pets in one pocket.</text>
        <text class="hero-desc">
          This page consumes the new `/api/catalog/home` endpoint and shows the
          first batch of data the app needs.
        </text>
      </view>
      <view class="hero-actions">
        <button class="solid-btn" @click="goLogin">Login</button>
        <button class="ghost-btn" @click="loadData">Refresh</button>
      </view>
    </view>

    <view class="section">
      <view class="section-head">
        <text class="section-title">Goods</text>
        <text class="section-meta">{{ goods.length }} items</text>
      </view>
      <view v-if="goods.length" class="card-list">
        <view
          v-for="item in goods"
          :key="'goods-' + item.id"
          class="info-card clickable-card"
          @click="openGoods(item.id)"
        >
          <image
            v-if="resolveImage(item.image)"
            class="card-image"
            :src="resolveImage(item.image)"
            mode="aspectFill"
          />
          <text class="card-tag">Goods</text>
          <text class="card-title">{{ item.name }}</text>
          <text class="card-price">CNY {{ item.price }}</text>
          <text class="card-meta">{{ item.image ? 'Image ready' : 'No image' }}</text>
          <text class="card-link">Tap to view details and order</text>
        </view>
      </view>
      <view v-else class="empty-card">
        <text>No goods data yet.</text>
      </view>
    </view>

    <view class="section">
      <view class="section-head">
        <text class="section-title">Pets</text>
        <text class="section-meta">{{ pets.length }} items</text>
      </view>
      <view v-if="pets.length" class="card-list">
        <view
          v-for="item in pets"
          :key="'pet-' + item.id"
          class="info-card clickable-card"
          @click="openPet(item.id)"
        >
          <image
            v-if="resolveImage(item.image)"
            class="card-image"
            :src="resolveImage(item.image)"
            mode="aspectFill"
          />
          <text class="card-tag pet-tag">Pet</text>
          <text class="card-title">{{ item.name }}</text>
          <text class="card-price">CNY {{ item.price }}</text>
          <text class="card-meta">{{ item.breed }} | {{ item.sex }} | {{ item.age }}</text>
          <text class="card-link">Tap to view details and order</text>
        </view>
      </view>
      <view v-else class="empty-card">
        <text>No pets data yet.</text>
      </view>
    </view>
  </view>
</template>

<script>
import { fetchHome } from '../../services/catalog';
import { resolveImageUrl } from '../../common/media';

export default {
  data() {
    return {
      goods: [],
      pets: []
    };
  },
  onLoad() {
    this.loadData();
  },
  methods: {
    async loadData() {
      try {
        const response = await fetchHome();
        const data = response.data || {};
        this.goods = data.goods || [];
        this.pets = data.pets || [];
      } catch (error) {
        uni.showToast({
          title: error.msg || 'Load failed',
          icon: 'none'
        });
      }
    },
    goLogin() {
      uni.navigateTo({
        url: '/pages/login/index'
      });
    },
    openGoods(id) {
      uni.navigateTo({
        url: '/pages/goods-detail/index?id=' + id
      });
    },
    openPet(id) {
      uni.navigateTo({
        url: '/pages/pet-detail/index?id=' + id
      });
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

.hero-card {
  background: linear-gradient(135deg, #fff6ef 0%, #f1dfd3 100%);
  border-radius: 32rpx;
  padding: 32rpx;
  box-shadow: 0 20rpx 48rpx rgba(124, 76, 47, 0.12);
}

.hero-copy {
  display: flex;
  flex-direction: column;
  gap: 16rpx;
}

.hero-kicker {
  color: #8c5337;
  font-size: 24rpx;
  letter-spacing: 2rpx;
  text-transform: uppercase;
}

.hero-title {
  font-size: 44rpx;
  line-height: 1.25;
  font-weight: 700;
  color: #2f241f;
}

.hero-desc {
  font-size: 28rpx;
  line-height: 1.7;
  color: #745d50;
}

.hero-actions {
  display: flex;
  gap: 20rpx;
  margin-top: 28rpx;
}

.solid-btn,
.ghost-btn {
  flex: 1;
  border-radius: 999rpx;
  font-size: 28rpx;
}

.solid-btn {
  background: #bc6d46;
  color: #ffffff;
}

.ghost-btn {
  background: rgba(255, 255, 255, 0.72);
  color: #8c5337;
  border: 2rpx solid rgba(140, 83, 55, 0.18);
}

.section {
  margin-top: 28rpx;
}

.section-head {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 18rpx;
  padding: 0 6rpx;
}

.section-title {
  font-size: 34rpx;
  font-weight: 700;
}

.section-meta {
  font-size: 24rpx;
  color: #8b7264;
}

.card-list {
  display: flex;
  flex-direction: column;
  gap: 18rpx;
}

.info-card,
.empty-card {
  background: #fffaf6;
  border-radius: 28rpx;
  padding: 24rpx;
  border: 2rpx solid rgba(188, 109, 70, 0.08);
}

.info-card {
  display: flex;
  flex-direction: column;
  gap: 10rpx;
}

.card-image {
  width: 100%;
  height: 300rpx;
  border-radius: 20rpx;
  margin-bottom: 8rpx;
  background: #f4e8dd;
  overflow: hidden;
}

.clickable-card {
  cursor: pointer;
  transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.clickable-card:active {
  transform: scale(0.99);
}

.card-tag {
  align-self: flex-start;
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

.card-title {
  font-size: 30rpx;
  font-weight: 700;
}

.card-price {
  font-size: 28rpx;
  color: #bc6d46;
}

.card-meta {
  font-size: 24rpx;
  color: #7f685c;
}

.card-link {
  font-size: 24rpx;
  color: #8c5337;
}

.empty-card {
  text-align: center;
  color: #7f685c;
}
</style>
