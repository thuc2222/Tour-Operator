<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Config;
use App\Settings\GeneralSettings;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        try {
            // Nếu chưa có class (chưa cài settings) → bỏ qua
            if (! class_exists(GeneralSettings::class)) {
                return;
            }

            $settings = app(GeneralSettings::class);

            /** -------------------------
             *  APP NAME
             *  ------------------------- */
            if (! empty($settings->site_name)) {
                Config::set('app.name', $settings->site_name);
            }

            /** -------------------------
             *  TIMEZONE
             *  ------------------------- */
            if (! empty($settings->site_timezone)) {
                Config::set('app.timezone', $settings->site_timezone);
                date_default_timezone_set($settings->site_timezone);
            }

            /** -------------------------
             *  MAIL SMTP
             *  ------------------------- */
            if (! empty($settings->mail_host)) {
                Config::set('mail.mailers.smtp.host', $settings->mail_host);
                Config::set('mail.mailers.smtp.port', $settings->mail_port);
                Config::set('mail.mailers.smtp.encryption', $settings->mail_encryption);
                Config::set('mail.mailers.smtp.username', $settings->mail_username);
                Config::set('mail.mailers.smtp.password', $settings->mail_password);
                Config::set('mail.from.address', $settings->mail_from_address);
                Config::set('mail.from.name', $settings->site_name);
            }

            /** -------------------------
             *  LOCALE (ĐA NGÔN NGỮ)
             *  ------------------------- */
            if (session()->has('locale')) {
                app()->setLocale(session('locale'));
            } else {
                app()->setLocale($settings->site_language ?? 'vi');
            }

        } catch (\Throwable $e) {
            /**
             * Không throw lỗi ở đây vì:
             * - DB có thể chưa migrate
             * - Cache chưa clear
             * - Artisan command vẫn cần chạy
             */
            app()->setLocale('vi');
        }
    }
}
