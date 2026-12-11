<?php

namespace App\Support;

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class Settings
{
    protected ?array $values = null;

    public function all(): array
    {
        if ($this->values !== null) {
            return $this->values;
        }

        return $this->values = Cache::rememberForever('wedo.settings', function () {
            $defaults = config('wedo.defaults', []);
            $stored = Setting::query()->pluck('value', 'key')->all();

            $values = $defaults;

            foreach ($stored as $key => $value) {
                $values[$key] = $this->castValue($key, $value, $defaults[$key] ?? null);
            }

            return $values;
        });
    }

    public function get(string $key, mixed $default = null): mixed
    {
        return $this->all()[$key] ?? $default;
    }

    public function bool(string $key, bool $default = false): bool
    {
        $value = $this->get($key);

        if ($value === null) {
            return $default;
        }

        return filter_var($value, FILTER_VALIDATE_BOOLEAN);
    }

    public function array(string $key, array $default = []): array
    {
        $value = $this->get($key, $default);

        if (is_array($value)) {
            return $value;
        }

        $decoded = json_decode((string) $value, true);

        return is_array($decoded) ? $decoded : $default;
    }

    public function number(string $key, int $default = 0): int
    {
        return (int) $this->get($key, $default);
    }

    public function set(string $key, mixed $value, string $group = 'general'): void
    {
        Setting::put($key, $value, $group);
        $this->flush();
    }

    public function setMany(array $values, string $group = 'general'): void
    {
        foreach ($values as $key => $value) {
            Setting::put($key, $value, $group);
        }

        $this->flush();
    }

    public function flush(): void
    {
        $this->values = null;
        Cache::forget('wedo.settings');
    }

    public function group(string $group): array
    {
        $definition = config('wedo.settings.'.$group);

        if (! $definition) {
            return [];
        }

        $values = [];

        foreach ($definition['fields'] as $field) {
            $values[$field['key']] = $this->get($field['key']);
        }

        return $values;
    }

    protected function castValue(string $key, ?string $value, mixed $default): mixed
    {
        if (is_array($default) || $this->isJson($value)) {
            $decoded = json_decode((string) $value, true);

            return is_array($decoded) ? $decoded : $default;
        }

        return $value;
    }

    protected function isJson(?string $value): bool
    {
        if ($value === null || $value === '') {
            return false;
        }

        return is_array(json_decode($value, true));
    }
}
