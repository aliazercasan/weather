import { Cloud, Droplets, Wind, Gauge } from 'lucide-react';
import type { WeatherData } from '@/types/weather';

interface WeatherDisplayProps {
  weather: WeatherData;
}

export function WeatherDisplay({ weather }: WeatherDisplayProps) {
  const getWeatherIconUrl = (icon: string) => {
    return `https://openweathermap.org/img/wn/${icon}@4x.png`;
  };

  return (
    <div className="mt-6 space-y-6">
      {/* Main Weather Info */}
      <div className="flex items-center justify-between">
        <div>
          <h3 className="text-3xl font-bold text-gray-800 dark:text-white">
            {weather.city}, {weather.country}
          </h3>
          <p className="text-gray-600 dark:text-gray-300 capitalize mt-1">{weather.description}</p>
        </div>
        <div className="flex items-center">
          <img
            src={getWeatherIconUrl(weather.icon)}
            alt={weather.condition}
            className="w-24 h-24"
          />
          <div className="text-right">
            <div className="text-5xl font-bold text-gray-800 dark:text-white">
              {weather.temperature}°C
            </div>
            <div className="text-sm text-gray-600 dark:text-gray-300">
              Feels like {weather.feels_like}°C
            </div>
          </div>
        </div>
      </div>

      {/* Weather Details Grid */}
      <div className="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div className="bg-blue-50 dark:bg-blue-900/20 rounded-lg p-4">
          <div className="flex items-center gap-2 text-blue-600 dark:text-blue-400 mb-2">
            <Cloud size={20} />
            <span className="text-sm font-medium">Condition</span>
          </div>
          <p className="text-2xl font-bold text-gray-800 dark:text-white">{weather.condition}</p>
        </div>

        <div className="bg-cyan-50 dark:bg-cyan-900/20 rounded-lg p-4">
          <div className="flex items-center gap-2 text-cyan-600 dark:text-cyan-400 mb-2">
            <Droplets size={20} />
            <span className="text-sm font-medium">Humidity</span>
          </div>
          <p className="text-2xl font-bold text-gray-800 dark:text-white">{weather.humidity}%</p>
        </div>

        <div className="bg-indigo-50 dark:bg-indigo-900/20 rounded-lg p-4">
          <div className="flex items-center gap-2 text-indigo-600 dark:text-indigo-400 mb-2">
            <Wind size={20} />
            <span className="text-sm font-medium">Wind Speed</span>
          </div>
          <p className="text-2xl font-bold text-gray-800 dark:text-white">{weather.wind_speed} m/s</p>
        </div>

        <div className="bg-purple-50 dark:bg-purple-900/20 rounded-lg p-4">
          <div className="flex items-center gap-2 text-purple-600 dark:text-purple-400 mb-2">
            <Gauge size={20} />
            <span className="text-sm font-medium">Pressure</span>
          </div>
          <p className="text-2xl font-bold text-gray-800 dark:text-white">{weather.pressure} hPa</p>
        </div>
      </div>
    </div>
  );
}
