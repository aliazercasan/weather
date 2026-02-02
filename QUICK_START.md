# Quick Start Guide

## 🎯 What Changed?

Your app now uses **Blade + Alpine.js** instead of **React + Vite**. This means:
- ✅ No `npm run build` needed
- ✅ No `/public/build` folder
- ✅ Works on InfinityFree immediately
- ✅ All assets load from CDN

## 🚀 Local Testing

```bash
# Just start the Laravel server
php artisan serve

# Visit in browser
http://localhost:8000
```

That's it! No build step needed.

## 📤 Deploy to InfinityFree

### Quick Steps:
1. Upload all files to `/htdocs`
2. Set document root to `/htdocs/public`
3. Configure `.env` with database credentials
4. Set permissions: `storage/` and `bootstrap/cache/` to 755
5. Visit your domain

### Detailed Guide:
See `INFINITYFREE_DEPLOYMENT.md` for complete instructions.

## 🌐 Routes

- `/` - Welcome page
- `/weather` - Weather dashboard
- `/api/weather/current?city=London` - API endpoint
- `/api/weather/forecast?city=London&days=5` - Forecast API

## 🔑 Environment Variables

Make sure these are set in `.env`:

```env
OPENWEATHER_API_KEY=your_api_key_here
```

## 📁 Files You Need to Upload

Upload everything EXCEPT:
- `node_modules/` (not needed)
- `.git/` (optional)
- `tests/` (optional)
- `.env.example` (use `.env` instead)

## ✅ Verify It Works

1. Visit your domain
2. Click "Go to Weather Dashboard"
3. Search for a city (e.g., "London")
4. See weather data displayed

## 🆘 Troubleshooting

**500 Error?**
- Check `.env` file exists
- Verify storage permissions (755)

**Weather not loading?**
- Check `OPENWEATHER_API_KEY` in `.env`
- Test API: `/api/weather/current?city=London`

**Blank page?**
- Document root must be `/htdocs/public`
- Check `.htaccess` files exist

## 💡 Technology Stack

- **Backend:** Laravel 11
- **Frontend:** Blade Templates
- **JavaScript:** Alpine.js (via CDN)
- **CSS:** Tailwind CSS (via CDN)
- **API:** OpenWeather API

No build tools, no compilation, just pure simplicity! 🎉
