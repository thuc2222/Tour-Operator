<?php

namespace App\Filament\Pages;

use App\Models\Company;
use App\Settings\GeneralSettings;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Pages\Page;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Tabs;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Symfony\Component\Intl\Currencies;

class ManageSystemSettings extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';
    protected static ?string $navigationGroup = 'Settings';
    protected static ?string $title = 'System Settings';
    
    protected static string $view = 'filament.pages.manage-system-settings';

    public ?array $data = [];

    public function mount(): void
    {
        // 1. Get data from Spatie Settings
        $settings = app(GeneralSettings::class);
        
        $settingsData = [
            'site_name' => $settings->site_name,
            'site_logo' => $settings->site_logo,
            'site_favicon' => $settings->site_favicon,
            
            // Localization
            'site_timezone' => $settings->site_timezone,
            'site_language' => $settings->site_language,
            'site_currency' => $settings->site_currency ?? 'VND',
            'currency_symbol' => $settings->currency_symbol ?? '₫',
            'date_format' => $settings->date_format ?? 'd/m/Y',

            // Mail
            'mail_host' => $settings->mail_host,
            'mail_port' => $settings->mail_port,
            'mail_username' => $settings->mail_username,
            'mail_password' => $settings->mail_password,
            'mail_encryption' => $settings->mail_encryption,
            'mail_from_address' => $settings->mail_from_address,
            
            // API
            'google_maps_key' => $settings->google_maps_key,
            'openai_api_key' => $settings->openai_api_key,

            // Booking
            'booking_prefix' => $settings->booking_prefix,
            'booking_hold_time' => $settings->booking_hold_time,
            'default_deposit_percent' => $settings->default_deposit_percent,
            'tax_percent' => $settings->tax_percent,

            // Banking
            'bank_name' => $settings->bank_name,
            'bank_account_number' => $settings->bank_account_number,
            'bank_account_holder' => $settings->bank_account_holder,
            'bank_qr_image' => $settings->bank_qr_image,

            // Invoice
            'invoice_prefix' => $settings->invoice_prefix,
            'invoice_footer_text' => $settings->invoice_footer_text,
            'invoice_signature_image' => $settings->invoice_signature_image,

            // Social
            'social_facebook' => $settings->social_facebook,
            'social_instagram' => $settings->social_instagram,
            'social_tiktok' => $settings->social_tiktok,
            'social_tripadvisor' => $settings->social_tripadvisor,
            'contact_zalo' => $settings->contact_zalo,
            'contact_whatsapp' => $settings->contact_whatsapp,
        ];

        // 2. Get data from Company Model
        $company = Company::firstOrNew();
        $companyData = [
            'company_name' => $company->name,
            'company_tagline' => $company->tagline,
            'company_image' => $company->image,
            'company_email' => $company->email,
            'company_phone' => $company->phone,
            'company_address' => $company->address,
            'exchange_rate' => $company->exchange_rate,
        ];

        // 3. Merge and fill form
        $this->form->fill(array_merge($settingsData, $companyData));
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Tabs::make('Settings')
                    ->tabs([
                        // --- TAB 1: COMPANY INFO ---
                        Tabs\Tab::make('Company Info')
                            ->icon('heroicon-o-building-office')
                            ->schema([
                                Section::make()
                                    ->schema([
                                        FileUpload::make('company_image')
                                            ->label('Company Logo (Official)')
                                            ->image()
                                            ->directory('companies')
                                            ->columnSpanFull(),

                                        TextInput::make('company_name')
                                            ->label('Company Name')
                                            ->required(),

                                        TextInput::make('company_tagline')
                                            ->label('Tagline / Slogan')
                                            ->placeholder('Innovating the Future...')
                                            ->maxLength(50),

                                        TextInput::make('company_email')
                                            ->label('Email')
                                            ->email(),

                                        TextInput::make('company_phone')
                                            ->label('Phone')
                                            ->tel(),

                                        TextInput::make('company_address')
                                            ->label('Address')
                                            ->columnSpanFull(),
                                    ])->columns(2),
                            ]),

                        // --- TAB 2: GENERAL SITE ---
                        Tabs\Tab::make('General Site')
                            ->icon('heroicon-o-computer-desktop')
                            ->schema([
                                TextInput::make('site_name')
                                    ->label('Site Name (Page Title)')
                                    ->required(),
                                
                                Grid::make(2)
                                    ->schema([
                                        FileUpload::make('site_logo')
                                            ->label('Site Logo (Header)')
                                            ->image()
                                            ->directory('settings'),
                                            
                                        FileUpload::make('site_favicon')
                                            ->label('Favicon')
                                            ->image()
                                            ->directory('settings'),
                                    ]),
                            ]),

                        // --- TAB 3: LOCALIZATION ---
                        Tabs\Tab::make('Localization')
                            ->icon('heroicon-o-globe-alt')
                            ->schema([
                                Grid::make(2)->schema([
                                    Select::make('site_language')
                                        ->label('Default Language')
                                        ->options([
                                            'vi' => 'Vietnamese',
                                            'en' => 'English',
                                            'fr' => 'French',
                                        ])
                                        ->default('vi')
                                        ->required(),

                                    Select::make('site_timezone')
                                        ->label('Timezone')
                                        ->options(\DateTimeZone::listIdentifiers())
                                        ->default('Asia/Ho_Chi_Minh')
                                        ->searchable()
                                        ->required(),

                                    Grid::make(4)->schema([
                                    Select::make('site_currency')
                                        ->label('Currency (Base)')
                                        ->searchable()
                                        ->options(function () {
                                            $currencies = Currencies::getNames('en');
                                            
                                            return collect($currencies)->map(function ($name, $code) {
                                                return "$code - $name";
                                            })->all();
                                        })
                                        ->default('VND')
                                        ->required()
                                        ->columnSpan(2), 

                                    TextInput::make('currency_symbol')
                                        ->label('Symbol')
                                        ->columnSpan(1)
                                        ->helperText('Auto-filled')
                                        ->required(), 
                                        
                                    //TextInput::make('exchange_rate')
                                    //    ->label('Exchange Rate (1 USD = ? Local)')
                                    //    ->numeric()
                                    //    ->columnSpan(1) 
                                    //    ->default(25000)
                                    //    ->placeholder('25000.00')
                                    //    ->required()
                                    //    ->helperText('Tỷ giá chuyển đổi cho các booking cũ hoặc booking thanh toán bằng USD.'),

                                // 🔥 KHỐI Grid::make(4) KẾT THÚC VỚI DẤU PHẨY Ở DƯỚI ĐÂY
                                ]),

                                    Select::make('date_format')
                                        ->label('Date Format')
                                        ->options([
                                            'd/m/Y' => 'dd/mm/yyyy (31/12/2025)',
                                            'm/d/Y' => 'mm/dd/yyyy (12/31/2025)',
                                            'Y-m-d' => 'yyyy-mm-dd (2025-12-31)',
                                        ])
                                        ->default('d/m/Y'),
                                ]),
                            ]),
                        
                        // --- TAB 4: BOOKING & OPERATIONS ---
                        Tabs\Tab::make('Booking & Operations')
                            ->icon('heroicon-o-calculator')
                            ->schema([
                                Grid::make(2)
                                    ->schema([
                                        Section::make('General Rules')
                                            ->schema([
                                                TextInput::make('booking_prefix')
                                                    ->label('Booking Code Prefix')
                                                    ->helperText('Ex: BK- -> BK-2025-001')
                                                    ->placeholder('BK-')
                                                    ->required(),
                                                
                                                TextInput::make('booking_hold_time')
                                                    ->label('Hold Time (Unpaid)')
                                                    ->numeric()
                                                    ->suffix('Hours')
                                                    ->minValue(1)
                                                    ->default(24)
                                                    ->helperText('Auto cancel booking if not paid within this time'),
                                            ])->columnSpan(1),

                                        Section::make('Financial Defaults')
                                            ->schema([
                                                TextInput::make('default_deposit_percent')
                                                    ->label('Default Deposit')
                                                    ->numeric()
                                                    ->suffix('%')
                                                    ->minValue(0)
                                                    ->maxValue(100)
                                                    ->default(50),

                                                TextInput::make('tax_percent')
                                                    ->label('VAT / Tax')
                                                    ->numeric()
                                                    ->suffix('%')
                                                    ->minValue(0)
                                                    ->maxValue(100)
                                                    ->default(0),
                                            ])->columnSpan(1),
                                    ]),
                            ]),

                        // --- TAB 5: PAYMENT & BANKING ---
                        Tabs\Tab::make('Payment & Banking')
                            ->icon('heroicon-o-credit-card')
                            ->schema([
                                Grid::make(2)->schema([
                                    Section::make('Bank Account Details')
                                        ->description('Bank transfer details displayed on Website & Email')
                                        ->schema([
                                            TextInput::make('bank_name')
                                                ->label('Bank Name')
                                                ->placeholder('e.g. Vietcombank - HCM Branch'),
                                            
                                            TextInput::make('bank_account_number')
                                                ->label('Account Number')
                                                ->numeric()
                                                ->placeholder('0123456789'),
                                            
                                            TextInput::make('bank_account_holder')
                                                ->label('Account Holder Name')
                                                ->placeholder('COMPANY NAME')
                                                ->helperText('Account holder name (Uppercase, no accents)'),
                                        ])->columnSpan(1),

                                    Section::make('QR Code')
                                        ->schema([
                                            FileUpload::make('bank_qr_image')
                                                ->label('Payment QR Code')
                                                ->image()
                                                ->directory('settings')
                                                ->imageEditor()
                                                ->helperText('Upload QR code image from banking app for quick payment scanning.'),
                                        ])->columnSpan(1),
                                ]),
                            ]),

                        // --- TAB 6: SOCIAL MEDIA ---
                        Tabs\Tab::make('Social Media')
                                ->icon('heroicon-o-share')
                                ->schema([
                                    Section::make('Social Networks')
                                        ->description('Links to company social media pages')
                                        ->schema([
                                            Grid::make(2)->schema([
                                                TextInput::make('social_facebook')
                                                    ->label('Facebook Fanpage URL')
                                                    ->prefixIcon('heroicon-o-link')
                                                    ->placeholder('https://facebook.com/your-page')
                                                    ->url(),

                                                TextInput::make('social_tripadvisor')
                                                    ->label('TripAdvisor URL')
                                                    ->prefixIcon('heroicon-o-star')
                                                    ->placeholder('https://tripadvisor.com/...')
                                                    ->url(),
                                                    
                                                TextInput::make('social_instagram')
                                                    ->label('Instagram URL')
                                                    ->prefixIcon('heroicon-o-camera')
                                                    ->url(),
                                                    
                                                TextInput::make('social_tiktok')
                                                    ->label('TikTok Channel URL')
                                                    ->prefixIcon('heroicon-o-video-camera')
                                                    ->url(),
                                            ]),
                                        ]),

                                    Section::make('Chat Channels')
                                        ->description('Phone numbers for instant chat channels')
                                        ->schema([
                                            Grid::make(2)->schema([
                                                TextInput::make('contact_zalo')
                                                    ->label('Zalo Number')
                                                    ->prefixIcon('heroicon-o-chat-bubble-left-right')
                                                    ->tel()
                                                    ->placeholder('0912345678'),

                                                TextInput::make('contact_whatsapp')
                                                    ->label('WhatsApp Number')
                                                    ->prefixIcon('heroicon-o-phone')
                                                    ->tel()
                                                    ->placeholder('+84912345678'),
                                            ]),
                                        ]),
                                ]),

                        // --- TAB 7: MAIL CONFIG ---
                        Tabs\Tab::make('Mail Configuration')
                            ->icon('heroicon-o-envelope')
                            ->schema([
                                Grid::make(2)
                                    ->schema([
                                        TextInput::make('mail_host')->label('SMTP Host'),
                                        TextInput::make('mail_port')->label('SMTP Port')->numeric(),
                                        TextInput::make('mail_username')->label('Username'),
                                        TextInput::make('mail_password')->label('Password')->password()->revealable(),
                                        Select::make('mail_encryption')
                                            ->options(['tls' => 'TLS', 'ssl' => 'SSL', 'null' => 'None']),
                                        TextInput::make('mail_from_address')->label('Sender Email')->email(),
                                    ]),
                            ]),

                        // --- TAB 8: INVOICING ---
                        Tabs\Tab::make('Invoicing & Documents')
                                    ->icon('heroicon-o-document-text')
                                    ->schema([
                                        Grid::make(2)->schema([
                                            Section::make('Invoice Details')
                                                ->schema([
                                                    TextInput::make('invoice_prefix')
                                                        ->label('Invoice Prefix')
                                                        ->placeholder('INV-')
                                                        ->helperText('System automatically adds date and sequence. Ex: INV-2025-0001')
                                                        ->required(),
                                                    
                                                    Textarea::make('invoice_footer_text')
                                                        ->label('Footer Text')
                                                        ->rows(3)
                                                        ->placeholder('Thank you for your business!')
                                                        ->helperText('Text displayed at the footer of the invoice/PDF.'),
                                                ])->columnSpan(1),

                                            Section::make('Digital Signature')
                                                ->schema([
                                                    FileUpload::make('invoice_signature_image')
                                                        ->label('Signature / Stamp Image')
                                                        ->image()
                                                        ->directory('settings')
                                                        ->helperText('Upload signature or stamp image (transparent PNG) for PDF.'),
                                                ])->columnSpan(1),
                                        ]),
                                    ]),

                        // --- TAB 9: API ---
                        Tabs\Tab::make('Integrations & API')
                            ->icon('heroicon-o-cpu-chip')
                            ->schema([
                                TextInput::make('google_maps_key')->label('Google Maps API Key')->password()->revealable(),
                                TextInput::make('openai_api_key')->label('OpenAI API Key')->password()->revealable(),
                            ]),
                    ])->columnSpanFull(),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        try {
            $data = $this->form->getState();
            $settings = app(GeneralSettings::class);
            
            // --- 1. SET GENERAL ---
            $settings->site_name = $data['site_name'] ?? $settings->site_name;
            $settings->site_logo = $data['site_logo'] ?? null;
            $settings->site_favicon = $data['site_favicon'] ?? null;
            
            // --- 2. SET LOCALIZATION ---
            $settings->site_timezone = $data['site_timezone'] ?? 'UTC';
            $settings->site_language = $data['site_language'] ?? 'en';
            $settings->site_currency = $data['site_currency'] ?? 'VND';
            $settings->currency_symbol = $data['currency_symbol'] ?? '₫';
            $settings->date_format = $data['date_format'] ?? 'd/m/Y';
            $settings->exchange_rates = $data['exchange_rates'] ?? [];

            // --- 3. SET MAIL ---
            $settings->mail_host = $data['mail_host'] ?? null;
            $settings->mail_port = $data['mail_port'] ?? null;
            $settings->mail_username = $data['mail_username'] ?? null;
            $settings->mail_password = $data['mail_password'] ?? null;
            $settings->mail_encryption = $data['mail_encryption'] ?? null;
            $settings->mail_from_address = $data['mail_from_address'] ?? null;

            // --- 4. SET API ---
            $settings->google_maps_key = $data['google_maps_key'] ?? null;
            $settings->openai_api_key = $data['openai_api_key'] ?? null;

            // --- 5. SET BOOKING ---
            $settings->booking_prefix = $data['booking_prefix'];
            $settings->booking_hold_time = $data['booking_hold_time'];
            $settings->default_deposit_percent = $data['default_deposit_percent'];
            $settings->tax_percent = $data['tax_percent'];

            // --- 6. SET BANKING ---
            $settings->bank_name = $data['bank_name'] ?? null;
            $settings->bank_account_number = $data['bank_account_number'] ?? null;
            $settings->bank_account_holder = $data['bank_account_holder'] ?? null;
            $settings->bank_qr_image = $data['bank_qr_image'] ?? null;

            // --- 7. SET SOCIAL ---
            $settings->social_facebook = $data['social_facebook'] ?? null;
            $settings->social_instagram = $data['social_instagram'] ?? null;
            $settings->social_tiktok = $data['social_tiktok'] ?? null;
            $settings->social_tripadvisor = $data['social_tripadvisor'] ?? null;
            $settings->contact_zalo = $data['contact_zalo'] ?? null;
            $settings->contact_whatsapp = $data['contact_whatsapp'] ?? null;

            // --- 8. SET INVOICE ---
            $settings->invoice_prefix = $data['invoice_prefix'] ?? 'INV-';
            $settings->invoice_footer_text = $data['invoice_footer_text'] ?? null;
            $settings->invoice_signature_image = $data['invoice_signature_image'] ?? null;

            // 🔥 SAVE SETTINGS ONCE (Optimization)
            $settings->save();

            // --- 9. SAVE COMPANY MODEL ---
            $company = Company::firstOrNew(); 
            $company->name = $data['company_name'] ?? 'My Company';
            $company->tagline = $data['company_tagline'] ?? null;
            $company->image = $data['company_image'] ?? null;
            $company->email = $data['company_email'] ?? null;
            $company->phone = $data['company_phone'] ?? null;
            $company->address = $data['company_address'] ?? null;
            $company->exchange_rate = $data['exchange_rate'] ?? 25000;
            
            $company->save();

            Notification::make()
                ->title('Settings saved successfully')
                ->success()
                ->send();
                
        } catch (\Exception $e) {
            Notification::make()
                ->title('Error saving settings')
                ->body($e->getMessage())
                ->danger()
                ->send();
        }
    }
}