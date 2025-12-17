<?php

namespace App\Settings;

use Spatie\LaravelSettings\Settings;

class GeneralSettings extends Settings
{
    public string $site_name;
    public ?string $site_logo;
    public ?string $site_favicon;

    public string $site_language = 'vi';
    public string $site_timezone = 'Asia/Ho_Chi_Minh';

    /** Currency */
    public string $site_currency = 'USD';
    public string $currency_symbol = '$';
    public array $exchange_rates = [];

    public string $date_format = 'd/m/Y';

    /** Booking */
    public string $booking_prefix = 'BK-';
    public int $booking_hold_time = 24;
    public int $default_deposit_percent = 50;
    public int $tax_percent = 0;

    /** Payment */
    public ?string $bank_name = null;
    public ?string $bank_account_number = null;
    public ?string $bank_account_holder = null;
    public ?string $bank_qr_image = null;

    /** Social */
    public ?string $social_facebook = null;
    public ?string $social_instagram = null;
    public ?string $social_tiktok = null;
    public ?string $social_tripadvisor = null;
    public ?string $contact_zalo = null;
    public ?string $contact_whatsapp = null;

    /** Invoice */
    public string $invoice_prefix = 'INV-';
    public ?string $invoice_footer_text = null;
    public ?string $invoice_signature_image = null;

    /** API */
    public ?string $google_maps_key = null;
    public ?string $openai_api_key = null;

    /** Mail */
    public ?string $mail_host = null;
    public ?int $mail_port = null;
    public ?string $mail_username = null;
    public ?string $mail_password = null;
    public ?string $mail_encryption = null;
    public ?string $mail_from_address = null;
    
    public function boot(): void
    {
    try {
        $settings = app(GeneralSettings::class);
        app()->setLocale($settings->site_language ?? 'vi');
    } catch (\Throwable) {
        app()->setLocale('vi');
    }
    }
    
    public static function group(): string
    {
        return 'general';
    }
}
