<?php
namespace app\common\service;

use app\common\model\User;
use think\Cache;
use think\Config;

class ApiTokenService
{
    const CACHE_KEY_PREFIX = 'api_access_token:';

    public function issueToken(User $user)
    {
        $token = $this->generateToken();
        $expireSeconds = $this->expireSeconds();
        $expiresAt = date('Y-m-d H:i:s', time() + $expireSeconds);

        Cache::set($this->cacheKey($token), [
            'user_id' => (int) $user->getData('user_id'),
            'issued_at' => date('Y-m-d H:i:s'),
            'expires_at' => $expiresAt,
        ], $expireSeconds);

        return [
            'token' => $token,
            'expiresAt' => $expiresAt,
            'expiresIn' => $expireSeconds,
        ];
    }

    public function resolveUserByToken($token)
    {
        if (!$this->isValidTokenFormat($token)) {
            return null;
        }

        $payload = Cache::get($this->cacheKey($token));
        if (empty($payload['user_id'])) {
            return null;
        }

        return User::get((int) $payload['user_id']);
    }

    public function revokeToken($token)
    {
        if (!$this->isValidTokenFormat($token)) {
            return false;
        }

        return Cache::rm($this->cacheKey($token));
    }

    private function cacheKey($token)
    {
        return self::CACHE_KEY_PREFIX . sha1($token);
    }

    private function expireSeconds()
    {
        $expireSeconds = Config::get('api_token.expire_seconds');
        return $expireSeconds ? (int) $expireSeconds : 604800;
    }

    private function generateToken()
    {
        if (function_exists('random_bytes')) {
            return bin2hex(random_bytes(32));
        }

        return sha1(uniqid(mt_rand(), true)) . sha1(uniqid(mt_rand(), true));
    }

    private function isValidTokenFormat($token)
    {
        return is_string($token) && preg_match('/^[A-Fa-f0-9]{40,128}$/', $token);
    }
}
