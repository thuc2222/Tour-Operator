@php
    // Logic lấy dữ liệu an toàn (giữ nguyên)
    if (!isset($company) || is_null($company)) {
        $company = (object)[
            'name' => config('app.name'), 
            'address' => 'N/A', 
            'phone' => 'N/A', 
            'email' => 'N/A', 
            'image' => null
        ];
    }

    $logoUrl = null;
    if (!empty($company->image)) {
        $logoUrl = \Illuminate\Support\Facades\Storage::url($company->image);
    }
@endphp

{{-- Sử dụng Flexbox để dàn hàng ngang --}}
<div class="flex items-start gap-5">
    
    {{-- 1. LOGO (Nếu có thì hiện, nằm bên trái) --}}
    @if ($logoUrl)
        <div class="flex-shrink-0">
            <img 
                src="{{ $logoUrl }}" 
                alt="{{ $company->name }}" 
                style="height: 5rem; width: auto; object-fit: contain;" 
                class="rounded-md"
            >
        </div>
    @endif

    {{-- 2. THÔNG TIN CÔNG TY (Luôn hiện, nằm bên phải Logo) --}}
    <div class="flex-grow">
        {{-- Tên công ty: Chữ to, đậm, màu chính --}}
        <h2 class="text-2xl font-bold text-primary-600 uppercase leading-tight">
            {{ $company->name }}
        </h2>

        {{-- Các thông tin liên hệ nhỏ bên dưới --}}
        <div class="text-sm text-gray-500 mt-2 space-y-1">
            @if(!empty($company->address))
                <p class="flex items-center gap-2">
                    <x-heroicon-m-map-pin class="w-4 h-4" />
                    {{ $company->address }}
                </p>
            @endif

            <p class="flex items-center gap-2">
                @if(!empty($company->phone))
                    <span class="flex items-center gap-1">
                        <x-heroicon-m-phone class="w-4 h-4" />
                        {{ $company->phone }}
                    </span>
                @endif

                @if(!empty($company->email))
                    <span class="mx-1 text-gray-300">|</span>
                    <span class="flex items-center gap-1">
                        <x-heroicon-m-envelope class="w-4 h-4" />
                        {{ $company->email }}
                    </span>
                @endif
            </p>
        </div>
    </div>
</div>