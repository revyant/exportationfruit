<?php

use App\Models\SiteContent;

if (!function_exists('site_content')) {
    function site_content(string $key, string $default = ''): string
    {
        return SiteContent::where('key', $key)->value('value') ?? $default;
    }
}
