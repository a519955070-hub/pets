<template>
  <view class="page">
    <view class="profile-hero">
      <text class="eyebrow">Profile API</text>
      <text class="hero-name">{{ user.name || 'Guest User' }}</text>
      <text class="hero-meta">{{ user.account || 'Not logged in' }}</text>
    </view>

    <view v-if="user.id" class="detail-card">
      <view class="detail-row">
        <text class="detail-label">Phone</text>
        <text class="detail-value">{{ user.phone || '-' }}</text>
      </view>
      <view class="detail-row">
        <text class="detail-label">Email</text>
        <text class="detail-value">{{ user.email || '-' }}</text>
      </view>
      <view class="detail-row">
        <text class="detail-label">Balance</text>
        <text class="detail-value">CNY {{ user.balance || 0 }}</text>
      </view>
      <button class="primary-btn" @click="loadData">Refresh Profile</button>
      <button class="ghost-btn" @click="submitLogout">Logout</button>
    </view>

    <view v-else class="detail-card empty-card">
      <text class="empty-copy">Login is required before this page can load profile data.</text>
      <button class="primary-btn" @click="goLogin">Go Login</button>
    </view>
  </view>
</template>

<script>
import { logout } from '../../services/auth';
import { fetchProfile } from '../../services/profile';
import { clearSession, getUser, saveUser } from '../../store/session';

export default {
  data() {
    return {
      user: getUser() || {}
    };
  },
  onShow() {
    this.loadData(false);
  },
  methods: {
    async loadData(showToast = true) {
      try {
        const response = await fetchProfile();
        this.user = (response.data && response.data.user) || {};
        saveUser(this.user);

        if (showToast) {
          uni.showToast({
            title: 'Profile updated',
            icon: 'success'
          });
        }
      } catch (error) {
        if (error.isAuthError) {
          this.user = {};
          clearSession();
          return;
        }

        if (showToast) {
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
    async submitLogout() {
      try {
        await logout();
      } catch (error) {
        // Even if the token is already invalid, we still clear local state.
      }

      clearSession();
      this.user = {};
      uni.showToast({
        title: 'Logged out',
        icon: 'success'
      });
    }
  }
};
</script>

<style lang="scss">
.page {
  padding: 24rpx;
}

.profile-hero {
  padding: 32rpx;
  border-radius: 32rpx;
  background:
    radial-gradient(circle at top left, rgba(188, 109, 70, 0.18), transparent 34%),
    linear-gradient(135deg, #fffaf6 0%, #f2e1d5 100%);
  box-shadow: 0 24rpx 56rpx rgba(124, 76, 47, 0.12);
}

.eyebrow {
  display: block;
  font-size: 22rpx;
  color: #8c5337;
  letter-spacing: 2rpx;
  text-transform: uppercase;
}

.hero-name {
  display: block;
  margin-top: 16rpx;
  font-size: 44rpx;
  font-weight: 700;
}

.hero-meta {
  display: block;
  margin-top: 10rpx;
  font-size: 26rpx;
  color: #7d6558;
}

.detail-card {
  margin-top: 24rpx;
  background: #fffaf6;
  border-radius: 28rpx;
  padding: 24rpx;
  border: 2rpx solid rgba(188, 109, 70, 0.08);
}

.detail-row {
  display: flex;
  justify-content: space-between;
  padding: 14rpx 0;
  border-bottom: 2rpx solid rgba(188, 109, 70, 0.08);
}

.detail-row:last-of-type {
  border-bottom: none;
}

.detail-label {
  color: #7d6558;
}

.detail-value {
  color: #2f241f;
  font-weight: 600;
}

.primary-btn {
  margin-top: 28rpx;
  border-radius: 999rpx;
  background: #bc6d46;
  color: #ffffff;
  font-size: 28rpx;
}

.ghost-btn {
  margin-top: 18rpx;
  border-radius: 999rpx;
  background: rgba(188, 109, 70, 0.1);
  color: #8c5337;
  font-size: 28rpx;
  border: 2rpx solid rgba(188, 109, 70, 0.16);
}

.empty-card {
  text-align: center;
}

.empty-copy {
  color: #7d6558;
}
</style>
