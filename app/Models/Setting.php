<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = ['key', 'value'];

    /**
     * Get a setting value by key.
     *
     * @param string $key
     * @param mixed $default
     * @return mixed
     */
    public static function get(string $key, $default = null)
    {
        try {
            $setting = self::where('key', $key)->first();
            return $setting ? $setting->value : $default;
        } catch (\Exception $e) {
            // Auto-heal: if settings table doesn't exist, run migration
            try {
                \Illuminate\Support\Facades\Artisan::call('migrate', ['--force' => true]);
                $setting = self::where('key', $key)->first();
                return $setting ? $setting->value : $default;
            } catch (\Exception $ex) {
                return $default;
            }
        }
    }

    /**
     * Set/update a setting value by key.
     *
     * @param string $key
     * @param mixed $value
     * @return void
     */
    public static function set(string $key, $value): void
    {
        try {
            self::updateOrCreate(['key' => $key], ['value' => $value]);
        } catch (\Exception $e) {
            // Auto-heal: if table doesn't exist, migrate and try again
            try {
                \Illuminate\Support\Facades\Artisan::call('migrate', ['--force' => true]);
                self::updateOrCreate(['key' => $key], ['value' => $value]);
            } catch (\Exception $ex) {
                // Fail silently
            }
        }
    }
}
