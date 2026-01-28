export interface WeatherData {
  city: string;
  country: string;
  temperature: number;
  feels_like: number;
  condition: string;
  description: string;
  icon: string;
  humidity: number;
  wind_speed: number;
  pressure: number;
  timestamp: string;
}

export interface ForecastDay {
  date: string;
  temperature: number;
  temp_min: number;
  temp_max: number;
  condition: string;
  description: string;
  icon: string;
  humidity: number;
  wind_speed: number;
}

export interface ForecastData {
  city: string;
  country: string;
  forecasts: ForecastDay[];
}
