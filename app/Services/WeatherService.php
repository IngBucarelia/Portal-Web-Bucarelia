<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Throwable;

class WeatherService
{
    private const CACHE_KEY = 'bucarelia.weather.puerto_wilches.weatherapi';
    private const STALE_CACHE_KEY = 'bucarelia.weather.puerto_wilches.weatherapi.last';
    private const CACHE_TTL_SECONDS = 300;
    private const STALE_TTL_SECONDS = 43200;
    private const ENDPOINT = 'https://api.weatherapi.com/v1/forecast.json';
    private const API_KEY = '9aa52efb72f44f9bb46194921261612';
    private const LOCATION_QUERY = 'Puerto Wilches, Santander, Colombia';
    private const FORECAST_DAYS = 3;
    private const DEFAULT_TIMEZONE = 'America/Bogota';

    private const PERIOD_LABELS = [
        'morning' => 'Mañana',
        'afternoon' => 'Tarde',
        'evening' => 'Anochecer',
        'night' => 'Noche',
    ];

    private const PERIOD_SAMPLE_HOURS = [
        'morning' => 9,
        'afternoon' => 15,
        'evening' => 19,
        'night' => 22,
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
            $response = Http::timeout(5)
                ->acceptJson()
                ->withHeaders(['User-Agent' => 'BucareliaWeb/1.0'])
                ->get(self::ENDPOINT, [
                    'key' => self::API_KEY,
                    'q' => self::LOCATION_QUERY,
                    'days' => self::FORECAST_DAYS,
                    'lang' => 'es',
                    'aqi' => 'no',
                    'alerts' => 'no',
                ]);

            if ($response->successful()) {
                $payload = $response->json();
                if (is_array($payload) && is_array($payload['current'] ?? null)) {
                    $normalized = $this->normalize($payload);
                    if ($normalized !== null) {
                        Cache::put(self::CACHE_KEY, $normalized, self::CACHE_TTL_SECONDS);
                        Cache::put(self::STALE_CACHE_KEY, $normalized, self::STALE_TTL_SECONDS);

                        return $normalized;
                    }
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
     * Normaliza la respuesta de WeatherAPI (forecast.json) al formato en español para la vista.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>|null
     */
    private function normalize(array $data): ?array
    {
        $current = is_array($data['current'] ?? null) ? $data['current'] : [];
        $location = is_array($data['location'] ?? null) ? $data['location'] : [];

        $forecastDays = $data['forecast']['forecastday'] ?? null;
        $today = is_array($forecastDays) && is_array($forecastDays[0] ?? null) ? $forecastDays[0] : [];
        $day = is_array($today['day'] ?? null) ? $today['day'] : [];
        $hours = is_array($today['hour'] ?? null) ? $today['hour'] : [];

        $timezone = $this->resolveTimezone($location['tz_id'] ?? null);
        $now = Carbon::now($timezone);
        $currentPeriodKey = $this->resolveCurrentPeriodKey($now);

        $currentCondition = is_array($current['condition'] ?? null) ? $current['condition'] : [];
        $currentText = trim((string) ($currentCondition['text'] ?? ''));
        $currentCode = isset($currentCondition['code']) ? (int) $currentCondition['code'] : null;
        $isNight = array_key_exists('is_day', $current) && (int) $current['is_day'] === 0;

        $hoursByHour = $this->indexHoursByLocalHour($hours, $timezone);
        $forecast = $this->buildForecast($hoursByHour, $currentPeriodKey);

        $hiTemp = $this->formatNumber($day['maxtemp_c'] ?? null, 0);
        $loTemp = $this->formatNumber($day['mintemp_c'] ?? null, 0);
        $rangeEstimated = false;

        if ($hiTemp === null || $loTemp === null) {
            $hourlyTemps = [];
            foreach ($hours as $hourEntry) {
                if (is_array($hourEntry) && is_numeric($hourEntry['temp_c'] ?? null)) {
                    $hourlyTemps[] = (float) $hourEntry['temp_c'];
                }
            }
            if ($hourlyTemps !== []) {
                $hiTemp = $hiTemp ?? $this->formatNumber(max($hourlyTemps), 0);
                $loTemp = $loTemp ?? $this->formatNumber(min($hourlyTemps), 0);
                $rangeEstimated = true;
            }
        }

        $windKph = is_numeric($current['wind_kph'] ?? null) ? (float) $current['wind_kph'] : null;
        $windSpeed = $windKph !== null ? $this->formatNumber($windKph / 3.6, 1) : null;
        $windDir = $this->formatWindDirection($windSpeed, $current['wind_degree'] ?? null);

        $pressureMb = is_numeric($current['pressure_mb'] ?? null) ? (float) $current['pressure_mb'] : null;
        $barometer = $pressureMb !== null
            ? $this->formatNumber($pressureMb * 0.750061683, 1)
            : null;
        $barometerTrend = $this->resolveBarometerTrend($current, $hours);

        $rainLabel = 'Lluvia hoy';
        $rainValue = $this->formatNumber($day['totalprecip_mm'] ?? null, 1);
        if ($rainValue === null) {
            $rainValue = $this->formatNumber($current['precip_mm'] ?? null, 1);
        }

        return [
            'available' => true,
            'stationName' => 'Palmas Oleaginosas Bucarelia',
            'location' => 'Puerto Wilches, Santander',
            'temperature' => $this->formatNumber($current['temp_c'] ?? null, 1) ?? '--',
            'feelsLike' => $this->formatNumber($current['feelslike_c'] ?? null, 1),
            'hiTemp' => $hiTemp,
            'loTemp' => $loTemp,
            'rangeEstimated' => $rangeEstimated,
            'condition' => $this->conditionLabel($currentText, $currentCode, $isNight),
            'icon' => $this->resolveIconKind($currentText, $currentCode, $isNight),
            'humidity' => $this->formatNumber($current['humidity'] ?? null, 0),
            'windSpeed' => $windSpeed,
            'windDir' => $windDir,
            'barometer' => $barometer,
            'barometerTrend' => $barometerTrend,
            'rainLabel' => $rainLabel,
            'rainValue' => $rainValue,
            'updatedAt' => $this->formatTimestamp($current['last_updated_epoch'] ?? null, $timezone),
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
            'rainLabel' => 'Lluvia hoy',
            'rainValue' => null,
            'updatedAt' => null,
            'forecast' => [],
        ];
    }

    private function resolveTimezone(mixed $tzId): string
    {
        $timezone = is_string($tzId) ? trim($tzId) : '';
        if ($timezone === '') {
            return self::DEFAULT_TIMEZONE;
        }

        try {
            new \DateTimeZone($timezone);

            return $timezone;
        } catch (Throwable $e) {
            return self::DEFAULT_TIMEZONE;
        }
    }

    private function resolveCurrentPeriodKey(Carbon $now): string
    {
        $hour = (int) $now->format('G');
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
     * Indexa las horas del pronóstico por hora local del lugar consultado.
     *
     * @param  array<int, mixed>  $hours
     * @return array<int, array<string, mixed>>
     */
    private function indexHoursByLocalHour(array $hours, string $timezone): array
    {
        $indexed = [];

        foreach ($hours as $entry) {
            if (!is_array($entry) || !is_numeric($entry['time_epoch'] ?? null)) {
                continue;
            }

            try {
                $localHour = (int) Carbon::createFromTimestampUTC((int) $entry['time_epoch'])
                    ->setTimezone($timezone)
                    ->format('G');
            } catch (Throwable $e) {
                continue;
            }

            $indexed[$localHour] = $entry;
        }

        return $indexed;
    }

    /**
     * @param  array<int, array<string, mixed>>  $hoursByHour
     * @return array<int, array<string, mixed>>
     */
    private function buildForecast(array $hoursByHour, string $currentPeriodKey): array
    {
        $forecast = [];

        foreach (self::PERIOD_LABELS as $key => $label) {
            $targetHour = self::PERIOD_SAMPLE_HOURS[$key] ?? null;
            $slot = $targetHour !== null ? ($hoursByHour[$targetHour] ?? null) : null;

            if (!is_array($slot)) {
                continue;
            }

            $condition = is_array($slot['condition'] ?? null) ? $slot['condition'] : [];
            $text = trim((string) ($condition['text'] ?? ''));
            $code = isset($condition['code']) ? (int) $condition['code'] : null;
            $isNight = array_key_exists('is_day', $slot)
                ? (int) $slot['is_day'] === 0
                : in_array($key, ['evening', 'night'], true);
            $temp = $this->formatNumber($slot['temp_c'] ?? null, 0);

            $forecast[] = [
                'key' => $key,
                'label' => $label,
                'temp' => $temp !== null ? $temp . '°' : '--',
                'rainChance' => is_numeric($slot['chance_of_rain'] ?? null)
                    ? ((int) $slot['chance_of_rain']) . '%'
                    : '--',
                'desc' => $this->conditionLabel($text, $code, $isNight),
                'icon' => $this->resolveIconKind($text, $code, $isNight),
                'active' => $key === $currentPeriodKey,
            ];
        }

        return $forecast;
    }

    private function resolveBarometerTrend(array $current, array $hours): ?string
    {
        $currentMb = is_numeric($current['pressure_mb'] ?? null) ? (float) $current['pressure_mb'] : null;
        if ($currentMb === null) {
            return null;
        }

        $currentEpoch = is_numeric($current['last_updated_epoch'] ?? null)
            ? (int) $current['last_updated_epoch']
            : null;
        $previousEpoch = null;
        $previousMb = null;

        if ($currentEpoch !== null) {
            foreach ($hours as $entry) {
                if (
                    !is_array($entry)
                    || !is_numeric($entry['time_epoch'] ?? null)
                    || !is_numeric($entry['pressure_mb'] ?? null)
                ) {
                    continue;
                }

                $epoch = (int) $entry['time_epoch'];
                if ($epoch < $currentEpoch && ($previousEpoch === null || $epoch > $previousEpoch)) {
                    $previousEpoch = $epoch;
                    $previousMb = (float) $entry['pressure_mb'];
                }
            }
        }

        if ($previousMb === null) {
            return 'Estable';
        }

        $delta = $currentMb - $previousMb;
        if ($delta >= 1.5) {
            return 'Subiendo rápido';
        }
        if ($delta >= 0.4) {
            return 'Subiendo lento';
        }
        if ($delta <= -1.5) {
            return 'Bajando rápido';
        }
        if ($delta <= -0.4) {
            return 'Bajando lento';
        }

        return 'Estable';
    }

    private function conditionLabel(string $text, ?int $code, bool $isNight = false): string
    {
        $text = trim($text);
        if ($text !== '') {
            return $text;
        }

        return match (true) {
            $code === 1000 => $isNight ? 'Despejado' : 'Soleado',
            $code === 1003 => 'Parcialmente nublado',
            $code === 1006 => 'Nublado',
            $code === 1009 => 'Cubierto',
            $code === 1012 => 'Calima',
            $code === 1015 => 'Calima de polvo',
            $code === 1030 => 'Neblina',
            $code === 1135 => 'Niebla',
            $code === 1147 => 'Niebla helada',
            in_array($code, [1087, 1273, 1276, 1279, 1282], true) => 'Tormenta eléctrica',
            $code !== null && $code >= 1063 && $code <= 1282 => 'Probabilidad de lluvia',
            default => 'Condición local estable',
        };
    }

    private function resolveIconKind(string $text, ?int $code, bool $isNight = false): string
    {
        if ($code !== null) {
            if (in_array($code, [1087, 1273, 1276, 1279, 1282], true)) {
                return 'storm';
            }
            if ($code === 1000) {
                return $isNight ? 'night' : 'sun';
            }
            if ($code === 1003) {
                return $isNight ? 'night-cloud' : 'partly';
            }
            if (in_array($code, [1006, 1009], true)) {
                return 'cloud';
            }
            if (in_array($code, [
                1012, 1015, 1018, 1021, 1024, 1027, 1030, 1033, 1036, 1039,
                1042, 1045, 1048, 1135, 1147,
            ], true)) {
                return 'fog';
            }
            if (in_array($code, [
                1063, 1069, 1072, 1150, 1153, 1168, 1171, 1180, 1183, 1186,
                1189, 1192, 1195, 1198, 1201, 1204, 1207, 1240, 1243, 1246,
                1249, 1252,
            ], true)) {
                return 'rain';
            }
            if (in_array($code, [
                1066, 1114, 1117, 1210, 1213, 1216, 1219, 1222, 1225, 1237,
                1255, 1258, 1261, 1264,
            ], true)) {
                return 'cloud';
            }
        }

        $normalized = mb_strtolower(trim($text));

        if (
            str_contains($normalized, 'trueno')
            || str_contains($normalized, 'tormenta')
            || str_contains($normalized, 'thunder')
            || str_contains($normalized, 'storm')
        ) {
            return 'storm';
        }
        if (
            str_contains($normalized, 'lluvia')
            || str_contains($normalized, 'llovizna')
            || str_contains($normalized, 'chubasco')
            || str_contains($normalized, 'aguacero')
            || str_contains($normalized, 'rain')
            || str_contains($normalized, 'drizzle')
            || str_contains($normalized, 'shower')
        ) {
            return 'rain';
        }
        if (
            str_contains($normalized, 'niebla')
            || str_contains($normalized, 'neblina')
            || str_contains($normalized, 'calima')
            || str_contains($normalized, 'bruma')
            || str_contains($normalized, 'fog')
            || str_contains($normalized, 'mist')
            || str_contains($normalized, 'haze')
            || str_contains($normalized, 'smoke')
            || str_contains($normalized, 'polvo')
            || str_contains($normalized, 'humo')
        ) {
            return 'fog';
        }
        if (str_contains($normalized, 'parcial') || str_contains($normalized, 'partly')) {
            return $isNight ? 'night-cloud' : 'partly';
        }
        if (
            str_contains($normalized, 'nublado')
            || str_contains($normalized, 'cubierto')
            || str_contains($normalized, 'cloud')
            || str_contains($normalized, 'overcast')
            || str_contains($normalized, 'nieve')
            || str_contains($normalized, 'snow')
            || str_contains($normalized, 'aguanieve')
            || str_contains($normalized, 'sleet')
        ) {
            return 'cloud';
        }
        if (
            str_contains($normalized, 'despejado')
            || str_contains($normalized, 'soleado')
            || str_contains($normalized, 'clear')
            || str_contains($normalized, 'sunny')
            || str_contains($normalized, 'sun')
        ) {
            return $isNight ? 'night' : 'sun';
        }

        return $isNight ? 'night-cloud' : 'partly';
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

    private function formatTimestamp(mixed $timestampSeconds, string $timezone): ?string
    {
        if (!is_numeric($timestampSeconds)) {
            return null;
        }

        try {
            $dt = Carbon::createFromTimestampUTC((int) $timestampSeconds)->setTimezone($timezone);

            return $dt->locale('es')->translatedFormat('d M · h:i a');
        } catch (Throwable $e) {
            return null;
        }
    }
}
