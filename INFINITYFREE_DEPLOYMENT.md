# InfinityFree Deployment Guide

## ✅ Changes Made

Your Laravel app has been converted to use **Blade templates with Alpine.js** instead of React/Vite. This means:
- ✅ No `npm run build` required
- ✅ No build folder needed
- ✅ Works directly with PHP hosting
- ✅ All JavaScript runs in the browser via CDN

## 📁 What to Upload

Upload these folders/files to `/htdocs` on InfinityFree:

```
/htdocs/
├── app/
├── bootstrap/
├── config/
├── database/
├── public/          ← This is your web root
├── resources/
├── routes/
├── storage/
├── vendor/
├── .env
├── artisan
├── composer.json
└── composer.lock
```

## 🔧 InfinityFree Setup Steps

### 1. Upload Files
- Use FileZilla or InfinityFree's File Manager
- Upload ALL Laravel files to `/htdocs`
- Make sure `public/` folder is inside `/htdocs`

### 2. Set Document Root
In InfinityFree control panel:
- Go to **Domain Settings** or **Addon Domains**
- Set document root to: `/htdocs/public`
- This is CRITICAL - the public folder must be the web root

### 3. Configure .env File
Edit your `.env` file on the server:

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.infinityfreeapp.com

# Database settings from InfinityFree
DB_CONNECTION=mysql
DB_HOST=sqlXXX.infinityfreeapp.com
DB_PORT=3306
DB_DATABASE=your_database_name
DB_USERNAME=your_database_user
DB_PASSWORD=your_database_password

# Weather API
OPENWEATHER_API_KEY=your_api_key_here
```

### 4. Set Folder Permissions
Set these permissions via FTP or File Manager:
- `storage/` → 755 (recursive)
- `storage/logs/` → 755
- `storage/framework/` → 755
- `bootstrap/cache/` → 755

### 5. Install Dependencies (if needed)
If InfinityFree supports SSH (premium plans):
```bash
cd /htdocs
composer install --no-dev --optimize-autoloader
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

If no SSH access, upload the `vendor/` folder from your local machine after running:
```bash
composer install --no-dev --optimize-autoloader
```

### 6. Create .htaccess in /htdocs
Create `/htdocs/.htaccess`:

```apache
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteRule ^(.*)$ public/$1 [L]
</IfModule>
```

### 7. Verify public/.htaccess
Make sure `/htdocs/public/.htaccess` exists with:

```apache
<IfModule mod_negotiation.c>
    Options -MultiViews -Indexes
</IfModule>

<IfModule mod_rewrite.c>
    RewriteEngine On

    # Handle Authorization Header
    RewriteCond %{HTTP:Authorization} .
    RewriteRule .* - [E=HTTP_AUTHORIZATION:%{HTTP:Authorization}]

    # Redirect Trailing Slashes If Not A Folder...
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteCond %{REQUEST_URI} (.+)/$
    RewriteRule ^ %1 [L,R=301]

    # Send Requests To Front Controller...
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteRule ^ index.php [L]
</IfModule>
```

## 🧪 Testing

1. Visit: `https://yourdomain.infinityfreeapp.com`
2. You should see the Weather Dashboard
3. Try searching for a city (e.g., "London")
4. Check if the API calls work

## ❌ Common Issues & Solutions

### Issue: 500 Internal Server Error
**Solution:**
- Check `.env` file exists and is configured
- Verify folder permissions (storage, bootstrap/cache)
- Check error logs in InfinityFree control panel

### Issue: "No input file specified"
**Solution:**
- Document root must be set to `/htdocs/public`
- Check `.htaccess` files are uploaded

### Issue: Weather API not working
**Solution:**
- Verify `OPENWEATHER_API_KEY` in `.env`
- Check if InfinityFree allows outbound API calls
- Test API endpoint: `/api/weather/current?city=London`

### Issue: CSS/JS not loading
**Solution:**
- CDN links should work automatically
- Check browser console for errors
- Verify internet connection on server

## 🚀 Performance Tips

1. **Enable caching:**
   ```bash
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```

2. **Optimize composer:**
   ```bash
   composer install --optimize-autoloader --no-dev
   ```

3. **Use .env caching:**
   - Only in production
   - Run `php artisan config:cache`

## 📝 What Changed from React/Vite

### Before (React + Vite):
- Required `npm install`
- Required `npm run build`
- Generated `/public/build` folder
- Used `@vite` directives in Blade
- Complex deployment process

### After (Blade + Alpine.js):
- No npm needed
- No build step
- CDN-based (Tailwind + Alpine.js)
- Simple PHP hosting compatible
- Direct upload and run

## 🔗 Useful Links

- InfinityFree Docs: https://forum.infinityfree.com/
- Laravel Deployment: https://laravel.com/docs/deployment
- Alpine.js Docs: https://alpinejs.dev/
- Tailwind CSS: https://tailwindcss.com/

## 💡 Local Development

You can still develop locally:

```bash
# Start Laravel server
php artisan serve

# Visit
http://localhost:8000
```

No build step needed! Just refresh the browser.
