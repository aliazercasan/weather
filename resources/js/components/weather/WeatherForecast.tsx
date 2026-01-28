import { Calendar } from 'lucide-react';
import type { ForecastData } from '@/types/weather';

interface WeatherForecastProps {
  forecast: ForecastData;
}

export function WeatherForecast({ forecast }: WeatherForecastProps) {
  const getWeatherIconUrl = (icon: string) => {
    return `https://openweathermap.org/img/wn/${icon}@2x.png`;
  };

  const formatDate = (dateString: string) => {
    const date = new Date(dateString);
    return date.toLocaleDateString('en-US', { weekday: 'short', month: 'short', day: 'numeric' });
  };

  return (
    <div className="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6">
      <div className="flex items-center gap-2 mb-4">
        <Calendar className="text-blue-500 dark:text-blue-400" size={24} />
        <h3 className="text-xl font-bold text-gray-800 dark:text-white">5-Day Forecast</h3>
      </div>

      <div className="grid grid-cols-1 md:grid-cols-5 gap-4">
        {forecast.forecasts.map((day, index) => (
          <div
            key={index}
            className="bg-gradient-to-br from-blue-50 to-cyan-50 dark:from-blue-900/20 dark:to-cyan-900/20 rounded-lg p-4 text-center hover:shadow-md transition-shadow"
          >
            <p className="text-sm font-medium text-gray-600 dark:text-gray-300 mb-2">
              {formatDate(day.date)}
            </p>
            <img
              src={getWeatherIconUrl(day.icon)}
              alt={day.condition}
              className="w-16 h-16 mx-auto"
            />
            <p className="text-xs text-gray-600 dark:text-gray-400 capitalize mb-2">{day.description}</p>
            <div className="space-y-1">
              <p className="text-2xl font-bold text-gray-800 dark:text-white">{day.temperature}°C</p>
              <p className="text-xs text-gray-600 dark:text-gray-400">
                {day.temp_min}° / {day.temp_max}°
              </p>
            </div>
            <div className="mt-2 pt-2 border-t border-blue-200 dark:border-blue-800 text-xs text-gray-600 dark:text-gray-400">
              <p>💧 {day.humidity}%</p>
              <p>💨 {day.wind_speed} m/s</p>
            </div>
          </div>
        ))}
      </div>
    </div>
  );
}
