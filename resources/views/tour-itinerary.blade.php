<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $tour->code }} - {{ $tour->name }}</title>
    
    <script src="https://cdn.tailwindcss.com?plugins=typography"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    
    <style>
        @page { size: A4; margin: 0; }
        body { font-family: 'Roboto', sans-serif; color: #334155; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        h1, h2, h3, .font-serif { font-family: 'Playfair Display', serif; }
        .page-break { page-break-before: always; }
        .avoid-break { break-inside: avoid; page-break-inside: avoid; }
        .prose p { margin-bottom: 0.5em; text-align: justify; }
        .prose ul { list-style-type: disc; padding-left: 1.5em; margin: 0.5em 0; }
        .prose strong { color: #0d9488; font-weight: 700; }
        @media print {
            .no-print { display: none !important; }
            body { background: white; margin: 0; padding: 0; }
            a[href]:after { content: none !important; }
        }
    </style>
</head>

@php
    $company = \App\Models\Company::firstOrNew(); 
    $companyName = $company->name ?? config('app.name');
    $companyLogo = $company->image ? \Illuminate\Support\Facades\Storage::url($company->image) : null;
    $companyAddress = $company->address ?? __('Address not updated');
    $companyPhone = $company->phone ?? '...';
    $companyEmail = $company->email ?? '...';
    $companyWeb = $company->website ?? '';

    $consultant = auth()->user();
    $consultantName = $consultant->name ?? 'Admin';
    $consultantEmail = $consultant->email ?? $companyEmail;
    
    $tourImage = $tour->image ? \Illuminate\Support\Facades\Storage::url($tour->image) : 'https://source.unsplash.com/1600x900/?landscape,travel';
@endphp

<body class="bg-gray-100 min-h-screen">

    <div class="no-print fixed top-0 left-0 w-full bg-slate-900 text-white shadow-md z-50 px-6 py-3 flex justify-between items-center">
        <button onclick="history.back()" class="flex items-center gap-2 text-gray-300 hover:text-white transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            <span>{{ __('Back to Admin') }}</span>
        </button>
        <div class="flex gap-3">
            <button onclick="window.print()" class="bg-teal-600 hover:bg-teal-500 text-white px-5 py-2 rounded-full font-bold shadow-lg flex items-center gap-2 transition transform hover:scale-105">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                {{ __('Print Itinerary') }}
            </button>
        </div>
    </div>

    <div class="max-w-[210mm] mx-auto bg-white shadow-2xl my-10 print:my-0 print:shadow-none min-h-screen overflow-hidden relative">
        
        <div class="relative h-[420px]">
            <img src="{{ $tourImage }}" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-t from-slate-900 via-slate-900/40 to-transparent opacity-90"></div>

            <div class="absolute inset-0 p-12 flex flex-col justify-between text-white">
                <div class="flex justify-between items-start">
                    <div class="flex items-center gap-3">
                        @if($companyLogo)
                            <img src="{{ $companyLogo }}" class="h-12 w-auto bg-white/90 p-1 rounded">
                        @endif
                        <div class="uppercase font-bold tracking-widest text-sm opacity-90">{{ $companyName }}</div>
                    </div>
                    <div class="text-right">
                        <div class="text-xs uppercase tracking-widest opacity-70">{{ __('Tour Code') }}</div>
                        <div class="text-xl font-bold font-mono text-teal-400">{{ $tour->code }}</div>
                    </div>
                </div>

                <div>
                    <div class="inline-block bg-teal-600 px-3 py-1 text-xs font-bold uppercase tracking-wider rounded mb-3 shadow">
                        {{-- Dịch chuỗi động: 3 Days / 2 Nights --}}
                        {{ __(':days Days / :nights Nights', ['days' => $tour->days ?? 1, 'nights' => $tour->nights ?? 0]) }}
                    </div>
                    <h1 class="text-5xl font-serif font-bold leading-tight mb-4 shadow-sm">
                        {{ $tour->name }}
                    </h1>
                    
                    <div class="flex gap-8 text-sm border-t border-white/20 pt-4 mt-2">
                        <div>
                            <span class="block text-teal-400 text-xs uppercase font-bold">{{ __('Consultant') }}</span>
                            {{ $consultantName }}
                        </div>
                        <div>
                            <span class="block text-teal-400 text-xs uppercase font-bold">{{ __('Email') }}</span>
                            {{ $consultantEmail }}
                        </div>
                        <div>
                            <span class="block text-teal-400 text-xs uppercase font-bold">{{ __('Hotline') }}</span>
                            {{ $companyPhone }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="p-12">
            
            <div class="flex gap-10 mb-10 pb-10 border-b border-gray-100">
                <div class="w-1/4 shrink-0">
                    <h3 class="font-serif text-3xl font-bold text-slate-800 leading-none">
                        {{ __('Trip') }}<br><span class="text-teal-600">{{ __('Highlights') }}</span>
                    </h3>
                </div>
                <div class="w-3/4 text-gray-600 leading-relaxed text-justify">
                    {!! nl2br(e($tour->description)) !!}
                </div>
            </div>

            <div class="mb-12">
                <h3 class="font-serif text-2xl font-bold text-slate-800 mb-8 flex items-center gap-3">
                    <span class="bg-slate-800 text-white w-8 h-8 flex items-center justify-center rounded-full text-sm">📅</span>
                    {{ __('Detailed Itinerary') }}
                </h3>

                <div class="border-l-2 border-slate-200 ml-4 space-y-10">
                    
                    @foreach($tour->days()->orderBy('day_number')->get() as $day)
                    
                    <div class="relative pl-10 avoid-break">
                        <div class="absolute -left-[9px] top-1.5 w-4 h-4 rounded-full bg-white border-4 border-teal-600"></div>
                        
                        <div class="flex flex-col mb-4">
                            <span class="text-teal-600 font-bold text-xs tracking-widest uppercase mb-1">
                                {{ __('Day :number', ['number' => $day->day_number]) }}
                            </span>
                            <h4 class="text-xl font-bold text-slate-800 uppercase">{{ $day->title }}</h4>
                        </div>
                        
                        @if($day->image)
                        <div class="mb-4 rounded-lg overflow-hidden h-48 w-full shadow-sm border border-gray-100">
                            <img src="{{ \Illuminate\Support\Facades\Storage::url($day->image) }}" class="w-full h-full object-cover">
                        </div>
                        @endif

                        @if($day->meals)
                        <div class="inline-flex items-center gap-2 bg-orange-50 text-orange-700 px-3 py-1 rounded-full text-xs font-bold mb-3 border border-orange-100">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                            {{ __('Meals') }}: {{ $day->meals }}
                        </div>
                        @endif

                        <div class="text-gray-600 text-sm prose prose-slate max-w-none bg-slate-50 p-5 rounded-lg border border-slate-100">
                            {!! $day->description !!}
                        </div>
                    </div>
                    @endforeach

                </div>
            </div>

            <div class="grid grid-cols-2 gap-6 mb-12 avoid-break">
                <div class="border border-teal-200 rounded-lg overflow-hidden">
                    <div class="bg-teal-600 px-5 py-2 text-white font-bold text-sm uppercase flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        {{ __('Included') }}
                    </div>
                    <div class="p-5 text-sm text-gray-700 prose prose-sm prose-ul:my-1 prose-p:my-1 max-w-none">
                        {!! $tour->included ?? '<p class="italic text-gray-400">' . __('Updating...') . '</p>' !!}
                    </div>
                </div>

                <div class="border border-red-200 rounded-lg overflow-hidden">
                    <div class="bg-red-500 px-5 py-2 text-white font-bold text-sm uppercase flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        {{ __('Excluded') }}
                    </div>
                    <div class="p-5 text-sm text-gray-700 prose prose-sm prose-ul:my-1 prose-p:my-1 max-w-none">
                        {!! $tour->excluded ?? '<p class="italic text-gray-400">' . __('Updating...') . '</p>' !!}
                    </div>
                </div>
            </div>

        </div>

        <div class="bg-slate-900 text-white p-10 text-center mt-auto avoid-break">
            <h3 class="font-serif text-2xl italic mb-6">"{{ __('Thank you for choosing :company!', ['company' => $companyName]) }}"</h3>
            
            <div class="w-16 h-px bg-teal-500 mx-auto mb-6"></div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-sm text-slate-400">
                <div>
                    <div class="text-white font-bold mb-1 uppercase text-xs">{{ __('Address') }}</div>
                    {{ $companyAddress }}
                </div>
                <div>
                    <div class="text-white font-bold mb-1 uppercase text-xs">{{ __('Contact') }}</div>
                    {{ $companyPhone }} <br> {{ $companyEmail }}
                </div>
                <div>
                    <div class="text-white font-bold mb-1 uppercase text-xs">{{ __('Website') }}</div>
                    {{ $companyWeb }}
                </div>
            </div>
            
            <div class="mt-8 pt-6 border-t border-slate-800 text-xs text-slate-600">
                &copy; {{ date('Y') }} {{ $companyName }}. {{ __('Generated by Tours Management System') }}.
            </div>
        </div>
    </div>
</body>
</html>