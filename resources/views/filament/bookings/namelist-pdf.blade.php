@php
    // 1. Lấy thông tin công ty
    $company = \App\Models\Company::first();

    // 2. Lấy danh sách khách từ TourDate ($record)
    // Logic: TourDate -> Bookings (Confirmed) -> Guests
    $guests = \App\Models\BookingGuest::whereHas('booking', function ($query) use ($record) {
        $query->where('tour_date_id', $record->id)
              ->where('status', 'confirmed'); // Chỉ lấy khách đã chốt
    })
    ->with('booking') // Eager load để lấy mã Booking nếu cần
    ->get(); // Lấy toàn bộ danh sách khách

    // Tính tổng
    $totalGuests = $guests->count();
@endphp

<div class="p-6 bg-white font-sans">
    {{-- HEADER CÔNG TY (Tái sử dụng) --}}
    @include('filament.components.invoice-header', ['company' => $company])
    
    <div class="mt-8 mb-6 text-center border-b pb-4">
        <h1 class="text-3xl font-extrabold uppercase text-gray-800 tracking-wide">{{ $title ?? 'PASSENGER NAMELIST' }}</h1>
        
        <div class="mt-2 text-gray-600 flex justify-center gap-6">
            <p><strong>Tour:</strong> {{ $record->tourProgram->name ?? 'N/A' }}</p>
            <p><strong>Departure:</strong> {{ $record->start_date->format('d/m/Y') }}</p>
            <p><strong>Total Pax:</strong> {{ $totalGuests }}</p>
        </div>
    </div>

    {{-- BẢNG DANH SÁCH --}}
    <table class="w-full border-collapse border border-gray-300 text-sm">
        <thead class="bg-gray-100 text-gray-700 uppercase text-xs font-bold">
            <tr>
                <th class="border border-gray-300 p-2 w-10">#</th>
                <th class="border border-gray-300 p-2 text-left">Full Name</th>
                <th class="border border-gray-300 p-2 w-16 text-center">Gender</th>
                <th class="border border-gray-300 p-2 w-24 text-center">DOB</th>
                <th class="border border-gray-300 p-2 w-24 text-center">Group (BK)</th>
                
                @if($type === 'rooming')
                    {{-- Cột cho Rooming List --}}
                    <th class="border border-gray-300 p-2 text-center w-24">Room Type</th>
                    <th class="border border-gray-300 p-2 text-center w-20">Room No</th>
                    <th class="border border-gray-300 p-2">Note</th>
                @else
                    {{-- Cột cho Namelist --}}
                    <th class="border border-gray-300 p-2 w-32">Passport/ID</th>
                    <th class="border border-gray-300 p-2 w-24 text-center">Expiry</th>
                    <th class="border border-gray-300 p-2 w-28 text-center">Phone</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @forelse($guests as $index => $guest)
                <tr class="hover:bg-gray-50">
                    <td class="border border-gray-300 p-2 text-center">{{ $index + 1 }}</td>
                    <td class="border border-gray-300 p-2 font-semibold uppercase text-gray-800">
                        {{ $guest->last_name }} {{ $guest->first_name }}
                    </td>
                    <td class="border border-gray-300 p-2 text-center text-xs">{{ $guest->gender }}</td>
                    <td class="border border-gray-300 p-2 text-center text-gray-600">
                        {{ $guest->birthday ? $guest->birthday->format('d/m/Y') : '' }}
                    </td>
                    {{-- Hiển thị Mã Booking để biết khách thuộc nhóm nào --}}
                    <td class="border border-gray-300 p-2 text-center text-xs font-mono text-gray-500">
                        {{ $guest->booking->booking_code ?? '-' }}
                    </td>

                    @if($type === 'rooming')
                        <td class="border border-gray-300 p-2 text-center">{{ $guest->room_type }}</td>
                        <td class="border border-gray-300 p-2 text-center font-bold">{{ $guest->room_number }}</td>
                        <td class="border border-gray-300 p-2"></td>
                    @else
                        <td class="border border-gray-300 p-2 text-center font-mono">{{ $guest->identification_number }}</td>
                        <td class="border border-gray-300 p-2 text-center text-gray-600">
                            {{ $guest->expiry_date ? $guest->expiry_date->format('d/m/Y') : '' }}
                        </td>
                        <td class="border border-gray-300 p-2 text-center">{{ $guest->phone }}</td>
                    @endif
                </tr>
            @empty
                <tr>
                    <td colspan="10" class="border border-gray-300 p-8 text-center text-gray-500 italic">
                        No guests found for this tour date.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- Footer --}}
    <div class="mt-8 grid grid-cols-2 gap-8 text-sm text-gray-600">
        <div>
            <p><strong>Prepared by:</strong> {{ auth()->user()->name ?? 'Administrator' }}</p>
            <p><strong>Date:</strong> {{ now()->format('d/m/Y H:i') }}</p>
        </div>
        <div class="text-right">
            <p class="italic">Please verify all information before departure.</p>
        </div>
    </div>

    {{-- Nút in --}}
    <div class="fixed bottom-6 right-6 print:hidden">
        <button onclick="window.print()" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-full shadow-lg flex items-center gap-2 transition transform hover:scale-105">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0110.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0l.229 2.523a1.125 1.125 0 01-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0021 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 00-1.913-.247M6.34 18H5.25A2.25 2.25 0 013 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 011.913-.247m10.5 0a48.536 48.536 0 00-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5zm-3 0h.008v.008H15V10.5z" />
            </svg>
            Print List
        </button>
    </div>

    <style>
        @media print {
            @page { size: A4; margin: 1cm; }
            body { background: white; -webkit-print-color-adjust: exact; }
            .print\:hidden { display: none !important; }
            .fi-modal-window { box-shadow: none !important; max-width: 100% !important; height: auto !important; }
        }
    </style>
</div>