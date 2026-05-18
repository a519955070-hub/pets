<template>
  <view class="page">
    <view class="login-card">
      <text class="title">Sign in to the pets app</text>
      <text class="subtitle">This page uses `POST /api/auth/login`.</text>

      <input
        v-model="form.userAccount"
        class="field"
        placeholder="Account"
      />
      <input
        v-model="form.userPwd"
        class="field"
        password
        placeholder="Password"
      />

      <button class="submit-btn" :loading="loading" @click="submit">
        Login
      </button>
    </view>
  </view>
</template>

<script>
import { fetchMe, login } from '../../services/auth';
import { hasToken, saveToken, saveUser } from '../../store/session';

export default {
  data() {
    return {
      loading: false,
      redirect: '',
      form: {
        userAccount: '',
        userPwd: ''
      }
    };
  },
  onLoad(options) {
    this.redirect = (options && options.redirect) || '';
  },
  onShow() {
    this.tryAutoLogin();
  },
  methods: {
    goAfterLogin() {
      if (this.redirect) {
        uni.redirectTo({
          url: decodeURIComponent(this.redirect)
        });
        return;
      }

      uni.switchTab({
        url: '/pages/profile/index'
      });
    },
    async tryAutoLogin() {
      if (!hasToken()) {
        return;
      }

      try {
        const response = await fetchMe();
        const data = response.data || {};
        saveUser(data.user || null);
        this.goAfterLogin();
      } catch (error) {
        // Invalid token cleanup is handled in request.js.
      }
    },
    async submit() {
      if (!this.form.userAccount || !this.form.userPwd) {
        uni.showToast({
          title: 'Please enter account and password',
          icon: 'none'
        });
        return;
      }

      this.loading = true;
      try {
        const response = await login(this.form);
        const data = response.data || {};
        saveUser(data.user || null);
        saveToken((data.auth && data.auth.token) || '');

        uni.showToast({
          title: 'Login success',
          icon: 'success'
        });

        setTimeout(() => {
          this.goAfterLogin();
        }, 300);
      } catch (error) {
        uni.showToast({
          title: error.msg || 'Login failed',
          icon: 'none'
        });
      } finally {
        this.loading = false;
      }
    }
  }
};
</script>

<style lang="scss">
.page {
  min-height: 100vh;
  padding: 40rpx 24rpx;
  background:
    radial-gradient(circle at top right, rgba(188, 109, 70, 0.16), transparent 36%),
    linear-gradient(180deg, #fffaf6 0%, #f3e8df 100%);
}

.login-card {
  margin-top: 120rpx;
  background: rgba(255, 250, 246, 0.88);
  border-radius: 36rpx;
  padding: 36rpx;
  box-shadow: 0 24rpx 60rpx rgba(124, 76, 47, 0.14);
  backdrop-filter: blur(10px);
}

.title {
  display: block;
  font-size: 42rpx;
  font-weight: 700;
  color: #2f241f;
}

.subtitle {
  display: block;
  margin-top: 14rpx;
  margin-bottom: 26rpx;
  font-size: 26rpx;
  color: #7b6458;
}

.subtitle::after {
  content: 'Token login is enabled.';
  display: block;
  margin-top: 10rpx;
  font-size: 24rpx;
  color: #9b7e6d;
}

.field {
  width: 100%;
  height: 88rpx;
  margin-top: 18rpx;
  padding: 0 24rpx;
  border-radius: 24rpx;
  background: #ffffff;
  border: 2rpx solid rgba(188, 109, 70, 0.12);
  box-sizing: border-box;
}

.submit-btn {
  margin-top: 30rpx;
  border-radius: 999rpx;
  background: linear-gradient(135deg, #bc6d46 0%, #8c5337 100%);
  color: #ffffff;
  font-size: 30rpx;
}
</style>
