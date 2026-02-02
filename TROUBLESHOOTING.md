# Troubleshooting Guide

Common issues and solutions for InfinityFree deployment.

## 🔴 500 Internal Server Error

### Symptoms:
- White page with "500 Internal Server Error"
- Or "The server encountered an internal error"

### Solutions:

#### 1. Check .env File
```bash
# Make sure .env exists in /htdocs
# Verify it has these settings:
APP_ENV=production
APP_DEBUG=false
APP_KEY=base64:your_key_here
```

**Fix:** Upload `.env` file or copy from `.env.example`

#### 2. Check Storage Permissions
```bash
# Set permissions via FTP:
storage/ → 755 (recursive)
bootstrap/cache/ → 755
```

**Fix:** Right-click folders in FileZilla → File Permissions → 755

#### 3. Check Document Root
```
Document root MUST be: /htdocs/public
NOT: /htdocs
```

**Fix:** InfinityFree Control Panel → Domain Settings → Set to `/htdocs/public`

#### 4. Check .htaccess Files
```bash
# Verify these exist:
/htdocs/.htaccess
/htdocs/public/.htaccess
```

**Fix:** See INFINITYFREE_DEPLOYMENT.md for .htaccess content

---

## 🔴 Blank White Page

### Symptoms:
- Page loads but shows nothing
- No errors in browser console

### Solutions:

#### 1. Enable Debug Mode (Temporarily)
```env
# In .env:
APP_DEBUG=true
```

**Note:** Turn this OFF after fixing!

#### 2. Check PHP Version
```
Required: PHP 8.1 or higher
```

**Fix:** InfinityFree Control Panel → PHP Version → Select 8.1+

#### 3. Check .htaccess
```apache
# /htdocs/public/.htaccess must have:
RewriteEngine On
RewriteCond %{REQUEST_FILENAME} !-d
RewriteCond %{REQUEST_FILENAME} !-f
RewriteRule ^ index.php [L]
```

---

## 🔴 "No input file specified"

### Symptoms:
- Error message: "No input file specified"
- Or "404 Not Found" on all pages

### Solutions:

#### 1. Fix Document Root
```
Set to: /htdocs/public
```

#### 2. Check index.php
```bash
# Verify /htdocs/public/index.php exists
```

#### 3. Update .htaccess
```apache
# In /htdocs/.htaccess:
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteRule ^(.*)$ public/$1 [L]
</IfModule>
```

---

## 🔴 Weather Data Not Loading

### Symptoms:
- Search works but no weather displays
- Console shows API errors

### Solutions:

#### 1. Check API Key
```env
# In .env:
OPENWEATHER_API_KEY=your_actual_key_here
```

**Test:** Visit https://api.openweathermap.org/data/2.5/weather?q=London&appid=YOUR_KEY

#### 2. Check API Endpoint
```
Visit: https://yourdomain.com/api/weather/current?city=London
Should return JSON
```

#### 3. Check InfinityFree Restrictions
```
InfinityFree may block some outbound API calls
```

**Fix:** Try different API or contact InfinityFree support

#### 4. Check CORS
```javascript
// Open browser console (F12)
// Look for CORS errors
```

**Fix:** API routes should work from same domain

---

## 🔴 CSS/Styling Not Working

### Symptoms:
- Page loads but looks unstyled
- No colors, no layout

### Solutions:

#### 1. Check CDN Links
```html
<!-- These should be in weather.blade.php: -->
<script src="https://cdn.tailwindcss.com"></script>
<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
```

#### 2. Check Browser Console
```
F12 → Console → Look for failed CDN requests
```

#### 3. Check Internet Connection
```
CDN requires internet access
```

**Fix:** Verify server can access external URLs

---

## 🔴 Alpine.js Not Working

### Symptoms:
- `x-data`, `x-show` visible in HTML
- No interactivity
- Theme toggle doesn't work

### Solutions:

#### 1. Check Alpine.js CDN
```html
<!-- Must be BEFORE closing </body> tag: -->
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
```

#### 2. Check Browser Console
```javascript
// Should see no errors
// Alpine should be defined: window.Alpine
```

#### 3. Check x-cloak Style
```html
<style>
    [x-cloak] { display: none !important; }
</style>
```

---

## 🔴 Database Connection Error

### Symptoms:
- "SQLSTATE[HY000] [2002] Connection refused"
- "Access denied for user"

### Solutions:

#### 1. Check Database Credentials
```env
DB_CONNECTION=mysql
DB_HOST=sqlXXX.infinityfreeapp.com  ← Get from InfinityFree
DB_PORT=3306
DB_DATABASE=your_db_name
DB_USERNAME=your_db_user
DB_PASSWORD=your_db_password
```

#### 2. Create Database
```
InfinityFree Control Panel → MySQL Databases → Create New
```

#### 3. Check Database Exists
```
Use phpMyAdmin to verify database exists
```

---

## 🔴 Routes Not Working

### Symptoms:
- Homepage works but `/weather` gives 404
- All routes except home fail

### Solutions:

#### 1. Check .htaccess
```apache
# /htdocs/public/.htaccess needs:
RewriteEngine On
```

#### 2. Check mod_rewrite
```
InfinityFree should have this enabled by default
```

#### 3. Clear Route Cache
```bash
php artisan route:clear
php artisan cache:clear
```

---

## 🔴 Theme Toggle Not Working

### Symptoms:
- Click theme button but nothing happens
- Dark mode doesn't activate

### Solutions:

#### 1. Check Alpine.js Loaded
```javascript
// Browser console:
console.log(window.Alpine);
// Should not be undefined
```

#### 2. Check localStorage
```javascript
// Browser console:
localStorage.getItem('theme');
// Should return 'light' or 'dark'
```

#### 3. Check Dark Class
```javascript
// Browser console:
document.documentElement.classList.contains('dark');
// Should toggle true/false
```

---

## 🔴 Search Not Working

### Symptoms:
- Click search but nothing happens
- No loading spinner

### Solutions:

#### 1. Check Form Submission
```html
<!-- Form should have: -->
<form @submit.prevent="searchWeather()">
```

#### 2. Check Alpine.js Function
```javascript
// In weatherApp() function:
async searchWeather() {
    // Should exist
}
```

#### 3. Check Browser Console
```
F12 → Console → Look for JavaScript errors
```

---

## 🔴 Images/Icons Not Loading

### Symptoms:
- Weather icons don't display
- Broken image icons

### Solutions:

#### 1. Check Icon URL
```javascript
// Should be:
https://openweathermap.org/img/wn/${icon}@2x.png
```

#### 2. Check API Response
```javascript
// Icon code should be like: "01d", "02n", etc.
```

#### 3. Check HTTPS
```
InfinityFree uses HTTPS
OpenWeather icons should use HTTPS too
```

---

## 🔴 Slow Performance

### Symptoms:
- Pages load slowly
- API calls take long time

### Solutions:

#### 1. Check Caching
```php
// In WeatherController.php:
Cache::remember($cacheKey, 600, function() {
    // API call
});
```

#### 2. Check API Response Time
```bash
# Test API directly:
curl -w "@curl-format.txt" "https://api.openweathermap.org/data/2.5/weather?q=London&appid=YOUR_KEY"
```

#### 3. Check InfinityFree Server
```
Free hosting can be slow during peak hours
Consider upgrading if needed
```

---

## 🛠️ Debugging Tools

### Browser Console (F12)
```javascript
// Check for errors
console.log(window.Alpine);  // Alpine.js loaded?
console.log(document.documentElement.classList);  // Dark mode?
```

### Network Tab (F12)
```
Check API calls:
- Status: 200 OK?
- Response: Valid JSON?
- Time: < 2 seconds?
```

### InfinityFree Error Logs
```
Control Panel → Error Logs
Check for PHP errors
```

### Test API Directly
```
Visit: https://yourdomain.com/api/weather/current?city=London
Should return JSON
```

---

## 📞 Getting Help

### 1. Check Documentation
- `QUICK_START.md` - Quick fixes
- `INFINITYFREE_DEPLOYMENT.md` - Deployment steps
- `DEPLOYMENT_CHECKLIST.md` - Step-by-step

### 2. InfinityFree Forum
- https://forum.infinityfree.com/
- Search for similar issues
- Post your problem with details

### 3. Laravel Documentation
- https://laravel.com/docs
- Check deployment section

### 4. Check Logs
```bash
# Laravel logs:
storage/logs/laravel.log

# InfinityFree logs:
Control Panel → Error Logs
```

---

## ✅ Verification Checklist

Use this to verify everything works:

- [ ] Homepage loads without errors
- [ ] Weather page accessible
- [ ] Search form works
- [ ] API returns data
- [ ] Weather displays correctly
- [ ] Forecast shows 5 days
- [ ] Theme toggle works
- [ ] Mobile responsive
- [ ] No console errors
- [ ] Icons load properly

---

**Still having issues? Double-check DEPLOYMENT_CHECKLIST.md!** 📋
