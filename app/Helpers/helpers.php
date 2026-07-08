<?php

use App\Models\Setting;

if (!function_exists('setting')) {
    /**
     * Helper global untuk ambil setting.
     * Pakai di Blade: {{ setting('store_name', 'Default') }}
     */
    function setting(string $key, $default = null)
    {
        return Setting::get($key, $default);
    }
}
