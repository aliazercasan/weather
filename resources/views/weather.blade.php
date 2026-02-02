<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Weather Dashboard - {{ config('app.name') }}</title>
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Alpine.js CDN -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <style>
        [x-cloak] { display: none !important; }
        
        .dark {
            color-scheme: dark;
        }
        
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        
        .animate-spin {
            animation: spin 1s linear infinite;
        }
    </style>
</head>
<body class="bg-gray-50 dark:bg-gray-900 min-h-screen py-8 px-4 transition-colors duration-200">
    <div x-data="weatherApp()" x-init="init()" class="w-full max-w-4xl mx-auto space-y-6">
        <!-- Main Weather Card -->
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6">
            <!-- Header with Theme Toggle -->
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Weather Dashboard</h2>
                <button
                    @click="toggleTheme()"
                    class="p-2 rounded-lg bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 transition-colors"
                    aria-label="Toggle theme"
                >
                    <svg x-show="theme === 'light'" class="w-5 h-5 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                    </svg>
                    <svg x-show="theme === 'dark'" class="w-5 h-5 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                </button>
            </div>
            
            <!-- Search Form -->
            <form @submit.prevent="searchWeather()" class="flex gap-2">
                <div class="flex-1 relative">
                    <input
                        type="text"
                        x-model="city"
                        placeholder="Enter city name..."
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none"
                        :disabled="loading"
                    />
                </div>
                <button
                    type="submit"
                    :disabled="loading || !city.trim()"
                    class="px-6 py-2 bg-blue-500 dark:bg-blue-600 text-white rounded-lg hover:bg-blue-600 dark:hover:bg-blue-700 disabled:bg-gray-300 dark:disabled:bg-gray-600 disabled:cursor-not-allowed transition-colors flex items-center gap-2"
                >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    Search
                </button>
            </form>

            <!-- Error Message -->
            <div x-show="error" x-cloak class="mt-4 p-4 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg">
                <p class="text-red-800 dark:text-red-300 text-sm" x-text="error"></p>
            </div>

            <!-- Loading Spinner -->
            <div x-show="loading" x-cloak class="mt-6 flex justify-center">
                <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-500 dark:border-blue-400"></div>
            </div>

            <!-- Current Weather Display -->
            <div x-show="currentWeather && !loading" x-cloak class="mt-6">
                <div class="bg-gradient-to-br from-blue-500 to-cyan-500 dark:from-blue-600 dark:to-cyan-600 rounded-lg p-6 text-white">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-3xl font-bold" x-text="currentWeather?.city"></h3>
                            <p class="text-blue-100 mt-1" x-text="currentWeather?.country"></p>
                        </div>
                        <div class="text-right">
                            <p class="text-5xl font-bold" x-text="currentWeather?.temperature + '°C'"></p>
                            <p class="text-blue-100 capitalize mt-1" x-text="currentWeather?.description"></p>
                        </div>
                    </div>
                    
                    <div class="mt-6 grid grid-cols-2 md:grid-cols-4 gap-4">
                        <div class="bg-white/10 rounded-lg p-3">
                            <p class="text-blue-100 text-sm">Feels Like</p>
                            <p class="text-xl font-semibold" x-text="currentWeather?.feels_like + '°C'"></p>
                        </div>
                        <div class="bg-white/10 rounded-lg p-3">
                            <p class="text-blue-100 text-sm">Humidity</p>
                            <p class="text-xl font-semibold" x-text="currentWeather?.humidity + '%'"></p>
                        </div>
                        <div class="bg-white/10 rounded-lg p-3">
                            <p class="text-blue-100 text-sm">Wind Speed</p>
                            <p class="text-xl font-semibold" x-text="currentWeather?.wind_speed + ' m/s'"></p>
                        </div>
                        <div class="bg-white/10 rounded-lg p-3">
                            <p class="text-blue-100 text-sm">Pressure</p>
                            <p class="text-xl font-semibold" x-text="currentWeather?.pressure + ' hPa'"></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 5-Day Forecast -->
        <div x-show="forecast && !loading" x-cloak class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6">
            <div class="flex items-center gap-2 mb-4">
                <svg class="text-blue-500 dark:text-blue-400 w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
                <h3 class="text-xl font-bold text-gray-800 dark:text-white">5-Day Forecast</h3>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
                <template x-for="(day, index) in forecast?.forecasts" :key="index">
                    <div class="bg-gradient-to-br from-blue-50 to-cyan-50 dark:from-blue-900/20 dark:to-cyan-900/20 rounded-lg p-4 text-center hover:shadow-md transition-shadow">
                        <p class="text-sm font-medium text-gray-600 dark:text-gray-300 mb-2" x-text="formatDate(day.date)"></p>
                        <img :src="'https://openweathermap.org/img/wn/' + day.icon + '@2x.png'" :alt="day.condition" class="w-16 h-16 mx-auto" />
                        <p class="text-xs text-gray-600 dark:text-gray-400 capitalize mb-2" x-text="day.description"></p>
                        <div class="space-y-1">
                            <p class="text-2xl font-bold text-gray-800 dark:text-white" x-text="day.temperature + '°C'"></p>
                            <p class="text-xs text-gray-600 dark:text-gray-400" x-text="day.temp_min + '° / ' + day.temp_max + '°'"></p>
                        </div>
                        <div class="mt-2 pt-2 border-t border-blue-200 dark:border-blue-800 text-xs text-gray-600 dark:text-gray-400">
                            <p x-text="'💧 ' + day.humidity + '%'"></p>
                            <p x-text="'💨 ' + day.wind_speed + ' m/s'"></p>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </div>

    <script>
        function weatherApp() {
            return {
                city: '',
                currentWeather: null,
                forecast: null,
                loading: false,
                error: null,
                theme: 'light',

                init() {
                    // Load theme from localStorage
                    const savedTheme = localStorage.getItem('theme') || 'light';
                    this.theme = savedTheme;
                    this.applyTheme();
                },

                toggleTheme() {
                    this.theme = this.theme === 'light' ? 'dark' : 'light';
                    localStorage.setItem('theme', this.theme);
                    this.applyTheme();
                },

                applyTheme() {
                    if (this.theme === 'dark') {
                        document.documentElement.classList.add('dark');
                    } else {
                        document.documentElement.classList.remove('dark');
                    }
                },

                async searchWeather() {
                    if (!this.city.trim()) {
                        this.error = 'Please enter a city name';
                        return;
                    }

                    this.loading = true;
                    this.error = null;

                    try {
                        // Fetch current weather
                        const currentResponse = await fetch(`/api/weather/current?city=${encodeURIComponent(this.city)}`);
                        const currentData = await currentResponse.json();

                        if (!currentResponse.ok) {
                            throw new Error(currentData.error || 'Failed to fetch weather data');
                        }

                        this.currentWeather = currentData.data;

                        // Fetch forecast
                        const forecastResponse = await fetch(`/api/weather/forecast?city=${encodeURIComponent(this.city)}&days=5`);
                        const forecastData = await forecastResponse.json();

                        if (forecastResponse.ok) {
                            this.forecast = forecastData.data;
                        }
                    } catch (err) {
                        this.error = err.message || 'An error occurred';
                        this.currentWeather = null;
                        this.forecast = null;
                    } finally {
                        this.loading = false;
                    }
                },

                formatDate(dateString) {
                    const date = new Date(dateString);
                    return date.toLocaleDateString('en-US', { weekday: 'short', month: 'short', day: 'numeric' });
                }
            }
        }
    </script>
</body>
</html>
