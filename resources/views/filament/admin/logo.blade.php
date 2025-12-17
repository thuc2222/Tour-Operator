@php
    $company = null;
    try {
        if (\Illuminate\Support\Facades\Schema::hasTable('companies')) {
            $company = \App\Models\Company::first();
        }
    } catch (\Exception $e) {}

    $logoUrl = ($company && $company->image) ? \Illuminate\Support\Facades\Storage::url($company->image) : null;
    $brandName = $company->name ?? config('app.name');
    $tagline = $company->tagline ?? null;
@endphp

<div style="display: flex; align-items: center; gap: 12px;">
    {{-- 1. LOGO --}}
    @if ($logoUrl)
        <img 
            src="{{ $logoUrl }}" 
            alt="Logo" 
            style="height: 36px; width: auto; object-fit: contain; border-radius: 4px;"
        >
    @endif

    {{-- 2. TÊN CÔNG TY (CSS Gradient thủ công) --}}
    <div style="
        font-weight: 800; 
        font-size: 1.25rem; 
        line-height: 1.2;
        /* Tạo Gradient: Xanh Cyan -> Xanh Dương -> Tím */
        background: linear-gradient(to right, #22d3ee, #3b82f6, #9333ea);
        /* Cắt nền theo chữ */
        -webkit-background-clip: text;
        background-clip: text;
        /* Làm chữ trong suốt để hiện nền */
        color: transparent;
    ">
        {{ $brandName }}
    </div>
    @if($tagline)
            <div class="text-xs text-gray-500 dark:text-gray-400 font-medium tracking-wide">
                {{ $tagline }}
            </div>
        @endif
</div>