# API Token Test Guide

## Goal

Use this guide to verify the step-4 integration flow:

1. Login and get a token
2. Call protected APIs with the token
3. Logout and revoke the token
4. Confirm the `uni-app` local session stays in sync

## Base URL

If your local virtual host already points to `public`, use:

```text
http://pets.local
```

For real-device mobile testing, use your LAN address, for example:

```text
http://192.168.1.20/pets/public
```

## Step 1: health check

Request:

```http
GET /api/index/ping
```

Expected:

- `code = 1`
- `data.pong = true`

## Step 2: login and get token

Request:

```http
POST /api/auth/login
Content-Type: application/x-www-form-urlencoded

userAccount=test&userPwd=123456
```

Expected:

- `code = 1`
- `data.user` exists
- `data.auth.token` exists
- `data.auth.expiresAt` exists

Save `data.auth.token` for the next requests.

## Step 3: call profile with Bearer token

Header:

```http
Authorization: Bearer YOUR_TOKEN
```

Request:

```http
GET /api/profile/index
```

Expected:

- `code = 1`
- profile fields are returned

## Step 4: verify current auth state

Request:

```http
GET /api/auth/me
Authorization: Bearer YOUR_TOKEN
```

Expected:

- `code = 1`
- `data.auth.mode = token`

## Step 5: verify orders API

Request:

```http
GET /api/orders/index?page=1&pageSize=10
Authorization: Bearer YOUR_TOKEN
```

Expected:

- returns an order list when orders exist
- returns an empty array when no orders exist
- does not ask you to login again

## Step 6: logout

Request:

```http
POST /api/auth/logout
Authorization: Bearer YOUR_TOKEN
```

Expected:

- `code = 1`
- `data.auth.mode = guest`

Then call:

```http
GET /api/profile/index
Authorization: Bearer YOUR_TOKEN
```

Expected:

- login failure is returned

## Apifox / Postman setup

Recommended environment variables:

- `baseUrl`
- `token`

Example:

- URL: `{{baseUrl}}/api/auth/login`
- Header: `Authorization: Bearer {{token}}`

After login, copy the returned token into the `token` variable.

## Current uni-app behavior

[request.js](</D:/代码/pets/mobile-app/common/request.js:1>) now:

- adds `Authorization` automatically
- detects auth failure
- clears local token and cached user on auth failure

Current pages:

- [login/index.vue](</D:/代码/pets/mobile-app/pages/login/index.vue:1>) tries auto-login when a token already exists
- [orders/index.vue](</D:/代码/pets/mobile-app/pages/orders/index.vue:1>) shows a login prompt when auth is missing
- [profile/index.vue](</D:/代码/pets/mobile-app/pages/profile/index.vue:1>) supports refresh and logout
