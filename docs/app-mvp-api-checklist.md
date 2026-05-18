# APP MVP API Checklist

## Goal

Keep the first mobile version deliberately small so we can ship a working data flow before we expand features.

## MVP pages

1. Home
2. Login
3. Orders
4. Profile

## API mapping

### 1. Home

Used by: `mobile-app/pages/home/index.vue`

Required endpoints:

- `GET /api/catalog/home`
- optional later: `GET /api/catalog/goods`
- optional later: `GET /api/catalog/pets`

Current output:

- goods preview list
- pets preview list

### 2. Login

Used by: `mobile-app/pages/login/index.vue`

Required endpoints:

- `POST /api/auth/login`
- `GET /api/auth/me`
- `POST /api/auth/logout`

Current status:

- login now returns a token
- app requests can use `Authorization: Bearer <token>`
- `session` is still kept as a compatibility fallback during migration

### 3. Orders

Used by: `mobile-app/pages/orders/index.vue`

Required endpoints:

- `GET /api/orders/index`
- `POST /api/orders/create`

Output focus:

- order id
- goods name
- price
- status
- created time

### 4. Profile

Used by: `mobile-app/pages/profile/index.vue`

Required endpoints:

- `GET /api/profile/index`

Output focus:

- user name
- account
- phone
- email
- balance

## What we intentionally did not include yet

These can wait until after the first app loop works:

- forum
- doctors
- photo album
- AI assistant
- registration
- password reset
- token refresh
- push notifications

## Recommended next backend step

Once the pages above are connected, the next highest-value task is:

1. remove session fallback from pure APP request paths
2. add token refresh or re-login strategy
3. add request guards and validation
4. expand the API set to forum, AI, and registration
