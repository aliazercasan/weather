# InfinityFree Deployment Checklist

Use this checklist to ensure a smooth deployment to InfinityFree.

## ✅ Pre-Deployment (On Your Computer)

- [ ] Verify `.env` has `OPENWEATHER_API_KEY` set
- [ ] Test locally: `php artisan serve`
- [ ] Visit `http://localhost:8000` and test weather search
- [ ] Confirm API works: `http://localhost:8000/api/weather/current?city=London`
- [ ] (Optional) Run `composer install --no-dev --optimize-autoloader`
- [ ] (Optional) Clear caches: `php artisan cache:clear`

## 📤 Upload to InfinityFree

- [ ] Connect via FTP (FileZilla) or use File Manager
- [ ] Upload ALL files to `/htdocs` folder
- [ ] Verify these folders are uploaded:
  - [ ] `app/`
  - [ ] `bootstrap/`
  - [ ] `config/`
  - [ ] `database/`
  - [ ] `public/`
  - [ ] `resources/`
  - [ ] `routes/`
  - [ ] `storage/`
  - [ ] `vendor/`
- [ ] Upload these files:
  - [ ] `.env`
  - [ ] `artisan`
  - [ ] `composer.json`
  - [ ] `composer.lock`

## ⚙️ InfinityFree Configuration

- [ ] Go to InfinityFree Control Panel
- [ ] Navigate to Domain Settings
- [ ] Set Document Root to: `/htdocs/public`
- [ ] Save changes

## 🔧 File Configuration

- [ ] Edit `.env` file on server:
  - [ ] Set `APP_ENV=production`
  - [ ] Set `APP_DEBUG=false`
  - [ ] Set `APP_URL=https://yourdomain.infinityfreeapp.com`
  - [ ] Add InfinityFree database credentials:
    - [ ] `DB_HOST=sqlXXX.infinityfreeapp.com`
    - [ ] `DB_DATABASE=your_db_name`
    - [ ] `DB_USERNAME=your_db_user`
    - [ ] `DB_PASSWORD=your_db_password`
  - [ ] Verify `OPENWEATHER_API_KEY` is set

## 🔐 Permissions

Set folder permissions (via FTP or File Manager):
- [ ] `storage/` → 755 (recursive)
- [ ] `storage/logs/` → 755
- [ ] `storage/framework/` → 755
- [ ] `storage/framework/cache/` → 755
- [ ] `storage/framework/sessions/` → 755
- [ ] `storage/framework/views/` → 755
- [ ] `bootstrap/cache/` → 755

## 📄 .htaccess Files

- [ ] Verify `/htdocs/.htaccess` exists with redirect to public/
- [ ] Verify `/htdocs/public/.htaccess` exists with Laravel rules
- [ ] If missing, create them (see INFINITYFREE_DEPLOYMENT.md)

## 🗄️ Database Setup

- [ ] Create MySQL database in InfinityFree control panel
- [ ] Note down database credentials
- [ ] (Optional) Import database if you have existing data
- [ ] Run migrations if needed (via SSH or locally then import)

## 🧪 Testing

- [ ] Visit your domain: `https://yourdomain.infinityfreeapp.com`
- [ ] Should see welcome page
- [ ] Click "Go to Weather Dashboard"
- [ ] Test weather search with "London"
- [ ] Verify current weather displays
- [ ] Verify 5-day forecast displays
- [ ] Test theme toggle (light/dark)
- [ ] Test on mobile device
- [ ] Check browser console for errors (F12)

## 🔍 API Testing

- [ ] Test current weather: `/api/weather/current?city=London`
- [ ] Should return JSON with weather data
- [ ] Test forecast: `/api/weather/forecast?city=London&days=5`
- [ ] Should return JSON with 5-day forecast

## ❌ Troubleshooting

If something doesn't work:

### 500 Internal Server Error
- [ ] Check `.env` file exists and is readable
- [ ] Verify storage folder permissions (755)
- [ ] Check InfinityFree error logs
- [ ] Ensure document root is `/htdocs/public`

### Blank White Page
- [ ] Check document root setting
- [ ] Verify `.htaccess` files exist
- [ ] Check PHP version (should be 8.1+)
- [ ] Enable error display temporarily: `APP_DEBUG=true`

### Weather Not Loading
- [ ] Verify `OPENWEATHER_API_KEY` in `.env`
- [ ] Test API directly: `/api/weather/current?city=London`
- [ ] Check if InfinityFree blocks outbound API calls
- [ ] Check browser console for CORS errors

### CSS/JS Not Loading
- [ ] CDN links should work automatically
- [ ] Check browser console (F12) for errors
- [ ] Verify internet connection
- [ ] Try different browser

### Database Connection Error
- [ ] Double-check database credentials in `.env`
- [ ] Verify database exists in InfinityFree
- [ ] Check database host (usually `sqlXXX.infinityfreeapp.com`)
- [ ] Ensure database user has permissions

## 🎉 Success Criteria

Your deployment is successful when:
- ✅ Welcome page loads without errors
- ✅ Weather dashboard is accessible
- ✅ City search returns weather data
- ✅ 5-day forecast displays correctly
- ✅ Theme toggle works
- ✅ No console errors
- ✅ Mobile responsive design works

## 📞 Need Help?

1. Review `INFINITYFREE_DEPLOYMENT.md` for detailed instructions
2. Check `QUICK_START.md` for common solutions
3. Visit InfinityFree forum: https://forum.infinityfree.com/
4. Check Laravel docs: https://laravel.com/docs

---

**Good luck with your deployment! 🚀**

Once everything is checked off, your app should be live and working perfectly on InfinityFree!
