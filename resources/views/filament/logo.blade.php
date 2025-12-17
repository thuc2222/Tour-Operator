@php
    // Bắt buộc phải import class Model
    use App\Models\Company; 
    
    // Bắt buộc phải import các Facade cần thiết
    use Illuminate\Support\Facades\Schema;
    use Illuminate\Support\Facades\Storage;
    
    $company = null;
    $logoUrl = null;
    
    // 1. Chỉ cố gắng lấy dữ liệu nếu bảng 'companies' đã tồn tại
    try {
        if (Schema::hasTable('companies')) {
            $company = Company::first();
        }
    } catch (\Exception $e) {
        // Bỏ qua lỗi kết nối DB nếu đang chạy trong môi trường console hoặc chưa migrate
    }

    // 2. Lấy URL của Logo nếu Model tồn tại và có cột 'image'
    if ($company && $company->image) {
        $logoUrl = Storage::url($company->image);
    }
@endphp

@if($logoUrl)
    <img 
        src="{{ asset($logoUrl) }}" 
        alt="{{ $company->name ?? 'Logo' }}" 
        style="height: 3rem; object-fit: contain;" 
        class="dark:invert"
    >
@else
    <div class="text-xl font-bold font-serif text-teal-600">
        {{ $company->name ?? config('app.name') }}
    </div>
@endif