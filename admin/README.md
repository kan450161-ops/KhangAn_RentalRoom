# KhangAn RentalRoom Admin

## Run locally

Start the Laravel API first, then run the admin app:

```powershell
npm install
npm run dev
```

Open `/admin/login` to access the admin portal. Admin accounts are not publicly
registered; create one from the backend with `php artisan admin:create` after
running migrations.

The Vite development server proxies `/api`, `/auth`, and `/sanctum` requests to
`http://127.0.0.1:8000`. Admin login uses a Laravel session, and management API
routes require an active admin account.

This template provides a minimal setup to get React working in Vite with HMR and some ESLint rules.

Currently, two official plugins are available:

- [@vitejs/plugin-react](https://github.com/vitejs/vite-plugin-react/blob/main/packages/plugin-react) uses [Oxc](https://oxc.rs)
- [@vitejs/plugin-react-swc](https://github.com/vitejs/vite-plugin-react/blob/main/packages/plugin-react-swc) uses [SWC](https://swc.rs/)

## React Compiler

The React Compiler is not enabled on this template because of its impact on dev & build performances. To add it, see [this documentation](https://react.dev/learn/react-compiler/installation).

## Expanding the ESLint configuration

If you are developing a production application, we recommend using TypeScript with type-aware lint rules enabled. Check out the [TS template](https://github.com/vitejs/vite/tree/main/packages/create-vite/template-react-ts) for information on how to integrate TypeScript and [`typescript-eslint`](https://typescript-eslint.io) in your project.
