<?php

if (!function_exists('setting')) {
    function setting(string $key, string $default = '')
    {
        return \App\Helpers\SettingHelper::get($key, $default);
    }
}