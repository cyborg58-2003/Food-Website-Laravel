# Session Configuration Fix for "Page Expired" Error

## Problem
You're experiencing a "Page Expired" error when logging in as admin. This is caused by CSRF token expiration.

## Solution - Update your .env file

Open your `.env` file and add/update these lines:

```env
# Session Configuration
SESSION_DRIVER=file
SESSION_LIFETIME=720
SESSION_EXPIRE_ON_CLOSE=false

# Cookie Configuration  
SESSION_SECURE_COOKIE=false
SESSION_SAME_SITE=lax
SESSION_HTTP_ONLY=true

# App Configuration (if not already set)
APP_URL=http://localhost
```

## Explanation:
- **SESSION_DRIVER=file**: Uses file-based sessions (more reliable for local development)
- **SESSION_LIFETIME=720**: Extends session to 12 hours (720 minutes) instead of 2 hours
- **SESSION_SECURE_COOKIE=false**: Allows cookies over HTTP (for local development without HTTPS)
- **SESSION_SAME_SITE=lax**: Allows cookies to be sent with top-level navigations

## After updating .env, run these commands:

```bash
php artisan config:clear
php artisan cache:clear
php artisan view:clear
```

## Additional Fix Applied:
✅ Added CSRF meta tags to login.blade.php
✅ Added CSRF meta tags to register.blade.php

These changes ensure the CSRF token is properly managed and won't expire during normal usage.
