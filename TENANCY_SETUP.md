# CatchAdmin Tenancy Setup Notes

This project is currently **not** multi-tenant by default.

## What has been prepared

- Added tenancy-related environment variables in `.env.example`.
- Added optional `tenant_connection` in `config/database.php`.

## Official CatchAdmin tenancy steps

Follow the official documentation after you have package access:

1. `composer require catchadmin/tenancy`
2. `php artisan catch:tenant:install`
3. `php artisan migrate`
4. `php artisan tenants:migrate`

## Notes

- `catchadmin/tenancy` appears to be a paid/professional extension.
- If Composer cannot find the package, verify your CatchAdmin plugin repository credentials and subscription first.
- This backend repository does not include the frontend repo (`catch-admin-vue`).  
  If you use frontend tenancy mode, set `VITE_TENANCY_MODE=true` in the frontend `.env`.
