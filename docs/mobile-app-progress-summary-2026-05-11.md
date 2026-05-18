# Mobile App Progress Summary

## Overview

This document summarizes the mobile app work completed so far for the `pets` project, including backend API setup, VS Code runnable `uni-app` client setup, issues solved during debugging, and the current next steps.

Date: 2026-05-11

## What was decided

We did not duplicate the whole backend project.

Instead, we used this structure:

```text
pets/
  application/
    font/      # existing web frontend
    index/     # existing admin backend
    api/       # new app-facing API module
  mobile-app/  # new uni-app client
```

This keeps the current web project usable while allowing the mobile app to reuse the same models, database, and service layer.

## Backend work completed

### 1. New API module

Added app-facing controllers under:

- [application/api/controller/BaseApiController.php](</D:/代码/pets/application/api/controller/BaseApiController.php:1>)
- [application/api/controller/IndexController.php](</D:/代码/pets/application/api/controller/IndexController.php:1>)
- [application/api/controller/AuthController.php](</D:/代码/pets/application/api/controller/AuthController.php:1>)
- [application/api/controller/CatalogController.php](</D:/代码/pets/application/api/controller/CatalogController.php:1>)
- [application/api/controller/OrdersController.php](</D:/代码/pets/application/api/controller/OrdersController.php:1>)
- [application/api/controller/ProfileController.php](</D:/代码/pets/application/api/controller/ProfileController.php:1>)

### 2. Available API endpoints

Health:

- `GET /api/index/index`
- `GET /api/index/ping`

Auth:

- `POST /api/auth/login`
- `GET /api/auth/me`
- `POST /api/auth/logout`

Catalog:

- `GET /api/catalog/home`
- `GET /api/catalog/goods`
- `GET /api/catalog/pets`
- `GET /api/catalog/goodsDetail?id=1`
- `GET /api/catalog/petDetail?id=1`

Orders:

- `GET /api/orders/index`
- `POST /api/orders/create`

Profile:

- `GET /api/profile/index`

### 3. Token-based auth

Added token service:

- [application/common/service/ApiTokenService.php](</D:/代码/pets/application/common/service/ApiTokenService.php:1>)

Behavior:

- login returns `auth.token`
- app requests use `Authorization: Bearer <token>`
- token is cached server-side
- logout revokes token
- session fallback is still kept temporarily for easier local compatibility

Token config:

- [application/config.php](</D:/代码/pets/application/config.php:1>)

### 4. API CORS support

Added CORS handling in:

- [application/api/controller/BaseApiController.php](</D:/代码/pets/application/api/controller/BaseApiController.php:1>)

This was required so browser-based H5 preview can call `pets.local` APIs.

## Frontend work completed

### 1. `uni-app` client created

Client root:

- [mobile-app](</D:/代码/pets/mobile-app>)

The app was first created in HBuilderX-style structure, then migrated into a VS Code friendly `uni-app` CLI project.

### 2. CLI structure now in use

Important files:

- [mobile-app/package.json](</D:/代码/pets/mobile-app/package.json:1>)
- [mobile-app/vite.config.js](</D:/代码/pets/mobile-app/vite.config.js:1>)
- [mobile-app/index.html](</D:/代码/pets/mobile-app/index.html:1>)
- [mobile-app/src/main.js](</D:/代码/pets/mobile-app/src/main.js:1>)
- [mobile-app/src/pages.json](</D:/代码/pets/mobile-app/src/pages.json:1>)
- [mobile-app/src/manifest.json](</D:/代码/pets/mobile-app/src/manifest.json:1>)
- [mobile-app/src/common/config.js](</D:/代码/pets/mobile-app/src/common/config.js:1>)
- [mobile-app/src/common/request.js](</D:/代码/pets/mobile-app/src/common/request.js:1>)
- [mobile-app/.vscode/tasks.json](</D:/代码/pets/mobile-app/.vscode/tasks.json:1>)

### 3. Client pages currently implemented

Implemented pages:

- [pages/home/index.vue](</D:/代码/pets/mobile-app/src/pages/home/index.vue:1>)
- [pages/login/index.vue](</D:/代码/pets/mobile-app/src/pages/login/index.vue:1>)
- [pages/orders/index.vue](</D:/代码/pets/mobile-app/src/pages/orders/index.vue:1>)
- [pages/profile/index.vue](</D:/代码/pets/mobile-app/src/pages/profile/index.vue:1>)
- [pages/goods-detail/index.vue](</D:/代码/pets/mobile-app/src/pages/goods-detail/index.vue:1>)
- [pages/pet-detail/index.vue](</D:/代码/pets/mobile-app/src/pages/pet-detail/index.vue:1>)

### 4. Client service layer

Implemented service wrappers:

- [services/auth.js](</D:/代码/pets/mobile-app/src/services/auth.js:1>)
- [services/catalog.js](</D:/代码/pets/mobile-app/src/services/catalog.js:1>)
- [services/orders.js](</D:/代码/pets/mobile-app/src/services/orders.js:1>)
- [services/profile.js](</D:/代码/pets/mobile-app/src/services/profile.js:1>)

Session storage helpers:

- [store/session.js](</D:/代码/pets/mobile-app/src/store/session.js:1>)

## What debugging issues were solved

### 1. Old HBuilderX was incompatible

The user had an old HBuilderX version and got runtime/tooling errors.

Resolution:

- switched to VS Code runnable CLI workflow

### 2. `main.js` used Vue 2 style

Problem:

- app mounted blank page because old Vue 2 style bootstrapping was used

Resolution:

- updated [src/main.js](</D:/代码/pets/mobile-app/src/main.js:1>) to Vue 3 / `createSSRApp` style

### 3. `index.html` missing `/src/main.js`

Problem:

- browser opened a blank page because entry script was not injected

Resolution:

- replaced [mobile-app/index.html](</D:/代码/pets/mobile-app/index.html:1>) with CLI-compatible template that loads `/src/main.js`

### 4. Missing `sass`

Problem:

- app failed to render because SCSS preprocessor dependency was missing

Resolution:

- installed `sass`

### 5. Browser H5 calls needed CORS

Problem:

- browser preview would otherwise fail calling backend API

Resolution:

- added API CORS support
- set frontend requests to token mode without credentials in [request.js](</D:/代码/pets/mobile-app/src/common/request.js:1>)

## Current verified status

The following are confirmed working:

- H5 client can run in VS Code using `npm run dev:h5`
- home page renders
- `/api/catalog/home` data loads
- login works with `test / 123456`
- profile page loads current user info
- orders page loads existing orders
- logout works

The user also confirmed the Orders tab is visible and functioning.

## Current business flow status

### Already working

- Home
- Login
- Profile
- Orders
- Logout

### Recently added, not yet fully user-verified in the conversation

- goods detail page
- pet detail page
- home card click navigation
- order creation from detail pages
- auto jump to orders after successful order creation

These were implemented but not fully verified by the user before the conversation limit.

## How to run now

From:

- `D:\代码\pets\mobile-app`

Run:

```bash
npm run dev:h5
```

Open the local URL shown by Vite, for example:

```text
http://localhost:5175/
```

API base URL config:

- [src/common/config.js](</D:/代码/pets/mobile-app/src/common/config.js:1>)

Current local browser setup uses:

- `http://pets.local`

## Recommended next steps

### Priority 1: verify the new order flow

Test this full path:

1. open Home
2. click a goods card
3. enter goods detail
4. click order button
5. confirm jump to Orders
6. confirm new order appears

Repeat the same for pets.

### Priority 2: improve UX of detail pages

Likely next refinements:

- show images instead of image file names
- add better product/pet descriptions
- show login guidance if order fails due to auth
- add loading state skeletons

### Priority 3: strengthen API and app structure

- remove session fallback for pure app requests later
- add unified route definitions
- add order detail page
- add registration page
- add forum and AI pages when ready

## Supporting docs already created

- [docs/app-api-start-guide.md](</D:/代码/pets/docs/app-api-start-guide.md:1>)
- [docs/app-mvp-api-checklist.md](</D:/代码/pets/docs/app-mvp-api-checklist.md:1>)
- [docs/api-token-test-guide.md](</D:/代码/pets/docs/api-token-test-guide.md:1>)

## Suggested prompt for the next conversation

Use something like this in the next thread:

```text
Continue from docs/mobile-app-progress-summary-2026-05-11.md.
The current state is:
- API module exists and token auth works
- mobile-app runs in VS Code with npm run dev:h5
- home/login/profile/orders/logout are verified
- goods-detail and pet-detail pages were added
- next task is to verify and fix the order creation flow from detail pages
```
