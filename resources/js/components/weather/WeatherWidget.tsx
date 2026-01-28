import { useState } from 'react';
import { Moon, Sun } from 'lucide-react';
import { WeatherSearch } from './WeatherSearch';
import { WeatherDisplay } from './WeatherDisplay';
import { WeatherForecast } from './WeatherForecast';
import { useTheme } from '@/hooks/useTheme';
import type { WeatherData, ForecastData } from '@/types/weather';

export function WeatherWidget() {
  const [currentWeather, setCurrentWeather] = useState<WeatherData | null>(null);
  const [forecast, setForecast] = useState<ForecastData | null>(null);
  const [loading, setLoading] = useState(false);
  const [error, setError] = useState<string | null>(null);
  const { theme, toggleTheme } = useTheme();

  const handleSearch = async (city: string) => {
    if (!city.trim()) {
      setError('Please enter a city name');
      return;
    }

    setLoading(true);
    setError(null);

    try {
      // Fetch current weather
      const currentResponse = await fetch(`/api/weather/current?city=${encodeURIComponent(city)}`);
      const currentData = await currentResponse.json();

      if (!currentResponse.ok) {
        throw new Error(currentData.error || 'Failed to fetch weather data');
      }

      setCurrentWeather(currentData.data);

      // Fetch forecast
      const forecastResponse = await fetch(`/api/weather/forecast?city=${encodeURIComponent(city)}&days=5`);
      const forecastData = await forecastResponse.json();

      if (forecastResponse.ok) {
        setForecast(forecastData.data);
      }
    } catch (err) {
      setError(err instanceof Error ? err.message : 'An error occurred');
      setCurrentWeather(null);
      setForecast(null);
    } finally {
      setLoading(false);
    }
  };

  return (
    <div className="w-full max-w-4xl mx-auto space-y-6">
      <div className="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6">
        <div className="flex items-center justify-between mb-4">
          <h2 className="text-2xl font-bold text-gray-800 dark:text-white">Weather Dashboard</h2>
          <button
            onClick={toggleTheme}
            className="p-2 rounded-lg bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 transition-colors"
            aria-label="Toggle theme"
          >
            {theme === 'light' ? (
              <Moon className="w-5 h-5 text-gray-700 dark:text-gray-300" />
            ) : (
              <Sun className="w-5 h-5 text-gray-700 dark:text-gray-300" />
            )}
          </button>
        </div>
        
        <WeatherSearch onSearch={handleSearch} loading={loading} />

        {error && (
          <div className="mt-4 p-4 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg">
            <p className="text-red-800 dark:text-red-300 text-sm">{error}</p>
          </div>
        )}

        {loading && (
          <div className="mt-6 flex justify-center">
            <div className="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-500 dark:border-blue-400"></div>
          </div>
        )}

        {currentWeather && !loading && (
          <WeatherDisplay weather={currentWeather} />
        )}
      </div>

      {forecast && !loading && (
        <WeatherForecast forecast={forecast} />
      )}
    </div>
  );
}
