import { WeatherWidget } from '@/components/weather/WeatherWidget';

export default function WeatherPage() {
  return (
    <div className="min-h-screen bg-gradient-to-br from-blue-100 via-cyan-50 to-blue-50 dark:from-gray-900 dark:via-gray-800 dark:to-gray-900 py-12 px-4 transition-colors">
      <WeatherWidget />
    </div>
  );
}
