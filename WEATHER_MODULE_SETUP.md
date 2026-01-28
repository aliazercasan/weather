# Weather Module Setup Guide

## Overview
A complete weather dashboard module with Laravel backend and React frontend, featuring current weather and 5-day forecast.

## Features
✅ Search weather by city name
✅ Display current temperature, condition, humidity, wind speed, and pressure
✅ 5-day weather forecast with detailed information
✅ Weather icons from OpenWeatherMap
✅ Loading indicators
✅ Error handling for invalid input and API errors
✅ Response caching (10 min for current, 30 min for forecast)
✅ Beautiful Tailwind CSS styling

## Setup Instructions

### 1. Get OpenWeatherMap API Key
1. Visit https://openweathermap.org/api
2. Sign up for a free account
3. Navigate to API Keys section
4. Copy your API key

### 2. Configure Environment Variables
Add to your `.env` file:
```env
OPENWEATHER_API_KEY=your_api_key_here
OPENWEATHER_API_URL=https://api.openweathermap.org/data/2.5
```

### 3. Install Dependencies (if needed)
```bash
composer install
npm install
```

### 4. Run the Application
```bash
# Terminal 1 - Laravel backend
php artisan serve

# Terminal 2 - Vite dev server
npm run dev
```

### 5. Access the Weather Module
Navigate to: `http://localhost:8000/weather`

## API Endpoints

### Get Current Weather
```
GET /api/weather/current?city={city_name}
```

### Get 5-Day Forecast
```
GET /api/weather/forecast?city={city_name}&days=5
```

## File Structure
```
Backend:
├── app/Http/Controllers/WeatherController.php
├── routes/api.php
├── config/services.php

Frontend:
├── resources/js/components/weather/
│   ├── WeatherWidget.tsx (Main component)
│   ├── WeatherSearch.tsx (Search form)
│   ├── WeatherDisplay.tsx (Current weather display)
│   └── WeatherForecast.tsx (5-day forecast)
├── resources/js/types/weather.ts
└── resources/js/pages/weather.tsx
```

## Usage Example

### In Your React Component
```tsx
import { WeatherWidget } from '@/components/weather/WeatherWidget';

export default function MyPage() {
  return (
    <div className="container mx-auto py-8">
      <WeatherWidget />
    </div>
  );
}
```

## Error Handling
- Invalid city names return user-friendly error messages
- API failures are caught and displayed
- Network timeouts (10 seconds)
- Validation for empty inputs

## Caching Strategy
- Current weather: 10 minutes
- Forecast data: 30 minutes
- Cache keys include city name for proper isolation

## Customization

### Change Temperature Units
In `WeatherController.php`, modify the `units` parameter:
- `metric` - Celsius (default)
- `imperial` - Fahrenheit
- `standard` - Kelvin

### Adjust Cache Duration
In `WeatherController.php`:
```php
// Current weather (seconds)
Cache::remember($cacheKey, 600, ...); // 10 minutes

// Forecast (seconds)
Cache::remember($cacheKey, 1800, ...); // 30 minutes
```

## Troubleshooting

### API Key Issues
- Ensure your API key is active (may take a few hours after signup)
- Check that the key is correctly set in `.env`
- Run `php artisan config:clear` after changing `.env`

### CORS Issues
If calling from a different domain, add CORS middleware in Laravel.

### Cache Issues
Clear cache if data seems stale:
```bash
php artisan cache:clear
```

## Next Steps
- Add geolocation to auto-detect user's city
- Implement favorite cities feature
- Add hourly forecast
- Include weather alerts
- Add dark mode support
