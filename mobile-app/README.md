# mobile-app

This folder is a `uni-app` CLI project.

## Source layout

App source code is directly under `mobile-app/`:

- `App.vue`
- `main.js`
- `pages.json`
- `manifest.json`
- `uni.scss`
- `pages/*`
- `common/*`
- `services/*`
- `store/*`

Root CLI files:

- `package.json`
- `vite.config.js`
- `index.html`
- `template.h5.html`
- `jsconfig.json`

## Run in VS Code

Open the integrated terminal in `D:/代码/pets/mobile-app` and run:

```bash
npm install
npm run dev:h5
```

After startup, open the local H5 URL shown in the terminal.

## H5 LAN debug (mobile phone in same Wi-Fi)

Use this command to expose the dev server to your local network:

```bash
npm run dev:h5:lan
```

Then open on phone:

```text
http://<your-lan-ip>:5173/#/
```

## Base URL (H5/App split)

The API base URL is now resolved by platform + env vars in:

- `src/common/config.js`

Recommended setup:

1. Create `.env` in `mobile-app/` (you can copy from `.env.example`)
2. Set values:

```env
VITE_API_BASE_URL_H5=http://pets.local
VITE_API_BASE_URL_APP=http://192.168.1.20/pets/public
VITE_API_TIMEOUT=10000
```

Notes:

- H5 defaults to `http://pets.local`
- App defaults to `http://192.168.1.20/pets/public`
- If `VITE_API_BASE_URL` is set, it overrides all platform-specific URLs

## Suggested test order

1. Home page
2. Login with `test / 123456`
3. Profile page
4. Orders page
5. Logout
