<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Settings\GeneralSettings;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Config;

class SetLocale
{
    public function handle(Request $request, Closure $next)
    {
        // Lấy settings
        $settings = app(GeneralSettings::class);

        // 1. Cài đặt Ngôn ngữ (Language)
        if ($settings->site_language) {
            App::setLocale($settings->site_language);
        }

        // 2. Cài đặt Múi giờ (Timezone)
        if ($settings->site_timezone) {
            Config::set('app.timezone', $settings->site_timezone);
            date_default_timezone_set($settings->site_timezone);
        }

        // 🔥 3. Cài đặt Tiền tệ (THÊM MỚI ĐOẠN NÀY)
        // Chúng ta tạo ra 2 config ảo để dùng toàn hệ thống
        Config::set('app.currency', $settings->site_currency ?? 'VND');
        Config::set('app.currency_symbol', $settings->currency_symbol ?? '₫');

        return $next($request);
    }
}