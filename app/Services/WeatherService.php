<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Throwable;

class WeatherService
{
    private const CACHE_KEY = 'bucarelia.weather.puerto_wilches';
    private const STALE_CACHE_KEY = 'bucarelia.weather.puerto_wilches.last';
    private const CACHE_TTL_SECONDS = 300;
    private const ENDPOINT = 'https://www.weatherlink.com/embeddablePage/getData/416ad006ac384ba9b7b924894ce11336';

    private const CONDITION_MAP = [
        'clear' => 'Despejado',
        'sunny' => 'Soleado',
        'mostly clear' => 'Mayormente despejado',
        'mostly sunny' => 'Mayormente soleado',
        'partly cloudy' => 'Parcialmente nublado',
        'partly sunny' => 'Parcialmente soleado',
        'mostly cloudy' => 'Mayormente nublado',
        'cloudy' => 'Nublado',
        'overcast' => 'Cubierto',
        'passing showers' => 'Lluvias pasajeras',
        'light rain' => 'Lluvia ligera',
        'moderate rain' => 'Lluvia moderada',
        'heavy rain' => 'Lluvia intensa',
        'rain' => 'Lluvia',
        'rain showers' => 'Chubascos',
        'patchy rain possible' => 'Posibles lluvias aisladas',
        'patchy light rain' => 'Llovizna aislada',
        'patchy light rain with thunder' => 'Lluvia ligera con tormenta',
        'thundery outbreaks possible' => 'Posible tormenta eléctrica',
        'thunderstorm' => 'Tormenta eléctrica',
        'thunderstorms' => 'Tormentas eléctricas',
        'fog' => 'Niebla',
        'mist' => 'Neblina',
        'haze' => 'Bruma',
        'windy' => 'Viento fuerte',
    ];

    private const BAROMETER_TREND_MAP = [
        'Rising Rapidly' => 'Subiendo rápido',
        'Rising Slowly' => 'Subiendo lento',
        'Steady' => 'Estable',
        'Falling Slowly' => 'Bajando lento',
        'Falling Rapidly' => 'Bajando rápido',
    ];

    private const PERIOD_LABELS = [
        'morning' => 'Mañana',
        'afternoon' => 'Tarde',
        'evening' => 'Anochecer',
        'night' => 'Noche',
    ];

    /**
     * Obtiene las condiciones actuales y el pronóstico del día para la plantación en español.
     *
     * @return array<string, mixed>
     */
    public function getPlantationWeather(): array
    {
        $cached = Cache::get(self::CACHE_KEY);
        if (is_array($cached)) {
            return $cached;
        }

        try {
            $response = Http::timeout(4)
                ->acceptJson()
                ->withHeaders(['User-Agent' => 'BucareliaWeb/1.0'])
                ->get(self::ENDPOINT);

            if ($response->successful()) {
                $payload = $response->json();
                if (is_array($payload) && array_key_exists('temperature', $payload)) {
                    $normalized = $this->normalize($payload);
                    Cache::put(self::CACHE_KEY, $normalized, self::CACHE_TTL_SECONDS);
                    Cache::put(self::STALE_CACHE_KEY, $normalized, 43200);

                    return $normalized;
                }
            }
        } catch (Throwable $e) {
            // Caída silenciosa hacia caché anterior o estado de respaldo
        }

        $stale = Cache::get(self::STALE_CACHE_KEY);
        if (is_array($stale)) {
            return $stale;
        }

        return $this->fallback();
    }

    /**
     * Normaliza la respuesta cruda de WeatherLink al formato en español para la vista.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function normalize(array $data): array
    {
        $today = is_array($data['forecastOverview'][0] ?? null) ? $data['forecastOverview'][0] : [];
        $currentPeriodKey = $this->resolveCurrentPeriodKey();
        $currentSlot = $this->resolveSlot($today, $currentPeriodKey);

        $rawDesc = trim((string) ($currentSlot['weatherDesc'] ?? ''));
        $rawCode = isset($currentSlot['weatherCode']) ? (int) $currentSlot['weatherCode'] : null;

        $forecast = [];
        $forecastTemps = [];
        foreach (self::PERIOD_LABELS as $key => $label) {
            if (!is_array($today[$key] ?? null)) {
                continue;
            }
            $slot = $today[$key];
            $slotTemp = $this->formatNumber($slot['temp'] ?? null, 0);
            if (is_numeric($slot['temp'] ?? null)) {
                $forecastTemps[] = (float) $slot['temp'];
            }
            $slotDesc = trim((string) ($slot['weatherDesc'] ?? ''));
            $slotCode = isset($slot['weatherCode']) ? (int) $slot['weatherCode'] : null;

            $forecast[] = [
                'key' => $key,
                'label' => $label,
                'temp' => $slotTemp !== null ? $slotTemp . '°' : '--',
                'rainChance' => is_numeric($slot['chanceofrain'] ?? null) ? ((int) $slot['chanceofrain']) . '%' : '--',
                'desc' => $this->translateCondition($slotDesc, $slotCode),
                'icon' => $this->resolveIconKind($slotDesc, $slotCode, $key === 'night'),
                'active' => $key === $currentPeriodKey,
            ];
        }

        $hiTemp = $this->formatNumber($data['hiTemp'] ?? null, 1);
        $loTemp = $this->formatNumber($data['loTemp'] ?? null, 1);
        $rangeIsEstimated = false;

        if ($hiTemp === null && !empty($forecastTemps)) {
            $hiTemp = $this->formatNumber(max($forecastTemps), 0);
            $loTemp = $this->formatNumber(min($forecastTemps), 0);
            $rangeIsEstimated = true;
        }

        $windSpeed = $this->formatNumber($data['wind'] ?? null, 1);
        $windDir = $this->formatWindDirection($windSpeed, $data['windDirection'] ?? null);

        $rainLabel = 'Lluvia acum.';
        $rainValue = $this->formatNumber($data['seasonalRain'] ?? null, 1);
        if (isset($data['rain']) && is_numeric($data['rain'])) {
            $rainLabel = 'Lluvia hoy';
            $rainValue = $this->formatNumber($data['rain'], 1);
        }

        return [
            'available' => true,
            'stationName' => 'Palmas Oleaginosas Bucarelia',
            'location' => 'Puerto Wilches, Santander',
            'temperature' => $this->formatNumber($data['temperature'] ?? null, 1) ?? '--',
            'feelsLike' => $this->formatNumber($data['temperatureFeelLike'] ?? null, 1),
            'hiTemp' => $hiTemp,
            'loTemp' => $loTemp,
            'rangeEstimated' => $rangeIsEstimated,
            'condition' => $this->translateCondition($rawDesc, $rawCode),
            'icon' => $this->resolveIconKind($rawDesc, $rawCode, $currentPeriodKey === 'night'),
            'humidity' => $this->formatNumber($data['humidity'] ?? null, 1),
            'windSpeed' => $windSpeed,
            'windDir' => $windDir,
            'barometer' => $this->formatNumber($data['barometer'] ?? null, 1),
            'barometerTrend' => self::BAROMETER_TREND_MAP[$data['barometerTrend'] ?? ''] ?? 'Estable',
            'rainLabel' => $rainLabel,
            'rainValue' => $rainValue,
            'updatedAt' => $this->formatTimestamp($data['lastReceived'] ?? null),
            'forecast' => $forecast,
        ];
    }

    /**
     * Estado de respaldo si el servicio externo no responde temporalmente.
     *
     * @return array<string, mixed>
     */
    private function fallback(): array
    {
        return [
            'available' => false,
            'stationName' => 'Palmas Oleaginosas Bucarelia',
            'location' => 'Puerto Wilches, Santander',
            'temperature' => '--',
            'feelsLike' => null,
            'hiTemp' => null,
            'loTemp' => null,
            'rangeEstimated' => false,
            'condition' => 'Estación meteorológica en sincronización',
            'icon' => 'partly',
            'humidity' => null,
            'windSpeed' => null,
            'windDir' => null,
            'barometer' => null,
            'barometerTrend' => null,
            'rainLabel' => 'Lluvia acum.',
            'rainValue' => null,
            'updatedAt' => null,
            'forecast' => [],
        ];
    }

    private function resolveCurrentPeriodKey(): string
    {
        $hour = (int) Carbon::now('America/Bogota')->format('G');
        if ($hour >= 6 && $hour < 12) {
            return 'morning';
        }
        if ($hour >= 12 && $hour < 18) {
            return 'afternoon';
        }
        if ($hour >= 18 && $hour < 20) {
            return 'evening';
        }

        return 'night';
    }

    /**
     * @param  array<string, mixed>  $today
     * @return array<string, mixed>
     */
    private function resolveSlot(array $today, string $preferredKey): array
    {
        if (is_array($today[$preferredKey] ?? null)) {
            return $today[$preferredKey];
        }
        foreach (array_keys(self::PERIOD_LABELS) as $fallbackKey) {
            if (is_array($today[$fallbackKey] ?? null)) {
                return $today[$fallbackKey];
            }
        }

        return [];
    }

    private function translateCondition(string $desc, ?int $code): string
    {
        $normalized = mb_strtolower(trim($desc));
        if ($normalized !== '' && isset(self::CONDITION_MAP[$normalized])) {
            return self::CONDITION_MAP[$normalized];
        }

        if ($normalized !== '') {
            if (str_contains($normalized, 'thunder')) {
                return 'Tormenta eléctrica';
            }
            if (str_contains($normalized, 'shower') || str_contains($normalized, 'rain')) {
                return 'Probabilidad de lluvia';
            }
            if (str_contains($normalized, 'overcast') || str_contains($normalized, 'cloud')) {
                return 'Parcialmente nublado';
            }
            if (str_contains($normalized, 'clear') || str_contains($normalized, 'sun')) {
                return 'Despejado';
            }
        }

        return match (true) {
            $code === null => 'Condición local estable',
            $code >= 45 => 'Lluvia con tormenta',
            $code >= 30 => 'Lluvias pasajeras',
            $code >= 11 => 'Mayormente nublado',
            default => 'Parcialmente despejado',
        };
    }

    private function resolveIconKind(string $desc, ?int $code, bool $isNight = false): string
    {
        $normalized = mb_strtolower(trim($desc));

        if (str_contains($normalized, 'thunder') || ($code !== null && $code >= 45)) {
            return 'storm';
        }
        if (str_contains($normalized, 'rain') || str_contains($normalized, 'shower') || ($code !== null && $code >= 30)) {
            return 'rain';
        }
        if (str_contains($normalized, 'fog') || str_contains($normalized, 'mist') || str_contains($normalized, 'haze')) {
            return 'fog';
        }
        if (str_contains($normalized, 'overcast') || $normalized === 'cloudy' || ($code !== null && $code >= 13)) {
            return 'cloud';
        }
        if (str_contains($normalized, 'partly') || ($code !== null && $code >= 4)) {
            return $isNight ? 'night-cloud' : 'partly';
        }

        return $isNight ? 'night' : 'sun';
    }

    private function formatWindDirection(?string $speed, mixed $degrees): ?string
    {
        if ($speed === null) {
            return null;
        }
        if ((float) $speed <= 0.0) {
            return 'Calma';
        }
        if (!is_numeric($degrees)) {
            return null;
        }

        $points = ['N', 'NE', 'E', 'SE', 'S', 'SO', 'O', 'NO'];
        $idx = (int) round((((float) $degrees % 360) + 360) % 360 / 45) % 8;

        return $points[$idx];
    }

    private function formatNumber(mixed $val, int $decimals): ?string
    {
        if (!is_numeric($val)) {
            return null;
        }

        return number_format((float) $val, $decimals, '.', '');
    }

    private function formatTimestamp(mixed $timestampMs): ?string
    {
        if (!is_numeric($timestampMs)) {
            return null;
        }

        try {
            $dt = Carbon::createFromTimestampMs((int) $timestampMs, 'America/Bogota');
            return $dt->locale('es')->translatedFormat('d M · h:i a');
        } catch (Throwable $e) {
            return null;
        }
    }
}
